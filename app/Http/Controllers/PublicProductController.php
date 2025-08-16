<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Kategori;
use Illuminate\Http\Request;

class PublicProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');

        $products = Product::when($category, function ($query) use ($category) {
            return $query->where('kategori_id', $category);
        })->get();

        $kategoris = Kategori::all();

        $cart = session('cart', []);
        $cartItemCount = array_sum(array_column($cart, 'quantity'));

        return view('public.products.index', compact('products', 'kategoris', 'cartItemCount'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('public.products.show', compact('product'));
    }
}