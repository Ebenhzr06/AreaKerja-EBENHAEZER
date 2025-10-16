<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tipskerja extends Model
{
    /** @use HasFactory<\Database\Factories\TipskerjaFactory> */
    use HasFactory;

    protected $table = 'tipskerjas';

    protected $fillable = [
        'judul',
        'isi',
        'deskripsi',
        'image',
        'user_id',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
