<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
         // Ambil produk dengan relasi kategori, paginasi 6 item per halaman
        $products = Product::with('category')->paginate(6);
        $categories = ProductCategory::all();
        
        return view('landing', compact('products', 'categories'));
    }
}