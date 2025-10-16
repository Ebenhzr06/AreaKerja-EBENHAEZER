<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kandidat extends Model
{
    use HasFactory;

    protected $table = 'kandidats'; // Specify the table name if it differs from the model name

    protected $fillable = [
        // 'id_kadidat',
        'username',
        'email',
        'skill',
        'pendidikan',
        'alamat',
    ]; // Specify the fillable attributes

}
