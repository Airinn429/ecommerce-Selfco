<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama website e-commerce
     */
    public function index()
    {
        // Ambil 8 produk terbaru yang aktif beserta relasi kategori
        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        // Format data agar sesuai dengan struktur view home.blade.php
        $featuredProducts = $products->map(function ($product) {
            return [
                'id'       => $product->id,
                'name'     => $product->name,
                'slug'     => $product->slug,
                'price'    => $product->price,
                'category' => $product->category->name ?? 'Kategori',
                'image'    => $product->image
                    ? asset($product->image)
                    : 'https://via.placeholder.com/800x600?text=Produk',
            ];
        });

        // Kirim data ke halaman home
        return view('home', compact('featuredProducts'));
    }
}