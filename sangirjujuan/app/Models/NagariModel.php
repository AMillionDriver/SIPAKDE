<?php

namespace App\Models;

use CodeIgniter\Model;

class NagariModel extends Model
{
    protected $table = 'nagari';
    protected $primaryKey = 'id_nagari';

    protected $returnType = 'array';

    protected $allowedFields = [
        'kode_nagari',
        'nama_nagari',
        'kecamatan'
    ];

    protected $useTimestamps = true;
}
?>