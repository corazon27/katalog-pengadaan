<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // 1. MENAMPILKAN DAFTAR KATEGORI
    public function index()
    {
        // BEST PRACTICE: Menggunakan withCount() agar jumlah produk dihitung efisien 
        // dalam 1 single query gabungan (Menghindari N+1 Query Problem)
        $categories = Category::withCount('products')->latest()->paginate(10);
        
        return view('admin.categories.index', compact('categories'));
    }

    // 2. MENAMPILKAN FORM TAMBAH KATEGORI
    public function create()
    {
        return view('admin.categories.create');
    }

    // 3. MENYIMPAN KATEGORI BARU
    public function store(Request $request)
    {
        // CANGGIH: Membuat slug terlebih dahulu sebelum divalidasi
        $slug = Str::slug($request->name);
        $request->merge(['slug' => $slug]);

        // Validasi ganda untuk memastikan Nama DAN Slug belum pernah ada di database
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'slug' => 'required|string|unique:categories,slug',
            'description' => 'nullable|string',
        ], [
            'name.unique' => 'Nama kategori sektor ini sudah terdaftar.',
            'slug.unique' => 'Mekanisme URL slug menghasilkan tautan duplikat, gunakan variasi nama lain.'
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori baru berhasil didaftarkan ke sistem!');
    }

    // 4. MENAMPILKAN FORM EDIT KATEGORI
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // 5. MEMPERBARUI DATA KATEGORI
    public function update(Request $request, Category $category)
    {
        // CANGGIH: Amankan perubahan slug baru untuk divalidasi dengan mengecualikan ID saat ini
        $slug = Str::slug($request->name);
        $request->merge(['slug' => $slug]);

        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'slug' => 'required|string|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
        ], [
            'name.unique' => 'Nama kategori sektor ini sudah digunakan.',
            'slug.unique' => 'Gagal memperbarui! Struktur nama menghasilkan URL slug yang bentrok dengan kategori lain.'
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')->with('success', 'Klasifikasi kategori berhasil diperbarui!');
    }

    // 6. MENGHAPUS KATEGORI (Proteksi Relasi Ketat)
    public function destroy(Category $category)
    {
        // Tetap mempertahankan logika cerdas Anda, mengecek keberadaan produk aktif
        if ($category->products()->exists()) {
            return redirect()->route('categories.index')->with('error', 'Gagal menghapus! Kategori ini terkunci karena masih terikat dengan data katalog produk.');
        }

        $category->delete(); 
        
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dipindahkan ke tempat pembuangan (Soft Delete).');
    }
}