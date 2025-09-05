<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    // tambahin ini 👇
    protected $fillable = [
        'user_id',
        'content',
    ];

    // opsional: relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
