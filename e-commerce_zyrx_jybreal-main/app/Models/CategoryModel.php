<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'description'];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';

    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[255]|is_unique[categories.name]',
        'description' => 'permit_empty|max_length[1000]',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Nama kategori harus diisi.',
            'min_length' => 'Nama kategori minimal 3 karakter.',
            'max_length' => 'Nama kategori maksimal 255 karakter.',
            'is_unique' => 'Nama kategori sudah digunakan.',
        ],
        'description' => [
            'max_length' => 'Deskripsi maksimal 1000 karakter.',
        ],
    ];

    public function getActiveCategories()
    {
        return $this->findAll();
    }

    public function canDelete($id)
    {
        return $this->db->table('products')->where('category_id', $id)->countAllResults() === 0;
    }
}