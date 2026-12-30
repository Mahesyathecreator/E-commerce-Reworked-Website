<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PegawaiFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek apakah user sudah login DAN role-nya benar-benar 'Pegawai'
        if (
            !session()->has('user_id') || 
            session()->get('logged_in') !== true || 
            session()->get('role') !== 'Pegawai'
        ) {
            // Simpan URL yang ingin diakses (biar setelah login bisa balik lagi)
            session()->set('redirect_url', current_url());

            session()->setFlashdata('error', 'Akses ditolak. Anda harus login sebagai Pegawai.');

            return redirect()->to('/login'); // atau '/auth/login' sesuai route kamu
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu apa-apa di sini
    }
}