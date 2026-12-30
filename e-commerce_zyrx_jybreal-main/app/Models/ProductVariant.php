<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductVariant extends Model
{
    protected $table            = 'product_variants';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['product_id', 'size', 'stock'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField    = 'updated_at';
}