<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class SteganoHelper
{
    /**
     * Menyisipkan teks tanda air tersembunyi ke dalam berkas gambar
     *
     * @param string $fullPath Physical path file gambar
     * @param string $message Pesan kepemilikan (Watermark)
     * @return bool
     */
    public static function injectWatermark($fullPath, $message)
    {
        if (!file_exists($fullPath)) return false;

        // Ambil data biner gambar
        $imageContent = file_get_contents($fullPath);
        
        // Buat penanda biner tersembunyi (Hidden Marker)
        $marker = "/*MITRA-COPYRIGHT*/";
        $encryptedMessage = base64_encode($message);
        
        // Gabungkan di akhir biner gambar (Aman untuk format JPG/PNG/WebP)
        $protectedContent = $imageContent . $marker . $encryptedMessage . $marker;
        
        file_put_contents($fullPath, $protectedContent);
        return true;
    }

    /**
     * Membaca kembali teks tersembunyi untuk pembuktian kepemilikan
     *
     * @param string $fullPath Physical path file gambar
     * @return string|null
     */
    public static function extractWatermark($fullPath)
    {
        if (!file_exists($fullPath)) return null;

        $imageContent = file_get_contents($fullPath);
        $marker = "/*MITRA-COPYRIGHT*/";
        
        // Pecah biner berdasarkan marker
        $parts = explode($marker, $imageContent);
        
        // Jika isi marker ditemukan, ekstrak pesannya
        if (count($parts) >= 3) {
            return base64_decode($parts[1]);
        }

        return "Original / Tidak ada watermark biner";
    }
}