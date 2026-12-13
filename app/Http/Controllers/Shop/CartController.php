<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $this->authorize('manage', $cart);

        $items = $cart->items()->with('product.category')->get();
        $total = $items->sum(fn (CartItem $item): float => (float) $item->product->price * $item->quantity);

        return view('shop.cart', [
            'cart' => $cart,
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $this->authorize('manage', $cart);

        $product = Product::where('is_active', true)->findOrFail($validated['product_id']);

        if ($product->stock < 1) {
            return back()->withErrors(['quantity' => 'Ce produit est en rupture de stock.'])->withInput();
        }

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($item?->quantity ?? 0) + (int) $validated['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->withErrors(['quantity' => 'La quantité demandée dépasse le stock disponible.'])->withInput();
        }

        if ($item) {
            $item->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => (int) $validated['quantity'],
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produit ajouté au panier.');
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $this->authorize('manage', $item->cart);

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = $item->product;

        if (! $product || ! $product->is_active) {
            return back()->withErrors(['quantity' => 'Ce produit n’est plus disponible.']);
        }

        if ((int) $validated['quantity'] > $product->stock) {
            return back()->withErrors(['quantity' => 'La quantité demandée dépasse le stock disponible.']);
        }

        $item->update(['quantity' => (int) $validated['quantity']]);

        return redirect()->route('cart.index')->with('success', 'Panier mis à jour.');
    }

    public function destroy(Request $request, CartItem $item): RedirectResponse
    {
        $this->authorize('manage', $item->cart);
        $item->delete();

        return redirect()->route('cart.index')->with('success', 'Article retiré du panier.');
    }

}
