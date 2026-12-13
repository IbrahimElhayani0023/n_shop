<?php

namespace App\Http\Controllers\Api\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->string('category')->toString(), function ($query, string $slug): void {
                $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $slug));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return response()->json($products);
    }

    public function categories()
    {
        $categories = Category::orderBy('name')->get();

        return response()->json($categories);
    }

    public function show(Product $product)
    {
        if (! $product->is_active) {
            return response()->json(['message' => 'Produit introuvable.'], 404);
        }

        $product->load('category');

        return response()->json($product);
    }
}
