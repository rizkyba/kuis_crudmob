<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table      = 'mahasiswa';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama',
        'nim',
        'jurusan'
    ];

    protected $useTimestamps = true;

    // VALIDATION
    protected $validationRules = [
        'nama'    => 'required|min_length[3]',
        'nim'     => 'required|is_unique[mahasiswa.nim,id,{id}]',
        'jurusan' => 'required'
    ];

    protected $validationMessages = [
        'nama' => [
            'required' => 'Nama wajib diisi'
        ],
        'nim' => [
            'required'  => 'NIM wajib diisi',
            'is_unique' => 'NIM sudah terdaftar'
        ]
    ];
}
