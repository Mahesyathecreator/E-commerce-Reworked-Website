<?php
namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table = 'cart';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'product_id', 'quantity', 'size', 'color'];

    public function getCartByUser($userId)
    {
        return $this->select('cart.*, products.name as product_name, products.price as product_price, products.image as product_image')
                    ->join('products', 'products.id = cart.product_id')
                    ->where('user_id', $userId)
                    ->findAll();
    }

    public function getCartCount($userId)
    {
        return $this->where('user_id', $userId)->countAllResults();
    }

    public function addItem($data)
    {
        // Cek jika item sudah ada, update quantity jika ya
        $existing = $this->where(['user_id' => $data['user_id'], 'product_id' => $data['product_id'], 'size' => $data['size'], 'color' => $data['color']])->first();
        if ($existing) {
            return $this->update($existing['id'], ['quantity' => $existing['quantity'] + $data['quantity']]);
        }
        return $this->insert($data);
    }

    public function updateQuantity($id, $quantity)
    {
        return $this->update($id, ['quantity' => $quantity]);
    }

    public function removeItem($id)
    {
        return $this->delete($id);
    }
}