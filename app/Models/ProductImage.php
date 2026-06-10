<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage; // 1. Wajib import Storage

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image_path',
        'image_path_avif',
        'is_primary'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // 2. Tambahkan fungsi boot() untuk mendengarkan event penghapusan
    protected static function boot()
    {
        parent::boot();

        // Event 'deleting' akan menyala TEPAT SEBELUM data terhapus dari database
        static::deleting(function ($productImage) {
            // Cek apakah file fisik fotonya benar-benar ada di server
            if (Storage::disk('public')->exists($productImage->image_path)) {
                // Jika ada, hapus file tersebut dari hard drive
                Storage::disk('public')->delete($productImage->image_path);
            }
        });
    }
}