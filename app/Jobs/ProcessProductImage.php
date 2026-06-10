<?php

namespace App\Jobs;

use App\Models\ProductImage;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Illuminate\Support\Str;
use App\Helpers\SteganoHelper;

class ProcessProductImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $temporaryPath;
    protected $productId;
    protected $isPrimary;
    protected $seoFileName; // <-- 1. Tambahkan properti untuk menangkap nama file SEO

    /**
     * Buat instance Job baru.
     */
    public function __construct(string $temporaryPath, int $productId, bool $isPrimary = false, string $seoFileName = '')
    {
        $this->temporaryPath = $temporaryPath; 
        $this->productId = $productId;
        $this->isPrimary = $isPrimary;
        $this->seoFileName = $seoFileName; // <-- 2. Petakan ke properti objek
    }

    /**
     * Eksekusi Job pipeline konversi.
     */
    public function handle(): void
    {
        // Pastikan file temporer ada sebelum diproses
        if (!Storage::disk('local')->exists($this->temporaryPath)) {
            return;
        }

        // 1. Deteksi driver grafis server secara otomatis (Prioritas: Imagick -> GD)
        if (extension_loaded('imagick')) {
            $manager = new ImageManager(new ImagickDriver());
        } else {
            $manager = new ImageManager(new GdDriver());
        }

        // Ambil file mentah dari storage temporary
        $rawContent = Storage::disk('local')->get($this->temporaryPath);
        
        // 2. Pecah nama file SEO untuk memisahkan ekstensi mentah lama
        // Jika parameter kosong, fallback ke random string agar sistem tidak crash
        if (!empty($this->seoFileName)) {
            $baseFilename = pathinfo($this->seoFileName, PATHINFO_FILENAME);
        } else {
            $baseFilename = Str::random(40);
        }

        $avifFilename = 'products/' . $baseFilename . '.avif';
        $webpFilename = 'products/' . $baseFilename . '.webp';

        // 3. PROSES KONVERSI AVIF (Optimalisasi Ukuran Ekstrem untuk SEO)
        $imageAvif = $manager->read($rawContent);
        
        if ($imageAvif->width() > 1200) {
            $imageAvif->scale(width: 1200);
        }
        
        $encodedAvif = $imageAvif->toAvif(70);
        Storage::disk('public')->put($avifFilename, (string) $encodedAvif);


        // 4. PROSES KONVERSI WEBP (Sebagai Fallback Browser Jadul)
        $imageWebp = $manager->read($rawContent);
        if ($imageWebp->width() > 1200) {
            $imageWebp->scale(width: 1200);
        }
        
        $encodedWebp = $imageWebp->toWebp(80);
        Storage::disk('public')->put($webpFilename, (string) $encodedWebp);

        // ====== 5. FITUR BARU: GENERATE BLUR-UP PLACEHOLDER (5x5 PIXEL) ======
        $imageBlur = $manager->read($rawContent);
        
        // Resize paksa menjadi super kecil 5x5 piksel
        $imageBlur->resize(5, 5);
        
        // Encode ke format WebP kualitas rendah agar string teksnya sangat pendek
        $encodedBlur = $imageBlur->toWebp(20); 
        
        // Ubah biner gambar menjadi string teks Base64 Data URL resmi
        $base64String = 'data:image/webp;base64,' . base64_encode((string) $encodedBlur);
        // =====================================================================

        // 6. SUNTIKKAN WATERMARK TERSEMBUNYI (STEGANOGRAFI)
        $product = Product::find($this->productId);
        $sku = $product ? $product->sku : 'UNKNOWN';
        $productName = $product ? $product->name : 'Produk';

        $watermarkText = "PROPERTI DIGITAL RESMI CV ABADI JAYA MITRA. Nama Produk: " . $productName . " | SKU: " . $sku . " - Dilarang keras menyalin atau menyalahgunakan aset ini tanpa izin tertulis.";

        $absoluteAvifPath = storage_path('app/public/' . $avifFilename);
        $absoluteWebpPath = storage_path('app/public/' . $webpFilename);

        SteganoHelper::injectWatermark($absoluteAvifPath, $watermarkText);
        SteganoHelper::injectWatermark($absoluteWebpPath, $watermarkText);


        // 7. SIMPAN SEMUA DATA KE DATABASE (TERMASUK KOLOM BLUR BARU)
        ProductImage::create([
            'product_id'          => $this->productId,
            'image_path'          => $webpFilename, 
            'image_path_avif'     => $avifFilename, 
            'blur_preview_base64' => $base64String, // <-- Simpan string base64 di sini
            'is_primary'          => $this->isPrimary,
        ]);

        // 8. BERSIHKAN FILE TEMPORARY
        Storage::disk('local')->delete($this->temporaryPath);
    }
}