<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = ['category_id', 'name', 'slug', 'sku', 'brand', 'short_description', 'specification', 'is_active'];

    // Relasi: Produk ini termasuk ke dalam suatu kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Satu produk bisa punya banyak gambar pendukung
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function generateSeoAlt($type = 'utama', $index = null)
    {
        $brandName = $this->brand ?? 'General Brand';
        $categoryName = $this->category->name ?? 'Komoditas';
        
        if ($type === 'utama') {
            return "Spesifikasi fisik resmi " . $this->name . " - Merk " . $brandName . " kualitas terbaik untuk pengadaan sektor " . $categoryName . " CV Abadi Jaya Mitra";
        }
        
        return "Foto detail " . ($index ? "#" . $index : "") . " produk " . $this->name . " " . $brandName . " - Berkas pendukung usulan HPS dan SPH tender " . $categoryName;
    }

    public function toSearchableArray(): array
    {
        return [
            'id'                => (int) $this->id,
            'name'              => $this->name,
            'sku'               => $this->sku,
            'brand'             => $this->brand,
            'short_description' => strip_tags($this->short_description),
            'specification'     => strip_tags($this->specification),
            // Kita masukkan juga nama kategori agar user bisa mencari berdasarkan nama kategori
            'category'          => $this->category->name ?? 'Uncategorized', 
            'is_active'         => (int) $this->is_active,
        ];
    }
}