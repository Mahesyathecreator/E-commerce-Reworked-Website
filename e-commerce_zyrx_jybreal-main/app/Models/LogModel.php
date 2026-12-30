<?php
namespace App\Models;

use CodeIgniter\Model;

class LogModel extends Model
{
    protected $table = 'logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'action', 'details', 'ip_address', 'user_agent'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Log user activity
     */
    public function logActivity($userId, $action, $details = '', $ip = null)
    {
        if (empty($userId)) {
            return false;
        }

        $data = [
            'user_id' => $userId,
            'action' => $action,
            'details' => $details,
            'ip_address' => $ip ?: $this->request->getIPAddress() ?? 'unknown',
            'user_agent' => $this->request->getUserAgent()->getAgentString() ?? 'unknown'
        ];

        return $this->insert($data);
    }

    /**
     * Get recent logs for dashboard
     */
    public function getRecentLogs($limit = 10)
    {
        return $this->select('logs.*, users.nama_lengkap')
            ->join('users', 'users.id = logs.user_id', 'left')
            ->orderBy('logs.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get logs by user
     */
    public function getUserLogs($userId, $limit = 50)
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}