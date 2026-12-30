<?php
namespace App\Models;
use CodeIgniter\Model;

class CustomerAddressModel extends Model
{
    protected $table = 'customer_addresses';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 'recipient_name', 'phone', 'full_address', 'district',
        'postal_code', 'province_id', 'city_id', 'is_primary'
    ];
    protected $useTimestamps = true;

    public function getPrimary($userId)
    {
        return $this->where('user_id', $userId)->where('is_primary', 1)->first();
    }

    public function makePrimary($addressId, $userId)
    {
        $this->where('user_id', $userId)->set(['is_primary' => 0])->update();
        $this->update($addressId, ['is_primary' => 1]);
    }
}