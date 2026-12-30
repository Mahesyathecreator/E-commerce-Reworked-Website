<?php

namespace App\Models;

use CodeIgniter\Model;

class WishlistModel extends Model
{
    protected $table            = 'wishlist';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array'; // atau 'object' kalau mau object
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'product_id', 'created_at'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    // deletedField kalau pake softdelete

    // Join dengan produk biar langsung dapet data produk
  public function getWishlistWithProduct($userId)
{
    return $this->select('wishlist.*, products.name, products.price, products.image')
                ->join('products', 'products.id = wishlist.product_id')
                ->where('wishlist.user_id', $userId)
                ->findAll();
}
}