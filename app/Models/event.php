<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class event extends Model
{
    protected $table = 'events'; // Specify the table name if it differs from the model name

    protected $fillable = [
        // 'id_event',
        'status',
        'judul',
        'quota',
        'isi',
        'image',
        'lokasi',
        'daftar_kegiatan',
        'tanggal',
        'selesai',
        'mulai',
        'pendaftaran',
    ]; // Specify the fillable attributes

    protected $casts = [
        'daftar_kegiatan' => 'array',
        'tanggal'         => 'datetime',
        'selesai'         => 'datetime',
        'mulai'           => 'datetime',
        'pendaftaran'     => 'datetime',

    ];
}
