<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = \App\Models\Product::with('primaryImage', 'category')->where('is_featured', true)->take(6)->get();
        $categories = \App\Models\Category::all();

        return view('home', compact('featuredProducts', 'categories'));
    }
}
