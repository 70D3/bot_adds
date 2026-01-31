<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'template_text',
        'platform',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    // RELASI
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
