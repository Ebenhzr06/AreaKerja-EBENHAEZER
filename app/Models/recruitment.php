<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class recruitment extends Model
{
    use HasFactory;

    protected $table = 'recruitments'; // Specify the table name if it differs from the model name

    protected $fillable = [
        // 'id_perusahaan',
        'nama',
        'pendidikan',
        'skill',
        'alamat',
    ]; // Specify the fillable attributes
}
