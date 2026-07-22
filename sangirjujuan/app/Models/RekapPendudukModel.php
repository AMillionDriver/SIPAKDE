<?php

namespace App\Models;

use CodeIgniter\Model;

class RekapPendudukModel extends Model
{
    protected $table = 'rekap_penduduk';

    protected $primaryKey = 'id_rekap';

    protected $returnType = 'array';

    protected $allowedFields = [

        'id_nagari',
        'bulan_tahun',

        'jml_kk_awal',
        'jml_pdd_lk_awal',
        'jml_pdd_pr_awal',
        'jml_pdd_total_awal',

        'lahir_lk',
        'lahir_pr',

        'datang_lk',
        'datang_pr',

        'meninggal_lk',
        'meninggal_pr',

        'pindah_lk',
        'pindah_pr'
    ];

    protected $useTimestamps = false;
}
