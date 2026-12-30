<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\OrderModel;           // TAMBAHKAN INI
use App\Models\CustomerAddressModel;
class PegawaiController extends Controller
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // app/Controllers/PegawaiController.php

// app/Controllers/PegawaiController.php → method dashboard()
public function dashboard()
{
    $orderModel = new \App\Models\OrderModel();
    $userModel  = new \App\Models\UserModel();

    $today = date('Y-m-d');

    // 1. Statistik utama
    $processing_count = $orderModel->where('status', 'paid')->where('delivery_status', 'processing')->countAllResults();
    $shipped_count    = $orderModel->where('delivery_status', 'shipped')->countAllResults();
    $delivered_count  = $orderModel->where('delivery_status', 'delivered')->countAllResults();

    $today_sales_result = $orderModel
        ->where('status', 'paid')
        ->where('DATE(created_at)', $today)
        ->selectSum('total')
        ->first();
    $today_sales = $today_sales_result['total'] ?? 0;

    // 2. DATA UNTUK MODAL (INI YANG SEBELUMNYA KURANG!)
    $processing_orders = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id', 'left')
        ->where('orders.status', 'paid')
        ->where('delivery_status', 'processing')
        ->orderBy('orders.created_at', 'ASC')
        ->findAll();

    $shipped_orders = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id', 'left')
        ->where('delivery_status', 'shipped')
        ->orderBy('updated_at', 'DESC')
        ->findAll();

    $delivered_orders = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id', 'left')
        ->where('delivery_status', 'delivered')
        ->orderBy('delivered_at', 'DESC')
        ->findAll(30);

    $pending_orders = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id', 'left')
        ->where('orders.status', 'pending')
        ->orderBy('orders.created_at', 'DESC')
        ->findAll(20);

    // 3. Data lama tetap ada
    $need_process_orders = $processing_orders; // sama saja
    $recent_orders       = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id', 'left')
        ->where('orders.status', 'paid')
        ->orderBy('orders.created_at', 'DESC')
        ->findAll(10);

    return view('pegawai/dashboard', [
        // Statistik
        'processing_count' => $processing_count,
        'shipped_count'    => $shipped_count,
        'delivered_count'  => $delivered_count,
        'today_sales'      => $today_sales,

        // Untuk tabel utama
        'need_process_orders' => $need_process_orders,
        'need_process_now'    => $processing_count,
        'recent_orders'       => $recent_orders,
        'pending_orders'      => $pending_orders,
        'pending_count'       => count($pending_orders),

        // <<< DATA MODAL BARU (INI YANG PENTING!) >>>
        'modal_processing' => $processing_orders,
        'modal_shipped'    => $shipped_orders,
        'modal_delivered'  => $delivered_orders,
        'modal_pending'    => $pending_orders,
    ]);
}
// app/Controllers/PegawaiController.php

public function transactions()
{
    $orderModel = new \App\Models\OrderModel();

    // Semua order lunas (seperti sebelumnya)
    $orders = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name, users.phone')
        ->join('users', 'users.id = orders.user_id')
        ->where('orders.status', 'paid')
        ->orderBy('orders.created_at', 'DESC')
        ->findAll();

    // === DATA UNTUK 3 CARD + MODAL ===
    $processing = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id')
        ->where('orders.status', 'paid')
        ->where('delivery_status', 'processing')
        ->orderBy('created_at', 'ASC')
        ->findAll();

    $shipped = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id')
        ->where('delivery_status', 'shipped')
        ->orderBy('updated_at', 'DESC')
        ->findAll();

    $delivered = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id')
        ->where('delivery_status', 'delivered')
        ->orderBy('delivered_at', 'DESC')
        ->findAll(50);

    return view('pegawai/transactions/index', [
        'orders'        => $orders,

        // Data untuk 3 card
        'count_processing' => count($processing),
        'count_shipped'    => count($shipped),
        'count_delivered'  => count($delivered),

        // Data untuk modal
        'modal_processing' => $processing,
        'modal_shipped'    => $shipped,
        'modal_delivered'  => $delivered,
    ]);
}
public function transactionDetail($order_id)
{
    $orderModel = new OrderModel();
    $order = $orderModel->where('order_id', $order_id)->first();

    if (!$order) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan');
    }

    $order['items'] = json_decode($order['items'], true) ?? [];

    $userModel = new UserModel();
    $customer = $userModel->find($order['user_id']);

    // === AMBIL ALAMAT PENGIRIMAN (TANPA ERROR KALAU KOLOM TIDAK ADA) ===
    $addrModel = new \App\Models\CustomerAddressModel();
    $shippingAddress = $order['shipping_address'] ?? null;

    if (!$shippingAddress || trim($shippingAddress) === '') {
        $primary = $addrModel
            ->where('user_id', $order['user_id'])
            ->where('is_primary', 1)
            ->first();

        if ($primary) {
            // PAKAI ?? '' BIAR TIDAK ERROR KALAU KOLOM TIDAK ADA
            $shippingAddress = [
                'recipient_name' => $primary['recipient_name'] ?? $primary['nama_penerima'] ?? $customer['nama_lengkap'] ?? 'Customer',
                'phone'          => $primary['phone'] ?? $primary['no_hp'] ?? $customer['phone'] ?? '-',
                'address'        => $primary['address'] ?? $primary['alamat'] ?? $primary['full_address'] ?? $primary['street'] ?? '',
                'district'       => $primary['district'] ?? $primary['kecamatan'] ?? '',
                'city'           => $primary['city'] ?? $primary['kota'] ?? $primary['kabupaten'] ?? '',
                'province'       => $primary['province'] ?? $primary['provinsi'] ?? '',
                'postal_code'    => $primary['postal_code'] ?? $primary['kode_pos'] ?? '',
            ];
        } else {
            $shippingAddress = null;
        }
    } else {
        $decoded = json_decode($shippingAddress, true);
        $shippingAddress = is_array($decoded) ? $decoded : ['address' => $shippingAddress];
    }

    return view('pegawai/transactions/detail', [
        'page_title' => 'Detail Pesanan #' . $order['order_id'],
        'order'      => $order,
        'customer'   => $customer,
        'address'    => $shippingAddress
    ]);
}
public function updateDeliveryStatus($order_id)
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
    }

    $newStatus = $this->request->getPost('status');

    if (!in_array($newStatus, ['processing', 'shipped', 'delivered'])) {
        return $this->response->setJSON(['success' => false, 'message' => 'Status tidak valid']);
    }

    $orderModel = new \App\Models\OrderModel();

    // CARI ORDER DENGAN 2 CARA — PASTI KETEMU!
    $order = $orderModel->where('order_id', $order_id)->first();
    if (!$order) {
        $order = $orderModel->find($order_id); // kalau pakai ID numeric
    }

    if (!$order) {
        return $this->response->setJSON(['success' => false, 'message' => 'Order tidak ditemukan!']);
    }

    // PAKSA UPDATE DENGAN save() — INI YANG PALING PASTI JALAN!
    $order['delivery_status'] = $newStatus;
    if ($newStatus === 'delivered') {
        $order['delivered_at'] = date('Y-m-d H:i:s');
    } else {
        $order['delivered_at'] = null;
    }

    // PAKAI save() BUKAN update() → TIDAK ADA ERROR "no data to update"
    if ($orderModel->save($order)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Status berhasil diubah ke ' . ucwords($newStatus) . '!'
        ]);
    } else {
        return $this->response->setJSON(['success' => false, 'message' => 'Gagal simpan ke database']);
    }
}

public function profile()
{
    if (!session()->get('logged_in') || session()->get('role') !== 'pegawai') {
        return redirect()->to('auth/login');
    }

    $userModel = new \App\Models\UserModel();
    $user = $userModel->find(session()->get('user_id'));

    return view('pegawai/profile', [
        'page_title' => 'Profil Saya',
        'user' => $user
    ]);
}
}