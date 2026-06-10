<?php

namespace App\Observers;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductObserver
{
    /**
     * Fungsi pembantu untuk membersihkan cache katalog
     */
    protected function invalidateCache(Product $product): void
    {
        // 1. Hapus cache halaman katalog utama / list produk
        Cache::tags(['katalog_list'])->flush();

        // 2. Hapus cache detail produk yang spesifik berdasarkan slug-nya
        Cache::tags(['katalog_detail_' . $product->slug])->flush();
    }

    public function created(Product $product): void
    {
        $this->invalidateCache($product);
    }

    public function updated(Product $product): void
    {
        $this->invalidateCache($product);
    }

    public function deleted(Product $product): void
    {
        $this->invalidateCache($product);
    }
}