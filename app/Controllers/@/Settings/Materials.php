<?php

namespace App\Controllers\Settings;

use App\Controllers\BaseController;
use App\Libraries\GroceryCrud;

class Materials extends BaseController
{
    public function index()
    {
        $crud = new GroceryCrud();

        $crud->setLanguage("Persian");
        $crud->setTheme('bootstrap');
        $crud->setTable('tbl_project_material');
        $crud->setSubject('مصالح', 'اقلام پروژه');
        $crud->where('is_labor', 0);

        // ستون‌های قابل نمایش در لیست
        // 'details' حذف شده است
        $crud->columns([
            'id',
            'item_name',
            'unit_type',
            'base_price',
            'env'
        ]);

        // فیلدهای قابل ویرایش
        // 'details' حذف شده است
        $crud->fields([
            'item_name',
            'unit_type',
            'base_price',
            'is_labor',
            'env'
        ]);

        // تنظیم برچسب‌های فارسی
        $crud->displayAs('id', "شناسه");
        $crud->displayAs('category', 'دسته بندی');
        $crud->displayAs('item_name', 'نام قلم');
        $crud->displayAs('unit_type', 'نوع واحد');
        $crud->displayAs('base_price', 'قیمت پایه');
        $crud->displayAs('is_labor', 'اجرا');
        $crud->displayAs('env', 'محیط');

        // تنظیم نوع فیلدها
        // فیلد category از نوع dropdown
        $crud->fieldType('category', 'dropdown', [
            'مصالح' => 'مصالح',
            'تجهیزات' => 'تجهیزات'
        ]);


         $crud->fieldType('env', 'dropdown', [
            'Indoor' => 'ایندور',
            'Outdoor' => 'اوت دور',
            'All' => 'هردو'
        ]);

        // $crud->fieldType('unit_type', 'dropdown'); 

        // فیلد is_labor از نوع checkbox
        $crud->fieldType('is_labor', 'hidden', 0);
        $crud->fieldType('category', 'hidden', 'مصالح');


        // فرمت‌سازی ستون 'base_price'
        $crud->callbackColumn('base_price', function ($value, $row) {
            return number_format($value, 0, '', ',') . ' ریال';
        });

        $crud->callbackBeforeUpdate(function ($row) {
            $row->data['base_price'] = str_replace(',', '', $row->data['base_price']);
            return $row;
        });

        $crud->callbackBeforeInsert(function ($row) {
            $row->data['base_price'] = str_replace(',', '', $row->data['base_price']);
            return $row;
        });

        // فرمت‌سازی ستون 'is_labor' برای نمایش خواناتر
        $crud->callbackColumn('is_labor', function ($value, $row) {
            return $value ? 'بله' : 'خیر';
        });

        // تنظیم عنوان صفحه
        $output = $crud->render();
        $output->title = "مدیریت اقلام پروژه";


        echo view('parts/header');
        echo view('parts/side');
        echo view('parts/crud', (array)$output);
        return view('parts/footer');
    }

    public function labor()
    {
        $crud = new GroceryCrud();

        $crud->setLanguage("Persian");
        $crud->setTheme('bootstrap');
        $crud->setTable('tbl_project_material');
        $crud->setSubject('خدمات اجرایی', 'اقلام اجرایی');
        $crud->where('is_labor', 1);

        // ستون‌های قابل نمایش در لیست
        // 'details' حذف شده است
        $crud->columns([
            'id',
            'category',
            'item_name',
            'unit_type',
            'base_price',
            'env'
        ]);

        // فیلدهای قابل ویرایش
        // 'details' حذف شده است
        $crud->fields([
            'category',
            'item_name',
            'unit_type',
            'base_price',
            'is_labor',
            'env'
        ]);

        // تنظیم برچسب‌های فارسی
        $crud->displayAs('id', "شناسه");
        $crud->displayAs('category', 'دسته بندی');
        $crud->displayAs('item_name', 'نام قلم');
        $crud->displayAs('unit_type', 'نوع واحد');
        $crud->displayAs('base_price', 'قیمت پایه');
        $crud->displayAs('is_labor', 'اجرا');
        $crud->displayAs('env', 'محیط');
         $crud->fieldType('env', 'dropdown', [
            'Indoor' => 'ایندور',
            'Outdoor' => 'اوت دور',
            'All' => 'هردو'
        ]);

        // تنظیم نوع فیلدها
        // فیلد category از نوع dropdown
        $crud->fieldType('category', 'dropdown', [
            'اجرا' => 'اجرا'
        ]);

        // $crud->fieldType('unit_type', 'dropdown'); 

        // فیلد is_labor از نوع checkbox
        $crud->fieldType('is_labor', 'hidden', 1);


        // فرمت‌سازی ستون 'base_price'
        $crud->callbackColumn('base_price', function ($value, $row) {
            return number_format($value, 0, '', ',') . ' ریال';
        });

        // فرمت‌سازی ستون 'is_labor' برای نمایش خواناتر
        $crud->callbackColumn('is_labor', function ($value, $row) {
            return $value ? 'بله' : 'خیر';
        });

        
        $crud->callbackBeforeUpdate(function ($row) {
            $row->data['base_price'] = str_replace(',', '', $row->data['base_price']);
            return $row;
        });

        $crud->callbackBeforeInsert(function ($row) {
            $row->data['base_price'] = str_replace(',', '', $row->data['base_price']);
            return $row;
        });


        // تنظیم عنوان صفحه
        $output = $crud->render();
        $output->title = "مدیریت اقلام اجرایی";


        echo view('parts/header');
        echo view('parts/side');
        echo view('parts/crud', (array)$output);
        return view('parts/footer');
    }
}
