<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = \App\Models\Product::with('primaryImage', 'category');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = \App\Models\Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(\App\Models\Product $product)
    {
        $product->load('images', 'category');
        $relatedProducts = \App\Models\Product::with('primaryImage')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function category(\App\Models\Category $category)
    {
        $products = $category->products()->with('primaryImage')->paginate(12);
        $categories = \App\Models\Category::all();

        return view('products.index', compact('products', 'categories', 'category'));
    }
}
