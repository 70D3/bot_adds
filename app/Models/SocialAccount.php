<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SocialAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'platform',
        'account_id_external',
        'account_name',
        'posting_email',
        'access_token',
        'refresh_token',
        'token_expires_at',
        'meta',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
        'meta' => 'array',
    ];

    // RELASI
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
