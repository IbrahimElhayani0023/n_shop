<?php

namespace App\Http\Controllers\Api\Shop;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $this->cartFor($request);
        $this->authorize('manage', $cart);

        $items = $cart->items()->with('product.category')->get();
        $total = $items->sum(fn (CartItem $item): float => (float) $item->product->price * $item->quantity);

        return response()->json([
            'cart' => $cart,
            'items' => $items,
            'total' => number_format($total, 2, '.', ''),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->cartFor($request);
        $this->authorize('manage', $cart);

        $product = Product::where('is_active', true)->findOrFail($validated['product_id']);

        if ($product->stock < 1) {
            return response()->json(['message' => 'Ce produit est en rupture de stock.'], 422);
        }

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($item?->quantity ?? 0) + (int) $validated['quantity'];

        if ($newQuantity > $product->stock) {
            return response()->json(['message' => 'La quantité demandée dépasse le stock disponible.'], 422);
        }

        if ($item) {
            $item->update(['quantity' => $newQuantity]);
        } else {
            $item = CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => (int) $validated['quantity'],
            ]);
        }

        return response()->json([
            'message' => 'Produit ajouté au panier.',
            'item' => $item->load('product'),
        ], 201);
    }

    public function update(Request $request, CartItem $item)
    {
        $this->authorize('manage', $item->cart);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ], []);

        $product = $item->product;

        if (! $product || ! $product->is_active) {
            return response()->json(['message' => 'Ce produit n’est plus disponible.'], 422);
        }

        if ((int) $validated['quantity'] > $product->stock) {
            return response()->json(['message' => 'La quantité demandée dépasse le stock disponible.'], 422);
        }

        $item->update(['quantity' => (int) $validated['quantity']]);

        return response()->json([
            'message' => 'Panier mis à jour.',
            'item' => $item->load('product'),
        ]);
    }

    public function destroy(CartItem $item)
    {
        $this->authorize('manage', $item->cart);
        $item->delete();

        return response()->json(['message' => 'Article retiré du panier.']);
    }

    private function cartFor(Request $request): Cart
    {
        return Cart::firstOrCreate(['user_id' => $request->user()->id]);
    }
}
