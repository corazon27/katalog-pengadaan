<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('product_images', function (Blueprint $table) {
            // Kolom teks longText untuk menampung string base64 gambar mini
            $table->longText('blur_preview_base64')->nullable()->after('image_path_avif');
        });
    }

    public function down(): void
    {
        Schema::table('product_images', function (Schema $table) {
            $table->dropColumn('blur_preview_base64');
        });
    }
};