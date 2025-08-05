<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductController extends Controller
{
      public function index()
    {
        $products = Product::latest()->get();
        return view('index', compact('products'));
    }

    public function store()
    {
        Product::create([
            'name' => Str::random(5),
            'description' => Str::random(10),
            'price' => rand(10, 500),
            'qty' => rand(1, 100),
        ]);

        return redirect()->route('index');
    }
}
