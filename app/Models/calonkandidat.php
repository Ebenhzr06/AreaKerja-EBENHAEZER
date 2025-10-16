<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class calonkandidat extends Model
{
    use HasFactory;

    protected $table = 'calonkandidats';

    protected $fillable = [
        'username',
        'email',
        'skill',
        'pendidikan',
        'alamat',
    ];
}
