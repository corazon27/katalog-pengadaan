<?php

namespace App\Http\Controllers;

use App\Models\Product; 
use App\Models\Category; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Barryvdh\DomPDF\Facade\Pdf;

class PublicKatalogController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil semua kategori aktif (Gunakan cache 24 jam agar tidak membebani MySQL)
        $categories = Cache::tags(['katalog_list'])->remember('katalog_categories', now()->addHours(24), function () {
            return Category::where('is_active', true)->get();
        }); 

        // 2. MODIFIKASI: Buat Unique Cache Key berdasarkan input Request (Paging, Search, & Category)
        $page = $request->get('page', 1);
        $search = $request->get('search', '');
        $categoryFilter = $request->get('category', '');

        // Menghasilkan key unik, contoh: "katalog_p1_s_c" atau "katalog_p1_s_meja_c2"
        $cacheKey = "katalog_page_{$page}_search_" . md5($search) . "_cat_{$categoryFilter}";

        // 3. Bungkus eksekusi query ke dalam Redis Cache dengan Tag 'katalog_list'
        $products = Cache::tags(['katalog_list'])->remember($cacheKey, now()->addHours(24), function () use ($request) {
            
            // Bangun Query & Terapkan EAGER LOADING (with)
            $query = Product::with(['category', 'images'])->where('is_active', true);

            // Server-side Search (Cari berdasarkan Nama, SKU, atau Brand)
            if ($request->has('search') && $request->search != '') {
                $query->where(function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('sku', 'like', '%' . $request->search . '%')
                      ->orWhere('brand', 'like', '%' . $request->search . '%');
                });
            }

            // Server-side Category Filter
            if ($request->has('category') && $request->category != '') {
                $query->where('category_id', $request->category);
            }

            // Ambil hasil pagination (Data ini yang akan di-serialize ke RAM Redis)
            return $query->latest()->paginate(9);
        });

        // Karena method dengan query string .withQueryString() tidak bisa di-cache mentah-mentah, 
        // kita panggil appends() secara manual pada object pagination yang keluar dari cache
        $products->withQueryString();

        return view('katalog', compact('products', 'categories'));
    }

    public function show(Request $request, $slug)
    {
        $cacheKey = 'product_detail_' . $slug;

        $product = Cache::tags(['katalog_detail_' . $slug])->remember($cacheKey, now()->addHours(24), function () use ($slug) {
            $resolvedProduct = Product::where('id', $slug)
                                      ->orWhere('slug', $slug)
                                      ->first();

            if (!$resolvedProduct || !$resolvedProduct->is_active) {
                return null;
            }

            $resolvedProduct->load(['category', 'images']);
            return $resolvedProduct;
        });

        if (!$product) {
            abort(404);
        }

        // PENCATATAN LOG ASSET / VIEW (Sudah ter-partition otomatis di MySQL)
        try {
            \App\Models\ProductViewsLog::create([
                'product_id' => $product->id,
                'user_id'    => auth()->check() ? auth()->id() : null, // Catat ID jika user sudah login
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(), // Menentukan ke partisi mana data ini disimpan
            ]);
        } catch (\Exception $e) {
            // Gunakan try-catch agar jika log gagal, halaman detail produk utama tetap tampil dan tidak error 500
            \Log::error("Gagal mencatatkan log produk: " . $e->getMessage());
        }

        return view('katalog-detail', compact('product'));
    }

    public function cetakSpesifikasi($id)
    {
        // Mengambil data produk beserta relasi gambarnya
        $product = Product::with('images')->findOrFail($id);

        // Load view khusus untuk PDF (pisahkan dari view browser)
        $pdf = Pdf::loadView('exports.product-specification', compact('product'));
        
        // Atur ukuran kertas ke A4 Portrait
        $pdf->setPaper('a4', 'portrait');
        
        // Stream ke browser (buka di tab baru / siap cetak)
        return $pdf->stream($product->sku . '-spesifikasi-teknis.pdf');
    }

    public function generateSPH($slug)
    {
        // 1. Ambil data produk beserta gambar utamanya
        $product = Product::with(['images' => function($query) {
            $query->orderBy('is_primary', 'desc');
        }])->where('slug', $slug)->firstOrFail();

        // 2. Generate Nomor Surat Otomatis (Contoh: SPH/AJM/Mei/2026)
        $bulanRomawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $bulanSekarang = $bulanRomawi[date('n')];
        $tahunSekarang = date('Y');
        $nomorSurat = "SPH/AJM/" . rand(100, 999) . "/{$bulanSekarang}/{$tahunSekarang}";

        // 3. Siapkan data yang akan dikirim ke template HTML PDF
        $data = [
            'nomor_surat' => $nomorSurat,
            'tanggal'     => date('d F Y'),
            'product'     => $product,
            'image_path'  => $product->images->first() ? storage_path('app/public/' . $product->images->first()->image_path) : null
        ];

        // 4. Ambil view HTML, set ukuran kertas A4, lalu download otomatis
        $pdf = Pdf::loadView('exports.sph_template', $data)
                  ->setPaper('a4', 'portrait');
                  
        // Beri nama file dinamis sesuai nama produk dan SKU
        $fileName = 'SPH_' . str_replace(' ', '_', $product->sku) . '.pdf';

        return $pdf->download($fileName);
        // return $pdf->stream($fileName);
    }
}