<?php

namespace App\Controllers;

use App\Models\AccountModel;
use App\Models\UserModel;
use App\Models\ServiceModel;

class Accounts extends BaseController
{

    public function __construct()
    {
        if (! session()->has('user_id') && session()->get('type') !== 'admin') {
            header('location:/auth');
            exit();
        }
    }



    public function index()
    {

        $session = service('session');
        $hamkar  = new UserModel();
        $data['admin'] =  $hamkar->select('name,wallet,shop_name,type')->find($session->user_id);

        $Accounts = new AccountModel();
        $data['Account'] = $Accounts->getWithService();
        // print_r ($data);die();


        echo view('admin/header', $data);
        echo view('admin/account_list');
    }



    public function AddAccount()
    {

        $session = service('session');
        $hamkar  = new UserModel();
        $data['admin'] =  $hamkar->select('name,wallet,shop_name,type')->find($session->user_id);

        $Service = new ServiceModel();
        $data['Service'] = $Service->findAll();

        $Accounts = new AccountModel();
        $data['Account'] = $Accounts->getWithService();
        // print_r ($data);die();


        echo view('admin/header', $data);
        echo view('admin/account_add');
    }

    public function newAccount()
    {

        $service_id = $this->request->getPost('service');
        $link = $this->request->getPost('link');
        $sub = $this->request->getPost('sub');

        $Service = new ServiceModel();
        $current = $Service->find($service_id);


        $Account = new AccountModel();
        if($Account -> where('link_sub' , $sub) -> first()){
            return redirect()-> with('error' , 'این اکانت وجود دارد') -> back();
        }


        $data = [
            'service_id' => $service_id,
            'link' => $link,
            'link_sub' => $sub,
            'sold' => 0
        ];
        $Account = new AccountModel();

        if ($Account->insert($data)) {

            $Service = new ServiceModel();
            $Service->update($service_id, ['qty' => $current['qty'] + 1]);
            return redirect()->back();
        }
    }


    public function removeAccount($id)
    {

        if (empty($id)) {
            return;
        }

        $Account = new AccountModel();

        if ($Account->delete($id)) {
            return redirect('admin/accounts');
        }
    }
}
