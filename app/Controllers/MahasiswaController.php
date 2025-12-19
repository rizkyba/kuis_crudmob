<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    protected $mahasiswa;

    public function __construct()
    {
        $this->mahasiswa = new MahasiswaModel();
    }

    // GET /api/mahasiswa?page=1
    public function index()
    {
        $page = $this->request->getGet('page') ?? 1;

        return $this->response->setJSON([
            'status' => true,
            'page'   => (int)$page,
            'data'   => $this->mahasiswa->paginate(5),
            'pager'  => $this->mahasiswa->pager->getDetails()
        ]);
    }

    // POST /api/mahasiswa
    public function store()
    {
        $data = $this->request->getJSON(true);

        if (!$this->mahasiswa->insert($data)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'errors' => $this->mahasiswa->errors()
            ]);
        }

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Mahasiswa berhasil ditambahkan'
        ]);
    }

    // GET /api/mahasiswa/{id}
    public function show($id)
    {
        $data = $this->mahasiswa->find($id);

        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $data
        ]);
    }

    // PUT /api/mahasiswa/{id}
    public function update($id)
    {
        $data = $this->request->getJSON(true);
        $data['id'] = $id;

        if (!$this->mahasiswa->save($data)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'errors' => $this->mahasiswa->errors()
            ]);
        }

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Mahasiswa berhasil diupdate'
        ]);
    }

    // DELETE /api/mahasiswa/{id}
    public function delete($id)
    {
        if (!$this->mahasiswa->find($id)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }

        $this->mahasiswa->delete($id);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Mahasiswa berhasil dihapus'
        ]);
    }
}
