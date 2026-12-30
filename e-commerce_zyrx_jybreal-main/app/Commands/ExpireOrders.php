<?php
namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use App\Models\OrderModel;

class ExpireOrders extends BaseCommand
{
    protected $group       = 'Custom';
    protected $name        = 'order:expire';
    protected $description = 'Expire pending orders older than 24 hours';

    public function run(array $params)
    {
        $orderModel = new OrderModel();
        $expired = $orderModel
            ->where('status', 'pending')
            ->where('created_at <', date('Y-m-d H:i:s', strtotime('-24 hours')))
            ->set(['status' => 'expired'])
            ->update();

        echo "Berhasil expire {$expired} order.\n";
    }
}