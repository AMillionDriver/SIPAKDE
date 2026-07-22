<?php

namespace App\Controllers;

use App\Models\NagariModel;

class Nagari extends BaseController
{

    protected $nagari;

    public function __construct()
    {
        $this->nagari = new NagariModel();
    }

    public function index()
    {

        $data['title'] = "Data Nagari";

        $data['nagari'] = $this->nagari
            ->orderBy('nama_nagari')
            ->findAll();

        return view('nagari/index', $data);
    }

    public function create()
    {
        return view('nagari/create');
    }

    public function store()
    {

        $this->nagari->save([

            'kode_nagari' => $this->request->getPost('kode_nagari'),

            'nama_nagari' => $this->request->getPost('nama_nagari'),

            'kecamatan' => $this->request->getPost('kecamatan')

        ]);

        return redirect()
            ->to('/nagari')
            ->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {

        $data['nagari'] = $this->nagari->find($id);

        return view('nagari/edit', $data);
    }

    public function update($id)
    {

        $this->nagari->update($id, [

            'kode_nagari' => $this->request->getPost('kode_nagari'),

            'nama_nagari' => $this->request->getPost('nama_nagari'),

            'kecamatan' => $this->request->getPost('kecamatan')

        ]);

        return redirect()
            ->to('/nagari')
            ->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {

        $this->nagari->delete($id);

        return redirect()
            ->to('/nagari')
            ->with('success', 'Data berhasil dihapus');
    }
}
?>