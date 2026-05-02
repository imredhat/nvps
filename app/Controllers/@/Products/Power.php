<?php
// app/Controllers/Products/Power.php
namespace App\Controllers\Products;

use App\Controllers\BaseController;
use App\Libraries\GroceryCrud;

class Power extends BaseController
{
    public function All()
    {
        $crud = new GroceryCrud();

        $crud->setLanguage("Persian");
        $crud->setTheme('bootstrap');
        $crud->setTable('power_catalog');
        $crud->setSubject('پاور', 'پاورها');

        // ستون‌های قابل نمایش در لیست
        $crud->columns([
            'id',
            'power_code',
            'name',
            'type',
            'wattage',
            'modules_per_power',
            'price_irr',
        ]);

        // فیلدهای قابل ویرایش
        $crud->fields([
            'power_code',
            'name',
            'type',
            'wattage',
            'modules_per_power',
            'price_irr',
        ]);

        // تنظیم برچسب‌های فارسی
        $crud->displayAs('id', "شناسه");
        $crud->displayAs('power_code', "کد پاور");
        $crud->displayAs('name', "نام پاور");
        $crud->displayAs('type', "نوع");
        $crud->displayAs('wattage', "وات");
        $crud->displayAs('modules_per_power', "تعداد ماژول به ازای هر پاور");
        $crud->displayAs('price_irr', "قیمت (ریال)");
        $crud->displayAs('is_active', "وضعیت");
        $crud->displayAs('created_at', "تاریخ ایجاد");

        // تنظیم نوع فیلدها
        $crud->fieldType('type', 'dropdown', [
            'indoor' => '🏢 ایندور',
            'outdoor' => '🌳 اوت‌دور',
            'fine_pitch' => '✨ فاین پیچ'
        ]);

        $crud->fieldType('is_active', 'hidden', 1);


    

        // سفارشی‌سازی
        $crud->where('is_active', '1');

        // فرمت‌سازی ستون‌ها
        $crud->callbackColumn('price_irr', function ($value, $row) {
            return $value ? number_format($value, 0, '', ',') : 'نامشخص';
        });

        $crud->callbackColumn('wattage', function ($value, $row) {
            return number_format($value) . ' W';
        });

        $crud->callbackColumn('is_active', function ($value, $row) {
            return $value == 1 ? '<span class="badge bg-success">✅ فعال</span>' :
                '<span class="badge bg-danger">❌ غیرفعال</span>';
        });

        $crud->callbackColumn('type', function ($value, $row) {
            $types = [
                'indoor' => '🏢 ایندور',
                'outdoor' => '🌳 اوت‌دور',
                'fine_pitch' => '✨ فاین پیچ'
            ];
            return $types[$value] ?? $value;
        });

        // خروجی
        $output = $crud->render();
        $output -> title = "مدیریت پاور";

        echo view('parts/header');
        echo view('parts/side');
        echo view('parts/crud', (array)$output);
        return view('parts/footer');
    }
}
