<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\UserModel;
use App\Models\PurchaseModel;

class Admin extends BaseController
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
        $Service = new ServiceModel();
        $hamkar  = new UserModel();

        $data['Service'] = $Service->findAll();
        $data['admin'] =  $hamkar->select('name,wallet,shop_name,type')->find($session->user_id);

        // print_r ($data);die();


        echo view('admin/header', $data);
        echo view('admin/home');
    }




    public function Services()
    {

        $session = service('session');
        $hamkar  = new UserModel();
        $Service = new ServiceModel();
        $data['Service'] = $Service->findAll();



        $data['admin'] =  $hamkar->select('name,wallet,shop_name,type')->find($session->user_id);;

        // print_r ($data);die();


        echo view('admin/header', $data);
        echo view('admin/service_list');
    }


    public function AddServices()
    {

        $session = service('session');
        $Service = new ServiceModel();
        $hamkar  = new UserModel();
        $data['Service'] = $Service->findAll();



        $data['admin'] =  $hamkar->select('name,wallet,shop_name,type')->find($session->user_id);;

        // print_r ($data);die();


        echo view('admin/header', $data);
        echo view('admin/service_add');
    }


    public function newServices()
    {

        $name = $this->request->getPost('name');
        $price = $this->request->getPost('price');
        $ord = $this->request->getPost('ord');


        $data = [
            'name' => $name,
            'price' => $price,
            'ord' => $ord
        ];

        $Service = new ServiceModel();

        if ($Service->insert($data)) {
            return redirect('admin/services');
        }
    }



    public function removeService($id)
    {

        if (empty($id)) {
            return;
        }

        $Service = new ServiceModel();

        if ($Service->delete($id)) {
            return redirect('admin/services');
        }
    }


    public function editService($id)
    {

        $session = service('session');
        $Service = new ServiceModel();
        $hamkar  = new UserModel();

        $data['Service'] = $Service->find($id);
        $data['admin'] =  $hamkar->select('name,wallet,shop_name,type')->find($session->user_id);

        // print_r ($data);die();


        echo view('admin/header', $data);
        echo view('admin/service_edit');
    }


    public function updateService($id)
    {

        $name  = $this->request->getPost('name');
        $price = $this->request->getPost('price');
        $ord   = $this->request->getPost('ord');


        $data = [
            'name' => $name,
            'price' => $price,
            'ord' => $ord
        ];


        $Service = new ServiceModel();

        if ($Service->update($id, $data)) {
            return redirect('admin/services');
        }
    }


     public function sale()
    {

        $session = service('session');
        $hamkar  = new UserModel();
        $data['admin'] =  $hamkar->select('name,wallet,shop_name,type')->find($session->user_id);

        $Purchases = new PurchaseModel();
        $data['Account'] = $Purchases->getSales();

        // print_r ($data);die();

        echo view('admin/header', $data);
        echo view('admin/sales_list');
        echo view('admin/footer');
    }



      public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth')->with('success', 'Logged out successfully');
    }



    
}
