<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class superadmin extends Model
{
    protected $table = 'superadmins'; // Specify the table name if it differs from the model name

    protected $fillable = [
        // 'id_super_admin',
        'username',
        'nama_lengkap',
        'alamat',
    ]; // Specify the fillable attributes
}
