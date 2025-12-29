<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    // tampilkan semua produk (publik)
    public function index()
    {
        $products = Product::latest()->paginate(12);
        return view('products.index', compact('products'));
    }

    // tampilkan detail produk (publik)
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}
