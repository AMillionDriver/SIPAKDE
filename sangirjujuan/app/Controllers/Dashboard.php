<?php

namespace App\Controllers;

use App\Models\NagariModel;
use App\Models\RekapPendudukModel;

class Dashboard extends BaseController
{
    protected $nagari;
    protected $rekap;

    public function __construct()
    {
        $this->nagari = new NagariModel();
        $this->rekap = new RekapPendudukModel();
    }

    public function index()
    {
        $data = [];

        // Total Nagari
        $data['totalNagari'] = $this->nagari->countAllResults();

        // Total KK
        $kk = $this->rekap
            ->selectSum('jml_kk_awal')
            ->first();

        $data['totalKK'] = $kk['jml_kk_awal'] ?? 0;

        // Total Penduduk
        $penduduk = 0;

        foreach ($this->rekap->findAll() as $r) {

            $penduduk +=
                $r['jml_pdd_total_awal']
                + $r['lahir_lk']
                + $r['lahir_pr']
                + $r['datang_lk']
                + $r['datang_pr']
                - $r['meninggal_lk']
                - $r['meninggal_pr']
                - $r['pindah_lk']
                - $r['pindah_pr'];
        }

        $data['totalPenduduk'] = $penduduk;

        // Rekap bulan ini
        $bulan = date('Y-m');

        $data['rekapBulanIni'] = $this->rekap
            ->like('bulan_tahun', $bulan, 'after')
            ->countAllResults();

        // Data terbaru
        $data['terbaru'] = $this->rekap
            ->select('rekap_penduduk.*, nagari.nama_nagari')
            ->join('nagari', 'nagari.id_nagari = rekap_penduduk.id_nagari')
            ->orderBy('bulan_tahun', 'DESC')
            ->findAll(10);

        return view('dashboard/index', $data);
    }
}
