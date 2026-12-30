<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    // SEMUA KOLOM YANG BOLEH DIISI
    protected $allowedFields    = [
        'order_id',
        'user_id',
        'total',
        'status',
        'snap_token',
        'items',
        'delivery_status',      // TAMBAHKAN INI!
        'delivered_at'          // TAMBAHKAN INI!
    ];

    // OTOMATIS ISI created_at & updated_at
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at'; // Kalau ada kolom updated_at
    // protected $updatedField = null; // Kalau TIDAK ada kolom updated_at

    // ==================== METHOD UNTUK ADMIN DASHBOARD ====================
    public function getTotalRevenue()
    {
        $row = $this->selectSum('total')
                    ->where('status', 'paid')
                    ->get()
                    ->getRow();
        return $row->total ?? 0;
    }

    public function getRecentOrders($limit = 5)
    {
        return $this->select('orders.*, users.nama_lengkap as customer_name')
                    ->join('users', 'users.id = orders.user_id', 'left')
                    ->orderBy('orders.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    public function getSalesDataLast30Days()
    {
        return $this->select('DATE(created_at) as date, SUM(total) as total')
                    ->where('status', 'paid')
                    ->where('created_at >=', date('Y-m-d', strtotime('-30 days')))
                    ->groupBy('DATE(created_at)')
                    ->orderBy('date', 'ASC')
                    ->findAll();
    }

    public function getOrderStatusDistribution()
    {
        return $this->select('status, COUNT(*) as count')
                    ->groupBy('status')
                    ->findAll();
    }

    // ==================== METHOD TAMBAHAN (BIAR LEBIH RAPI) ====================
    public function getCustomerOrders($userId, $limit = null)
    {
        $builder = $this->where('user_id', $userId)->orderBy('created_at', 'DESC');
        if ($limit) {
            $builder->limit($limit);
        }
        return $builder->findAll();
    }

    public function getOrderWithItems($orderId)
    {
        $order = $this->find($orderId);
        if ($order) {
            $order['items'] = json_decode($order['items'], true) ?? [];
        }
        return $order;
    }
}