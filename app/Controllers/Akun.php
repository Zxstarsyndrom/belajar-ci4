<?php

namespace App\Controllers;

use App\Models\UserModel;

class Akun extends BaseController
{
    public function gantiPassword()
    {
        $data = [
            'title' => 'Ganti Password',
            'breadcrumb' => [
                ['label' => 'Ganti Password', 'url' => current_url()]
            ]
        ];
        return view('akun/ganti_password', $data);
    }

    public function prosesGantiPassword()
    {
        $rules = [
            'password_lama' => [
                'label' => 'Password Lama',
                'rules' => 'required',
                'errors'=> ['required' => '{field} harus diisi.']
            ],
            'password_baru' => [
                'label' => 'Password Baru',
                'rules' => 'required|min_length[8]',
                'errors'=> [
                    'required' => '{field} harus diisi.',
                    'min_length' => '{field} minimal {param} karakter.'
                ]
            ],
            'konfirmasi_password' => [
                'label' => 'Konfirmasi Password Baru',
                'rules' => 'required|matches[password_baru]',
                'errors'=> [
                    'required' => '{field} harus diisi.',
                    'matches' => '{field} tidak cocok dengan Password Baru.'
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userId = session()->get('user_id');
        $user = $userModel->find($userId);

        $passwordLama = $this->request->getPost('password_lama');
        
        // Verifikasi password lama
        if (!password_verify($passwordLama, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Password lama tidak sesuai.');
        }

        // Hash password baru dan update
        $passwordBaru = $this->request->getPost('password_baru');
        $userModel->update($userId, [
            'password' => password_hash($passwordBaru, PASSWORD_DEFAULT)
        ]);

        session()->setFlashdata('sukses', 'Password berhasil diubah.');
        return redirect()->to('/');
    }
}
