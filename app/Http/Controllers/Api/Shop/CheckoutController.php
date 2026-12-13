<?php

namespace App\Http\Controllers\Api\Shop;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string|min:10|max:1000',
        ]);

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $this->authorize('manage', $cart);
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return response()->json(['message' => 'Votre panier est vide.'], 422);
        }

        try {
            $order = DB::transaction(function () use ($cart, $request, $validated): Order {
                $cart->load('items');
                $productIds = $cart->items->pluck('product_id')->all();
                $products = Product::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0.0;

                foreach ($cart->items as $item) {
                    $product = $products->get($item->product_id);

                    if (! $product || ! $product->is_active) {
                        throw ValidationException::withMessages([
                            'cart' => 'Un produit de votre panier n’est plus disponible.',
                        ]);
                    }

                    if ($item->quantity > $product->stock) {
                        throw ValidationException::withMessages([
                            'cart' => "Le stock est insuffisant pour « {$product->name} ».",
                        ]);
                    }

                    $total += (float) $product->price * $item->quantity;
                }

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'order_number' => $this->generateOrderNumber(),
                    'total_amount' => $total,
                    'status' => 'en attente',
                    'shipping_address' => $validated['shipping_address'],
                ]);

                foreach ($cart->items as $item) {
                    $product = $products->get($item->product_id);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $item->quantity,
                        'unit_price' => $product->price,
                    ]);

                    $product->decrement('stock', $item->quantity);
                }

                $cart->items()->delete();

                return $order;
            });
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Impossible de valider la commande.',
                'errors' => $exception->errors(),
            ], 422);
        }

        return response()->json([
            'message' => 'Commande passée avec succès.',
            'order' => $order->load('items.product'),
        ], 201);
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'CMD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
