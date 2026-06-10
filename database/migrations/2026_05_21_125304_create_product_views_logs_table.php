<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mengubah created_at dari TIMESTAMP menjadi DATETIME NOT NULL
        DB::statement("
            CREATE TABLE product_views_logs (
                id BIGINT UNSIGNED AUTO_INCREMENT,
                product_id BIGINT UNSIGNED NOT NULL,
                user_id BIGINT UNSIGNED NULL,
                ip_address VARCHAR(45) NULL,
                user_agent TEXT NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id, created_at)
            ) ENGINE=InnoDB
            PARTITION BY RANGE ( YEAR(created_at) ) (
                PARTITION p_2025 VALUES LESS THAN (2026),
                PARTITION p_2026 VALUES LESS THAN (2027),
                PARTITION p_2027 VALUES LESS THAN (2028),
                PARTITION p_future VALUES LESS THAN MAXVALUE
            );
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP TABLE IF EXISTS product_views_logs");
    }
};