<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class MahasiswaUI extends BaseController
{
    protected $mahasiswa;

    public function __construct()
    {
        $this->mahasiswa = new MahasiswaModel();
    }

    public function index()
    {
        return view('mahasiswa/index', [
            'data' => $this->mahasiswa->findAll()
        ]);
    }

    public function create()
    {
        return view('mahasiswa/create');
    }

    public function store()
    {
        $this->mahasiswa->insert($this->request->getPost());
        return redirect()->to('/mahasiswa-ui');
    }

    public function edit($id)
    {
        return view('mahasiswa/edit', [
            'data' => $this->mahasiswa->find($id)
        ]);
    }

    public function update($id)
    {
        $this->mahasiswa->update($id, $this->request->getPost());
        return redirect()->to('/mahasiswa-ui');
    }

    public function delete($id)
    {
        $this->mahasiswa->delete($id);
        return redirect()->to('/mahasiswa-ui');
    }
}
