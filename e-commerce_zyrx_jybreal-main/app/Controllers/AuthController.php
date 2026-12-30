<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;

class AuthController extends Controller
{
    protected $userModel;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->userModel = new UserModel();
    }

    public function login()
    {
        log_message('debug', 'Login page accessed, logged_in: ' . (session()->get('logged_in') ? 'true' : 'false'));
        return view('login');
    }

    public function attemptLogin()
    {
        $email = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');

        if (empty($email) || empty($password)) {
            session()->setFlashdata('error', 'Email dan password harus diisi!');
            return redirect()->to('/login')->withInput();
        }

        try {
            $user = $this->userModel->where('email', $email)->first();

            if (!$user) {
                session()->setFlashdata('error', 'Email tidak ditemukan!');
                return redirect()->to('/login')->withInput();
            }

          // CEK is_active (yang dipakai Owner untuk toggle)
            if (empty($user['is_active']) || $user['is_active'] != 1) {
                session()->setFlashdata('error', 'Akun Anda telah dinonaktifkan oleh Owner.');
                return redirect()->to('/login')->withInput();
            }

            if (!password_verify($password, $user['password'])) {
                session()->setFlashdata('error', 'Password salah!');
                return redirect()->to('/login')->withInput();
            }

            session()->set([
                'user_id' => (int)$user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
                'nama_lengkap' => $user['nama_lengkap'] ?? 'User',
                'image' => $user['image'] ?? null,
                'logged_in' => true,
                'login_time' => time()
            ]);

            session()->setFlashdata('success', 'Selamat datang, ' . $user['nama_lengkap'] . '!');

            $redirectUrl = $this->getRedirectUrlByRole($user['role']);
            return redirect()->to($redirectUrl);

        } catch (\Exception $e) {
            log_message('error', 'Login error: ' . $e->getMessage());
            session()->setFlashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->to('/login')->withInput();
        }
    }

    protected function getRedirectUrlByRole($role)
    {
        switch ($role) {
            case 'Admin':
                return '/admin/dashboard';
            case 'Owner':
                return '/owner/dashboard';
            case 'Pegawai':
                return '/pegawai/dashboard';
            case 'Customer':
                return '/customer/dashboard';
            default:
                return '/dashboard';
        }
    }

    public function logout()
    {
        session()->destroy();
        setcookie('ci_session', '', time() - 3600, '/');
        session()->setFlashdata('success', 'Anda berhasil logout!');
        return redirect()->to('/login');
    }
  public function register()
{
    return view('register');
}

public function store()
{
    $rules = [
        'email'     => 'required|valid_email|max_length[255]|is_unique[users.email]',
        'password'     => 'required|min_length[6]',
        'confirm_password' => 'required|matches[password]',
        'nama_lengkap' => 'required|min_length[3]|max_length[100]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('validation', $this->validator);
    }

    $data = [
        'email'     => $this->request->getPost('email'),
        'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'nama_lengkap' => $this->request->getPost('nama_lengkap'),
        'role'         => 'Customer',                    // Default
        'status'       => 'active',                      // Default
        'image'        => null,                          // Kosong
        'address'      => null,
        'phone'        => null,
    ];

    if ($this->userModel->insert($data)) {
        session()->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
        return redirect()->to('/login');
    } else {
        session()->setFlashdata('error', 'Gagal menyimpan data. Coba lagi.');
        return redirect()->back()->withInput();
    }
}
}