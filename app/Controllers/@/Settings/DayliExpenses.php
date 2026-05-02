<?php

namespace App\Controllers\Settings;

use App\Controllers\BaseController;
use App\Libraries\GroceryCrud;

class DayliExpenses extends BaseController
{
    public function index()
    {
        $crud = new GroceryCrud();
        // تنظیمات اولیه
        $crud->setLanguage("Persian"); // فعال کردن زبان فارسی
        $crud->setTheme('bootstrap'); // استفاده از تم Bootstrap
        $crud->setTable('tbl_daily_project_expenses'); // تعیین جدول دیتابیس
        $crud->setSubject('هزینه', 'هزینه‌ها'); // عنوان برای یک آیتم و برای لیست

        // ستون‌هایی که در جدول نمایش داده می‌شوند
        $crud->columns([
            'id',
            'category',
            'item_name',
            'base_price',
            'unit_type',
            'env'
        ]);

        // فیلدهایی که در فرم افزودن و ویرایش نمایش داده می‌شوند
        // کلید اصلی (id) معمولاً نباید در اینجا باشد مگر اینکه بخواهید آن را ویرایش کنید
        $crud->fields([
            'category',
            'item_name',
            'base_price',
            'unit_type',
            'env'
        ]);

        // تنظیم برچسب‌های فارسی برای ستون‌ها و فیلدها
        $crud->displayAs('id', "شناسه");
        $crud->displayAs('category', 'گروه هزینه');
        $crud->displayAs('item_name', 'جزئیات');
        $crud->displayAs('base_price', 'قیمت واحد');
        $crud->displayAs('unit_type', 'واحد');
        $crud->displayAs('env', 'محیط');

        $crud->fieldType('env', 'dropdown', [
            'Indoor' => 'ایندور',
            'Outdoor' => 'اوت دور',
            'All' => 'هردو'
        ]);

        // تنظیم نوع فیلد برای 'category' به صورت dropdown
        $crud->fieldType('category', 'dropdown', [
            'خوراک' => 'خوراک',
            'رفت و آمد' => 'رفت و آمد',
            'اقامت' => 'اقامت',
            // اگر دسته‌بندی‌های دیگری دارید، اضافه کنید
        ]);


        $crud->callbackBeforeUpdate(function ($row) {
            $row->data['base_price'] = str_replace(',', '', $row->data['base_price']);
            return $row;
        });

        $crud->callbackBeforeInsert(function ($row) {
            $row->data['base_price'] = str_replace(',', '', $row->data['base_price']);
            return $row;
        });

        // اگر فیلدی دارید که نمی‌خواهید در فرم Add/Edit دیده شود اما در لیست باشد
        // $crud->fieldstriction('id', 'hidden'); // برای id معمولا لازم نیست

        // اگر می‌خواهید فیلد خاصی فقط خواندنی باشد
        // $crud->fieldstriction('id', ['readonly' => 'true']);

        // تنظیمات عملیات (افزودن، ویرایش، حذف، مشاهده)

        // یا اگر می‌خواهید فقط عملیات خاصی را فعال کنید
        // $crud->setActions(['read', 'edit', 'delete']);

        // سفارشی‌سازی (مثلاً فیلتر کردن)
        // اگر مثلاً نمی‌خواهید مواردی که غیرفعال هستند نمایش داده شوند (اگر چنین فیلدی داشتید)
        // $crud->where('is_active', '1');

        // فرمت‌سازی ستون‌ها با استفاده از callbackColumn
        $crud->callbackColumn('base_price', function ($value, $row) {
            // فرمت‌دهی قیمت به صورت هزار تومانی
            return number_format($value, 0, '', ',') . ' ریال';
        });


        $crud->fieldType('unit_type', 'dropdown', [
            'وعده' => 'وعده',
            'روز' => 'روز',
            'بلیط رفت و برگشت' => 'بلیط رفت و برگشت',
            'شب' => 'شب',
            'کیلومتر' => 'کیلومتر',
        ]);


        // تنظیم عنوان صفحه (اختیاری)
        $output = $crud->render();
        $output->title = "مدیریت هزینه های روزانه";

        echo view('parts/header');
        echo view('parts/side');
        echo view('parts/crud', (array)$output);
        return view('parts/footer');
    }
}
