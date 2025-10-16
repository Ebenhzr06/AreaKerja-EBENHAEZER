<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class perusahaan extends Model
{
    use HasFactory;

    protected $table = 'perusahaans'; // Specify the table name if it differs from the model name

    protected $fillable = [
        // 'id_perusahaan',
        'nama_perusahaan',
        'email',
        // 'deskripsi',
        'telepon',
        'alamat',
    ]; // Specify the fillable attributes
}
