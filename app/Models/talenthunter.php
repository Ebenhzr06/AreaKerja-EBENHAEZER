<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class talenthunter extends Model
{
    use HasFactory;

    protected $table = 'talenthunters'; // Specify the table name if it differs from the model name

    protected $fillable = [
        // 'id_perusahaan',
        'nama_perusahaan',
        'alamat',
        'deskripsi',
        'culture_perusahaan',
    ]; // Specify the fillable attributes
}
