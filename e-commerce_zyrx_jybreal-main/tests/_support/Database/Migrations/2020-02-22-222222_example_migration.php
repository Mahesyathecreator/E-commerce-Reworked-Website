<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    
    // HANYA kolom yang PASTI ADA di database
    protected $allowedFields = ['username', 'password', 'role', 'nama_lengkap'];
    
    // DISABLE SEMUA TIMESTAMPS UNTUK MENGHINDARI ERROR
    protected $useTimestamps = false;

    /**
     * Get user by username - SIMPLE & SAFE
     */
    public function getUserByUsername($username)
    {
        if (empty($username)) {
            log_message('debug', 'getUserByUsername: empty username');
            return null;
        }
        
        log_message('debug', 'Querying user: ' . $username);
        
        // Simple SELECT - hanya kolom yang pasti ada
        $user = $this->select('id, username, password, role, nama_lengkap')
                    ->where('username', $username)
                    ->first();
        
        log_message('debug', 'User query result: ' . ($user ? 'FOUND' : 'NOT FOUND'));
        
        return $user;
    }

    /**
     * Count users - SAFE
     */
    public function countAllResults($groupByValue = null)
    {
        log_message('debug', 'Counting users...');
        try {
            $count = $this->select('COUNT(*) as total')
                         ->countAllResults();
            log_message('debug', 'User count: ' . $count);
            return $count;
        } catch (Exception $e) {
            log_message('error', 'User count error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get all users - MINIMAL SELECT
     */
    public function findAll($limit = null, $offset = null)
    {
        log_message('debug', 'Getting all users...');
        try {
            $builder = $this->select('id, username, role, nama_lengkap, created_at');
            if ($limit) {
                $builder->limit($limit, $offset);
            }
            $users = $builder->orderBy('created_at', 'DESC')->get()->getResultArray();
            log_message('debug', 'Found ' . count($users) . ' users');
            return $users;
        } catch (Exception $e) {
            log_message('error', 'Find all users error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Insert user - MANUAL tanpa timestamps
     */
    public function insert($data = null, bool $returnID = true)
    {
        if ($data && isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        log_message('debug', 'Inserting user: ' . ($data['username'] ?? 'new user'));
        
        try {
            return parent::insert($data, $returnID);
        } catch (Exception $e) {
            log_message('error', 'Insert user error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update user - MINIMAL
     */
    public function update($id = null, $data = null)
    {
        if ($data && isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        log_message('debug', 'Updating user ID: ' . $id);
        
        try {
            return parent::update($id, $data);
        } catch (Exception $e) {
            log_message('error', 'Update user error: ' . $e->getMessage());
            return false;
        }
    }
}