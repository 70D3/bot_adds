<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopeeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'partner_id',
        'partner_key',
        'redirect_url',
        'base_url',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
