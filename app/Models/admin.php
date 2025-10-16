<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class admin extends Authenticatable
{
    use HasFactory;

    protected $table = 'admins';  // Specify the table name if it differs from the model name

    protected $fillable = [
        // 'id_admin',
        'username',
        'no_tlp',
        'email',
        'password',
        'nama_lengkap',
        'alamat',

    ]; // Specify the fillable attributes
}
