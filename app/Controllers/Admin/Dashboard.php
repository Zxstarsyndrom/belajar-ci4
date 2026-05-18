<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BukuModel;
use App\Models\KategoriModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $bukuModel = new BukuModel();
        $kategoriModel = new KategoriModel();
        $userModel = new UserModel();
        $db = \Config\Database::connect();
        
        $data = [
            'title' => 'Dashboard & Manajemen Pengguna',
            'total_buku' => $bukuModel->countAll(),
            'total_kategori' => $kategoriModel->countAll(),
            'total_user' => $userModel->countAll(),
            'total_stok' => (int)($db->table('buku')->selectSum('stok')->get()->getRow()->stok ?? 0),
            'buku_habis' => $bukuModel->where('stok', 0)->countAllResults(),
            'user_terbaru' => $userModel->orderBy('created_at', 'DESC')->limit(5)->findAll(),
            'buku_terbaru' => $bukuModel->orderBy('created_at', 'DESC')->limit(5)->findAll(),
            'per_kategori' => $db->table('buku')
                ->select('kategori.nama, COUNT(buku.id) AS jumlah, SUM(buku.stok) AS total_stok')
                ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
                ->groupBy('buku.kategori_id')
                ->orderBy('jumlah', 'DESC')
                ->get()->getResultArray(),
            'semua_pengguna' => $userModel->getDaftarUser(),
            'active_tab' => session()->getFlashdata('active_tab') ?? 'ringkasan'
        ];
        
        return view('admin/dashboard', $data);
    }

    public function toggleAktif(int $id)
    {
        $userModel = new UserModel();
        if ($id === (int)session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat mengubah status akun Anda sendiri.')->with('active_tab', 'pengguna');
        }

        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.')->with('active_tab', 'pengguna');
        }

        $statusBaru = $user['aktif'] == 1 ? 0 : 1;
        $userModel->update($id, ['aktif' => $statusBaru]);

        $pesan = $statusBaru == 1 ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.';
        return redirect()->back()->with('sukses', $pesan)->with('active_tab', 'pengguna');
    }

    public function ubahRole(int $id)
    {
        $userModel = new UserModel();
        if ($id === (int)session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.')->with('active_tab', 'pengguna');
        }

        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.')->with('active_tab', 'pengguna');
        }

        $roleBaru = $this->request->getPost('role');
        $validRoles = ['admin', 'petugas', 'anggota'];

        if (!in_array($roleBaru, $validRoles)) {
            return redirect()->back()->with('error', 'Role tidak valid.')->with('active_tab', 'pengguna');
        }

        $userModel->update($id, ['role' => $roleBaru]);

        return redirect()->back()->with('sukses', "Role berhasil diubah menjadi {$roleBaru}.")->with('active_tab', 'pengguna');
    }
}
