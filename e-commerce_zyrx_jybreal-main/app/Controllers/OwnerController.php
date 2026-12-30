<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class OwnerController extends \CodeIgniter\Controller
{
    protected $orderModel;
    protected $productModel;
    protected $userModel;

    public function __construct()
    {
        $this->orderModel   = new OrderModel();
        $this->productModel = new ProductModel();
        $this->userModel    = new UserModel();
    }

    public function dashboard()
    {
        $orderModel   = new OrderModel();
        $productModel = new ProductModel();
        $userModel    = new UserModel();

        $today     = date('Y-m-d');
        $thisMonth = date('Y-m');

        // OMZET HARI INI
        $omzet_hari_ini_result = $orderModel
            ->where('status', 'paid')
            ->where('DATE(created_at)', $today)
            ->selectSum('total')
            ->first();
        $omzet_hari_ini = $omzet_hari_ini_result['total'] ?? 0;

        // OMZET BULAN INI
        $omzet_bulan_ini_result = $orderModel
            ->where('status', 'paid')
            ->where('MONTH(created_at)', date('m'))
            ->where('YEAR(created_at)', date('Y'))
            ->selectSum('total')
            ->first();
        $omzet_bulan_ini = $omzet_bulan_ini_result['total'] ?? 0;

        // TOTAL TRANSAKSI
        $total_transaksi = $orderModel->where('status', 'paid')->countAllResults();

        // PELANGGAN BARU BULAN INI
        $pelanggan_baru = $userModel
            ->where('role', 'Customer')
            ->where('MONTH(created_at)', date('m'))
            ->where('YEAR(created_at)', date('Y'))
            ->countAllResults();

        // TOTAL PENGGUNA & PRODUK
        $total_pengguna = $userModel->where('role', 'Customer')->countAllResults();
        $total_produk   = $productModel->countAllResults();

        // TRANSAKSI TERBARU
        $recent_transactions = $orderModel
            ->select('orders.*, users.nama_lengkap as customer_name')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.status', 'paid')
            ->orderBy('orders.created_at', 'DESC')
            ->findAll(10);

        // GRAFIK 30 HARI
        $chart_labels = [];
        $chart_data   = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $daily = $orderModel
                ->where('status', 'paid')
                ->where('DATE(created_at)', $date)
                ->selectSum('total')
                ->first();

            $chart_labels[] = date('d M', strtotime($date));
            $chart_data[]   = (int)($daily['total'] ?? 0);
        }

        // STATUS PESANAN
        $status_pesanan = [
            'pending'    => $orderModel->where('status', 'pending')->countAllResults(),
            'processing' => $orderModel->where('delivery_status', 'processing')->where('status', 'paid')->countAllResults(),
            'shipped'    => $orderModel->where('delivery_status', 'shipped')->countAllResults(),
            'delivered'  => $orderModel->where('delivery_status', 'delivered')->countAllResults(),
        ];

        return view('owner/dashboard', [
            'page_title'          => 'Dashboard Owner',
            'omzet_hari_ini'      => $omzet_hari_ini,
            'omzet_bulan_ini'     => $omzet_bulan_ini,
            'total_transaksi'     => $total_transaksi,
            'pelanggan_baru'      => $pelanggan_baru,
            'total_pengguna'      => $total_pengguna,
            'total_produk'        => $total_produk,
            'recent_transactions' => $recent_transactions,
            'chart_labels'        => $chart_labels,
            'chart_data'          => $chart_data,
            'status_pending'      => $status_pesanan['pending'],
            'status_processing'   => $status_pesanan['processing'],
            'status_shipped'      => $status_pesanan['shipped'],
            'status_delivered'    => $status_pesanan['delivered'],
        ]);
    }

public function sales()
{
    // PAKAI INSTANCE BARU — sama seperti di dashboard (ini kunci biar omzet tidak 0 lagi)
    $orderModel   = new \App\Models\OrderModel();
    $productModel = new \App\Models\ProductModel();
    $userModel    = new \App\Models\UserModel();

    $today = date('Y-m-d');

    // ======== OMZET HARI INI & BULAN INI (sama persis seperti dashboard) ========
    $omzet_hari_ini = $orderModel
        ->where('status', 'paid')
        ->where('DATE(created_at)', $today)
        ->selectSum('total')
        ->first()['total'] ?? 0;

    $omzet_bulan_ini = $orderModel
        ->where('status', 'paid')
        ->where('MONTH(created_at)', date('m'))
        ->where('YEAR(created_at)', date('Y'))
        ->selectSum('total')
        ->first()['total'] ?? 0;

    // ======== TOTAL TRANSAKSI & PELANGGAN ========
    $total_transaksi = $orderModel->where('status', 'paid')->countAllResults();
    $total_pengguna  = $userModel->where('role', 'Customer')->countAllResults();
    $total_produk    = $productModel->countAllResults();

    // ======== STATUS PESANAN ========
    $status_processing = $orderModel
        ->where('delivery_status', 'processing')
        ->where('status', 'paid')
        ->countAllResults();

    $status_shipped = $orderModel
        ->where('delivery_status', 'shipped')
        ->countAllResults();

    // ======== TRANSAKSI TERBARU (untuk tabel) ========
    $recent_transactions = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id', 'left')
        ->where('orders.status', 'paid')
        ->orderBy('orders.created_at', 'DESC')
        ->findAll(10);

    // ======== GRAFIK 30 HARI (sama persis) ========
    $chart_labels = [];
    $chart_data   = [];
    for ($i = 29; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $daily = $orderModel
            ->where('status', 'paid')
            ->where('DATE(created_at)', $date)
            ->selectSum('total')
            ->first();

        $chart_labels[] = date('d M', strtotime($date));
        $chart_data[]   = (int)($daily['total'] ?? 0);
    }

    // ======== STOK KRITIS (≤ 10) ========
    $low_stock = $productModel
        ->where('stock <=', 10)
        ->findAll();

    return view('owner/sales', [
        'page_title'          => 'Penjualan & Laporan',
        'omzet_hari_ini'      => $omzet_hari_ini,
        'omzet_bulan_ini'     => $omzet_bulan_ini,
        'total_transaksi'     => $total_transaksi,
        'total_pengguna'      => $total_pengguna,
        'total_produk'        => $total_produk,
        'status_processing'   => $status_processing,
        'status_shipped'      => $status_shipped,
        'recent_transactions' => $recent_transactions,
        'chart_labels'        => $chart_labels,
        'chart_data'          => $chart_data,
        'low_stock'           => $low_stock,
    ]);
}
    public function transactions()
    {
        $orderModel = new OrderModel();
        $transactions = $orderModel
            ->select('orders.*, users.nama_lengkap as customer_name')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->orderBy('orders.created_at', 'DESC')
            ->findAll();

        return view('owner/transactions', [
            'page_title'   => 'Semua Transaksi',
            'transactions' => $transactions
        ]);
    }

    public function products()
    {
        $products = $this->productModel
            ->select('products.*, (products.price * products.stock) as total_value')
            ->findAll();

        return view('owner/products', [
            'page_title' => 'Daftar Produk',
            'products'   => $products
        ]);
    }
public function exportSalesExcel()
    {
        $period = $this->request->getGet('period') ?? 30;
        $orderModel = new OrderModel();

        $startDate = date('Y-m-d', strtotime("-$period days"));

        $sales = $orderModel
            ->select('DATE(created_at) as tanggal, SUM(total) as total_harian, COUNT(*) as jumlah_order')
            ->where('status', 'paid')
            ->where('created_at >=', $startDate)
            ->groupBy('DATE(created_at)')
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        $filename = "Laporan_Penjualan_" . date('d-m-Y') . ".csv";
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($output, ['Tanggal', 'Jumlah Order', 'Total Penjualan (Rp)']);

        $grandTotal = 0;
        foreach ($sales as $row) {
            $grandTotal += $row['total_harian'];
            fputcsv($output, [
                date('d M Y', strtotime($row['tanggal'])),
                $row['jumlah_order'],
                number_format($row['total_harian'], 0, ',', '.')
            ]);
        }
        fputcsv($output, ['TOTAL', '', number_format($grandTotal, 0, ',', '.')]);

        fclose($output);
        exit;
    }
        public function exportSalesPdf()
    {
        $period = $this->request->getGet('period') ?? 30;
        $orderModel = new OrderModel();

        $startDate = date('Y-m-d', strtotime("-$period days"));

        $sales = $orderModel
            ->select('DATE(created_at) as tanggal, SUM(total) as total_harian, COUNT(*) as jumlah_order')
            ->where('status', 'paid')
            ->where('created_at >=', $startDate)
            ->groupBy('DATE(created_at)')
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        $grandTotal = array_sum(array_column($sales, 'total_harian'));

        $html = view('owner/report_pdf', [
            'sales'      => $sales,
            'period'     => $period,
            'grandTotal' => $grandTotal,
            'storeName'  => 'REXBRILL',
            'generated'  => date('d F Y H:i')
        ]);

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("Laporan_Penjualan_" . date('d-m-Y') . ".pdf", ['Attachment' => true]);
        exit;
    }
    public function customers()
    {
        $customers = $this->userModel->where('role', 'Customer')->findAll();

        foreach ($customers as &$c) {
            $stats = $this->orderModel
                ->select('COUNT(*) as order_count, COALESCE(SUM(total), 0) as total_spent')
                ->where('user_id', $c['id'])
                ->where('status', 'paid')
                ->first();

            $c['order_count'] = $stats['order_count'] ?? 0;
            $c['total_spent'] = $stats['total_spent'] ?? 0;
        }

        $active = count(array_filter($customers, fn($c) => $c['order_count'] > 0));
        $new_this_month = count(array_filter($customers, fn($c) => date('Y-m', strtotime($c['created_at'])) === date('Y-m')));
        $vip = count(array_filter($customers, fn($c) => $c['total_spent'] >= 10000000));

        return view('owner/customers', [
            'page_title'        => 'Daftar Pelanggan',
            'customers'         => $customers,
            'active_customers'  => $active,
            'new_this_month'    => $new_this_month,
            'vip_count'         => $vip
        ]);
    }

    public function staff()
    {
        $staff = $this->userModel
            ->whereIn('role', ['Admin', 'Pegawai'])
            ->findAll();

        return view('owner/staff', [
            'page_title' => 'Kelola Staff (Admin & Pegawai)',
            'staff'      => $staff
        ]);
    }

    public function settings()
    {
        $default = [
            'store_name'      => 'REXBRILL',
            'tagline'         => 'Your Style, Your Choice',
            'whatsapp'        => '',
            'email'           => '',
            'address'         => '',
            'logo'            => '',
            'banner'          => '',
            'banks'           => [],
            'min_order'       => 0,
            'shipping_cost'   => 0,
            'maintenance_mode'=> 0
        ];

        return view('owner/settings', [
            'page_title' => 'Pengaturan Toko',
            'settings'   => $default
        ]);
    }
    public function transactionDetail($order_id)
{
    $orderModel = new OrderModel();
    $order = $orderModel->where('order_id', $order_id)->first();

    if (!$order) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan');
    }

    // Decode items
    $order['items'] = json_decode($order['items'], true) ?? [];

    // Ambil data customer
    $userModel = new UserModel();
    $customer = $userModel->find($order['user_id']);

    // Ambil alamat pengiriman (primary)
    $addrModel = new \App\Models\CustomerAddressModel();
    $address = $addrModel
        ->where('user_id', $order['user_id'])
        ->where('is_primary', 1)
        ->first();

    return view('owner/transactions/detail', [
        'page_title' => 'Detail Transaksi #' . $order['order_id'],
        'order'      => $order,
        'customer'   => $customer,
        'address'    => $address
    ]);
}
public function toggleStaffStatus($id)
{
    $staff = $this->userModel->find($id);
    
    if (!$staff || !in_array($staff['role'], ['Admin', 'Pegawai'])) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }
    
    if ($staff['id'] == session()->get('user_id')) {
        return redirect()->back()->with('error', 'Tidak bisa nonaktifkan diri sendiri!');
    }

    $newStatus = ($staff['is_active'] ?? 1) ? 0 : 1;

    $this->userModel->update($id, ['is_active' => $newStatus]);

    return redirect()->to('owner/staff')->with('success', 'Status staff berhasil diubah!');
}

public function deleteStaff($id)
{
    $staff = $this->userModel->find($id);
    if (!$staff || !in_array($staff['role'], ['Admin', 'Pegawai'])) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }
    if ($staff['id'] == session()->get('user_id')) {
        return redirect()->back()->with('error', 'Tidak bisa menghapus diri sendiri!');
    }
    $this->userModel->delete($id);
    return redirect()->to('owner/staff')->with('success', 'Staff berhasil dihapus!');
}

public function editStaff($id) 
{
    $staff = $this->userModel->find($id);
    if (!$staff || !in_array($staff['role'], ['Admin', 'Pegawai'])) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    if ($this->request->getMethod() === 'post') {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'email'        => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role'         => 'required|in_list[Admin,Pegawai]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'role'         => $this->request->getPost('role'),
        ];
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);
        return redirect()->to('owner/staff')->with('success', 'Staff berhasil diperbarui!');
    }

    return view('owner/staff/edit', [
        'page_title' => 'Edit Staff',
        'staff'      => $staff
    ]);
}
public function addStaff()
{
    if ($this->request->getMethod() === 'post') {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'email'        => 'required|valid_email|is_unique[users.email]',
            'password'     => 'required|min_length[6]',
            'role'         => 'required|in_list[Admin,Pegawai]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => $this->request->getPost('role'),
            'is_active'    => 1
        ];

        // GUNAKAN save() BUKAN insert() → INI YANG BIKIN ADMIN BISA, OWNER TIDAK!
        if ($this->userModel->save($data)) {
            return redirect()->to('owner/staff')->with('success', 'Staff baru berhasil ditambahkan!');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan staff. Coba lagi.');
        }
    }

    return view('owner/staff/add', ['page_title' => 'Tambah Staff Baru']);
}
}