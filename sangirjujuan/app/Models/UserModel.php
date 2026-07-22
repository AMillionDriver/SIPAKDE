<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $allowedFields = [
        'id_nagari',
        'nama_lengkap',
        'username',
        'password',
        'role'
    ];

    protected $returnType = 'array';
}