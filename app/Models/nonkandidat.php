<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class nonkandidat extends Model
{
    use HasFactory;

    protected $table = 'nonkandidats'; // Specify the table name if it differs from the model name

    protected $fillable = [
        // 'id_pelamar',
        'username',
        'email',
        'skill',
        'pendidikan',
        'alamat',
    ]; // Specify the fillable attributes
}
