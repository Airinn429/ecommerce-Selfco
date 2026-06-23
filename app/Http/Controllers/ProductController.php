<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar semua produk
     */
    public function index()
    {
        // Ambil semua produk yang aktif beserta kategorinya
        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        // Format data agar sesuai dengan view
        $formattedProducts = $products->map(function ($product) {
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

        return view('products.index', [
            'products' => $formattedProducts
        ]);
    }

    /**
     * Menampilkan detail satu produk berdasarkan slug
     */
    public function show($slug)
    {
        // Ambil produk beserta kategorinya
        $productData = Product::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Format data untuk view products.show
        $product = [
            'id'          => $productData->id,
            'name'        => $productData->name,
            'slug'        => $productData->slug,
            'price'       => $productData->price,
            'category'    => $productData->category->name ?? 'Umum',
            'image'       => $productData->image
                ? asset($productData->image)
                : 'https://via.placeholder.com/1200x800?text=Produk',
            'description' => $productData->description,
            'stock'       => $productData->stock,
            'specifications' => [
                'SKU'     => $productData->sku,
                'Barcode' => $productData->barcode ?? '-',
                'Status'  => $productData->is_active ? 'Aktif' : 'Tidak Aktif',
            ],
        ];

        return view('products.show', compact('product'));
    }
}