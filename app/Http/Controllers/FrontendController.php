<?php

namespace App\Http\Controllers;

use App\Models\Product;

class FrontendController extends Controller
{
    public function products()
    {
        $products = Product::all();

        return view('product', compact('products'));
    }

    public function home()
    {
        $products = Product::latest('created_at')->take(8)->get();

        return view('welcome', compact('products'));
    }
}