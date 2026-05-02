<?php

namespace App\Models;

use CodeIgniter\Model;

class AccountModel extends Model
{
    protected $table = 'accounts';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'service_id',
        'link',
        'link_sub',
        'sold'
    ];
    protected $skipValidation = false;


    public function getWithService()
    {
        return $this->select('accounts.*, service.name, service.qty, service.price')
                    ->join('service', 'service.id = accounts.service_id')
                    ->findAll();
    }
}
