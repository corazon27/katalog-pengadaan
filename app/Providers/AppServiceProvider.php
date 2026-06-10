<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // Pastikan baris ini di-import
use App\Models\Product;
use App\Observers\ProductObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Memaksa Laravel menggunakan desain komponen Tailwind CSS pada pagination links
        Paginator::useTailwind();
        Product::observe(ProductObserver::class);
    }
}