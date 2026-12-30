<?php

namespace App\Controllers;
use Midtrans\Snap;
use Midtrans\Config;
use App\Models\ProductModel; // Import model jika butuh
use App\Models\CategoryModel;
use App\Models\WishlistModel; // Asumsi Anda buat model baru untuk wishlist (tabel wishlist: id, user_id, product_id)
use CodeIgniter\API\ResponseTrait;

use Exception;
class CustomerController extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $orderModel;
    // protected $wishlistModel;   ← HAPUS BARIS INI

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->orderModel = new \App\Models\OrderModel();
    }
   public function dashboard()
{
    $wishlistModel = new \App\Models\WishlistModel();
    $data['wishlist_count'] = $wishlistModel->where('user_id', session()->get('user_id'))->countAllResults();

    $data['products'] = $this->productModel->findAll(4);
    $data['cart_count'] = count(session()->get('cart') ?? []);
    return view('customer/dashboard', $data);
}

  public function product($id)
{
    $product = $this->productModel->find($id);
    if (!$product) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan');
    }

    $userId = session()->get('user_id');
    $inWishlist = false;
    if ($userId) {
        $wishlistModel = new \App\Models\WishlistModel();
        $inWishlist = (bool)$wishlistModel
            ->where(['user_id' => $userId, 'product_id' => $id])
            ->first();
    }

    return view('customer/ProductDetail', [
        'product' => $product,
        'inWishlist' => $inWishlist,   // ← TAMBAHKAN INI!
        'cart_count' => count(session()->get('cart') ?? [])
    ]);
}
    // Tambahkan di dalam class CustomerController
    public function products()
{
    $model = $this->productModel;

    // Ambil filter dari URL
    $category = $this->request->getGet('category');
    $gender   = $this->request->getGet('gender');
    $filter   = $this->request->getGet('filter');

    if ($category && $category !== 'all') {
        $model->where('category_id', $category);
    }
    if ($gender && $gender !== 'all') {
        $model->where('gender', strtoupper($gender));
    }

    if ($filter === 'new') {
        $model->orderBy('created_at', 'DESC');
    }

    $categoryModel = new \App\Models\CategoryModel(); // ← TAMBAH INI
    $data = [
        'products' => $model->paginate(12),
        'pager'    => $model->pager,
        'categories' => $categoryModel->findAll(), // ← INI YANG HILANG!
        'title'    => 'Semua Produk',
        'cart_count' => count(session()->get('cart') ?? [])
    ];

    return view('customer/products', $data);
}
public function search()
{
    $request = service('request');
    $query   = $request->getGet('q');
    $query   = trim($query);

    if (empty($query)) {
        return redirect()->to('customer/dashboard')->with('error', 'Masukkan kata kunci pencarian');
    }

    // === CARI PRODUK ===
    $model = $this->productModel->like('name', $query, 'both');

    // Filter tambahan (sama seperti kategori)
    $sizes   = $request->getGet('size') ? (array)$request->getGet('size') : [];
    $colors  = $request->getGet('color') ? (array)$request->getGet('color') : [];
    $price_ranges = $request->getGet('price_range') ? (array)$request->getGet('price_range') : [];
    $sort    = $request->getGet('sort') ?? '';

    // Unique size & color dari hasil pencarian
    $allFound = $model->findAll();
    $unique_sizes = array_values(array_unique(array_filter(array_column($allFound, 'size'))));
    $unique_colors = array_values(array_unique(array_filter(array_column($allFound, 'color'))));
    sort($unique_sizes);
    sort($unique_colors);

    // Validasi input
    $sizes = array_intersect($sizes, $unique_sizes);
    $colors = array_intersect($colors, $unique_colors);

    // Price range dinamis dari hasil pencarian
    $priceResult = $this->productModel->selectMin('price')->selectMax('price')->like('name', $query, 'both')->first();
    $min = $priceResult['price'] ?? 0;
    $max = $this->productModel->selectMax('price')->like('name', $query, 'both')->first()['price'] ?? 1000000;
    $step = $max > $min ? ($max - $min) / 4 : 0;

    $price_options = [];
    if ($max > $min) {
        $price_options = [
            ['value' => "0-" . (int)($min + $step), 'label' => 'Rp0 - Rp' . number_format($min + $step)],
            ['value' => (int)($min + $step + 1) . '-' . (int)($min + 2*$step), 'label' => 'Rp' . number_format($min + $step + 1) . ' - Rp' . number_format($min + 2*$step)],
            ['value' => (int)($min + 2*$step + 1) . '-' . (int)($min + 3*$step), 'label' => 'Rp' . number_format($min + 2*$step + 1) . ' - Rp' . number_format($min + 3*$step)],
            ['value' => (int)($min + 3*$step + 1) . '-' . (int)$max, 'label' => 'Rp' . number_format($min + 3*$step + 1) . ' - Rp' . number_format($max)],
        ];
    } else {
        $price_options = [['value' => '0-1000000', 'label' => 'Rp0 - Rp1.000.000']];
    }

    $valid_price = array_column($price_options, 'value');
    $price_ranges = array_intersect($price_ranges, $valid_price);

    // Apply filter kembali ke model utama
    $model = $this->productModel->like('name', $query, 'both');

    if ($sizes) $model->whereIn('size', $sizes);
    if ($colors) $model->whereIn('color', $colors);
    if ($price_ranges) {
        $model->groupStart();
        foreach ($price_ranges as $r) {
            [$minR, $maxR] = explode('-', $r);
            $model->orGroupStart()->where('price >=', (int)$minR)->where('price <=', (int)$maxR)->groupEnd();
        }
        $model->groupEnd();
    }

    $model = match ($sort) {
        'price_asc'  => $model->orderBy('price', 'ASC'),
        'price_desc' => $model->orderBy('price', 'DESC'),
        'new'        => $model->orderBy('created_at', 'DESC'),
        default      => $model->orderBy('name', 'ASC'),
    };

    $data = [
        'products'              => $model->paginate(12, 'search'),
        'pager'                 => $model->pager,
        'total_products'        => $model->countAllResults(),
        'query'                 => $query,
        'unique_sizes'          => $unique_sizes,
        'unique_colors'         => $unique_colors,
        'price_options'         => $price_options,
        'selected_sizes'        => $sizes,
        'selected_colors'       => $colors,
        'selected_price_ranges'      => $price_ranges,
        'sort'                  => $sort,
        'cart_count'            => count(session()->get('cart') ?? []),
    ];

    // Jika tidak ada hasil
    if (empty($data['products']) && empty($data['total_products'])) {
        $data['no_results'] = true;
    }

    return view('customer/search_results', $data);
}

public function newArrivals()
    {
        $request = service('request');
        $selected_categories = $request->getGet('category') ? (array)$request->getGet('category') : [];
        $sizes = $request->getGet('size') ? (array)$request->getGet('size') : [];
        $colors = $request->getGet('color') ? (array)$request->getGet('color') : [];
        $price_ranges_selected = $request->getGet('price_range') ? (array)$request->getGet('price_range') : [];
        $sort = $request->getGet('sort') ?? 'new';
    
        // === 1. AMBIL SEMUA KATEGORI ===
        $categories = $this->categoryModel->findAll();
    
        // Validasi category ID
        $valid_category_ids = array_column($categories, 'id');
        $selected_categories = array_intersect($selected_categories, $valid_category_ids);
    
        // === 2. AMBIL SEMUA PRODUK ===
        $allProducts = $this->productModel->findAll();
    
        // === 3. EKSTRAK UNIQUE SIZE & COLOR ===
        $unique_colors = []; $unique_sizes = [];
        foreach ($allProducts as $p) {
            if (!empty($p['color']) && !in_array($p['color'], $unique_colors)) $unique_colors[] = $p['color'];
            if (!empty($p['size']) && !in_array($p['size'], $unique_sizes)) $unique_sizes[] = $p['size'];
        }
        sort($unique_colors); sort($unique_sizes);
    
        // Validasi size & color
        $sizes = array_intersect($sizes, $unique_sizes);
        $colors = array_intersect($colors, $unique_colors);
    
        // === 4. PRICE RANGES ===
        $priceData = $this->productModel->selectMin('price', 'min_price')->selectMax('price', 'max_price')->first();
        $min = $priceData['min_price'] ?? 0;
        $max = $priceData['max_price'] ?? 1000000;
        $step = $max > $min ? ($max - $min) / 4 : 0;
    
        $price_options = $max > $min ? [
            ['value' => "0-" . (int)($min + $step), 'label' => 'Rp0 - Rp' . number_format($min + $step)],
            ['value' => (int)($min + $step + 1) . '-' . (int)($min + 2*$step), 'label' => 'Rp' . number_format($min + $step + 1) . ' - Rp' . number_format($min + 2*$step)],
            ['value' => (int)($min + 2*$step + 1) . '-' . (int)($min + 3*$step), 'label' => 'Rp' . number_format($min + 2*$step + 1) . ' - Rp' . number_format($min + 3*$step)],
            ['value' => (int)($min + 3*$step + 1) . '-' . (int)$max, 'label' => 'Rp' . number_format($min + 3*$step + 1) . ' - Rp' . number_format($max)],
        ] : [['value' => '0-1000000', 'label' => 'Rp0 - Rp1.000.000']];
    
        $valid_price_ranges = array_column($price_options, 'value');
        $price_ranges_selected = array_intersect($price_ranges_selected, $valid_price_ranges);
    
        // === 5. BUILD QUERY ===
        $model = $this->productModel;
    
        // Filter kategori
        if ($selected_categories) {
            $model->whereIn('category_id', $selected_categories);
        }
    
        if ($sizes) $model->whereIn('size', $sizes);
        if ($colors) $model->whereIn('color', $colors);
    
        if ($price_ranges_selected) {
            $conditions = [];
            foreach ($price_ranges_selected as $range) {
                [$minR, $maxR] = explode('-', $range);
                $conditions[] = "(price >= " . (int)$minR . " AND price <= " . (int)$maxR . ")";
            }
            $model->where('(' . implode(' OR ', $conditions) . ')', null, false);
        }
    
        $model = match ($sort) {
            'price_asc' => $model->orderBy('price', 'ASC'),
            'price_desc' => $model->orderBy('price', 'DESC'),
            'new' => $model->orderBy('created_at', 'DESC'),
            default => $model->orderBy('created_at', 'DESC'),
        };
    
        // === 6. PAGINATION ===
        $data['products'] = $model->paginate(12, 'new_arrivals');
        $data['pager'] = $model->pager;
        $data['total_products'] = (clone $model)->countAllResults();
    
        // === 7. PASS DATA ===
        $data += [
            'categories' => $categories,
            'selected_categories' => $selected_categories,
            'unique_sizes' => $unique_sizes,
            'unique_colors' => $unique_colors,
            'price_options' => $price_options,
            'selected_sizes' => $sizes,
            'selected_colors' => $colors,
            'selected_price_ranges' => $price_ranges_selected,
            'sort' => $sort,
        ];
    
        return view('customer/new_arrivals/index', $data);
    }

public function ajaxSearch()
{
    $q = $this->request->getGet('q');
    if (strlen($q) < 2) {
        return $this->response->setJSON(['products' => []]);
    }

    $products = $this->productModel
        ->like('name', $q, 'both')
        ->limit(6)
        ->findAll();

    $result = array_map(function($p) {
        return [
            'name'  => $p['name'],
            'price' => $p['price'],
            'image' => $p['image'] ?? 'default.jpg',
            'url'   => base_url('customer/product/' . $p['id'])
        ];
    }, $products);

    return $this->response->setJSON(['products' => $result]);
}
    

    //fungsi hoodie pria
    public function hoodie()
    {
        // === 1. Ambil Kategori Hoodie (untuk pria) ===
        $hoodieCategory = $this->categoryModel->where('name', 'Hoodie')->first();
        if (!$hoodieCategory) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori Hoodie tidak ditemukan');
        }
        $hoodie_id = $hoodieCategory['id'];
    
        // === 2. Ambil Parameter GET ===
        $request = service('request');
        $sizes = $request->getGet('size') ? (array)$request->getGet('size') : [];
        $colors = $request->getGet('color') ? (array)$request->getGet('color') : [];
        $price_ranges_selected = $request->getGet('price_range') ? (array)$request->getGet('price_range') : [];
        $sort = $request->getGet('sort') ?? '';
    
        // === 3. AMBIL SEMUA PRODUK DI KATEGORI HOODIE ===
        $allProducts = $this->productModel
            ->where('category_id', $hoodie_id)
            ->findAll(); // Ambil semua (bisa ratusan, tapi OK untuk filter kecil)
    
        // === 4. FILTER HANYA gender = 'Dewasa' (di PHP, bukan DB) ===
        $priaProducts = array_filter($allProducts, function($product) {
            return $product['gender'] === 'Pria';
        });
    
        // === 5. EKSTRAK unique_colors & unique_sizes DARI PRODUK PRIA SAJA ===
        $unique_colors = [];
        $unique_sizes = [];
    
        foreach ($priaProducts as $p) {
            if (!empty($p['color']) && !in_array($p['color'], $unique_colors)) {
                $unique_colors[] = $p['color'];
            }
            if (!empty($p['size']) && !in_array($p['size'], $unique_sizes)) {
                $unique_sizes[] = $p['size'];
            }
        }
    
        sort($unique_colors);
        sort($unique_sizes);
    
        // === 6. Validasi input GET agar tidak bisa inject ===
        $sizes = array_intersect($sizes, $unique_sizes);
        $colors = array_intersect($colors, $unique_colors);
    
        // === 7. PRICE RANGES: Tetap dari DB (tapi filter gender di query) ===
        $priceData = $this->getPriceRanges($hoodie_id, 'Pria');
        $min = $priceData['all'][0] ?? 0;
        $max = $priceData['all'][1] ?? 1000000;
        $step = $max > $min ? ($max - $min) / 4 : 0;
    
        $price_options = $max > $min ? [
            ['value' => "0-" . (int)($min + $step), 'label' => 'Rp0 - Rp' . number_format($min + $step)],
            ['value' => (int)($min + $step + 1) . '-' . (int)($min + 2*$step), 'label' => 'Rp' . number_format($min + $step + 1) . ' - Rp' . number_format($min + 2*$step)],
            ['value' => (int)($min + 2*$step + 1) . '-' . (int)($min + 3*$step), 'label' => 'Rp' . number_format($min + 2*$step + 1) . ' - Rp' . number_format($min + 3*$step)],
            ['value' => (int)($min + 3*$step + 1) . '-' . (int)$max, 'label' => 'Rp' . number_format($min + 3*$step + 1) . ' - Rp' . number_format($max)],
        ] : [['value' => '0-1000000', 'label' => 'Rp0 - Rp1.000.000']];
    
        $valid_price_ranges = array_column($price_options, 'value');
        $price_ranges_selected = array_intersect($price_ranges_selected, $valid_price_ranges);
    
        // === 8. BANGUN MODEL UNTUK PAGINATION (tetap pakai DB filter) ===
        $model = $this->productModel
            ->where('category_id', $hoodie_id)
            ->where('gender', 'Pria'); // PASTIKAN HANYA DEWASA
    
        if ($sizes) {
            $model = $model->whereIn('size', $sizes);
        }
        if ($colors) {
            $model = $model->whereIn('color', $colors);
        }
    
        if ($price_ranges_selected) {
            $conditions = [];
            foreach ($price_ranges_selected as $range) {
                [$minR, $maxR] = explode('-', $range);
                $conditions[] = "(price >= " . (int)$minR . " AND price <= " . (int)$maxR . ")";
            }
            $model = $model->where('(' . implode(' OR ', $conditions) . ')', null, false);
        }
    
        $model = match ($sort) {
            'price_asc' => $model->orderBy('price', 'ASC'),
            'price_desc' => $model->orderBy('price', 'DESC'),
            'new' => $model->orderBy('created_at', 'DESC'),
            default => $model->orderBy('id', 'DESC')
        };
    
        // === 9. PAGINATION & TOTAL ===
        $data['products'] = $model->paginate(12, 'hoodie');
        $data['pager'] = $model->pager;
        $countModel = clone $model;
        $data['total_products'] = $countModel->countAllResults();
    
        // === 10. PASS KE VIEW ===
        $data += [
            'unique_sizes' => $unique_sizes,
            'unique_colors' => $unique_colors,
            'price_options' => $price_options,
            'selected_sizes' => $sizes,
            'selected_colors' => $colors,
            'selected_price_ranges' => $price_ranges_selected,
            'sort' => $sort,
        ];
        $data['cart_count'] = count(session()->get('cart') ?? []); // Tambahkan ini
    
        // === DEBUG (opsional) ===
        if (ENVIRONMENT === 'development') {
            log_message('debug', 'Unique colors pria (PHP filter): ' . json_encode($unique_colors));
            log_message('debug', 'Jumlah produk pria: ' . count($priaProducts));
        }
    
        return view('customer/Pria/Hoodie/index', $data);
    }
    private function getPriceRanges($categoryId, $gender)
    {
        $result = $this->productModel
            ->selectMin('price', 'min_price')
            ->selectMax('price', 'max_price')
            ->where('category_id', $categoryId)
            ->where('gender', $gender)  // JANGAN LUPA!
            ->first();
    
        return [
            'all' => [$result['min_price'] ?? 0, $result['max_price'] ?? 1000000]
        ];
    }
    public function tshirt()
    {
        // === 1. Ambil Kategori T-shirt (untuk pria) ===
        $tshirtCategory = $this->categoryModel->where('name', 'T-shirt')->first();
        if (!$tshirtCategory) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori T-shirt tidak ditemukan');
        }
        $tshirt_id = $tshirtCategory['id'];
    
        // === 2. Ambil Parameter GET ===
        $request = service('request');
        $sizes = $request->getGet('size') ? (array)$request->getGet('size') : [];
        $colors = $request->getGet('color') ? (array)$request->getGet('color') : [];
        $price_ranges_selected = $request->getGet('price_range') ? (array)$request->getGet('price_range') : [];
        $sort = $request->getGet('sort') ?? '';
    
        // === 3. AMBIL SEMUA PRODUK DI KATEGORI T-SHIRT ===
        $allProducts = $this->productModel
            ->where('category_id', $tshirt_id)
            ->findAll();
    
        // === 4. FILTER HANYA gender = 'Dewasa' (di PHP) ===
        $priaProducts = array_filter($allProducts, fn($p) => $p['gender'] === 'Pria');
    
        // === 5. EKSTRAK unique_colors & unique_sizes DARI PRODUK PRIA SAJA ===
        $unique_colors = [];
        $unique_sizes = [];
    
        foreach ($priaProducts as $p) {
            if (!empty($p['color']) && !in_array($p['color'], $unique_colors)) {
                $unique_colors[] = $p['color'];
            }
            if (!empty($p['size']) && !in_array($p['size'], $unique_sizes)) {
                $unique_sizes[] = $p['size'];
            }
        }
    
        sort($unique_colors);
        sort($unique_sizes);
    
        // === 6. Validasi input GET ===
        $sizes = array_intersect($sizes, $unique_sizes);
        $colors = array_intersect($colors, $unique_colors);
    
        // === 7. PRICE RANGES (dari DB, filter gender) ===
        $priceData = $this->getPriceRanges($tshirt_id, 'Pria');
        $min = $priceData['all'][0] ?? 0;
        $max = $priceData['all'][1] ?? 1000000;
        $step = $max > $min ? ($max - $min) / 4 : 0;
    
        $price_options = $max > $min ? [
            ['value' => "0-" . (int)($min + $step), 'label' => 'Rp0 - Rp' . number_format($min + $step)],
            ['value' => (int)($min + $step + 1) . '-' . (int)($min + 2*$step), 'label' => 'Rp' . number_format($min + $step + 1) . ' - Rp' . number_format($min + 2*$step)],
            ['value' => (int)($min + 2*$step + 1) . '-' . (int)($min + 3*$step), 'label' => 'Rp' . number_format($min + 2*$step + 1) . ' - Rp' . number_format($min + 3*$step)],
            ['value' => (int)($min + 3*$step + 1) . '-' . (int)$max, 'label' => 'Rp' . number_format($min + 3*$step + 1) . ' - Rp' . number_format($max)],
        ] : [['value' => '0-1000000', 'label' => 'Rp0 - Rp1.000.000']];
    
        $valid_price_ranges = array_column($price_options, 'value');
        $price_ranges_selected = array_intersect($price_ranges_selected, $valid_price_ranges);
    
        // === 8. BANGUN MODEL UNTUK PAGINATION (DB filter) ===
        $model = $this->productModel
            ->where('category_id', $tshirt_id)
            ->where('gender', 'Pria');
    
        if ($sizes) $model = $model->whereIn('size', $sizes);
        if ($colors) $model = $model->whereIn('color', $colors);
    
        if ($price_ranges_selected) {
            $conditions = [];
            foreach ($price_ranges_selected as $range) {
                [$minR, $maxR] = explode('-', $range);
                $conditions[] = "(price >= " . (int)$minR . " AND price <= " . (int)$maxR . ")";
            }
            $model = $model->where('(' . implode(' OR ', $conditions) . ')', null, false);
        }
    
        $model = match ($sort) {
            'price_asc' => $model->orderBy('price', 'ASC'),
            'price_desc' => $model->orderBy('price', 'DESC'),
            'new' => $model->orderBy('created_at', 'DESC'),
            default => $model->orderBy('id', 'DESC')
        };
    
        // === 9. PAGINATION & TOTAL ===
        $data['products'] = $model->paginate(12, 'tshirt');
        $data['pager'] = $model->pager;
        $data['total_products'] = (clone $model)->countAllResults();
    
        // === 10. PASS KE VIEW ===
        $data += [
            'unique_sizes' => $unique_sizes,
            'unique_colors' => $unique_colors,
            'price_options' => $price_options,
            'selected_sizes' => $sizes,
            'selected_colors' => $colors,
            'selected_price_ranges' => $price_ranges_selected,
            'sort' => $sort,
        ];
        $data['cart_count'] = count(session()->get('cart') ?? []); // Tambahkan ini
    
        if (ENVIRONMENT === 'development') {
            log_message('debug', 'T-shirt Pria - Unique colors: ' . json_encode($unique_colors));
        }
    
        return view('customer/Pria/Tshirt/index', $data);
    }

    public function celana()
    {
        // === 1. Ambil Kategori Celana (untuk pria) ===
        $celanaCategory = $this->categoryModel->where('name', 'Celana')->first();
        if (!$celanaCategory) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori Celana tidak ditemukan');
        }
        $celana_id = $celanaCategory['id'];
    
        // === 2. Ambil Parameter GET ===
        $request = service('request');
        $sizes = $request->getGet('size') ? (array)$request->getGet('size') : [];
        $colors = $request->getGet('color') ? (array)$request->getGet('color') : [];
        $price_ranges_selected = $request->getGet('price_range') ? (array)$request->getGet('price_range') : [];
        $sort = $request->getGet('sort') ?? '';
    
        // === 3. AMBIL SEMUA PRODUK DI KATEGORI CELANA ===
        $allProducts = $this->productModel
            ->where('category_id', $celana_id)
            ->findAll();
    
        // === 4. FILTER HANYA gender = 'Dewasa' (di PHP) ===
        $priaProducts = array_filter($allProducts, fn($p) => $p['gender'] === 'Pria');
    
        // === 5. EKSTRAK unique_colors & unique_sizes DARI PRODUK PRIA SAJA ===
        $unique_colors = [];
        $unique_sizes = [];
    
        foreach ($priaProducts as $p) {
            if (!empty($p['color']) && !in_array($p['color'], $unique_colors)) {
                $unique_colors[] = $p['color'];
            }
            if (!empty($p['size']) && !in_array($p['size'], $unique_sizes)) {
                $unique_sizes[] = $p['size'];
            }
        }
    
        sort($unique_colors);
        sort($unique_sizes);
    
        // === 6. Validasi input GET ===
        $sizes = array_intersect($sizes, $unique_sizes);
        $colors = array_intersect($colors, $unique_colors);
    
        // === 7. PRICE RANGES ===
        $priceData = $this->getPriceRanges($celana_id, 'Pria');
        $min = $priceData['all'][0] ?? 0;
        $max = $priceData['all'][1] ?? 1000000;
        $step = $max > $min ? ($max - $min) / 4 : 0;
    
        $price_options = $max > $min ? [
            ['value' => "0-" . (int)($min + $step), 'label' => 'Rp0 - Rp' . number_format($min + $step)],
            ['value' => (int)($min + $step + 1) . '-' . (int)($min + 2*$step), 'label' => 'Rp' . number_format($min + $step + 1) . ' - Rp' . number_format($min + 2*$step)],
            ['value' => (int)($min + 2*$step + 1) . '-' . (int)($min + 3*$step), 'label' => 'Rp' . number_format($min + 2*$step + 1) . ' - Rp' . number_format($min + 3*$step)],
            ['value' => (int)($min + 3*$step + 1) . '-' . (int)$max, 'label' => 'Rp' . number_format($min + 3*$step + 1) . ' - Rp' . number_format($max)],
        ] : [['value' => '0-1000000', 'label' => 'Rp0 - Rp1.000.000']];
    
        $valid_price_ranges = array_column($price_options, 'value');
        $price_ranges_selected = array_intersect($price_ranges_selected, $valid_price_ranges);
    
        // === 8. BANGUN MODEL UNTUK PAGINATION ===
        $model = $this->productModel
            ->where('category_id', $celana_id)
            ->where('gender', 'Pria');
    
        if ($sizes) $model = $model->whereIn('size', $sizes);
        if ($colors) $model = $model->whereIn('color', $colors);
    
        if ($price_ranges_selected) {
            $conditions = [];
            foreach ($price_ranges_selected as $range) {
                [$minR, $maxR] = explode('-', $range);
                $conditions[] = "(price >= " . (int)$minR . " AND price <= " . (int)$maxR . ")";
            }
            $model = $model->where('(' . implode(' OR ', $conditions) . ')', null, false);
        }
    
        $model = match ($sort) {
            'price_asc' => $model->orderBy('price', 'ASC'),
            'price_desc' => $model->orderBy('price', 'DESC'),
            'new' => $model->orderBy('created_at', 'DESC'),
            default => $model->orderBy('id', 'DESC')
        };
    
        // === 9. PAGINATION & TOTAL ===
        $data['products'] = $model->paginate(12, 'celana');
        $data['pager'] = $model->pager;
        $data['total_products'] = (clone $model)->countAllResults();
    
        // === 10. PASS KE VIEW ===
        $data += [
            'unique_sizes' => $unique_sizes,
            'unique_colors' => $unique_colors,
            'price_options' => $price_options,
            'selected_sizes' => $sizes,
            'selected_colors' => $colors,
            'selected_price_ranges' => $price_ranges_selected,
            'sort' => $sort,
        ];
        $data['cart_count'] = count(session()->get('cart') ?? []); // Tambahkan ini
    
        if (ENVIRONMENT === 'development') {
            log_message('debug', 'Celana Pria - Unique colors: ' . json_encode($unique_colors));
        }
    
        return view('customer/Pria/Celana/index', $data);
    }

  
    public function wanitaHoodie()
    {
        // Ambil ID kategori Hoodie Wanita
        $hoodieCategory = $this->categoryModel->where('name', 'Hoodie Wanita')->first();
        if (!$hoodieCategory) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori Hoodie Wanita tidak ditemukan');
        }
        $hoodieId = $hoodieCategory['id'];

        // Ambil parameter GET untuk filter
        $request = service('request');
        $sizes = $request->getGet('size') ? (array) $request->getGet('size') : [];
        $colors = $request->getGet('color') ? (array) $request->getGet('color') : [];
        $price_ranges_selected = $request->getGet('price_range') ? (array) $request->getGet('price_range') : [];
        $sort = $request->getGet('sort') ?? '';

        // Base builder: HANYA produk dengan category_id Hoodie Wanita dan gender Wanita
        $builder = $this->productModel->builder()->where('category_id', $hoodieId)->where('gender', 'Wanita');

        // Hitung ukuran unik dari semua produk di kategori Hoodie Wanita untuk gender Wanita
        $distinctSizeBuilder = clone $builder;
        $raw_sizes = $distinctSizeBuilder->distinct()->select('size')->where('size IS NOT NULL')->get()->getResultArray();
        $sizes_array = array_column($raw_sizes, 'size');
        $data['unique_sizes'] = array_values(array_unique(array_filter($sizes_array)));
        sort($data['unique_sizes']);

        // Hitung warna unik dari semua produk di kategori Hoodie Wanita untuk gender Wanita
        $distinctColorBuilder = clone $builder;
        $raw_colors = $distinctColorBuilder->distinct()->select('color')->where('color IS NOT NULL')->get()->getResultArray();
        $colors_array = array_column($raw_colors, 'color');
        $data['unique_colors'] = array_values(array_unique(array_filter($colors_array)));
        sort($data['unique_colors']);

        // Opsi harga dinamis dari semua produk di kategori Hoodie Wanita untuk gender Wanita
        $priceData = $this->getPriceRanges($hoodieId, 'Wanita');
        $min = $priceData['all'][0] ?? 0;
        $max = $priceData['all'][1] ?? 1000000;
        $step = ($max - $min) / 4;
        $data['price_options'] = [];
        if ($max > $min) {
            $data['price_options'] = [
                ['value' => '0-' . (int)($min + $step), 'label' => 'Rp0 - Rp' . number_format($min + $step)],
                ['value' => (int)($min + $step + 1) . '-' . (int)($min + 2*$step), 'label' => 'Rp' . number_format($min + $step + 1) . ' - Rp' . number_format($min + 2*$step)],
                ['value' => (int)($min + 2*$step + 1) . '-' . (int)($min + 3*$step), 'label' => 'Rp' . number_format($min + 2*$step + 1) . ' - Rp' . number_format($min + 3*$step)],
                ['value' => (int)($min + 3*$step + 1) . '-' . (int)$max, 'label' => 'Rp' . number_format($min + 3*$step + 1) . ' - Rp' . number_format($max)],
            ];
        } else {
            $data['price_options'] = [['value' => '0-1000000', 'label' => 'Rp0 - Rp1.000.000']];
        }

        // Terapkan filter pada model
        $model = $this->productModel->where('category_id', $hoodieId)->where('gender', 'Wanita');

        // Filter ukuran
        if (!empty($sizes)) {
            $model->whereIn('size', $sizes);
        }

        // Filter warna
        if (!empty($colors)) {
            $model->whereIn('color', $colors);
        }

        // Filter harga
        if (!empty($price_ranges_selected)) {
            $model->groupStart();
            foreach ($price_ranges_selected as $range) {
                [$minRange, $maxRange] = explode('-', $range);
                $model->orGroupStart()
                       ->where('price >=', (int)$minRange)
                       ->where('price <=', (int)$maxRange)
                       ->groupEnd();
            }
            $model->groupEnd();
        }

        // Sort
        switch ($sort) {
            case 'price_asc':
                $model->orderBy('price', 'ASC');
                break;
            case 'price_desc':
                $model->orderBy('price', 'DESC');
                break;
            case 'new':
                $model->orderBy('created_at', 'DESC');
                break;
            default:
                $model->orderBy('id', 'DESC');
        }

        // Pagination dengan grup unik 'hoodie_wanita'
        $data['products'] = $model->paginate(12, 'hoodie_wanita');
        $data['pager'] = $model->pager;

        // Total produk setelah filter
        $data['total_products'] = $model->countAllResults();

        // Nilai terpilih untuk checkbox di view
        $data['selected_sizes'] = $sizes;
        $data['selected_colors'] = $colors;
        $data['selected_price_ranges'] = $price_ranges_selected;
        $data['sort'] = $sort;
        $data['cart_count'] = count(session()->get('cart') ?? []); // Tambahkan ini

        // Debug query (opsional, hapus di production)
        $debugBuilder = $model->builder();
        log_message('debug', 'Query Hoodie Wanita: ' . $debugBuilder->getCompiledSelect());

        return view('customer/Wanita/Hoodie/index', $data);
    }

    public function wanitaTShirt()
    {
        $tshirtCategory = $this->categoryModel->where('name', 'T-shirt Wanita')->first();
        if (!$tshirtCategory) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori T-shirt Wanita tidak ditemukan');
        }
        $tshirtId = $tshirtCategory['id'];

        $request = service('request');
        $sizes = $request->getGet('size') ? (array) $request->getGet('size') : [];
        $colors = $request->getGet('color') ? (array) $request->getGet('color') : [];
        $price_ranges_selected = $request->getGet('price_range') ? (array) $request->getGet('price_range') : [];
        $sort = $request->getGet('sort') ?? '';

        $baseBuilder = $this->productModel->builder()->where('category_id', $tshirtId)->where('gender', 'Wanita');

        $distinctSizeBuilder = clone $baseBuilder;
        $raw_sizes = $distinctSizeBuilder->distinct()->select('size')->where('size IS NOT NULL')->get()->getResultArray();
        $sizes_array = array_column($raw_sizes, 'size');
        $data['unique_sizes'] = array_values(array_unique(array_filter($sizes_array)));
        sort($data['unique_sizes']);

        $distinctColorBuilder = clone $baseBuilder;
        $raw_colors = $distinctColorBuilder->distinct()->select('color')->where('color IS NOT NULL')->get()->getResultArray();
        $colors_array = array_column($raw_colors, 'color');
        $data['unique_colors'] = array_values(array_unique(array_filter($colors_array)));
        sort($data['unique_colors']);

        $priceData = $this->getPriceRanges($tshirtId, 'Wanita');
        $min = $priceData['all'][0] ?? 0;
        $max = $priceData['all'][1] ?? 1000000;
        $step = ($max - $min) / 4;
        $data['price_options'] = [];
        if ($max > $min) {
            $data['price_options'] = [
                ['value' => '0-' . (int)($min + $step), 'label' => 'Rp0 - Rp' . number_format($min + $step)],
                ['value' => (int)($min + $step + 1) . '-' . (int)($min + 2*$step), 'label' => 'Rp' . number_format($min + $step + 1) . ' - Rp' . number_format($min + 2*$step)],
                ['value' => (int)($min + 2*$step + 1) . '-' . (int)($min + 3*$step), 'label' => 'Rp' . number_format($min + 2*$step + 1) . ' - Rp' . number_format($min + 3*$step)],
                ['value' => (int)($min + 3*$step + 1) . '-' . (int)$max, 'label' => 'Rp' . number_format($min + 3*$step + 1) . ' - Rp' . number_format($max)],
            ];
        } else {
            $data['price_options'] = [['value' => '0-1000000', 'label' => 'Rp0 - Rp1.000.000']];
        }

        $model = $this->productModel->where('category_id', $tshirtId)->where('gender', 'Wanita');

        if (!empty($sizes)) {
            $model->whereIn('size', $sizes);
        }

        if (!empty($colors)) {
            $model->whereIn('color', $colors);
        }

        if (!empty($price_ranges_selected)) {
            $model->groupStart();
            foreach ($price_ranges_selected as $range) {
                [$minRange, $maxRange] = explode('-', $range);
                $model->orGroupStart()
                      ->where('price >=', (int)$minRange)
                      ->where('price <=', (int)$maxRange)
                      ->groupEnd();
            }
            $model->groupEnd();
        }

        switch ($sort) {
            case 'price_asc':
                $model->orderBy('price', 'ASC');
                break;
            case 'price_desc':
                $model->orderBy('price', 'DESC');
                break;
            case 'new':
                $model->orderBy('created_at', 'DESC');
                break;
            default:
                $model->orderBy('id', 'DESC');
        }

        $data['products'] = $model->paginate(12, 'tshirt_wanita');
        $data['pager'] = $model->pager;

        $totalBuilder = clone $model;
        $data['total_products'] = $totalBuilder->countAllResults();

        $data['selected_sizes'] = $sizes;
        $data['selected_colors'] = $colors;
        $data['selected_price_ranges'] = $price_ranges_selected;
        $data['sort'] = $sort;
        $data['cart_count'] = count(session()->get('cart') ?? []); // Tambahkan ini

        log_message('debug', 'Query T-shirt Wanita: ' . $model->builder()->getCompiledSelect());

        return view('customer/Wanita/Tshirt/index', $data);
    }

    public function wanitaCelana()
    {
        $celanaCategory = $this->categoryModel->where('name', 'Celana Wanita')->first();
        if (!$celanaCategory) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori Celana Wanita tidak ditemukan');
        }
        $celanaId = $celanaCategory['id'];

        $request = service('request');
        $sizes = $request->getGet('size') ? (array) $request->getGet('size') : [];
        $colors = $request->getGet('color') ? (array) $request->getGet('color') : [];
        $price_ranges_selected = $request->getGet('price_range') ? (array) $request->getGet('price_range') : [];
        $sort = $request->getGet('sort') ?? '';

        $baseBuilder = $this->productModel->builder()->where('category_id', $celanaId)->where('gender', 'Wanita');

        $distinctSizeBuilder = clone $baseBuilder;
        $raw_sizes = $distinctSizeBuilder->distinct()->select('size')->where('size IS NOT NULL')->get()->getResultArray();
        $sizes_array = array_column($raw_sizes, 'size');
        $data['unique_sizes'] = array_values(array_unique(array_filter($sizes_array)));
        sort($data['unique_sizes']);

        $distinctColorBuilder = clone $baseBuilder;
        $raw_colors = $distinctColorBuilder->distinct()->select('color')->where('color IS NOT NULL')->get()->getResultArray();
        $colors_array = array_column($raw_colors, 'color');
        $data['unique_colors'] = array_values(array_unique(array_filter($colors_array)));
        sort($data['unique_colors']);

        $priceData = $this->getPriceRanges($celanaId, 'Wanita');
        $min = $priceData['all'][0] ?? 0;
        $max = $priceData['all'][1] ?? 1000000;
        $step = ($max - $min) / 4;
        $data['price_options'] = [];
        if ($max > $min) {
            $data['price_options'] = [
                ['value' => '0-' . (int)($min + $step), 'label' => 'Rp0 - Rp' . number_format($min + $step)],
                ['value' => (int)($min + $step + 1) . '-' . (int)($min + 2*$step), 'label' => 'Rp' . number_format($min + $step + 1) . ' - Rp' . number_format($min + 2*$step)],
                ['value' => (int)($min + 2*$step + 1) . '-' . (int)($min + 3*$step), 'label' => 'Rp' . number_format($min + 2*$step + 1) . ' - Rp' . number_format($min + 3*$step)],
                ['value' => (int)($min + 3*$step + 1) . '-' . (int)$max, 'label' => 'Rp' . number_format($min + 3*$step + 1) . ' - Rp' . number_format($max)],
            ];
        } else {
            $data['price_options'] = [['value' => '0-1000000', 'label' => 'Rp0 - Rp1.000.000']];
        }

        $model = $this->productModel->where('category_id', $celanaId)->where('gender', 'Wanita');

        if (!empty($sizes)) {
            $model->whereIn('size', $sizes);
        }

        if (!empty($colors)) {
            $model->whereIn('color', $colors);
        }

        if (!empty($price_ranges_selected)) {
            $model->groupStart();
            foreach ($price_ranges_selected as $range) {
                [$minRange, $maxRange] = explode('-', $range);
                $model->orGroupStart()
                      ->where('price >=', (int)$minRange)
                      ->where('price <=', (int)$maxRange)
                      ->groupEnd();
            }
            $model->groupEnd();
        }

        switch ($sort) {
            case 'price_asc':
                $model->orderBy('price', 'ASC');
                break;
            case 'price_desc':
                $model->orderBy('price', 'DESC');
                break;
            case 'new':
                $model->orderBy('created_at', 'DESC');
                break;
            default:
                $model->orderBy('id', 'DESC');
        }

        $data['products'] = $model->paginate(12, 'celana_wanita');
        $data['pager'] = $model->pager;

        $totalBuilder = clone $model;
        $data['total_products'] = $totalBuilder->countAllResults();

        $data['selected_sizes'] = $sizes;
        $data['selected_colors'] = $colors;
        $data['selected_price_ranges'] = $price_ranges_selected;
        $data['sort'] = $sort;
        $data['cart_count'] = count(session()->get('cart') ?? []); // Tambahkan ini

        log_message('debug', 'Query Celana Wanita: ' . $model->builder()->getCompiledSelect());

        return view('customer/Wanita/Celana/index', $data);
    }


    public function anakHoodie()
    {
        $hoodieCategory = $this->categoryModel->where('name', 'Hoodie Anak')->first();
        if (!$hoodieCategory) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori Hoodie Anak tidak ditemukan');
        }
        $hoodieId = $hoodieCategory['id'];
    
        $request = service('request');
        $sizes = $request->getGet('size') ? (array)$request->getGet('size') : [];
        $colors = $request->getGet('color') ? (array)$request->getGet('color') : [];
        $price_ranges_selected = $request->getGet('price_range') ? (array)$request->getGet('price_range') : [];
        $sort = $request->getGet('sort') ?? '';
    
        // === 1. AMBIL SEMUA PRODUK DI KATEGORI HOODIE ANAK ===
        $allProducts = $this->productModel
            ->where('category_id', $hoodieId)
            ->findAll();
    
        // === 2. FILTER HANYA gender = 'Anak' ===
        $anakProducts = array_filter($allProducts, fn($p) => $p['gender'] === 'Unisex');
    
        // === 3. EKSTRAK unique_colors & unique_sizes ===
        $unique_colors = [];
        $unique_sizes = [];
    
        foreach ($anakProducts as $p) {
            if (!empty($p['color']) && !in_array($p['color'], $unique_colors)) {
                $unique_colors[] = $p['color'];
            }
            if (!empty($p['size']) && !in_array($p['size'], $unique_sizes)) {
                $unique_sizes[] = $p['size'];
            }
        }
    
        sort($unique_colors);
        sort($unique_sizes);
    
        // === 4. Validasi input ===
        $sizes = array_intersect($sizes, $unique_sizes);
        $colors = array_intersect($colors, $unique_colors);
    
        // === 5. PRICE RANGES ===
        $priceData = $this->getPriceRanges($hoodieId, 'Pria');
        $min = $priceData['all'][0] ?? 0;
        $max = $priceData['all'][1] ?? 1000000;
        $step = $max > $min ? ($max - $min) / 4 : 0;
    
        $price_options = $max > $min ? [
            ['value' => "0-" . (int)($min + $step), 'label' => 'Rp0 - Rp' . number_format($min + $step)],
            ['value' => (int)($min + $step + 1) . '-' . (int)($min + 2*$step), 'label' => 'Rp' . number_format($min + $step + 1) . ' - Rp' . number_format($min + 2*$step)],
            ['value' => (int)($min + 2*$step + 1) . '-' . (int)($min + 3*$step), 'label' => 'Rp' . number_format($min + 2*$step + 1) . ' - Rp' . number_format($min + 3*$step)],
            ['value' => (int)($min + 3*$step + 1) . '-' . (int)$max, 'label' => 'Rp' . number_format($min + 3*$step + 1) . ' - Rp' . number_format($max)],
        ] : [['value' => '0-1000000', 'label' => 'Rp0 - Rp1.000.000']];
    
        $valid_price_ranges = array_column($price_options, 'value');
        $price_ranges_selected = array_intersect($price_ranges_selected, $valid_price_ranges);
    
        // === 6. MODEL UNTUK PAGINATION ===
        $model = $this->productModel
            ->where('category_id', $hoodieId)
            ->where('gender', 'Unisex');
    
        if ($sizes) $model = $model->whereIn('size', $sizes);
        if ($colors) $model = $model->whereIn('color', $colors);
    
        if ($price_ranges_selected) {
            $conditions = [];
            foreach ($price_ranges_selected as $range) {
                [$minR, $maxR] = explode('-', $range);
                $conditions[] = "(price >= " . (int)$minR . " AND price <= " . (int)$maxR . ")";
            }
            $model = $model->where('(' . implode(' OR ', $conditions) . ')', null, false);
        }
    
        $model = match ($sort) {
            'price_asc' => $model->orderBy('price', 'ASC'),
            'price_desc' => $model->orderBy('price', 'DESC'),
            'new' => $model->orderBy('created_at', 'DESC'),
            default => $model->orderBy('id', 'DESC')
        };
    
        // === 7. PAGINATION & TOTAL ===
        $data['products'] = $model->paginate(12, 'hoodie_anak');
        $data['pager'] = $model->pager;
        $data['total_products'] = (clone $model)->countAllResults();
    
        // === 8. VIEW DATA ===
        $data += [
            'unique_sizes' => $unique_sizes,
            'unique_colors' => $unique_colors,
            'price_options' => $price_options,
            'selected_sizes' => $sizes,
            'selected_colors' => $colors,
            'selected_price_ranges' => $price_ranges_selected,
            'sort' => $sort,
        ];
        $data['cart_count'] = count(session()->get('cart') ?? []); // Tambahkan ini
    
        if (ENVIRONMENT === 'development') {
            log_message('debug', 'Hoodie Anak - Colors: ' . json_encode($unique_colors));
        }
    
        return view('customer/Anak/Hoodie/index', $data);
    }


public function anakCelana()
{
    $celanaCategory = $this->categoryModel->where('name', 'Celana Anak')->first();
    if (!$celanaCategory) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori Celana Anak tidak ditemukan');
    }
    $celanaId = $celanaCategory['id'];

    $request = service('request');
    $sizes = $request->getGet('size') ? (array)$request->getGet('size') : [];
    $colors = $request->getGet('color') ? (array)$request->getGet('color') : [];
    $price_ranges_selected = $request->getGet('price_range') ? (array)$request->getGet('price_range') : [];
    $sort = $request->getGet('sort') ?? '';

    $allProducts = $this->productModel->where('category_id', $celanaId)->findAll();
    $anakProducts = array_filter($allProducts, fn($p) => $p['gender'] === 'Unisex');

    $unique_colors = [];
    $unique_sizes = [];
    foreach ($anakProducts as $p) {
        if (!empty($p['color']) && !in_array($p['color'], $unique_colors)) $unique_colors[] = $p['color'];
        if (!empty($p['size']) && !in_array($p['size'], $unique_sizes)) $unique_sizes[] = $p['size'];
    }
    sort($unique_colors); sort($unique_sizes);

    $sizes = array_intersect($sizes, $unique_sizes);
    $colors = array_intersect($colors, $unique_colors);

    $priceData = $this->getPriceRanges($celanaId, 'Unisex');
    $min = $priceData['all'][0] ?? 0;
    $max = $priceData['all'][1] ?? 1000000;
    $step = $max > $min ? ($max - $min) / 4 : 0;

    $price_options = $max > $min ? [
        ['value' => "0-" . (int)($min + $step), 'label' => 'Rp0 - Rp' . number_format($min + $step)],
        ['value' => (int)($min + $step + 1) . '-' . (int)($min + 2*$step), 'label' => 'Rp' . number_format($min + $step + 1) . ' - Rp' . number_format($min + 2*$step)],
        ['value' => (int)($min + 2*$step + 1) . '-' . (int)($min + 3*$step), 'label' => 'Rp' . number_format($min + 2*$step + 1) . ' - Rp' . number_format($min + 3*$step)],
        ['value' => (int)($min + 3*$step + 1) . '-' . (int)$max, 'label' => 'Rp' . number_format($min + 3*$step + 1) . ' - Rp' . number_format($max)],
    ] : [['value' => '0-1000000', 'label' => 'Rp0 - Rp1.000.000']];

    $valid_price_ranges = array_column($price_options, 'value');
    $price_ranges_selected = array_intersect($price_ranges_selected, $valid_price_ranges);

    $model = $this->productModel
        ->where('category_id', $celanaId)
        ->where('gender', 'Unisex');

    if ($sizes) $model = $model->whereIn('size', $sizes);
    if ($colors) $model = $model->whereIn('color', $colors);
    if ($price_ranges_selected) {
        $conditions = array_map(fn($r) => $r = explode('-', $r), $price_ranges_selected);
        $or = [];
        foreach ($conditions as [$minR, $maxR]) {
            $or[] = "(price >= " . (int)$minR . " AND price <= " . (int)$maxR . ")";
        }
        $model = $model->where('(' . implode(' OR ', $or) . ')', null, false);
    }

    $model = match ($sort) {
        'price_asc' => $model->orderBy('price', 'ASC'),
        'price_desc' => $model->orderBy('price', 'DESC'),
        'new' => $model->orderBy('created_at', 'DESC'),
        default => $model->orderBy('id', 'DESC')
    };

    $data['products'] = $model->paginate(12, 'celana_anak');
    $data['pager'] = $model->pager;
    $data['total_products'] = (clone $model)->countAllResults();

    $data += [
        'unique_sizes' => $unique_sizes,
        'unique_colors' => $unique_colors,
        'price_options' => $price_options,
        'selected_sizes' => $sizes,
        'selected_colors' => $colors,
        'selected_price_ranges' => $price_ranges_selected,
        'sort' => $sort,
    ];
    $data['cart_count'] = count(session()->get('cart') ?? []); // Tambahkan ini

    if (ENVIRONMENT === 'development') {
        log_message('debug', 'Celana Anak - Colors: ' . json_encode($unique_colors));
    }

    return view('customer/Anak/Celana/index', $data);
}

    public function anakTShirt()
{
    $tshirtCategory = $this->categoryModel->where('name', 'T-shirt Anak')->first();
    if (!$tshirtCategory) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori T-shirt Anak tidak ditemukan');
    }
    $tshirtId = $tshirtCategory['id'];

    $request = service('request');
    $sizes = $request->getGet('size') ? (array)$request->getGet('size') : [];
    $colors = $request->getGet('color') ? (array)$request->getGet('color') : [];
    $price_ranges_selected = $request->getGet('price_range') ? (array)$request->getGet('price_range') : [];
    $sort = $request->getGet('sort') ?? '';

    $allProducts = $this->productModel->where('category_id', $tshirtId)->findAll();
    $anakProducts = array_filter($allProducts, fn($p) => $p['gender'] === 'Unisex');

    $unique_colors = []; $unique_sizes = [];
    foreach ($anakProducts as $p) {
        if (!empty($p['color']) && !in_array($p['color'], $unique_colors)) $unique_colors[] = $p['color'];
        if (!empty($p['size']) && !in_array($p['size'], $unique_sizes)) $unique_sizes[] = $p['size'];
    }
    sort($unique_colors); sort($unique_sizes);

    $sizes = array_intersect($sizes, $unique_sizes);
    $colors = array_intersect($colors, $unique_colors);

    $priceData = $this->getPriceRanges($tshirtId, 'Unisex');
    $min = $priceData['all'][0] ?? 0;
    $max = $priceData['all'][1] ?? 1000000;
    $step = $max > $min ? ($max - $min) / 4 : 0;

    $price_options = $max > $min ? [
        ['value' => "0-" . (int)($min + $step), 'label' => 'Rp0 - Rp' . number_format($min + $step)],
        ['value' => (int)($min + $step + 1) . '-' . (int)($min + 2*$step), 'label' => 'Rp' . number_format($min + $step + 1) . ' - Rp' . number_format($min + 2*$step)],
        ['value' => (int)($min + 2*$step + 1) . '-' . (int)($min + 3*$step), 'label' => 'Rp' . number_format($min + 2*$step + 1) . ' - Rp' . number_format($min + 3*$step)],
        ['value' => (int)($min + 3*$step + 1) . '-' . (int)$max, 'label' => 'Rp' . number_format($min + 3*$step + 1) . ' - Rp' . number_format($max)],
    ] : [['value' => '0-1000000', 'label' => 'Rp0 - Rp1.000.000']];

    $valid_price_ranges = array_column($price_options, 'value');
    $price_ranges_selected = array_intersect($price_ranges_selected, $valid_price_ranges);

    $model = $this->productModel
        ->where('category_id', $tshirtId)
        ->where('gender', 'Unisex');

    if ($sizes) $model = $model->whereIn('size', $sizes);
    if ($colors) $model = $model->whereIn('color', $colors);
    if ($price_ranges_selected) {
        $or = array_map(fn($r) => "(price >= " . (int)explode('-', $r)[0] . " AND price <= " . (int)explode('-', $r)[1] . ")", $price_ranges_selected);
        $model = $model->where('(' . implode(' OR ', $or) . ')', null, false);
    }

    $model = match ($sort) {
        'price_asc' => $model->orderBy('price', 'ASC'),
        'price_desc' => $model->orderBy('price', 'DESC'),
        'new' => $model->orderBy('created_at', 'DESC'),
        default => $model->orderBy('id', 'DESC')
    };

    $data['products'] = $model->paginate(12, 'tshirt_anak');
    $data['pager'] = $model->pager;
    $data['total_products'] = (clone $model)->countAllResults();

    $data += [
        'unique_sizes' => $unique_sizes,
        'unique_colors' => $unique_colors,
        'price_options' => $price_options,
        'selected_sizes' => $sizes,
        'selected_colors' => $colors,
        'selected_price_ranges' => $price_ranges_selected,
        'sort' => $sort,
    ];
    $data['cart_count'] = count(session()->get('cart') ?? []); // Tambahkan ini

    if (ENVIRONMENT === 'development') {
        log_message('debug', 'T-shirt Anak - Colors: ' . json_encode($unique_colors));
    }

    return view('customer/Anak/t-shirt/index', $data);
}
public function checkout()
{
    $userId = session()->get('user_id');

    // === CEK APAKAH ADA ITEM YANG DI-POST DARI KERANJANG ===
    $postedItems = $this->request->getPost('items');

    if (!$postedItems || !is_array($postedItems) || empty($postedItems)) {
        return redirect()->back()->with('error', 'Pilih minimal satu barang untuk checkout!');
    }

    // Ambil cart dari session
    $sessionCart = session()->get('cart') ?? [];

    // Validasi & ambil hanya item yang diceklist
    $selectedCartItems = [];
    foreach ($postedItems as $posted) {
        $itemId = $posted['id'] ?? null;
        $qty    = max(1, (int)($posted['quantity'] ?? 1));

        // Cari item di session cart
        foreach ($sessionCart as $cartItem) {
            if ($cartItem['id'] == $itemId) {
                $selectedCartItems[] = [
                    'id'       => $cartItem['id'],
                    'name'     => $cartItem['name'],
                    'image'    => $cartItem['image'],
                    'price'    => $cartItem['price'],
                    'quantity' => $qty,
                ];
                break;
            }
        }
    }

    if (empty($selectedCartItems)) {
        return redirect()->back()->with('error', 'Item yang dipilih tidak valid.');
    }

    // Hitung total dari item yang dipilih saja
    $total = 0;
    foreach ($selectedCartItems as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Simpan ke session untuk proses checkout selanjutnya
    session()->set('checkout_items', $selectedCartItems);
    session()->set('checkout_total', $total);

    // Cek alamat utama
    $addrModel = new \App\Models\CustomerAddressModel();
    $primaryAddress = $addrModel->where('user_id', $userId)->where('is_primary', 1)->first();

    if (!$primaryAddress) {
        return view('customer/checkout/address_first_time', [
            'cart_items' => $selectedCartItems,
            'total'      => $total
        ]);
    }

    return view('customer/checkout/review', [
        'cart_items' => $selectedCartItems,
        'total'      => $total,
        'address'    => $primaryAddress
    ]);
}
public function checkoutReview()
{
    $checkoutItems = session()->get('checkout_items');
    $total = session()->get('checkout_total');

    if (empty($checkoutItems)) {
        return redirect()->to('customer/cart')->with('error', 'Keranjang kosong!');
    }

    $userId = session()->get('user_id');
    $addrModel = new \App\Models\CustomerAddressModel();
    $primaryAddress = $addrModel->where('user_id', $userId)->where('is_primary', 1)->first();

    return view('customer/checkout/review', [
        'cart_items' => $checkoutItems,
        'total'      => $total,
        'address'    => $primaryAddress
    ]);
}
public function addToCart()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON(['success' => false]);
    }

    // BACA DARI JSON, BUKAN getPost()!!
    $json = $this->request->getJSON();
    $productId = $json->product_id ?? null;

    if (!$productId) {
        return $this->response->setJSON(['success' => false]);
    }

    $product = $this->productModel->find($productId);
    if (!$product) {
        return $this->response->setJSON(['success' => false]);
    }

    // Validasi ukuran kalau ada
    if (!empty($product['size'])) {
        $selectedSize = $json->selected_size ?? null;
        $sizes = array_filter(explode(',', $product['size']));
        if (!$selectedSize || !in_array($selectedSize, $sizes)) {
            return $this->response->setJSON([
                'success' => false,
                'require_size' => true
            ]);
        }
    }

    // Proses cart
    $cart = session()->get('cart') ?? [];
    $found = false;
    foreach ($cart as &$item) {
        if ($item['id'] == $productId) {
            $item['quantity'] += 1;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $cart[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => 1,
            'size' => $json->selected_size ?? null
        ];
    }

    session()->set('cart', $cart);
    $totalItems = array_sum(array_column($cart, 'quantity'));

    return $this->response->setJSON([
        'success' => true,
        'name' => $product['name'],
        'cart_count' => $totalItems,
        'csrf' => csrf_hash()
    ]);
}
    // CART COUNT (untuk update badge)
    public function cartCount()
    {
        $cart = session()->get('cart') ?? [];
        $total = array_sum(array_column($cart, 'quantity'));
        return $this->response->setJSON(['count' => $total]);
    }

    // VIEW CART (halaman keranjang)
    public function cart()
    {
        $data['cart_items'] = session()->get('cart') ?? [];
        $data['total'] = 0;
        foreach ($data['cart_items'] as $item) {
            $data['total'] += $item['price'] * $item['quantity'];
        }
        $data['total_sub'] = $data['total']; // biar view cart.php nggak error
        return view('customer/cart', $data);
    }

    // REMOVE FROM CART
    public function removeFromCart($id)
    {
        $cart = session()->get('cart') ?? [];
        $cart = array_filter($cart, fn($item) => $item['id'] != $id);
        $cart = array_values($cart);
        session()->set('cart', $cart);
        return redirect()->back()->with('success', 'Produk dihapus dari keranjang');
    }
    public function update_cart()
{
    $json = $this->request->getJSON();
    $session = session();
    $cart = $session->get('cart') ?? [];

    foreach ($cart as &$item) {
        if ($item['id'] == $json->item_id) {
            $item['quantity'] = $json->quantity;
            break;
        }
    }
    $session->set('cart', $cart);
    return $this->response->setJSON(['success' => true]);
}

public function remove_from_cart_ajax()
{
    $json = $this->request->getJSON();
    $session = session();
    $cart = $session->get('cart') ?? [];

    $cart = array_filter($cart, fn($item) => $item['id'] != $json->item_id);
    $cart = array_values($cart); // reindex

    $session->set('cart', $cart);
    return $this->response->setJSON(['success' => true]);
}

public function profile()
{
    if (!session()->get('logged_in')) {
        return redirect()->to('login');
    }

    $userModel = new \App\Models\UserModel();
    $data['user'] = $userModel->find(session()->get('user_id'));

    return view('customer/profile', $data);
}
public function updateProfileCustomer()
{
    if (!session()->get('logged_in')) {
        return redirect()->to('login');
    }

    $userModel = new \App\Models\UserModel();
    $userId    = session()->get('user_id');
    $user      = $userModel->find($userId);

    // VALIDASI YANG BARU — TANPA ADDRESS & TANPA USERNAME
    $rules = [
        'email'        => "required|valid_email|is_unique[users.email,id,{$userId}]",
        'nama_lengkap' => 'required|min_length[3]',
        'phone'        => 'permit_empty|numeric',
        'password'     => 'permit_empty|min_length[6]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    // DATA YANG AKAN DIUPDATE — TIDAK ADA LAGI 'address'
    $data = [
        'email'        => $this->request->getPost('email'),
        'nama_lengkap' => $this->request->getPost('nama_lengkap'),
        'phone'        => $this->request->getPost('phone') ?: null,
    ];

    // === HANDLE FOTO PROFIL (BASE64) ===
    $base64Image = $this->request->getPost('image');
    if ($base64Image && strpos($base64Image, 'data:image') === 0) {
        // Support JPEG & PNG
        $image = preg_replace('#^data:image/\w+;base64,#i', '', $base64Image);
        $image = str_replace(' ', '+', $image);
        $imageData = base64_decode($image);

        if ($imageData !== false) {
            $filename = 'user_' . $userId . '_' . time() . '.jpg';
            $path = FCPATH . 'uploads/users/';
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }

            file_put_contents($path . $filename, $imageData);
            $data['image'] = $filename;

            // Hapus foto lama jika ada
            if (!empty($user['image']) && file_exists($path . $user['image'])) {
                @unlink($path . $user['image']);
            }
        }
    }

    // === UPDATE PASSWORD (JIKA DIISI) ===
    $password = $this->request->getPost('password');
    if (!empty($password)) {
        $data['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    // UPDATE KE DATABASE
    $userModel->update($userId, $data);

    // UPDATE SESSION
    session()->set([
        'email'        => $data['email'],
        'nama_lengkap' => $data['nama_lengkap'],
        'image'        => $data['image'] ?? session()->get('image'),
        'phone'        => $data['phone'] ?? session()->get('phone'),
    ]);

    return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
}
public function wishlist()
{
    $userId = session()->get('user_id');
    if (!$userId) {
        return redirect()->to('login');
    }

    $userModel = new \App\Models\UserModel();
    $user = $userModel->find($userId);

    $wishlistModel = new \App\Models\WishlistModel();

    // JOIN DENGAN TABEL PRODUCTS BIAR DAPAT image, name, price, dll!
    $wishlist = $wishlistModel
        ->select('wishlist.*, products.name, products.price, products.image, products.id as product_id')
        ->join('products', 'products.id = wishlist.product_id')
        ->where('wishlist.user_id', $userId)
        ->findAll();

    return view('customer/profile/wishlist', [
        'user' => $user,
        'wishlist' => $wishlist
    ]);
}

public function addToWishlist()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
    }

    // PAKAI getJSON() AGAR BISA BACA BODY JSON!
    $json = $this->request->getJSON();
    $productId = $json->product_id ?? null;
    $userId = session()->get('user_id');

    if (!$userId) {
        return $this->response->setJSON(['success' => false, 'message' => 'Login dulu!']);
    }

    if (!$productId) {
        return $this->response->setJSON(['success' => false, 'message' => 'Product ID tidak valid']);
    }

    $wishlistModel = new \App\Models\WishlistModel();

    // Cek apakah sudah ada
    $exists = $wishlistModel->where([
        'user_id' => $userId,
        'product_id' => $productId
    ])->first();

    if ($exists) {
        // Sudah ada → hapus (toggle off)
        $wishlistModel->where(['user_id' => $userId, 'product_id' => $productId])->delete();
        $added = false;
    } else {
        // Belum ada → tambah
        $wishlistModel->insert([
            'user_id' => $userId,
            'product_id' => $productId,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $added = true;
    }

    $total = $wishlistModel->where('user_id', $userId)->countAllResults();

    return $this->response->setJSON([
        'success' => true,
        'added' => $added,
        'total' => $total
    ]);
}
public function removeFromWishlist()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON(['success' => false]);
    }

    $productId = $this->request->getPost('product_id');
    $userId = session()->get('user_id');

    $wishlistModel = new \App\Models\WishlistModel();
    $wishlistModel->where(['user_id' => $userId, 'product_id' => $productId])->delete();

    $total = $wishlistModel->where('user_id', $userId)->countAllResults();

    return $this->response->setJSON([
        'success' => true,
        'total' => $total
    ]);
}
public function checkWishlist()
{
    $json = $this->request->getJSON();
    $productId = $json->product_id ?? null;
    $userId = session()->get('user_id');

    if (!$userId || !$productId) {
        return $this->response->setJSON(['in_wishlist' => false]);
    }

    $wishlistModel = new \App\Models\WishlistModel();
    $exists = $wishlistModel->where([
        'user_id' => $userId,
        'product_id' => $productId
    ])->first();

    return $this->response->setJSON(['in_wishlist' => (bool)$exists]);
}
// Langsung proses simpan alamat + bayar
public function storeAndPay()
{
    $userId = session()->get('user_id');
    if (!$userId) {
        return redirect()->to('login');
    }

    $addressModel = new \App\Models\CustomerAddressModel();

    $addressModel->insert([
        'user_id'        => $userId,
        'recipient_name' => $this->request->getPost('recipient_name'),
        'phone'          => $this->request->getPost('phone'),
        'full_address'   => $this->request->getPost('full_address'),
        'district'       => $this->request->getPost('district'),
        'postal_code'    => $this->request->getPost('postal_code'),
        // HAPUS DUA INI:
        // 'province_id' => $this->request->getPost('province_id'),
        // 'city_id'     => $this->request->getPost('city_id'),
        'is_primary'     => 1
    ]);

    // Langsung ke review checkout
    return redirect()->to('customer/checkout/review');
}
public function addresses()
{
    $userId = session()->get('user_id');

    $userModel = new \App\Models\UserModel();
    $user = $userModel->find($userId);


    $addrModel = new \App\Models\CustomerAddressModel();
    $addresses = $addrModel->where('user_id', $userId)->findAll();

    return view('customer/profile/addresses', [
        'user'       => $user,           
        'addresses'  => $addresses,
    ]);
}

public function updatePrimaryAddress()
{
    $addrId = $this->request->getPost('address_id');
    $userId = session()->get('user_id');

    $addrModel = new \App\Models\CustomerAddressModel();
    $addrModel->makePrimary($addrId, $userId);

    return redirect()->back()->with('success', 'Alamat utama berhasil diubah!');
}
public function address_store()
{
    $userId = session()->get('user_id');
    if (!$userId) {
        return redirect()->to('login');
    }

    $model = new \App\Models\CustomerAddressModel();

    $data = [
        'user_id'        => $userId,
        'recipient_name' => $this->request->getPost('recipient_name'),
        'phone'          => $this->request->getPost('phone'),
        'full_address'   => $this->request->getPost('full_address'),
        'district'       => $this->request->getPost('district'),
        'postal_code'    => $this->request->getPost('postal_code'),
        'is_primary'     => 0, // atau 1 kalau mau langsung jadi utama
        // TIDAK ADA province_id & city_id → otomatis NULL di DB
    ];

    if ($model->insert($data)) {
        return redirect()->back()->with('success', 'Alamat berhasil ditambahkan!');
    } else {
        return redirect()->back()->withInput()->with('error', 'Gagal menyimpan alamat.');
    }
}

public function address_update()
{
    $id = $this->request->getPost('address_id');
    $userId = session()->get('user_id');

    if (!$id || !$userId) {
        return redirect()->back()->with('error', 'Data tidak valid.');
    }

    $model = new \App\Models\CustomerAddressModel();

    // Cek apakah alamat milik user ini
    $existing = $model->where('id', $id)->where('user_id', $userId)->first();
    if (!$existing) {
        return redirect()->back()->with('error', 'Alamat tidak ditemukan.');
    }

    $data = [
        'recipient_name' => $this->request->getPost('recipient_name'),
        'phone'          => $this->request->getPost('phone'),
        'full_address'   => $this->request->getPost('full_address'),
        'district'       => $this->request->getPost('district'),
        'postal_code'    => $this->request->getPost('postal_code'),
        // province_id & city_id TIDAK DISET → tetap NULL / nilai lama
    ];

    if ($model->update($id, $data)) {
        return redirect()->back()->with('success', 'Alamat berhasil diperbarui!');
    } else {
        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui alamat.');
    }
}
public function address_delete()
{
    // Cek login
    if (!session()->get('user_id')) {
        return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
    }

    $addressId = $this->request->getPost('address_id');

    if (!$addressId) {
        return $this->response->setJSON(['success' => false, 'message' => 'ID alamat tidak ditemukan']);
    }

    $model = new \App\Models\CustomerAddressModel();

    // Cek apakah alamat milik user ini
    $address = $model->where('id', $addressId)
                     ->where('user_id', session()->get('user_id'))
                     ->first();

    if (!$address) {
        return $this->response->setJSON(['success' => false, 'message' => 'Alamat tidak ditemukan']);
    }

    // Blokir hapus alamat utama
    if ($address['is_primary'] == 1) {
        return $this->response->setJSON([
            'success' => false, 
            'message' => 'Alamat utama tidak dapat dihapus! Silakan pilih alamat lain sebagai utama terlebih dahulu.'
        ]);
    }

    // Hapus alamat
    if ($model->delete($addressId)) {
        return $this->response->setJSON(['success' => true]);
    } else {
        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus alamat']);
    }
}
public function processPayment()
{
    if (! $this->request->isAJAX()) {
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    // AMBIL HANYA ITEM YANG DI-CHECKOUT
    $checkoutItems = session()->get('checkout_items') ?? [];
    
    if (empty($checkoutItems)) {
        return $this->response->setJSON(['error' => 'Tidak ada barang yang dipilih!']);
    }

    $total = 0;
    $item_details = [];

    foreach ($checkoutItems as $item) {
        $price = (float)($item['price'] ?? 0);
        $qty   = (int)($item['quantity'] ?? 1);
        $total += $price * $qty;

        $item_details[] = [
            'id'       => $item['id'],
            'price'    => $price,
            'quantity' => $qty,
            'name'     => substr($item['name'] ?? 'Produk', 0, 50)
        ];
    }

    if ($total <= 0) {
        return $this->response->setJSON(['error' => 'Total tidak valid']);
    }

    $order_id = 'REX-' . time() . rand(100, 999);

    \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
    \Midtrans\Config::$isProduction = false;
    \Midtrans\Config::$isSanitized = true;
    \Midtrans\Config::$is3ds = true;

    $transaction = [
        'transaction_details' => [
            'order_id'     => $order_id,
            'gross_amount' => (int)$total
        ],
        'item_details' => $item_details
    ];

    try {
        $snapToken = \Midtrans\Snap::getSnapToken($transaction);

        $orderModel = new \App\Models\OrderModel();
        $orderModel->insert([
            'order_id'   => $order_id,
            'user_id'    => session()->get('user_id'),
            'total'      => $total,
            'status'     => 'pending',
            'snap_token' => $snapToken,
            'items'      => json_encode($checkoutItems)  // INI YANG HARUS DIUBAH!
        ]);

        return $this->response->setJSON(['snapToken' => $snapToken]);
    } catch (Exception $e) {
        log_message('error', 'Midtrans Error: ' . $e->getMessage());
        return $this->response->setJSON(['error' => $e->getMessage()]);
    }
}

public function orderSuccess($order_id = null)
{
    if (!$order_id) {
        $order_id = $this->request->getGet('order_id');
    }

    if (!$order_id) {
        return redirect()->to('customer/dashboard')->with('error', 'Order tidak ditemukan');
    }

    $orderModel = new \App\Models\OrderModel();
    $order = $orderModel->where('order_id', $order_id)->first();

    if (!$order) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // Cek apakah user punya order ini
    if ($order['user_id'] != session()->get('user_id')) {
        return redirect()->to('customer/dashboard')->with('error', 'Akses ditolak');
    }

    // KALAU MASIH PENDING → UBAH JADI PAID + HAPUS CART
    if ($order['status'] === 'pending') {
        $orderModel->update($order['id'], [
            'status' => 'paid',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // Baru sekarang aman hapus cart
        session()->remove('cart');
    }

    return view('customer/order_success', ['order' => $order]);
}

public function orderFailed($order_id = null)
{
    if (!$order_id) {
        $order_id = $this->request->getGet('order_id');
    }

    if (!$order_id) {
        return redirect()->to('customer/dashboard');
    }

    $orderModel = new \App\Models\OrderModel();
    $order = $orderModel->where('order_id', $order_id)->first();

    if ($order && $order['user_id'] == session()->get('user_id') && $order['status'] === 'pending') {
        $orderModel->update($order['id'], [
            'status' => 'failed',
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    return view('customer/order_failed', ['order' => $order ?? null]);
}

// Halaman Order Pending (opsional, kalau mau beda tampilan)
public function orderPending($order_id = null)
{
    if (!$order_id && $this->request->getGet('order_id')) {
        $order_id = $this->request->getGet('order_id');
    }

    if (!$order_id) {
        return redirect()->to('customer/dashboard');
    }

    $orderModel = new \App\Models\OrderModel();
    $order = $orderModel->where('order_id', $order_id)->first();

    if (!$order) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    return view('customer/order_pending', ['order' => $order]);
}
public function profileOrders($tab = 'all', $detail_order_id = null)
{
    if (!session()->get('user_id')) {
        return redirect()->to('login');
    }

    $userId = session()->get('user_id');
    $orderModel = new \App\Models\OrderModel();

    // Base query: hanya pesanan milik user ini
    $builder = $orderModel->where('user_id', $userId);

    // FILTER TEPAT SESUAI TAB
    switch ($tab) {
        case 'belum-bayar':
            $builder->where('status', 'pending');
            break;

        case 'dikemas':
            // HANYA yang sudah dibayar DAN sedang diproses
            $builder->where('status', 'paid')
                    ->where('delivery_status', 'processing');
            break;

        case 'dikirim':
            $builder->where('status', 'paid')
                    ->where('delivery_status', 'shipped');
            break;

        case 'selesai':
            $builder->where('status', 'paid')
                    ->where('delivery_status', 'delivered');
            break;

        default: // 'all'
            // Semua pesanan (termasuk pending)
            break;
    }

    $builder->orderBy('created_at', 'DESC');
    $orders = $builder->findAll();

    // Decode items
    foreach ($orders as &$order) {
        $order['items'] = json_decode($order['items'], true) ?? [];
    }

    // Detail pesanan
    $selected_order = null;
    if ($detail_order_id) {
        $selected_order = $orderModel
            ->where('order_id', $detail_order_id)
            ->where('user_id', $userId)
            ->first();
        if ($selected_order) {
            $selected_order['items'] = json_decode($selected_order['items'], true) ?? [];
        }
    }

    return view('customer/profile/orders', [
        'orders'         => $orders,
        'selected_order' => $selected_order,
        'active_tab'     => $tab,
        'user'           => (new \App\Models\UserModel())->find($userId)
    ]);
}
public function sendReceipt($orderId)
{
    $order = $this->orderModel->find($orderId);
    
    if (!$order || $order['user_id'] != session()->get('user_id')) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Order tidak ditemukan'
        ]);
    }

    if (session()->get('receipt_sent_' . $orderId)) {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Struk sudah dikirim sebelumnya!'
        ]);
    }

    $email = \Config\Services::email();
    $email->setFrom('no-reply@rexbrill.com', 'REXBRILL');
    $email->setTo(session()->get('email'));
    $email->setSubject('Struk Pembelian REXBRILL - ' . $order['order_id']);
    $email->setMessage(view('emails/receipt', ['order' => $order, 'items' => json_decode($order['items'], true)]));

    if ($email->send()) {
        session()->set('receipt_sent_' . $orderId, true);
        
    return $this->response
            ->setHeader('X-CSRF-TOKEN', csrf_hash())
            ->setJSON(['success' => true, 'message' => 'Struk berhasil dikirim!']);
    } else {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Gagal mengirim email'
        ]);
    }
}
};