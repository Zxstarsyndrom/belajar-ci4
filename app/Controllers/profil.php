<?php

namespace App\Controllers;

class profil extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Profil Saya',
            'profil' => [
                'npm' => '2310010459',
                'nama' => 'MUHAMMAD SYARIF RIDUAN',
                'prodi' => 'TEKNIK INFORMATIKA',
                'angkatan' => '2023',
                'ipk' => 3.78,
                'matkul' => ['PBO 1', 'PBO 2']
            ],
            'breadcrumb' => [
                ['label' => 'Profil', 'url' => base_url('profil')]
            ]
        ];
        return view('profil/index', $data);
    }
}
