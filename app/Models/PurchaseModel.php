<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseModel extends Model
{
    protected $table = 'purchases';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'account_id',
        'service_id',
        'hamkar_id',
        'account_name',
        'account_tag',
        'user_name',
        'created_at',
        'updated_at'
    ];
    protected $skipValidation = false;
    protected $useTimestamps = true;


    public function getFullData($id)
    {
        return $this->select('
                purchases.*,
                accounts.link,
                accounts.link_sub,
                service.name AS service_name,
                service.qty,
                service.price
            ')
            ->join('accounts', 'accounts.id = purchases.account_id')
            ->join('service', 'service.id = purchases.service_id')
            -> where ('purchases.hamkar_id',$id)
            ->orderBy ('purchases.id' , 'DESC')
            ->findAll();
    }

    public function getSales()
    {
        return $this->select('
                purchases.*,
                accounts.link,
                accounts.link_sub,
                service.name AS service_name,
                service.qty,
                service.price
            ')
            ->join('accounts', 'accounts.id = purchases.account_id')
            ->join('service', 'service.id = purchases.service_id')
            ->orderBy ('purchases.id' , 'DESC')
           ->findAll();
    }
}
