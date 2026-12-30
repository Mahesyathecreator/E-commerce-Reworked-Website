<?php
namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\UserModel;
use App\Models\OrderModel; // Asumsi ada model untuk orders

class AdminController extends \CodeIgniter\Controller
{
    protected $productModel;
    protected $categoryModel;
    protected $userModel;
    protected $orderModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        helper(['form', 'url', 'html']);
    
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->userModel     = new UserModel();
        $this->orderModel    = new OrderModel();
    
        // HITUNG SEKALI DI SINI
        $this->total_staff    = $this->userModel->countStaffOnly();
        $this->total_products = $this->productModel->countAll();
        $this->total_orders   = $this->orderModel->countAllResults();
    }

    public function dashboard()
    {
        $user = session()->get();
        if (!$user || !isset($user['logged_in']) || !$user['logged_in'] || $user['role'] !== 'Admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak!');
        }
    
        $orderModel   = new \App\Models\OrderModel();
        $userModel    = new \App\Models\UserModel();
        $productModel = new \App\Models\ProductModel();
    
        $thisMonth = date('Y-m');
        $today     = date('Y-m-d');
    
        // ==================== STATISTIK UTAMA ====================
        $total_revenue_result = $orderModel
            ->where('status', 'paid')
            ->where('DATE_FORMAT(created_at, "%Y-%m")', $thisMonth)
            ->selectSum('total')
            ->first();
        $total_revenue = $total_revenue_result['total'] ?? 0;
    
        $total_orders   = $orderModel->where('status', 'paid')->countAllResults();
        $total_users    = $userModel->where('role', 'customer')->countAllResults();
        $total_products = $productModel->countAllResults();
    
        $processing_count = $orderModel->where('status', 'paid')->where('delivery_status', 'processing')->countAllResults();
        $shipped_count    = $orderModel->where('delivery_status', 'shipped')->countAllResults();
        $delivered_count  = $orderModel->where('delivery_status', 'delivered')->countAllResults();
    
        // ==================== DATA UNTUK MODAL (6 CARD) ====================
        $monthly_orders = $orderModel
            ->select('orders.*, users.nama_lengkap as customer_name')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.status', 'paid')
            ->where('DATE_FORMAT(orders.created_at, "%Y-%m")', $thisMonth)
            ->orderBy('orders.created_at', 'DESC')
            ->findAll(50);
    
        $all_paid_orders = $orderModel
            ->select('orders.*, users.nama_lengkap as customer_name')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.status', 'paid')
            ->orderBy('orders.created_at', 'DESC')
            ->findAll(100);
    
        $active_customers = $userModel
            ->select("users.*, COALESCE(os.total_spent, 0) as total_spent")
            ->join('(SELECT user_id, SUM(total) as total_spent FROM orders WHERE status="paid" GROUP BY user_id) os', 'os.user_id = users.id', 'left')
            ->where('users.role', 'customer')
            ->orderBy('total_spent', 'DESC')
            ->findAll();
    
        $all_products = $productModel->findAll();
    
        $processing_orders = $orderModel
            ->select('orders.*, users.nama_lengkap as customer_name')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.status', 'paid')->where('delivery_status', 'processing')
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
    
        // ==================== DATA YANG HILANG (INI YANG BIKIN CHART & TABEL KOSONG!) ====================
        // 1. Pesanan terbaru (untuk tabel bawah)
        $recent_orders = $orderModel
            ->select('orders.*, users.nama_lengkap as customer_name')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.status', 'paid')
            ->orderBy('orders.created_at', 'DESC')
            ->findAll(10);
    
        // 2. Order pending (menunggu pembayaran)
        $pending_orders = $orderModel
            ->select('orders.*, users.nama_lengkap as customer_name')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.status', 'pending')
            ->orderBy('orders.created_at', 'DESC')
            ->findAll(15);
    
        // 3. Chart Penjualan 30 Hari
        $salesRaw = $orderModel
            ->select("DATE(created_at) as date, COALESCE(SUM(total),0) as total")
            ->where('status', 'paid')
            ->where('created_at >=', date('Y-m-d', strtotime('-30 days')))
            ->groupBy('DATE(created_at)')
            ->findAll();
    
        $sales_labels = [];
        $sales_data   = [];
        for ($i = 30; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $label = date('d M', strtotime("-$i days"));
            $sales_labels[] = $label;
    
            $found = false;
            foreach ($salesRaw as $r) {
                if ($r['date'] == $date) {
                    $sales_data[] = (float)$r['total'];
                    $found = true;
                    break;
                }
            }
            if (!$found) $sales_data[] = 0;
        }
    
        // 4. Chart Status Pesanan
        $pending_count = $orderModel->where('status', 'pending')->countAllResults();
        $order_status_labels = ['Diproses', 'Dikirim', 'Selesai', 'Pending'];
        $order_status_data   = [$processing_count, $shipped_count, $delivered_count, $pending_count];
    
        // ==================== KIRIM SEMUA DATA KE VIEW ====================
        return view('admin/dashboard', [
            'title'               => 'Dashboard Admin',
            'page_title'          => 'Dashboard',
    
            // Statistik card
            'total_revenue'       => $total_revenue,
            'total_orders'      => $this->orderModel->countAllResults(),
            'total_users'         => $total_users,
            'total_products'      => $total_products,
            'processing_count'    => $processing_count,
            'shipped_count'       => $shipped_count,
            'delivered_count'     => $delivered_count,
    
            // Modal data
            'monthly_orders'      => $monthly_orders,
            'all_paid_orders'     => $all_paid_orders,
            'active_customers'    => $active_customers,
            'all_products'        => $all_products,
            'processing_orders'   => $processing_orders,
            'shipped_orders'      => $shipped_orders,
            'delivered_orders'    => $delivered_orders,
    
            // INI YANG SEBELUMNYA HILANG → SEKARANG SUDAH ADA LAGI!
            'recent_orders'       => $recent_orders,
            'pending_orders'      => $pending_orders,
            'sales_labels'        => $sales_labels,
            'sales_data'          => $sales_data,
            'order_status_labels' => $order_status_labels,
            'order_status_data'   => $order_status_data,
    
            // Sidebar + profil
            'user'                => $user,
            'total_staff'         => $userModel->where('role !=', 'customer')->countAllResults(),
        ]);
    }
  public function export_pdf()
    {
        $period = $this->request->getGet('period') ?? 30;
        $days   = (int)$period;

        $orderModel = new OrderModel();

        // Total pendapatan & order
        $total_revenue = $orderModel
            ->where('status', 'paid')
            ->where('created_at >=', date('Y-m-d', strtotime("-$days days")))
            ->selectSum('total')->first()['total'] ?? 0;

        $total_orders = $orderModel
            ->where('status', 'paid')
            ->where('created_at >=', date('Y-m-d', strtotime("-$days days")))
            ->countAllResults();

        // Data chart harian
        $raw = $orderModel->select("DATE(created_at) as date, COALESCE(SUM(total),0) as total")
            ->where('status', 'paid')
            ->where('created_at >=', date('Y-m-d', strtotime("-$days days")))
            ->groupBy('DATE(created_at)')
            ->orderBy('date', 'ASC')
            ->findAll();

        $labels = [];
        $sales  = [];

        // PERBAIKAN UTAMA: Pakai \DateTime dan \DateInterval
        $current = new \DateTime(date('Y-m-d', strtotime("-$days days")));
        $end     = new \DateTime('tomorrow'); // sampai hari ini inclusive

        while ($current < $end) {
            $dateStr = $current->format('Y-m-d');
            $found   = array_filter($raw, fn($r) => $r['date'] == $dateStr);
            $total   = $found ? reset($found)['total'] : 0;

            $labels[] = $current->format('d M');
            $sales[]  = (float)$total;
            $current->add(new \DateInterval('P1D'));
        }

        // Generate chart image
        $chartImage = $this->generateChartImage($labels, $sales);

        // Generate PDF
        $mpdf = new \Mpdf\Mpdf([
            'format' => 'A4',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 20,
            'margin_bottom' => 25,
        ]);

        $html = view('admin/pdf_report', [
            'period'        => $period,
            'total_revenue' => $total_revenue,
            'total_orders'  => $total_orders,
            'chartImage'    => $chartImage,
            'date_range'    => "$days hari terakhir (" . date('d M Y', strtotime("-$days days")) . " - " . date('d M Y') . ")"
        ]);

        $mpdf->WriteHTML($html);
        $mpdf->SetTitle('Laporan Penjualan - ' . date('d-m-Y'));

        return $mpdf->Output('Laporan_Penjualan_' . date('Ymd') . '.pdf', 'D');
    }

    private function generateChartImage($labels, $sales)
    {
        $chartConfig = json_encode([
            'type' => 'line',
            'data' => [
                'labels' => $labels,
                'datasets' => [[
                    'label' => 'Penjualan (Rp)',
                    'data' => $sales,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'tension' => 0.4,
                    'fill' => true,
                    'pointRadius' => 4,
                ]]
            ],
            'options' => [
                'plugins' => ['legend' => ['display' => false]],
                'scales' => ['y' => ['beginAtZero' => true]]
            ]
        ]);

        return "https://quickchart.io/chart?w=820&h=440&c=" . urlencode($chartConfig);
    }
        public function products()
        {
            $user = session()->get();
    
            if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
                session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
                return redirect()->to('/login');
            }
    
            if ($user['role'] !== 'Admin') {
                session()->setFlashdata('error', 'Akses ditolak!');
                return redirect()->to('/login');
            }
    
            $search   = $this->request->getGet('search') ?? '';
            $category = $this->request->getGet('category') ?? 'all';
            $gender   = $this->request->getGet('gender') ?? 'all';
            $page     = max(1, (int)($this->request->getGet('page') ?? 1));
            $perPage  = 10;
            $offset   = ($page - 1) * $perPage;
    
            $products = $this->productModel->getProducts($search, $category, $gender, $perPage, $offset);
            $total    = $this->productModel->getProductsCount($search, $category, $gender);
    
            $pager = \Config\Services::pager();
            $pager->store('default', $page, $perPage, $total);
    
            $data = [
                'title'             => 'Manajemen Produk',
                'page_title'        => 'Manajemen Produk',
                'user'              => $user,
                'products'          => $products,
                'total_products'    => $total,
                'categories'        => $this->categoryModel->getActiveCategories(),
                'pager'             => $pager,
                'current_page'      => $page,
                'per_page'          => $perPage,
                'search'            => $search,
                'selected_category' => $category,
                'selected_gender'   => $gender,
                'total_users'       => $this->userModel->countAllResults(),
                'total_orders'      => $this->orderModel->countAllResults(),
                'total_staff'    => $this->total_staff,
            ];
    
            return view('admin/products', $data);
        }
    
        // ==================================================================
        // 2. TAMBAH PRODUK
        // ==================================================================
        public function addProduct()
        {
            $user = session()->get();
    
            if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
                session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
                return redirect()->to('/login');
            }
    
            if ($user['role'] !== 'Admin') {
                session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
                return redirect()->to('/login');
            }
    
            $data = [
                'title'           => 'Tambah Produk - Zyrx & Jybreal Reworked',
                'page_title'      => 'Tambah Produk',
                'user'            => $user,
                'categories'      => $this->categoryModel->getActiveCategories(),
                'total_products'  => $this->productModel->getProductsCount(),
                'total_users'     => $this->userModel->countAllResults(),
                'total_orders'    => $this->orderModel->countAllResults(),
                'total_staff'    => $this->total_staff,
            ];
    
            return view('admin/add-product', $data);
        }
    
        public function storeProduct()
        {
            $user = session()->get();
    
            if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
                session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
                return redirect()->to('/login');
            }
    
            if ($user['role'] !== 'Admin') {
                session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
                return redirect()->to('/login');
            }
    
            // Validasi + tambah gender
            $rules = $this->productModel->validationRules;
            $rules['gender'] = 'required|in_list[Pria,Wanita,Unisex]';
    
            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
    
            $imageData = $this->request->getPost('image');
            $imageName = 'default.jpg';
        
            if ($imageData && strpos($imageData, 'data:image') === 0) {
                $imageName = $this->saveBase64Image($imageData, 'uploads/products/');
                if (!$imageName) {
                    session()->setFlashdata('error', 'Gagal menyimpan gambar.');
                    return redirect()->back()->withInput();
                }
            }
        
            $data = [
                'name'        => $this->request->getPost('name'),
                'description' => $this->request->getPost('description') ?: null,
                'price'       => (int)$this->request->getPost('price'),
                'stock'       => (int)$this->request->getPost('stock'),
                'size'        => $this->request->getPost('size') ?: null,
                'color'       => $this->request->getPost('color') ?: null,
                'category_id' => $this->request->getPost('category') ?: null,
                'image'       => $imageName,
                'sku'         => $this->request->getPost('sku'),
                'gender'      => trim($this->request->getPost('gender')),
            ];
        
            if (!$this->productModel->insert($data)) {
                @unlink(ROOTPATH . 'public/uploads/products/' . $imageName);
                session()->setFlashdata('error', 'Gagal menyimpan produk.');
                return redirect()->back()->withInput();
            }
        
            session()->setFlashdata('success', 'Produk berhasil ditambahkan!');
            return redirect()->to('/admin/products');
        }
    
        // ==================================================================
        // 3. HELPER: Simpan Base64 Image (SAMA SEPERTI ASLI)
        // ==================================================================
        private function saveBase64Image($base64, $path)
        {
            if (!preg_match('/^data:image\/(\w+);base64,/', $base64, $type)) return false;
            $base64 = substr($base64, strpos($base64, ',') + 1);
            $type = strtolower($type[1]);
            if (!in_array($type, ['jpg', 'jpeg', 'png'])) return false;
        
            $image = base64_decode($base64);
            if ($image === false) return false;
        
            $filename = 'product_' . time() . '_' . uniqid() . '.' . $type;
            $filepath = ROOTPATH . 'public/' . $path . $filename;
        
            if (file_put_contents($filepath, $image)) {
                return $filename;
            }
            return false;
        }
    
        // ==================================================================
        // 4. EDIT PRODUK
        // ==================================================================
        public function editProduct($id)
        {
            $user = session()->get();
        
            if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
                session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
                return redirect()->to('/login');
            }
        
            if ($user['role'] !== 'Admin') {
                session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
                return redirect()->to('/login');
            }
        
            // GUNAKAN find() BIAR PASTI ADA gender
            $product = $this->productModel->find($id);
            if (!$product) {
                session()->setFlashdata('error', 'Produk tidak ditemukan.');
                return redirect()->to('/admin/products');
            }
        
            // PAKSA gender jadi string, jangan null
            $product['gender'] = $product['gender'] ?? 'Pria';
        
            $data = [
                'title'           => 'Edit Produk - Zyrx & Jybreal Reworked',
                'page_title'      => 'Edit Produk',
                'user'            => $user,
                'product'         => $product,
                'categories'      => $this->categoryModel->getActiveCategories(),
                'total_products'  => $this->productModel->getProductsCount(),
                'total_users'     => $this->userModel->countAllResults(),
                'total_orders'    => $this->orderModel->countAllResults(),
                'total_staff'    => $this->total_staff,
            ];
        
            return view('admin/edit-product', $data);
        }
        public function updateProduct($id)
        {
            $user = session()->get();
        
            if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
                session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
                return redirect()->to('/login');
            }
        
            if ($user['role'] !== 'Admin') {
                session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
                return redirect()->to('/login');
            }
        
            $product = $this->productModel->find($id);
            if (!$product) {
                session()->setFlashdata('error', 'Produk tidak ditemukan.');
                return redirect()->to('/admin/products');
            }
        
            // Ambil SKU lama
            $oldSku = $product['sku'];
            $newSku = trim($this->request->getPost('sku'));
        
            // Tentukan rule SKU secara dinamis
            $skuRule = 'required|min_length[3]|max_length[50]';
            if ($newSku !== $oldSku) {
                // Hanya cek unik jika SKU diubah
                $skuRule .= '|is_unique[products.sku]';
            }
        
            $rules = $this->productModel->validationRules;
            unset($rules['image']); // karena image dari cropper base64
        
            $rules['gender'] = 'required|in_list[Pria,Wanita,Unisex]';
            $rules['price']  = 'required|integer|greater_than_equal_to[0]';
            $rules['sku']    = $skuRule; // GUNAKAN RULE DINAMIS
        
            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        
            // Proses gambar (sama seperti sebelumnya)
            $imageData = $this->request->getPost('image');
            $imageName = $product['image'];
        
            if ($imageData && strpos($imageData, 'data:image') === 0) {
                if ($imageName && $imageName !== 'default.jpg' && file_exists(ROOTPATH . 'public/uploads/products/' . $imageName)) {
                    @unlink(ROOTPATH . 'public/uploads/products/' . $imageName);
                }
                $imageName = $this->saveBase64Image($imageData, 'uploads/products/');
                if (!$imageName) {
                    session()->setFlashdata('error', 'Gagal menyimpan gambar.');
                    return redirect()->back()->withInput();
                }
            }
        
            $data = [
                'name'        => $this->request->getPost('name'),
                'description' => $this->request->getPost('description') ?: null,
                'price'       => (int)preg_replace('/[^0-9]/', '', $this->request->getPost('price')),
                'stock'       => (int)$this->request->getPost('stock'),
                'size'        => $this->request->getPost('size') ?: null,
                'color'       => $this->request->getPost('color') ?: null,
                'category_id' => $this->request->getPost('category') ?: $product['category_id'],
                'image'       => $imageName,
                'sku'         => $newSku,
                'gender'      => trim($this->request->getPost('gender')),
            ];
        
            if (!$this->productModel->update($id, $data)) {
                if ($imageName !== $product['image']) {
                    @unlink(ROOTPATH . 'public/uploads/products/' . $imageName);
                }
                session()->setFlashdata('error', 'Gagal update produk.');
                return redirect()->back()->withInput();
            }
        
            session()->setFlashdata('success', 'Produk berhasil diperbarui!');
            return redirect()->to('/admin/products');
        }

    public function addCategory()
    {
        $user = session()->get();

        if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to('/login');
        }

        if ($user['role'] !== 'Admin') {
            session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Kategori - Zyrx & Jybreal Reworked',
            'page_title' => 'Tambah Kategori',
            'user' => $user,
            'categories' => $this->categoryModel->findAll(),
            'total_products' => $this->productModel->getProductsCount(),
            'total_users' => $this->userModel->countAllResults(),
            'total_orders' => $this->orderModel->countAllResults(),
            'total_staff'    => $this->total_staff, // Ganti hardcode 25
        ];

        return view('admin/add_category', $data);
    }

    public function storeCategory()
    {
        $user = session()->get();
    
        if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to('/login');
        }
    
        if ($user['role'] !== 'Admin') {
            session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
            return redirect()->to('/login');
        }
    
        $rules = [
            'name' => 'required|max_length[255]|is_unique[categories.name]',
            'description' => 'permit_empty|max_length[1000]',
        ];
    
        $messages = [
            'name' => [
                'required' => 'Nama kategori harus diisi.',
                'max_length' => 'Nama kategori maksimal 255 karakter.',
                'is_unique' => 'Nama kategori sudah digunakan oleh kategori lain.',
            ],
            'description' => [
                'max_length' => 'Deskripsi maksimal 1000 karakter.',
            ],
        ];
    
        if (!$this->validate($rules, $messages)) {
            $errors = $this->validator->getErrors();
            log_message('error', 'Validation failed for new category: ' . print_r($errors, true));
            return redirect()->back()->withInput()->with('errors', $errors);
        }
    
        $data = [
            'name' => trim($this->request->getPost('name')),
            'description' => $this->request->getPost('description') !== '' ? trim($this->request->getPost('description')) : null,
        ];
    
        try {
            $result = $this->categoryModel->insert($data);
            if ($result !== false) {
                log_message('debug', 'Successfully inserted category with ID: ' . $this->categoryModel->getInsertID());
                session()->setFlashdata('success', 'Kategori berhasil ditambahkan!');
                return redirect()->to('/admin/add-category');
            } else {
                log_message('error', 'Failed to insert category: Database insert returned false');
                session()->setFlashdata('error', 'Teks terlalu pendek. Harap masukkan minimal 3 huruf.');
                return redirect()->back()->withInput();
            }
        } catch (\Exception $e) {
            log_message('error', 'Exception during category insertion: ' . $e->getMessage());
            session()->setFlashdata('error', 'Gagal menambahkan kategori: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function editCategory($id)
    {
        $user = session()->get();

        if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to('/login');
        }

        if ($user['role'] !== 'Admin') {
            session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
            return redirect()->to('/login');
        }

        $category = $this->categoryModel->find($id);
        if (!$category) {
            session()->setFlashdata('error', 'Kategori tidak ditemukan.');
            return redirect()->to('/admin/add-category');
        }

        $data = [
            'title' => 'Edit Kategori - Zyrx & Jybreal Reworked',
            'page_title' => 'Edit Kategori',
            'user' => $user,
            'category' => $category,
            'categories' => $this->categoryModel->findAll(),
            'total_products' => $this->productModel->getProductsCount(),
            'total_users' => $this->userModel->countAllResults(),
            'total_orders' => $this->orderModel->countAllResults(), // Ganti hardcode 25
            'total_staff'    => $this->total_staff,
        ];

        return view('admin/edit_category', $data);
    }

    public function updateCategory($id)
    {
        $user = session()->get();
    
        if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to('/login');
        }
    
        if ($user['role'] !== 'Admin') {
            session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
            return redirect()->to('/login');
        }
    
        $category = $this->categoryModel->find($id);
        if (!$category) {
            session()->setFlashdata('error', 'Kategori tidak ditemukan.');
            return redirect()->to('/admin/add-category');
        }
    
        $rules = [
            'name' => 'required|max_length[255]|is_unique[categories.name,id,' . $id . ']',
            'description' => 'permit_empty|max_length[1000]',
        ];
    
        $messages = [
            'name' => [
                'required' => 'Nama kategori harus diisi.',
                'max_length' => 'Nama kategori maksimal 255 karakter.',
                'is_unique' => 'Nama kategori sudah digunakan oleh kategori lain.',
            ],
            'description' => [
                'max_length' => 'Deskripsi maksimal 1000 karakter.',
            ],
        ];
    
        if (!$this->validate($rules, $messages)) {
            $errors = $this->validator->getErrors();
            log_message('error', 'Validation failed for category ID ' . $id . ': ' . print_r($errors, true));
            return redirect()->back()->withInput()->with('errors', $errors);
        }
    
        $newName = trim($this->request->getPost('name'));
        $newDescription = $this->request->getPost('description') !== '' ? trim($this->request->getPost('description')) : null;
    
        $data = [];
        if ($newName !== $category['name']) {
            $data['name'] = $newName;
        }
        if ($newDescription !== $category['description']) {
            $data['description'] = $newDescription;
        }
    
        try {
            if (empty($data)) {
                log_message('debug', 'No changes detected for category ID ' . $id);
                session()->setFlashdata('success', 'Kategori berhasil diperbarui! Tidak ada perubahan dilakukan.');
                return redirect()->to('/admin/add-category');
            }
    
            $result = $this->categoryModel->update($id, $data);
            if ($result !== false) {
                log_message('debug', 'Successfully updated category ID ' . $id . ' with data: ' . print_r($data, true));
                session()->setFlashdata('success', 'Kategori berhasil diperbarui!');
                return redirect()->to('/admin/add-category');
            } else {
                log_message('error', 'Failed to update category ID ' . $id . ': Database update returned false');
                session()->setFlashdata('error', 'Teks terlalu pendek. Harap masukkan minimal 3 huruf.');
                return redirect()->back()->withInput();
            }
        } catch (\Exception $e) {
            log_message('error', 'Exception during update category ID ' . $id . ': ' . $e->getMessage());
            session()->setFlashdata('error', 'Teks terlalu pendek. Harap masukkan minimal 3 huruf.: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function deleteCategory($id)
    {
        $user = session()->get();

        if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to('/login');
        }

        if ($user['role'] !== 'Admin') {
            session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
            return redirect()->to('/login');
        }

        $category = $this->categoryModel->find($id);
        if (!$category) {
            session()->setFlashdata('error', 'Kategori tidak ditemukan.');
            return redirect()->to('/admin/add-category');
        }

        // Periksa apakah kategori digunakan oleh produk
        $productCount = $this->productModel->where('category_id', $id)->countAllResults();
        if ($productCount > 0) {
            session()->setFlashdata('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh ' . $productCount . ' produk.');
            return redirect()->to('/admin/add-category');
        }

        try {
            if ($this->categoryModel->delete($id)) {
                session()->setFlashdata('success', 'Kategori berhasil dihapus!');
            } else {
                session()->setFlashdata('error', 'Gagal menghapus kategori. Tidak ada perubahan yang dilakukan.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting category ID ' . $id . ': ' . $e->getMessage());
            session()->setFlashdata('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }

        return redirect()->to('/admin/add-category');
    }
    public function users()
    {
        // === CEK LOGIN & ROLE ADMIN ===
        if (!session()->get('logged_in') || session()->get('role') !== 'Admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak! Silakan login sebagai Admin.');
        }
    
        $currentUserId = session()->get('user_id') ?? session()->get('id');
    
        $search = $this->request->getGet('search');
        $role   = $this->request->getGet('role') ?? 'all';
        $status = $this->request->getGet('status') ?? 'all';
    
        // ==================================================================
        // 1. DATA UNTUK TABEL STAFF + PAGINATION (kecuali diri sendiri)
        // ==================================================================
        $staffQuery = $this->userModel
            ->where('role !=', 'customer')
            ->where('id !=', $currentUserId); // biar admin tidak bisa hapus diri sendiri
    
        if ($search) {
            $staffQuery->groupStart()
                ->like('email', $search)
                ->orLike('nama_lengkap', $search)
                ->groupEnd();
        }
        if ($role !== 'all')   $staffQuery->where('role', $role);
        if ($status !== 'all') $staffQuery->where('status', $status);
    
        $users = $staffQuery->paginate(10);
        $pager = $this->userModel->pager;
    
        // ==================================================================
        // 2. STATISTIK 3 CARD DI ATAS
        // ==================================================================
       $staff_active   = $this->userModel->where('role !=', 'Customer')->where('is_active', 1)->countAllResults();
$staff_inactive = $this->userModel->where('role !=', 'Customer')->where('is_active', 0)->countAllResults();
    
        // ==================================================================
        // 3. DATA MODAL STAFF AKTIF
        // ==================================================================
        $staff_active_list = $this->userModel
    ->select('id, email, nama_lengkap, role, phone, image, is_active, created_at')
    ->where('role !=', 'Customer')
    ->where('is_active', 1)
    ->orderBy('nama_lengkap', 'ASC')
    ->findAll();
    
        // ==================================================================
        // 4. DATA MODAL STAFF TIDAK AKTIF (SUDAH AMAN + created_at)
        // ==================================================================
$staff_inactive_list = $this->userModel
    ->select('id, email, nama_lengkap, role, phone, image, is_active, created_at')
    ->where('role !=', 'Customer')
    ->where('is_active', 0)
    ->orderBy('nama_lengkap', 'ASC')
    ->findAll();
    
        // ==================================================================
        // 5. DATA MODAL TOTAL PELANGGAN + TOTAL BELANJA & JUMLAH ORDER
        // ==================================================================
        $customers_admin = $this->userModel
            ->select("
                users.*,
                COALESCE(os.total_spent, 0)  as total_spent,
                COALESCE(os.order_count, 0) as order_count,
                users.created_at
            ")
            ->join('(
                SELECT 
                    user_id,
                    SUM(total) as total_spent,
                    COUNT(*)   as order_count
                FROM orders 
                WHERE status = "paid" 
                GROUP BY user_id
            ) os', 'os.user_id = users.id', 'left')
            ->where('users.role', 'customer')
            ->orderBy('users.created_at', 'DESC')
            ->findAll();
    
        // ==================================================================
        // 6. DATA UNTUK SIDEBAR (biar sama persis kayak dashboard)
        // ==================================================================
        $total_orders   = $this->orderModel->where('status', 'paid')->countAllResults();
        $total_users    = $this->userModel->where('role', 'customer')->countAllResults();
        $total_products = $this->productModel->countAllResults();
        $total_staff    = $this->userModel->where('role !=', 'customer')->countAllResults();
    
        // ==================================================================
        // 7. KIRIM SEMUA DATA KE VIEW
        // ==================================================================
        return view('admin/users', [
            'title'               => 'Manajemen Pengguna',
            'page_title'          => 'Manajemen Pengguna',
    
            // Tabel Staff + Pagination
            'users'               => $users,
            'pager'               => $pager,
            'search'              => $search ?? '',
            'selected_role'       => $role,
            'selected_status'     => $status,
    
            // 3 Card di atas
            'staff_active'        => $staff_active,
            'staff_inactive'      => $staff_inactive,
    
            // Modal Staff Aktif
            'staff_active_list'   => $staff_active_list,
    
            // Modal Staff Tidak Aktif (SUDAH AMAN)
            'staff_inactive_list' => $staff_inactive_list,
    
            // Modal Total Pelanggan + Loyalty
            'customers_admin'     => $customers_admin,
    
            // Sidebar & Profil
             'total_orders'      => $this->orderModel->countAllResults(),
            'total_users'         => $total_users,
            'total_products'      => $total_products,
            'total_staff'         => $total_staff,
            'user'                => session()->get(), // untuk foto & nama di sidebar
        ]);
    }
public function getUsersPaginated($perPage = 10, $search = null, $role = null, $status = null)
{
    $builder = $this->builder()->where('role !=', 'Customer'); // Kunci utama

    if ($search) {
        $builder->groupStart()
               ->like('email', $search, 'both', true)
               ->orLike('nama_lengkap', $search, 'both', true)
               ->groupEnd();
    }

    if ($role && $role !== 'all') {
        $builder->where('role', $role);
    }

    if ($status && $status !== 'all') {
        $builder->where('status', $status);
    }

    return [
        'users' => $this->paginate($perPage, 'default'),
        'pager' => $this->pager,
    ];
}
public function addUser()
{
    $user = session()->get();
    if (!$user || !($user['logged_in'] ?? false) || $user['role'] !== 'Admin') {
        session()->setFlashdata('error', 'Akses ditolak!');
        return redirect()->to('/login');
    }

    $data = [
        'title' => 'Tambah Pengguna',
        'page_title' => 'Tambah Pengguna',
        'user' => $user,
        'total_products' => $this->productModel->getProductsCount(),
        'total_users' => $this->userModel->countAllResults(),
        'total_orders' => $this->orderModel->countAllResults(),
        'total_staff'    => $this->total_staff,
    ];

    return view('admin/add_user', $data);
}
public function storeUser()
{
    $user = session()->get();
    if (!$user || !($user['logged_in'] ?? false) || $user['role'] !== 'Admin') {
        return redirect()->to('/login');
    }

    $validationRules = [
        'email' => 'required|valid_email|is_unique[users.email]',
        'password' => 'required|min_length[6]',
        'role' => 'required|in_list[Owner,Admin,Pegawai,Customer]',
        'nama_lengkap' => 'permit_empty|max_length[255]',
        'address' => 'permit_empty',
        'phone' => 'permit_empty|max_length[20]',
        'status' => 'required|in_list[active,inactive]',
        'image' => 'permit_empty',
    ];

    if (!$this->validate($validationRules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $imageName = null;
    $imageData = $this->request->getPost('image');
    if ($imageData && strpos($imageData, 'data:image') === 0) {
        $imageName = $this->saveBase64Image($imageData, 'uploads/users/');
        if (!$imageName) {
            session()->setFlashdata('error', 'Gagal menyimpan gambar.');
            return redirect()->back()->withInput();
        }
    }

    $data = [
        'email' => $this->request->getPost('email'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'role' => $this->request->getPost('role'),
        'nama_lengkap' => $this->request->getPost('nama_lengkap') ?: null,
        'address' => $this->request->getPost('address') ?: null,
        'phone' => $this->request->getPost('phone') ?: null,
        'status' => $this->request->getPost('status'),
        'image' => $imageName,
    ];

    if ($this->userModel->insert($data)) {
        session()->setFlashdata('success', 'Pengguna berhasil ditambahkan.');
    } else {
        session()->setFlashdata('error', 'Gagal menambahkan pengguna.');
    }
    return redirect()->to('/admin/users');
}


public function editUser($id)
{
    $user = session()->get();
    if (!$user || !($user['logged_in'] ?? false) || $user['role'] !== 'Admin') {
        return redirect()->to('/login');
    }

    $userData = $this->userModel->find($id);
    if (!$userData) {
        session()->setFlashdata('error', 'Pengguna tidak ditemukan.');
        return redirect()->to('/admin/users');
    }

    $data = [
        'title' => 'Edit Pengguna',
        'page_title' => 'Edit Pengguna',
        'user' => $user,
        'user_data' => $userData,
        'total_products' => $this->productModel->getProductsCount(),
        'total_users' => $this->userModel->countAllResults(),
        'total_orders' => $this->orderModel->countAllResults(),
        'total_staff'    => $this->total_staff,
    ];

    return view('admin/edit_user', $data);
}
public function updateUser($id)
{
    $userModel = new \App\Models\UserModel();
    $userData = $userModel->find($id);

    if (!$userData) {
        session()->setFlashdata('error', 'Pengguna tidak ditemukan.');
        return redirect()->to('/admin/users');
    }

    // Inisialisasi Validation
    $validation = \Config\Services::validation();

    $newEmail = $this->request->getPost('email');
    $emailRule = 'required|valid_email';

    // Tambah is_unique hanya jika email berubah
    if ($newEmail !== $userData['email']) {
        $emailRule .= '|is_unique[users.email]';
    }

    // Atur semua rule sekaligus
    $validation->setRules([
        'email'        => $emailRule,
        'password'     => 'permit_empty|min_length[6]',
        'nama_lengkap' => 'permit_empty|max_length[80]',
        'role'         => 'required|in_list[Owner,Admin,Pegawai,Customer]',
        'status'       => 'required|in_list[active,inactive]',
        'phone'        => 'permit_empty|regex_match[/^\d{1,15}$/]',
        'address'      => 'permit_empty|max_length[200]',
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }

    // Lanjutkan update...
    $data = [
        'email'        => $newEmail,
        'nama_lengkap' => $this->request->getPost('nama_lengkap'),
        'role'         => $this->request->getPost('role'),
        'status'       => $this->request->getPost('status'),
        'phone'        => $this->request->getPost('phone'),
        'address'      => $this->request->getPost('address'),
    ];

    $password = $this->request->getPost('password');
    if (!empty($password)) {
        $data['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    // Proses upload gambar (cropper)
    $imageData = $this->request->getPost('image');
    if ($imageData && preg_match('/^data:image\/(\w+);base64,/', $imageData)) {
        $extension = substr($imageData, 11, strpos($imageData, ';') - 11);
        $image = substr($imageData, strpos($imageData, ',') + 1);
        $image = base64_decode($image);

        if ($image !== false) {
            $filename = 'user_' . $id . '_' . time() . '.' . $extension;
            $path = FCPATH . 'uploads/users/' . $filename;

            // Hapus gambar lama
            if (!empty($userData['image']) && file_exists(FCPATH . 'uploads/users/' . $userData['image'])) {
                @unlink(FCPATH . 'uploads/users/' . $userData['image']);
            }

            file_put_contents($path, $image);
            $data['image'] = $filename;
        }
    }

    $userModel->update($id, $data);

    session()->setFlashdata('success', 'Pengguna berhasil diperbarui.');
    return redirect()->to('/admin/users');
}

public function deleteUser($id)
{
    $user = $this->userModel->find($id);
    if ($user && !empty($user['image']) && file_exists(FCPATH . $user['image'])) {
        @unlink(FCPATH . $user['image']);
    }

    if ($this->userModel->delete($id)) {
        session()->setFlashdata('success', 'Pengguna berhasil dihapus.');
    } else {
        session()->setFlashdata('error', 'Gagal menghapus pengguna.');
    }
    return redirect()->to('/admin/users');
}


public function profile()
{
    $user = session()->get();
    $userId = $user['user_id'] ?? null;

    if (!$userId || !($user['logged_in'] ?? false)) {
        session()->setFlashdata('error', 'Sesi tidak valid. Silakan login ulang.');
        return redirect()->to('/login');
    }

    // Hanya Admin yang boleh akses halaman ini (bisa diubah kalau mau semua role)
    if ($user['role'] !== 'Admin') {
        session()->setFlashdata('error', 'Akses ditolak!');
        return redirect()->to('/login');
    }

    $userData = $this->userModel->find($userId);

    $data = [
        'title'         => 'Profil Saya - Zyrx & Jybreal Reworked',
        'page_title'    => 'Profil Saya',
        'user'          => $user,
        'user_data'     => $userData,
        'total_products'=> $this->productModel->getProductsCount(),
        'total_users'   => $this->userModel->countAllResults(),
        'total_orders'  => $this->orderModel->countAllResults(),
        'total_staff'    => $this->total_staff,
    ];

    return view('admin/profile', $data);
}

public function updateProfile()
{
    $user   = session()->get();
    $userId = $user['user_id'] ?? null;

    if (!$userId || !($user['logged_in'] ?? false) || $user['role'] !== 'Admin') {
        return redirect()->to('/login');
    }

    $userData = $this->userModel->find($userId);
    if (!$userData) {
        session()->setFlashdata('error', 'Data pengguna tidak ditemukan.');
        return redirect()->to('/admin/profile');
    }

    // VALIDASI
    $newEmail = $this->request->getPost('email');
    $emailRule = 'required|valid_email';
    if ($newEmail !== $userData['email']) {
        $emailRule .= '|is_unique[users.email]';
    }

    $rules = [
        'email'        => $emailRule,
        'password'     => 'permit_empty|min_length[6]',
        'nama_lengkap' => 'permit_empty|max_length[255]',
        'phone'        => 'permit_empty|regex_match[/^\d{0,15}$/]',
        'address'      => 'permit_empty|max_length[500]',
        'image'        => 'permit_empty',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $data = [
        'email'        => $newEmail,
        'nama_lengkap' => $this->request->getPost('nama_lengkap') ?: null,
        'phone'        => $this->request->getPost('phone') ?: null,
        'address'      => $this->request->getPost('address') ?: null,
    ];

    $password = $this->request->getPost('password');
    if (!empty($password)) {
        $data['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    // PROSES GAMBAR (base64 dari cropper)
    $imageBase64 = $this->request->getPost('image');
    if ($imageBase64 && strpos($imageBase64, 'data:image') === 0) {
        // Hapus gambar lama
        if (!empty($userData['image']) && file_exists(FCPATH . 'uploads/users/' . $userData['image'])) {
            @unlink(FCPATH . 'uploads/users/' . $userData['image']);
        }

        $filename = $this->saveBase64Image($imageBase64, 'uploads/users/');
        if ($filename) {
            $data['image'] = $filename;
        } else {
            session()->setFlashdata('error', 'Gagal menyimpan gambar profil.');
            return redirect()->back()->withInput();
        }
    }

    // UPDATE DB
    $this->userModel->update($userId, $data);

    // Update session
    $fresh = $this->userModel->find($userId);
    session()->set([
        'user_id'      => $fresh['id'],
        'email'        => $fresh['email'],
        'nama_lengkap' => $fresh['nama_lengkap'] ?? 'User',
        'image'        => $fresh['image'] ?? null,
        'role'         => $fresh['role'],
        'logged_in'    => true,
    ]);

    session()->setFlashdata('success', 'Profil berhasil diperbarui.');
    return redirect()->to('/admin/profile');
}
public function transactions()
{
    if (!session()->get('logged_in') || session()->get('role') !== 'Admin') {
        return redirect()->to('/login')->with('error', 'Akses ditolak! Silakan login sebagai Admin.');
    }

    $orderModel = new \App\Models\OrderModel();

    // === 1. HITUNG 3 STATUS PENGIRIMAN (hanya yang sudah dibayar) ===
    $processing_count = $orderModel
        ->where('status', 'paid')
        ->where('delivery_status', 'processing')
        ->countAllResults();

    $shipped_count = $orderModel
        ->where('delivery_status', 'shipped')
        ->countAllResults();

    $delivered_count = $orderModel
        ->where('delivery_status', 'delivered')
        ->countAllResults();

    // === 2. AMBIL DATA UNTUK MODAL (masing-masing status) ===
    $processing_orders = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id', 'left')
        ->where('orders.status', 'paid')
        ->where('orders.delivery_status', 'processing')
        ->orderBy('orders.created_at', 'ASC')
        ->findAll();

    $shipped_orders = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id', 'left')
        ->where('orders.delivery_status', 'shipped')
        ->orderBy('orders.created_at', 'DESC')
        ->findAll();

    $delivered_orders = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id', 'left')
        ->where('orders.delivery_status', 'delivered')
        ->orderBy('orders.delivered_at', 'DESC')
        ->findAll(50); // 50 terakhir selesai

    // === 3. SEMUA ORDER UNTUK TABEL UTAMA ===
    $all_orders = $orderModel
        ->select('orders.*, users.nama_lengkap as customer_name')
        ->join('users', 'users.id = orders.user_id', 'left')
        ->orderBy('orders.created_at', 'DESC')
        ->findAll();

    // === 4. DATA UNTUK SIDEBAR & FOTO PROFIL (sama seperti dashboard) ===
    $total_orders   = $orderModel->where('status', 'paid')->countAllResults();
    $total_users    = $this->userModel->where('role', 'customer')->countAllResults();
    $total_products = $this->productModel->countAllResults();
    $total_staff    = $this->userModel->where('role !=', 'customer')->countAllResults();

    // === KIRIM KE VIEW ===
    $data = [
        'title'           => 'Manajemen Transaksi',
        'page_title'      => 'Transaksi',

        // 3 Card & Modal
        'processing_count' => $processing_count,
        'shipped_count'    => $shipped_count,
        'delivered_count'  => $delivered_count,

        'processing_orders' => $processing_orders,
        'shipped_orders'    => $shipped_orders,
        'delivered_orders'  => $delivered_orders,

        // Tabel Utama
        'orders'          => $all_orders,

        // Sidebar & Profil
        'total_orders'    => $total_orders,
        'total_users'     => $total_users,
        'total_products'  => $total_products,
        'total_staff'     => $total_staff,
        'user'            => session()->get(), // foto profil & nama
    ];

    return view('admin/transactions', $data);
}
    public function stock()
    {
        $user = session()->get();

        if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to('/login');
        }

        if ($user['role'] !== 'Admin') {
            session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Manajemen Stok - Zyrx & Jybreal Reworked',
            'page_title' => 'Stok',
            'user' => $user,
            'total_products' => $this->productModel->getProductsCount(),
            'total_users' => $this->userModel->countAllResults(),
            'total_orders' => $this->orderModel->countAllResults(), // Ganti hardcode 25
        ];

        return view('admin/stock', $data);
    }

    public function analytics()
    {
        $user = session()->get();

        if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to('/login');
        }

        if ($user['role'] !== 'Admin') {
            session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Analitik - Zyrx & Jybreal Reworked',
            'page_title' => 'Analitik',
            'user' => $user,
            'total_products' => $this->productModel->getProductsCount(),
            'total_users' => $this->userModel->countAllResults(),
            'total_orders' => $this->orderModel->countAllResults(), 
            'total_staff'    => $this->total_staff,// Ganti hardcode 25
        ];

        return view('admin/analytics', $data);
    }

    public function security()
    {
        $user = session()->get();

        if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to('/login');
        }

        if ($user['role'] !== 'Admin') {
            session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Keamanan - Zyrx & Jybreal Reworked',
            'page_title' => 'Keamanan',
            'user' => $user,
            'total_products' => $this->productModel->getProductsCount(),
            'total_users' => $this->userModel->countAllResults(),
            'total_orders' => $this->orderModel->countAllResults(), // Ganti hardcode 25
            'total_staff'    => $this->total_staff,
        ];

        return view('admin/security', $data);
    }

    public function settings()
    {
        $user = session()->get();

        if (!$user || !isset($user['logged_in']) || !$user['logged_in']) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to('/login');
        }

        if ($user['role'] !== 'Admin') {
            session()->setFlashdata('error', 'Akses ditolak! Hanya Admin yang diizinkan.');
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Pengaturan - Zyrx & Jybreal Reworked',
            'page_title' => 'Pengaturan',
            'user' => $user,
            'total_products' => $this->productModel->getProductsCount(),
            'total_users' => $this->userModel->countAllResults(),
            'total_orders' => $this->orderModel->countAllResults(), // Ganti hardcode 25
        ];

        return view('admin/settings', $data);
    }
    public function transactionDetail($order_id)
{
    $orderModel = new \App\Models\OrderModel();
    $userModel = new \App\Models\UserModel();
    $addressModel = new \App\Models\CustomerAddressModel();

    $order = $orderModel->where('order_id', $order_id)->first();
    if (!$order) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    $user = $userModel->find($order['user_id']);
    $address = $addressModel->where('user_id', $order['user_id'])->where('is_primary', 1)->first();

    $data = [
        'order' => $order,
        'user' => $user,
        'address' => $address,
        'items' => json_decode($order['items'], true)
        
    ];

    return view('admin/transaction_detail', $data);
}
public function deleteProduct($id)
    {
        $user = session()->get();

        // Cek login & role
        if (!$user || !isset($user['logged_in']) || !$user['logged_in'] || $user['role'] !== 'Admin') {
            session()->setFlashdata('error', 'Akses ditolak! Hanya Admin.');
            return redirect()->to('/login');
        }

        $product = $this->productModel->find($id);

        if (!$product) {
            session()->setFlashdata('error', 'Produk tidak ditemukan.');
            return redirect()->to('/admin/products');
        }

        // Hapus gambar fisik (kecuali default.jpg)
        if (!empty($product['image']) && $product['image'] !== 'default.jpg') {
            $imagePath = FCPATH . 'uploads/products/' . $product['image'];
            if (file_exists($imagePath)) {
                @unlink($imagePath);
            }
        }

        // Hapus dari database
        if ($this->productModel->delete($id)) {
            session()->setFlashdata('success', 'Produk berhasil dihapus!');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus produk.');
        }

        return redirect()->to('/admin/products');
    }
}