<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'name', 'description', 'price', 'stock', 'size', 'color',
        'image', 'category_id', 'sku', 'gender'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $validationRules = [
        'name'        => 'required|min_length[3]|max_length[100]',
        'description' => 'permit_empty|max_length[2000]',
        'price'       => 'required|numeric|greater_than[0]|less_than_equal_to[20000000000]',
        'stock'       => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100000]',
        'size'        => 'permit_empty|string|max_length[50]',
        'color'       => 'permit_empty|string|max_length[50]',
        'sku'         =>'permit_empty|string|max_length[50]',
        'category_id' => 'permit_empty|integer',
        'gender'      => 'required|in_list[Pria,Wanita,Unisex]',
        'image'       => 'permit_empty'
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Nama produk harus diisi',
            'min_length' => 'Nama produk minimal 3 karakter',
            'max_length' => 'Nama produk maksimal 100 karakter'
        ],
        'price' => [
            'required'     => 'Harga harus diisi',
            'numeric'      => 'Harga harus berupa angka',
            'greater_than' => 'Harga minimal Rp 1'
        ],
        'stock' => [
            'required'             => 'Stok harus diisi',
            'integer'              => 'Stok harus berupa angka bulat',
            'greater_than_equal_to'=> 'Stok tidak boleh negatif'
        ],
        'sku' => [
            'is_unique' => 'SKU sudah digunakan untuk produk lain'
        ],
        'gender' => [
            'required' => 'Gender harus dipilih',
            'in_list'  => 'Gender harus salah satu dari: Pria, Wanita, '
        ]
    ];

    // ==================== METHOD COMPATIBLE DENGAN CI 4.3+ (INI YANG BIKIN ERROR HILANG TOTAL!) ====================
    public function getValidationRules(array $options = []): array
    {
        return $this->validationRules;
    }

    // ==================== SEMUA METHOD LAINNYA ====================
    public function getProducts($search = '', $category = '', $gender = 'all', $limit = 10, $offset = 0)
    {
        $builder = $this->builder()
            ->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->orderBy('products.created_at', 'DESC');

        if (!empty($search)) {
            $builder->groupStart()
                ->like('products.name', $search)
                ->orLike('products.description', $search)
                ->groupEnd();
        }

        if (!empty($category) && $category !== 'all') {
            $builder->where('products.category_id', $category);
        }

        if (!empty($gender) && $gender !== 'all') {
            $builder->where('products.gender', $gender);
        }

        return $builder->limit($limit, $offset)->get()->getResultArray();
    }

    public function getProductsCount($search = '', $category = '', $gender = 'all')
    {
        $builder = $this->builder();

        if (!empty($search) || !empty($category) || (!empty($gender) && $gender !== 'all')) {
            $builder->select('products.id')
                   ->join('categories', 'categories.id = products.category_id', 'left');
        }

        if (!empty($search)) {
            $builder->groupStart()
                ->like('products.name', $search)
                ->orLike('products.description', $search)
                ->groupEnd();
        }

        if (!empty($category) && $category !== 'all') {
            $builder->where('products.category_id', $category);
        }

        if (!empty($gender) && $gender !== 'all') {
            $builder->where('products.gender', $gender);
        }

        return (int)$builder->countAllResults();
    }

    public function getProductById($id)
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->find($id);
    }

    public function getLowStockProducts($threshold = 10)
    {
        return $this->where('stock <=', $threshold)
            ->orderBy('stock', 'ASC')
            ->findAll(5);
    }

    public function updateStock($productId, $quantity)
    {
        $product = $this->find($productId);
        if ($product && $product['stock'] >= $quantity) {
            return $this->update($productId, ['stock' => $product['stock'] - $quantity]);
        }
        return false;
    }

    public function addStock($productId, $quantity)
    {
        $product = $this->find($productId);
        if ($product) {
            return $this->update($productId, ['stock' => $product['stock'] + $quantity]);
        }
        return false;
    }

    public function getDashboardStats()
    {
        return [
            'total'        => $this->countAll(),
            'low_stock'    => $this->where('stock <=', 10)->countAllResults(),
            'out_of_stock' => $this->where('stock', 0)->countAllResults()
        ];
    }

    public function searchProducts($keyword, $limit = 10)
    {
        return $this->like('name', $keyword)
            ->orLike('sku', $keyword)
            ->orderBy('name')
            ->limit($limit)
            ->findAll();
    }

    public function getTopSelling($limit = 5)
    {
        return $this->orderBy('id', 'DESC')->limit($limit)->findAll();
    }
}