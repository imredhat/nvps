<?php

namespace App\Controllers;


class Project extends BaseController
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

        echo view('parts/header');
        echo view('parts/side');
        echo view('Home');
    }



    public function New()
    {

        $Customers      = model('App\Models\CustomerModel');
        $data['AllCustomers'] = $Customers->findAll();

        // print_r($data);die();

        echo view('parts/header');
        echo view('parts/side');
        echo view('project/AddNew', $data);
    }


    public function Search()
    {

        $Customers      = model('App\Models\CustomerModel');
        $data['User'] = $Customers->findAll();

        echo view('parts/header');
        echo view('parts/side');
        echo view('project/search', $data);
        return view('parts/footer');
    }


    public function getSearch()
    {

        $Customers      = model('App\Models\CustomerModel');
        $data['User'] = $Customers->findAll();

        echo view('parts/header');
        echo view('parts/side');
        echo view('project/search_results', $data);
        return view('parts/footer');
    }


    public function Finance()
    {

        $uri = service('uri');
        $ID = $uri->getSegment(3);

        $Projects        = model('App\Models\ProjectModel');
        $data['Project'] = $Projects->where('id', $ID)->find();

        $type = ucfirst($data['Project'][0]['project_type']);


        $Items        = model('App\Models\ItemModel');
        $data['OldItems'] = $Items->where('project_id', $ID)->findAll();


        $Dayli = new ('App\Models\ProjectDayli');
        $model = new ('App\Models\ProjectItemModel');
        $model3 = new ('App\Models\SettingModel');
        $model2 = new ('App\Models\ProjectItemOverheadModel');

        $data['items'] = $model->findItemsByType($type);
        $data['items_labor'] = $model->findLaborItemsByType($type);

        $data['items_overhead'] = $model2->where('env', $type)->orWhere('env', "All")->findAll();
        $data['items_dayli'] = $Dayli->where('env', $type)->orWhere('env', "All")->findAll();

        $data['settings'] = $model3->getAllSettings()['raw'];
        $data['settings_all'] = $model3->findAll();

        // echo "<pre>";
        // echo json_encode ($data['items_labor']);
        // die();




        echo view('parts/header');
        echo view('parts/side');
        echo view('project/Finance', $data);
        return view('parts/footer');
    }


    public function updateItemPrice()
    {
        $request = \Config\Services::request();
        $itemId = $request->getPost('id');
        $newPrice = $request->getPost('price');

        if ($itemId > 400) {
            $model = new ('App\Models\ProjectDayli');
            $model->update($itemId - 400, ['base_price' => (float)$newPrice]);
            return $this->response->setJSON(['success' => true, 'message' => 'قیمت وعده روزانه با موفقیت به‌روز شد.']);
        }

        if ($itemId && $newPrice !== null) {
            $model = new ('App\Models\ProjectItemModel');
            $model->update($itemId, ['base_price' => (float)$newPrice]);
            return $this->response->setJSON(['success' => true, 'message' => 'قیمت با موفقیت به‌روز شد.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'خطا در دریافت اطلاعات.']);
        }
    }


    public function updateOverHeadItemPrice()
    {
        $request = \Config\Services::request();
        $itemId = $request->getPost('id');
        $newPrice = $request->getPost('price');

        if ($itemId && $newPrice !== null) {
            $model = new ('App\Models\ProjectItemOverheadModel');
            $model->update($itemId, ['value' => (float)$newPrice]);
            return $this->response->setJSON(['success' => true, 'message' => 'قیمت با موفقیت به‌روز شد.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'خطا در دریافت اطلاعات.']);
        }
    }



    public function AddFinance()
    {

        $orderItemModel = new \App\Models\ItemModel();


        $data = $this->request->getPost();
        $PID = $this->request->getPost("project_id");
        $total = $this->request->getPost("totalPrice");
        $items_to_insert = [];

        // echo $total;
        // die();




        // echo "<pre>";
        // print_r($data);
        // die();

        foreach ($data as $key => $value) {
            if (strpos($key, 'over-head-checkbox-') === 0 && $value === 'on') {
                $index = str_replace('over-head-checkbox-', '', $key);
                $unit_price = str_replace(',', '', $data["overHead-unit-price-$index"] ?? 0);
                $unit_total = str_replace(',', '', $data["overHead-final-price-$index"] ?? 0);


                $items_to_insert[] = [
                    'item_id' => $index,
                    'quantity' => 1,
                    'unit_price' => (float)$unit_price,
                    'unit_total' => (float)$unit_total,
                    'project_id' => $PID,
                    'total_price' => $total,
                    'type' => 'overhead'
                ];
            }
        }



        foreach ($data as $key => $value) {
            if (strpos($key, 'item-checkbox-') === 0 && $value === 'on') {
                $index = str_replace('item-checkbox-', '', $key);
                $quantity = $data["items-item-quantity-$index"] ?? 0;
                $unit_price = str_replace(',', '', $data["items-unit-price-$index"] ?? 0);
                $unit_total = str_replace(',', '', $data["items-final-price-$index"] ?? 0);


                $items_to_insert[] = [
                    'item_id' => $index,
                    'quantity' => (int)$quantity,
                    'unit_price' => (float)$unit_price,
                    'unit_total' => (float)$unit_total,
                    'project_id' => $PID,
                    'total_price' => $total,
                    'type' => 'item'
                ];
            }
        }




        foreach ($data as $key => $value) {
            if (strpos($key, 'dayli-checkbox-') === 0 && $value === 'on') {
                $index = str_replace('dayli-checkbox-', '', $key);
                $unit_price = str_replace(',', '', $data["dayli-unit-price-$index"] ?? 0);
                $unit_total = str_replace(',', '', $data["dayli-final-price-$index"] ?? 0);

                $items_to_insert[] = [
                    'item_id' => $index,
                    'quantity' => 1,
                    'unit_price' => (float)$unit_price,
                    'unit_total' => (float)$unit_total,
                    'project_id' => $PID,
                    'total_price' => $total,
                    'type' => 'dayli'
                ];
            }
        }


        // echo "<pre>";
        // print_r($items_to_insert);
        // die();



        foreach ($items_to_insert as $item) {
            $existing = $orderItemModel
                ->where('project_id', $item['project_id'])
                ->where('item_id', $item['item_id'])
                ->where('type', $item['type'])
                ->first();

            if ($existing) {
                $orderItemModel->update($existing['id'], $item);
            } else {
                $orderItemModel->insert($item);
            }
        }


        $projectModel = new \App\Models\ProjectModel();
        $projectModel->update($PID, ['total_price_financed' => $total]);



        return redirect()->to(base_url('Project'));
    }
}
