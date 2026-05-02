<?php
// app/Controllers/Products/ProjectStatus.php
namespace App\Controllers\Products;

use App\Controllers\BaseController;
use App\Libraries\GroceryCrud;

class Status extends BaseController
{
    public function All()
    {
        $crud = new GroceryCrud();

        $crud->setLanguage("Persian");
        $crud->setTheme('bootstrap');
        $crud->setTable('project_statuses');
        $crud->setSubject('وضعیت پروژه', 'وضعیت پروژه‌ها');

        // ستون‌های قابل نمایش در لیست
        $crud->columns([
            'id',
            'status_code',
            'name',
            'color',
            'sort_order',
            'is_active'
        ]);

        // فیلدهای قابل ویرایش
        $crud->fields([
            'status_code',
            'name',
            'color',
            'icon',
            'sort_order',
            'is_active'
        ]);

        // تنظیم برچسب‌های فارسی
        $crud->displayAs('id', "شناسه");
        $crud->displayAs('status_code', "کد وضعیت");
        $crud->displayAs('name', "نام وضعیت");
        $crud->displayAs('color', "رنگ");
        $crud->displayAs('icon', "آیکون");
        $crud->displayAs('sort_order', "ترتیب");
        $crud->displayAs('is_active', "وضعیت");
        $crud->displayAs('created_at', "تاریخ ایجاد");

        // تنظیم نوع فیلدها
        $crud->fieldType('is_active', 'dropdown', [
            '1' => '✅ فعال',
            '0' => '❌ غیرفعال'
        ]);

        $crud->fieldType('color', 'color');

        // تنظیمات نمایش
        $crud->setRead();
        $crud->setAdd();
        $crud->setEdit();
        $crud->setDelete();

        // سفارشی‌سازی
        $crud->where('is_active', '1');

        // فرمت‌سازی ستون‌ها
        $crud->callbackColumn('color', function ($value, $row) {
            return '<span style="display:inline-block; width:20px; height:20px; background:' . $value . '; border-radius:4px; margin-left:5px;"></span> ' . $value;
        });

        $crud->callbackColumn('is_active', function ($value, $row) {
            return $value == 1 ? '<span class="badge bg-success">✅ فعال</span>' : 
                                  '<span class="badge bg-danger">❌ غیرفعال</span>';
        });

        $crud->callbackColumn('status_code', function ($value, $row) {
            // اضافه کردن آیکون بر اساس نام وضعیت
            $icons = [
                'draft' => '📝',
                'calculating' => '🧮',
                'quoted' => '💰',
                'approved' => '✅',
                'contracted' => '📄',
                'in_progress' => '🚧',
                'completed' => '🎉',
                'delivered' => '📦',
                'warranty' => '🛡️',
                'archived' => '📦'
            ];
            
            $icon = $icons[$value] ?? '•';
            return $icon . ' ' . $value;
        });

        // خروجی
        $output = $crud->render();
                $output -> title = "مدیریت وضعیت پروژه";


        echo view('parts/header');
        echo view('parts/side');
        echo view('parts/crud', (array)$output);
        return view('parts/footer');
    }
}