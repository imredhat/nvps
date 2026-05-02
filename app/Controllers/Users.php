<?php

namespace App\Controllers;

use App\Models\AccountModel;
use App\Models\UserModel;
use App\Models\ServiceModel;

class Users extends BaseController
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

        $Users = new UserModel();
        $data['Users'] = $Users->findAll();
        // print_r ($data);die();


        echo view('admin/header', $data);
        echo view('admin/user_list');
        echo view('admin/footer');
    }



    public function addUser()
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
        echo view('admin/user_add');
    }

    public function newUser()
    {

        $name = $this->request->getPost('name');
        $shop_name = $this->request->getPost('shop_name');
        $user = $this->request->getPost('user');
        $pass = $this->request->getPost('pass');
        $wallet = $this->request->getPost('wallet');
        $refral = $this->request->getPost('refral');

        $type = 'hamkar';

        $User = new UserModel();
        if ($User->where('user', $user)->countAllResults() < 1) {

            $data = [
                'name' => $name,
                'shop_name' => $shop_name,
                'user' => $user,
                'pass' => password_hash($pass, PASSWORD_DEFAULT),
                'wallet' => $wallet,
                'refral' => $refral,
                'type' => $type,
            ];

            if ($User->insert($data)) {
                return redirect('admin/users');
            }
        } else {
            return redirect()->back()->with('error', 'کاربر با این آیدی موجود است');
        }
    }

    public function charge()
    {
        $amount = $this->request->getPost('amount');
        $id = $this->request->getPost('userid');


        if (!isset($id) || empty($id) || $id < 1) {
            return redirect()->back()->with('error', 'کاربر با این آیدی پیدا نشد');
        }

        $User = new UserModel();
        $U = $User->find($id);
        $User->update($id, ['wallet' => $U['wallet'] + $amount]);

        return redirect()->back()->with('sucsess', 'شارژ با موفقیت اضافه شد');
    }


    public function removeAccount($id)
    {

        if (empty($id)) {
            return;
        }

        $Users = new UserModel();

        if ($Users->delete($id)) {
            return redirect('admin/accounts');
        }
    }
}
