<?php

namespace App\Controllers;

use App\Libraries\GroceryCrud;
use App\Models\AccountModel;
use App\Models\ServiceModel;
use App\Models\UserModel;
use App\Models\PurchaseModel;


class User extends BaseController
{

    public function __construct()
    {
        if (! session()->has('user_id')) {
            header('location:/auth');
            exit();
        }
    }



    public function index()
    {


        $session = service('session');
        $Service      = new ServiceModel();
        $hamkar      = new UserModel();
        $data['Service'] = $Service->findAll();



        $data['user'] =  $hamkar->select('name,wallet,shop_name,type')->find($session->user_id);;

        // print_r ($data);die();


        echo view('user/header', $data);
        echo view('user/home');
        echo view('user/footer');
    }


     public function purchaseList()
    {

        $session = service('session');
        $hamkar  = new UserModel();
        $data['user'] =  $hamkar->select('name,wallet,shop_name,type')->find($session->user_id);

        $Purchases = new PurchaseModel();
        $data['Account'] = $Purchases->getFullData($session->user_id);

        // print_r ($data);die();


        echo view('user/header', $data);
        echo view('user/purchase_list');
        echo view('user/footer');
    }


    public function AddPurchase()
    {

        $session = service('session');
        $hamkar  = new UserModel();
        $data['user'] =  $hamkar->select('name,wallet,shop_name,type')->find($session->user_id);

        $Service = new ServiceModel();
        $data['Service'] = $Service->findAll();

        $Accounts = new AccountModel();
        $data['Account'] = $Accounts->getWithService();
        // print_r ($data);die();


        echo view('user/header', $data);
        echo view('user/purchase_add');
        echo view('user/footer');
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


         if ($U['wallet'] < 400000 || $S['price'] > $U['wallet']) {
            return redirect()->back()->with('error', 'موجودی کافی نیست');
        }


        $account = [];
        $dataArray = [];
        $displayData = [];


        for ($i = 0; $i < $qty; $i++) {
            $account = $Account->where('service_id' , $service_id) ->where('sold', 0)->first();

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
        $output['user'] =  $hamkar->select('name,wallet,shop_name,type')->find($id);


        echo view('user/header', $output);
        echo view('user/purchase_add');
        echo view('user/purchase_accounts');
        echo view('user/footer');
    }






    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth')->with('success', 'Logged out successfully');
    }
}
