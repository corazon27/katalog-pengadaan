<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');

        if (empty($query) || strlen($query) < 2) {
            return response()->json([]);
        }

        // Kueri SQL LIKE untuk menangkap potongan suku kata di database secara instan
        $products = Product::where('is_active', true)
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('sku', 'LIKE', "%{$query}%")
                  ->orWhere('brand', 'LIKE', "%{$query}%");
            })
            ->latest()
            ->take(6) // Batasi hanya memunculkan 6 saran teratas agar dropdown tetap rapi
            ->get();

        // Format data array agar pas dipetakan ke dalam objek x-for milik Alpine.js
        $formattedProducts = $products->map(function ($product) {
            return [
                'name'  => $product->name,
                'sku'   => $product->sku,
                'brand' => $product->brand,
                'url'   => route('katalog.show', $product->slug),
                // Ambil gambar utama atau gambar pertama
                'image' => $product->images->where('is_primary', true)->first()->image_path 
                           ?? $product->images->first()->image_path ?? null
            ];
        });

        return response()->json($formattedProducts);
    }
}