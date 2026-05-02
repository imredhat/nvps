<?php

namespace App\Controllers;

use App\Models\AccountModel;
use App\Models\UserModel;
use App\Models\ServiceModel;
use App\Models\PurchaseModel;

class AdminPurchase extends BaseController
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

        $Purchases = new PurchaseModel();
        $data['Account'] = $Purchases->getFullData($session -> user_id);

        // print_r ($data);die();

        echo view('admin/header', $data);
        echo view('admin/purchase_list');
        echo view('admin/footer');
    }



    public function AddPurchase()
    {

        $session = service('session');
        $hamkar  = new UserModel();
        $data['admin'] =  $hamkar->select('name,wallet,shop_name,type')->find($session->user_id);

        $Service = new ServiceModel();
        $data['Service'] = $Service->findAll();

   
        // print_r ($data);die();


        echo view('admin/header', $data);
        echo view('admin/purchase_add');
        echo view('admin/footer');
    }

    public function newPurchase()
    {

        $output = [];
        $session = service('session');
        $hamkar  = new UserModel();
        

        $Service = new ServiceModel();
        $output['Service'] = $Service->findAll();

        $service_id = $this->request->getPost('service');
        $qty = $this->request->getPost('qty');

        $session = service('session');
        $id = $session->user_id;


        $Account = new AccountModel();
        $Service = new ServiceModel();
        $S = $Service->find($service_id);
        $U = $hamkar -> find($id);

          if ($S['qty'] < 1) {
            return redirect()->back()->with('error', 'اکانت موجود نیست');
        }


        $account = [];
        $dataArray = [];
        $displayData = [];


        for ($i = 0; $i < $qty; $i++) {
            $account = $Account->where('service_id' , $service_id) ->where('sold', 0)->first();

            // print_r($account);die();
            $link = urldecode($account['link']);
    
            $afterDash = substr($link, strrpos($link, '-') + 1);

            $data = [
                'service_id' => $service_id,
                'account_id' => $account['id'],
                'account_name' => $S['name'],
                'account_tag' => $afterDash,
                'user_name' => $U['user'],
                'hamkar_id' => $id
            ];


            $Ddata = [
                'service_id' => $service_id,
                'service_name' => $S['name'],
                'account_id' => $account['id'],
                'account_link' => $account['link'],
                'account_sub' => $account['link_sub'],
                'hamkar_id' => $id
            ];

            $Account->update($account['id'], ['sold' => 1]);
            $Service -> update($service_id , ['qty' => $S['qty'] -1]);

            $newWallet = $U['wallet'] - $S['price'];
    
            $hamkar -> update($id , ['wallet' => $newWallet]);



            array_push($dataArray, $data);
            array_push($displayData, $Ddata);
        }

        $Purchase = new PurchaseModel();
        $Purchase->insertBatch($dataArray);


   
        $output['accounts'] = $displayData;
        $output['admin'] =  $hamkar->select('name,wallet,shop_name,type')->find($id);

        // print_r($output);
        // die();


        echo view('admin/header', $output);
        echo view('admin/purchase_add');
        echo view('admin/purchase_accounts');
        echo view('admin/footer');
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
