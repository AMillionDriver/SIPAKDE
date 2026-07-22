<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\NagariModel;

class User extends BaseController
{
    protected $user;
    protected $nagari;

    public function __construct()
    {
        $this->user = new UserModel();
        $this->nagari = new NagariModel();
    }

    public function index()
    {
        $data['user'] = $this->user
            ->select('users.*, nagari.nama_nagari')
            ->join('nagari', 'nagari.id_nagari=users.id_nagari', 'left')
            ->findAll();

        return view('user/index', $data);
    }

    public function create()
    {
        $data['nagari'] = $this->nagari->findAll();

        return view('user/create', $data);
    }

    public function store()
    {
        $this->user->save([

            'id_nagari'     => $this->request->getPost('id_nagari'),

            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),

            'username'      => $this->request->getPost('username'),

            'password'      => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),

            'role'          => $this->request->getPost('role')

        ]);

        return redirect()->to('/user')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['user'] = $this->user->find($id);

        $data['nagari'] = $this->nagari->findAll();

        return view('user/edit', $data);
    }

    public function update($id)
    {
        $data = [

            'id_nagari' => $this->request->getPost('id_nagari'),

            'nama_lengkap' => $this->request->getPost('nama_lengkap'),

            'username' => $this->request->getPost('username'),

            'role' => $this->request->getPost('role')

        ];

        if ($this->request->getPost('password') != '') {

            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );

        }

        $this->user->update($id, $data);

        return redirect()->to('/user')
            ->with('success', 'User berhasil diubah');
    }

    public function delete($id)
    {
        $this->user->delete($id);

        return redirect()->to('/user')
            ->with('success', 'User berhasil dihapus');
    }
}