<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /** Halaman login. Jika sudah login, redirect ke beranda. */
    public function login(): string
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }
        return view('auth/login', ['title' => 'Masuk ke Sistem']);
    }

    /** Proses autentikasi dari form login. */
    public function prosesLogin()
    {
        $rules = [
            'identifier' => 'required|min_length[3]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Cek apakah akun sedang dikunci
        if (session()->getTempdata('login_locked')) {
            return redirect()->back()->withInput()
                ->with('error', 'Akun dikunci selama 10 menit akibat terlalu banyak percobaan login.');
        }

        $identifier = $this->request->getPost('identifier');
        $password = $this->request->getPost('password');
        $user = $this->userModel->cariUserAktif($identifier);

        $pesanError = 'Username/email atau password salah. Silakan coba lagi.';

        if (!$user || !password_verify($password, $user['password'])) {
            // Jika user tidak ada, tetap jalankan password_verify untuk timing attack
            if (!$user) password_verify($password, '$2y$12$dummy_hash_untuk_timing');
            
            // Catat kegagalan login
            $attempts = session()->get('login_attempts') ?? 0;
            $attempts++;
            
            if ($attempts >= 5) {
                // Kunci akun selama 10 menit (600 detik)
                session()->setTempdata('login_locked', true, 600); 
                session()->remove('login_attempts');
                $pesanError = 'Akun dikunci selama 10 menit akibat terlalu banyak percobaan login.';
            } else {
                session()->set('login_attempts', $attempts);
            }

            session()->setFlashdata('error', $pesanError);
            return redirect()->to('/login');
        }

        // Reset hitungan setelah login berhasil
        session()->remove('login_attempts');

        // Login berhasil — simpan data ke session
        session()->set([
            'user_id' => $user['id'],
            'username' => $user['username'],
            'nama' => $user['nama_lengkap'],
            'email' => $user['email'],
            'role' => $user['role'],
            'logged_in' => true,
        ]);

        $this->userModel->catatLogin($user['id']);

        // Regenerasi session ID untuk mencegah session fixation attack
        session()->regenerate(true);

        // Redirect berdasarkan role
        $role = session()->get('role');
        if ($role === 'admin') {
            return redirect()->to('/admin'); // beranda admin
        } elseif ($role === 'petugas') {
            return redirect()->to('/petugas'); // beranda petugas
        } else {
            // Redirect ke halaman yang semula ingin diakses, atau beranda umum
            $redirect = session()->getFlashdata('redirect_after_login') ?? '/';
            return redirect()->to($redirect);
        }
    }

    /** Hancurkan session dan redirect ke login. */
    public function logout()
    {
        $nama = session()->get('nama');
        session()->destroy();
        session()->setFlashdata('info', "Sampai jumpa, {$nama}! Anda telah logout.");
        return redirect()->to('/login');
    }

    /** Halaman registrasi akun baru. */
    public function register(): string
    {
        return view('auth/register', ['title' => 'Daftar Akun Baru']);
    }

    /** Proses pendaftaran akun baru. */
    public function prosesRegister()
    {
        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required|min_length[4]|max_length[50]|alpha_numeric|is_unique[users.username]',
                'errors'=> ['is_unique' => 'Username "{value}" sudah digunakan.'],
            ],
            'email' => [
                'label' => 'Email',
                'rules' => 'required|valid_email|max_length[100]|is_unique[users.email]',
                'errors'=> ['is_unique' => 'Email "{value}" sudah terdaftar.'],
            ],
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[8]',
                'errors'=> ['min_length' => 'Password minimal {param} karakter.'],
            ],
            'konfirmasi' => [
                'label' => 'Konfirmasi Password',
                'rules' => 'required|matches[password]',
                'errors'=> ['matches' => 'Konfirmasi password tidak cocok.'],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'anggota',
        ]);

        session()->setFlashdata('sukses', 'Akun berhasil dibuat! Silakan login.');
        return redirect()->to('/login');
    }
}
