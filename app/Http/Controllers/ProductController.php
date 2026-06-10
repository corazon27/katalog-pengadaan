<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessProductImage;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
// IMPORT INTERVENTION IMAGE DRIVER V3
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver; 
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    // 1. DAFTAR PRODUK (BACKEND)
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images' => function($q) {
            $q->where('is_primary', true); 
        }]);

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->latest()->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    // 2. FORM TAMBAH PRODUK
    public function create()
    {
        $categories = Category::orderBy('name', 'asc')->get();
        return view('admin.products.create', compact('categories'));
    }

    // 3. SIMPAN DATA PRODUK BARU & AUTO-CONVERT TO WEBP
    public function store(Request $request)
    {
        $slug = Str::slug($request->name);
        $request->merge(['slug' => $slug]);

        // 1. Validasi Input Data
        $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'name'              => 'required|string|max:150',
            'slug'              => 'required|string|unique:products,slug',
            'sku'               => 'required|string|max:50|unique:products,sku',
            'brand'             => 'nullable|string|max:50',
            'short_description' => 'nullable|string',
            'specification'     => 'nullable|string',
            'images'            => 'required|array|min:1', 
            'images.*'          => 'image|mimes:jpeg,png,jpg,webp|max:3072'
        ], [
            'sku.unique' => 'Kode SKU Produk ini sudah terdaftar di sistem pengadaan.',
            'slug.unique' => 'Nama produk menghasilkan URL slug duplikat, mohon tambahkan variasi kode tipe.'
        ]);

        DB::transaction(function () use ($request, $slug) {
            
            // 2. Buat Data Produk
            $product = Product::create([
                'category_id'       => $request->category_id,
                'name'              => $request->name,
                'slug'              => $slug,
                'sku'               => strtoupper($request->sku),
                'brand'             => $request->brand,
                'short_description' => $request->short_description,
                'specification'     => $request->specification,
                'is_active'         => $request->has('is_active') ? true : false,
            ]);

            // 3. Proses Loop Gambar & Kirim Ke Antrean dengan Nama SEO Baru
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $imageFile) {
                    
                    // Simpan sementara di folder local 'temp' (tidak dapat diakses publik)
                    $temporaryPath = $imageFile->store('temp', 'local');
                    
                    // Tentukan status foto utama
                    $isPrimary = ($index === 0);

                    // Racik nama file SEO di sini agar bisa dipakai oleh Job Queue saat memindahkan ke public
                    $tipeFoto = $isPrimary ? 'utama' : 'pendukung-' . $index;
                    $seoFileName = $slug . '-' . $tipeFoto . '-' . time() . '.' . $imageFile->getClientOriginalExtension();
                    
                    // Kirim variabel $temporaryPath, $product->id, $isPrimary, dan $seoFileName ke Job
                    // CATATAN: Pastikan Anda menambahkan parameter ke-4 ($seoFileName) pada constructor Job ProcessProductImage Anda
                    ProcessProductImage::dispatch($temporaryPath, $product->id, $isPrimary, $seoFileName);
                }
            }
        });

        return redirect()->route('products.index')->with('success', 'Produk katalog berhasil diterbitkan dengan antrean optimasi gambar SEO WebP!');
    }

    // 4. FORM EDIT PRODUK
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name', 'asc')->get();
        $product->load('images'); 
        
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // 5. MEMPERBARUI DATA PRODUK & AUTO-CONVERT FOTO BARU
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $slug = Str::slug($request->name);
        $request->merge(['slug' => $slug]);

        // 1. Validasi Input Data
        $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'name'              => 'required|string|max:150',
            'slug'              => 'required|string|unique:products,slug,' . $product->id,
            'sku'               => 'required|string|max:50|unique:products,sku,' . $product->id,
            'brand'             => 'nullable|string|max:50',
            'short_description' => 'nullable|string',
            'specification'     => 'nullable|string',
            'images'            => 'nullable|array', 
            'images.*'          => 'image|mimes:jpeg,png,jpg,webp|max:3072'
        ], [
            'sku.unique' => 'Kode SKU Produk ini sudah terdaftar di sistem pengadaan.',
            'slug.unique' => 'Nama produk menghasilkan URL slug duplikat, mohon tambahkan variasi kode tipe.'
        ]);

        DB::transaction(function () use ($request, $product, $slug) {
            
            // 2. Perbarui Data Teks Produk
            $product->update([
                'category_id'       => $request->category_id,
                'name'              => $request->name,
                'slug'              => $slug,
                'sku'               => strtoupper($request->sku),
                'brand'             => $request->brand,
                'short_description' => $request->short_description,
                'specification'     => $request->specification,
                'is_active'         => $request->has('is_active') ? true : false,
            ]);

            // 3. Proses File Gambar Baru Jika Ada yang Diunggah saat Update
            if ($request->hasFile('images')) {
                // Hitung gambar pendukung yang sudah eksis agar indeks nomor urutnya melanjutkan
                $existingCount = ProductImage::where('product_id', $product->id)->where('is_primary', false)->count();
                
                // Cek apakah produk ini sudah punya gambar utama atau belum
                $hasPrimary = ProductImage::where('product_id', $product->id)->where('is_primary', true)->exists();

                foreach ($request->file('images') as $index => $imageFile) {
                    
                    $temporaryPath = $imageFile->store('temp', 'local');
                    
                    // Jika produk belum punya gambar utama sama sekali, jadikan yang pertama sebagai primary
                    $isPrimary = (!$hasPrimary && $index === 0);
                    
                    // Tentukan nama berdasarkan urutan lanjutan
                    $tipeFoto = $isPrimary ? 'utama' : 'pendukung-' . ($existingCount + $index + 1);
                    $seoFileName = $slug . '-' . $tipeFoto . '-update-' . time() . '.' . $imageFile->getClientOriginalExtension();

                    // Oper ke Queue
                    ProcessProductImage::dispatch($temporaryPath, $product->id, $isPrimary, $seoFileName);
                }
            }
        });

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui dan antrean gambar SEO diproses!');
    }

    // 6. MENGHAPUS PRODUK
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil diarsipkan dari katalog utama.');
    }

    // 1. FUNGSI UNTUK MENGGANTI FOTO SAMPUL UTAMA
    public function setPrimaryImage(ProductImage $image)
    {
        DB::transaction(function () use ($image) {
            // Matikan status primary untuk SEMUA foto milik produk ini
            ProductImage::where('product_id', $image->product_id)
                ->update(['is_primary' => false]);

            // Aktifkan status primary khusus untuk foto yang dipilih
            $image->update(['is_primary' => true]);
        });

        return back()->with('success', 'Foto sampul utama berhasil diperbarui.');
    }

    // 2. FUNGSI UNTUK MENGHAPUS FOTO SATUAN
    public function destroyImage(ProductImage $image)
    {
        // Cek apakah foto yang dihapus adalah foto utama
        if ($image->is_primary) {
            return back()->with('error', 'Foto utama tidak boleh dihapus. Silakan pilih foto sampul lain terlebih dahulu.');
        }

        // Ini akan otomatis menghapus di DB dan memicu boot() deleting untuk menghapus file fisik di storage
        $image->delete();

        return back()->with('success', 'Foto berhasil dihapus secara permanen dari galeri.');
    }

    public function checkImageCopyright(Request $request)
    {
        $request->validate([
            'image_file' => 'required|image|max:3072' // Batasi max file sesuai kebutuhan b B2B
        ]);

        // Ambil file tiruan/curian yang diunggah admin untuk dicek
        $file = $request->file('image_file');
        $tempPath = $file->getRealPath();

        // Ekstrak watermark tersembunyi
        $result = \App\Helpers\SteganoHelper::extractWatermark($tempPath);

        // Cek apakah hasil extract valid (bukan null dan bukan teks bawaan gagal)
        $isFound = ($result !== null && $result !== "Original / Tidak ada watermark biner");

        return response()->json([
            'status' => 'success',
            'watermark_ditemukan' => $isFound,
            'metadata_pemilik' => $isFound ? $result : 'Aset ini bersih atau bukan milik CV Abadi Jaya Mitra.'
        ]);
    }

    
}