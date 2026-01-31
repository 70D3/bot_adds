<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'social_account_id',
        'platform',
        'caption',
        'image_url',
        'status',
        'scheduled_at',
        'published_at',
        'error_message',
        'external_post_id',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    // RELASI
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function socialAccount()
    {
        return $this->belongsTo(SocialAccount::class);
    }

    public function apiLogs()
    {
        return $this->hasMany(ApiLog::class);
    }
}
