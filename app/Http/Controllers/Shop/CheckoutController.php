<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $this->authorize('manage', $cart);

        $items = $cart->items()->with('product.category')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $total = $items->sum(fn ($item): float => (float) $item->product->price * $item->quantity);

        return view('shop.checkout', [
            'cart' => $cart,
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string|min:10|max:1000',
        ], [
            'shipping_address.required' => 'L\'adresse de livraison est obligatoire.',
            'shipping_address.string' => 'L\'adresse de livraison doit être une chaîne de caractères.',
            'shipping_address.min' => 'L\'adresse de livraison doit contenir au moins :min caractères.',
            'shipping_address.max' => 'L\'adresse de livraison ne doit pas dépasser :max caractères.',
        ]);

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $this->authorize('manage', $cart);
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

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

        return redirect()->route('orders.show', $order)->with('success', 'Commande passée avec succès.');
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'CMD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
