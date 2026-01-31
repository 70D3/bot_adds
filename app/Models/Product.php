<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'product_id_external',
        'name',
        'price',
        'stock',
        'image_url',
        'shopee_url',
        'description',
        'status',
        'last_synced_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'last_synced_at' => 'datetime',
    ];

    // RELASI
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
