<?php

namespace App\Models;

use CodeIgniter\Model;

class MetaAccountModel extends Model
{
    protected $table = 'meta_accounts';
    protected $primaryKey = 'id';
    protected $allowedFields = ['business_name', 'ad_account_id', 'account_name', 'access_token','id_campana', 'activo'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'ad_account_id' => 'required|max_length[50]',
        'access_token'  => 'required',
        'id_campana'    => 'required|integer',
        'business_name' => 'permit_empty|max_length[150]',
        'account_name'  => 'permit_empty|max_length[150]',
    ];
}
