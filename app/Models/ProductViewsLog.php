<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductViewsLog extends Model
{
    // Karena kita tidak menggunakan kolom 'updated_at' di tabel log
    const UPDATED_AT = null;

    protected $fillable = [
        'product_id',
        'user_id',
        'ip_address',
        'user_agent',
        'created_at'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}