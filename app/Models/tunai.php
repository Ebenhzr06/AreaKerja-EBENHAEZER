<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tunai extends Model
{
    use HasFactory;

    protected $table = 'tunais';

    protected $fillable = [
        'nomor_refrensi',
        'transaksi',
        'nama_perusahaan',
        'bank',
        'jumlah_koin',
        'status',
    ];
}
