<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = [
    'email',
    'password',
    'role',
    'nama_lengkap',
    'address',
    'phone',
    'image',
    'is_active'     // TAMBAH INI DI SINI!
    // 'status' sudah dihapus dari database → HAPUS DARI SINI JUGA!
];
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

public function getUsersPaginated($perPage = 10, $search = null, $role = null, $isActive = null)
{
    $builder = $this->builder();

    if ($search) {
        $builder->groupStart()
               ->like('email', $search, 'both', true)
               ->orLike('nama_lengkap', $search, 'both', true)
               ->groupEnd();
    }

    if ($role && $role !== 'all') {
        $builder->where('role', $role);
    }

    // GANTI DARI 'status' JADI 'is_active'
    if ($isActive !== null && $isActive !== 'all') {
        $builder->where('is_active', $isActive);
    }

    return [
        'users' => $this->paginate($perPage, 'default'),
        'pager' => $this->pager,
    ];
}

public function getUsers($search = null, $role = null, $isActive = null)
{
    $builder = $this->builder();

    if ($search) {
        $builder->groupStart()
               ->like('email', $search, 'both', true)
               ->orLike('nama_lengkap', $search, 'both', true)
               ->groupEnd();
    }

    if ($role && $role !== 'all') {
        $builder->where('role', $role);
    }

    if ($isActive !== null && $isActive !== 'all') {
        $builder->where('is_active', $isActive);
    }

    return $builder->get()->getResultArray();
}
    
    public function countStaffOnly()
    {
        return $this->whereIn('role', ['Owner', 'Admin', 'Pegawai'])
                    ->countAllResults();
    }
    public function getUserTrendLast30Days()
    {
        return $this->select("DATE(created_at) as date, COUNT(*) as count")
                    ->where("created_at >= DATE_SUB(CURRENT_DATE, INTERVAL 30 DAY)")
                    ->groupBy("DATE(created_at)")
                    ->orderBy("date", "ASC")
                    ->findAll();
    }

    public function getUserById($id)
    {
        return $this->find($id);
    }

    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }
    public function primaryAddress()
{
    return $this->hasOne(\App\Models\CustomerAddressModel::class, 'user_id', 'id')
                ->where('is_primary', 1);
}
}