<?php

namespace App\Models;

use CodeIgniter\Model;

class GoogleAccountModel extends Model
{
    protected $table            = 'google_accounts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $returnType       = 'array';
    protected $allowedFields    = [
        'account_name',
        'customer_id',
        'login_customer_id',
        'developer_token',
        'access_token',
        'refresh_token',
        'activo'
    ];
}