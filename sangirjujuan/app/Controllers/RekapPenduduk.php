<?php

namespace App\Controllers;

use App\Models\RekapPendudukModel;
use App\Models\NagariModel;

class RekapPenduduk extends BaseController
{
    protected $rekap;
    protected $nagari;

    public function __construct()
    {
        $this->rekap  = new RekapPendudukModel();
        $this->nagari = new NagariModel();
    }

    //==============================
    // INDEX
    //==============================
    public function index()
    {
        $data = [
            'title' => 'Rekap Penduduk',
            'rekap' => $this->rekap
                ->select('rekap_penduduk.*, nagari.nama_nagari')
                ->join('nagari', 'nagari.id_nagari = rekap_penduduk.id_nagari')
                ->orderBy('bulan_tahun', 'DESC')
                ->findAll()
        ];

        return view('rekap_penduduk/index', $data);
    }

    //==============================
    // CREATE
    //==============================
    public function create()
    {
        $data = [
            'title'  => 'Tambah Rekap Penduduk',
            'nagari' => $this->nagari
                ->orderBy('nama_nagari', 'ASC')
                ->findAll()
        ];

        return view('rekap_penduduk/create', $data);
    }

    //==============================
    // STORE
    //==============================
    public function store()
    {

        $idNagari = $this->request->getPost('id_nagari');
        $bulan    = $this->request->getPost('bulan_tahun');

        //cek data ganda
        $cek = $this->rekap
            ->where('id_nagari', $idNagari)
            ->where('bulan_tahun', $bulan . '-01')
            ->first();

        if ($cek) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data rekap bulan tersebut sudah ada.');
        }

        $lk = (int)$this->request->getPost('jml_pdd_lk_awal');
        $pr = (int)$this->request->getPost('jml_pdd_pr_awal');

        $this->rekap->insert([

            'id_nagari'          => $idNagari,
            'bulan_tahun'        => $bulan . '-01',

            'jml_kk_awal'        => $this->request->getPost('jml_kk_awal'),
            'jml_pdd_lk_awal'    => $lk,
            'jml_pdd_pr_awal'    => $pr,
            'jml_pdd_total_awal' => $lk + $pr,

            'lahir_lk' => $this->request->getPost('lahir_lk'),
            'lahir_pr' => $this->request->getPost('lahir_pr'),

            'datang_lk' => $this->request->getPost('datang_lk'),
            'datang_pr' => $this->request->getPost('datang_pr'),

            'meninggal_lk' => $this->request->getPost('meninggal_lk'),
            'meninggal_pr' => $this->request->getPost('meninggal_pr'),

            'pindah_lk' => $this->request->getPost('pindah_lk'),
            'pindah_pr' => $this->request->getPost('pindah_pr')

        ]);

        return redirect()
            ->to('/rekap-penduduk')
            ->with('success', 'Data berhasil disimpan.');
    }

    //==============================
    // EDIT
    //==============================
    public function edit($id)
    {

        $rekap = $this->rekap->find($id);

        if (!$rekap) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [

            'title' => 'Edit Rekap Penduduk',

            'rekap' => $rekap,

            'nagari' => $this->nagari
                ->orderBy('nama_nagari')
                ->findAll()

        ];

        return view('rekap_penduduk/edit', $data);
    }

    //==============================
    // UPDATE
    //==============================
    public function update($id)
    {

        $lk = (int)$this->request->getPost('jml_pdd_lk_awal');
        $pr = (int)$this->request->getPost('jml_pdd_pr_awal');

        $this->rekap->update($id, [

            'id_nagari' => $this->request->getPost('id_nagari'),

            'bulan_tahun' => $this->request->getPost('bulan_tahun') . '-01',

            'jml_kk_awal' => $this->request->getPost('jml_kk_awal'),

            'jml_pdd_lk_awal' => $lk,
            'jml_pdd_pr_awal' => $pr,

            'jml_pdd_total_awal' => $lk + $pr,

            'lahir_lk' => $this->request->getPost('lahir_lk'),
            'lahir_pr' => $this->request->getPost('lahir_pr'),

            'datang_lk' => $this->request->getPost('datang_lk'),
            'datang_pr' => $this->request->getPost('datang_pr'),

            'meninggal_lk' => $this->request->getPost('meninggal_lk'),
            'meninggal_pr' => $this->request->getPost('meninggal_pr'),

            'pindah_lk' => $this->request->getPost('pindah_lk'),
            'pindah_pr' => $this->request->getPost('pindah_pr')

        ]);

        return redirect()
            ->to('/rekap-penduduk')
            ->with('success', 'Data berhasil diubah.');
    }

    //==============================
    // DELETE
    //==============================
    public function delete($id)
    {

        $this->rekap->delete($id);

        return redirect()
            ->to('/rekap-penduduk')
            ->with('success', 'Data berhasil dihapus.');
    }
    public function print()
    {
        $data = [

            'title' => 'Laporan Rekap Penduduk',

            'rekap' => $this->rekap
                ->select('rekap_penduduk.*,nagari.nama_nagari')
                ->join('nagari', 'nagari.id_nagari=rekap_penduduk.id_nagari')
                ->orderBy('bulan_tahun', 'DESC')
                ->findAll()

        ];

        return view('rekap_penduduk/print', $data);
    }
}
