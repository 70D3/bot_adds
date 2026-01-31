<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApiLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'platform',
        'status_code',
        'request_payload',
        'response_payload',
    ];

    // RELASI
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
