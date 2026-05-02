<?php

namespace App\Controllers\Settings;

use App\Controllers\BaseController;
use App\Libraries\GroceryCrud;

class OverheadExpenses extends BaseController
{
    public function index()
    {
        $crud = new GroceryCrud();

        $crud->setLanguage("Persian");
        $crud->setTheme('bootstrap');
        $crud->setTable('tbl_overhead_costs');
        $crud->setSubject('هزینه سربار', 'هزینه‌های سربار');

        // ستون‌های قابل نمایش در لیست
        $crud->columns([
            'id',
            'item_name',
            'unit_type',
            'value',
            'calculation_method',
            'env'
        ]);

        // فیلدهای قابل ویرایش (id را حذف می‌کنیم چون کلید اصلی است)
        $crud->fields([
            'item_name',
            'unit_type',
            'value',
            'calculation_method',
            'env'
        ]);

        // تنظیم برچسب‌های فارسی
        $crud->displayAs('id', "شناسه");
        $crud->displayAs('item_name', 'نام هزینه');
        $crud->displayAs('unit_type', 'نوع واحد');
        $crud->displayAs('value', 'مقدار');
        $crud->displayAs('calculation_method', 'توضیح');
        $crud->displayAs('env', 'محیط');

        $crud->fieldType('env', 'dropdown', [
            'Indoor' => 'ایندور',
            'Outdoor' => 'اوت دور',
            'All' => 'هردو'
        ]);

         $crud->callbackBeforeUpdate(function ($row) {
            $row->data['value'] = str_replace(',', '', $row->data['value']);
            return $row;
        });

        $crud->callbackBeforeInsert(function ($row) {
            $row->data['value'] = str_replace(',', '', $row->data['value']);
            return $row;
        });

        // تنظیم نوع فیلدها
        // برای unit_type از dropdown استفاده می‌کنیم
        $crud->fieldType('unit_type', 'dropdown', [
            'Fixed' => 'مبلغ ثابت',
            'Percentage' => 'درصد',
        ]);

        // اگر بخواهید برخی مقادیر را به صورت پیش‌فرض قرار دهید یا غیرفعال کنید
        // مثال: اگر فیلد 'is_active' داشتیم
        // $crud->fieldType('is_active', 'hidden', 1);

        // فرمت‌سازی ستون‌ها
        $crud->callbackColumn('value', function ($value, $row) {
            // بررسی نوع واحد برای فرمت‌دهی مناسب
            if ($row->unit_type === 'درصد') {
                return $value . ' %'; // نمایش درصد با دو رقم اعشار
            } else {
                return number_format($value, 0, '', ',') . ' ریال'; // نمایش مبالغ ثابت
            }
        });

        // تنظیم عنوان صفحه
        $output = $crud->render();
        $output->title = "مدیریت هزینه‌های سربار";

        echo view('parts/header');
        echo view('parts/side');
        echo view('parts/crud', (array)$output);
        return view('parts/footer');
    }
}
