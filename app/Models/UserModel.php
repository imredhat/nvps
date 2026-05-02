<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'hamkar';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name',
        'user', 
        'pass',
        'wallet',
        'refral',
        'shop_name',
        'type'
    ];
    protected $skipValidation = false;
}


