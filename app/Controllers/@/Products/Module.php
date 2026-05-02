<?php
// app/Controllers/Products/Module.php
namespace App\Controllers\Products;

use App\Controllers\BaseController;
use App\Libraries\GroceryCrud;

class Module extends BaseController
{
    public function All()
    {
        $crud = new GroceryCrud();

        $crud->setLanguage("Persian");
        $crud->setTheme('bootstrap');
        $crud->setTable('module_catalog');
        $crud->setSubject('ماژول', 'ماژول‌ها');


        // ستون‌های قابل نمایش در لیست - با join به module_prices
        $crud->columns([
            'id',
            'module_code',
            'name',
            'environment',
            'pixel_pitch',
            'card_support_in_lenght',
            'card_support_in_height',
            'module_width',
            'module_height',
            'price_irr',
        ]);

        // تنظیم relation برای دریافت قیمت جاری
        // $crud->setRelation('module_id', 'module_prices', 'price_irr', 'module_id = id AND effective_date <= CURDATE()');

        // فیلدهای قابل ویرایش برای module_catalog
        $crud->fields([
            'module_code',
            'price_buy',
            'price_irr',
            'name',
            'environment',
            'pixel_pitch',
            'smd_type',
            'pixels_x',
            'pixels_y',
            'module_width',
            'module_height',
            'power_consumption',
            'card_support_in_lenght',
            'card_support_in_height',
            'power_per_module',
            'brightness',
            'refresh_rate',
            'ip_rating',
            'warranty_months',

        ]);

        // تنظیم برچسب‌های فارسی
        $crud->displayAs('id', "شناسه");
        $crud->displayAs('module_code', "کد ماژول");
        $crud->displayAs('name', "نام ماژول");
        $crud->displayAs('price_buy', "قیمت خرید");
        $crud->displayAs('price_irr', "قیمت فروش");
        $crud->displayAs('environment', "محیط");
        $crud->displayAs('pixel_pitch', "گام پیکسل");
        $crud->displayAs('smd_type', "نوع SMD");
        $crud->displayAs('pixels_x', "پیکسل طول");
        $crud->displayAs('pixels_y', "پیکسل ارتفاع");
        $crud->displayAs('module_width', "عرض ماژول (mm)");
        $crud->displayAs('module_height', "ارتفاع ماژول (mm)");
        $crud->displayAs('power_consumption', "مصرف برق (وات)");
        $crud->displayAs('brightness', "روشنایی (nits)");
        $crud->displayAs('refresh_rate', "نرخ تازه‌سازی (Hz)");
        $crud->displayAs('ip_rating', "درجه حفاظت");
        $crud->displayAs('warranty_months', "گارانتی (ماه)");
        $crud->displayAs('module_prices.price_irr', "قیمت فعلی (ریال)");
        $crud->displayAs('created_at', "تاریخ ایجاد");
        $crud->displayAs('updated_at', "تاریخ بروزرسانی");
        $crud->displayAs('card_support_in_lenght', "تعداد کارت ها در ردیف");
        $crud->displayAs('card_support_in_height', "تعداد کارت ها در ستون");
        $crud->displayAs('power_per_module', "تعداد پاور به ازای هر ماژول");

        // تنظیم نوع فیلدها
        $crud->fieldType('environment', 'dropdown', [
            'indoor' => 'ایندور',
            'outdoor' => 'اوت‌دور'
        ]);




        $crud->fieldType('smd_type', 'dropdown', [
            'SMD1515' => 'SMD1515',
            'SMD2121' => 'SMD2121',
            'SMD2727' => 'SMD2727',
            'SMD3535' => 'SMD3535',
            'DIP346' => 'DIP346',
            'DIP546' => 'DIP546',
            'COB' => 'COB',
            'GOB' => 'GOB'
        ]);

        $crud->fieldType('ip_rating', 'dropdown', [
            'IP30' => 'IP30',
            'IP40' => 'IP40',
            'IP43' => 'IP43',
            'IP54' => 'IP54',
            'IP65' => 'IP65',
            'IP66' => 'IP66',
            'IP67' => 'IP67'
        ]);

        $crud->setRelation("pixel_pitch", "pixel_pitches", "pitch_code");
        // تنظیمات نمایش
        $crud->setRead();
        $crud->setAdd();
        $crud->setEdit();
        $crud->setDelete();

        // سفارشی‌سازی
        $crud->defaultOrdering('pixel_pitch', 'asc');
        $crud->defaultOrdering('environment', 'asc');

        // فرمت‌سازی ستون‌ها
        $crud->callbackColumn('price_irr', function ($value, $row) {
            return $value ? number_format($value, 0, '', ',') : 'نامشخص';
        });

        $crud->callbackColumn('environment', function ($value, $row) {
            return $value == 'indoor' ? ' ایندور' : ' اوت‌دور';
        });



        $crud->callbackColumn('pixels_x', function ($value, $row) {
            return number_format($value);
        });

        $crud->callbackColumn('pixels_y', function ($value, $row) {
            return number_format($value);
        });

        $crud->callbackColumn('module_width', function ($value, $row) {
            return number_format($value) . ' mm';
        });

        $crud->callbackColumn('module_height', function ($value, $row) {
            return number_format($value) . ' mm';
        });

        $crud->callbackColumn('power_consumption', function ($value, $row) {
            return $value ? number_format($value) . ' W' : '-';
        });

        $crud->callbackColumn('brightness', function ($value, $row) {
            return $value ? number_format($value) . ' nits' : '-';
        });

        $crud->callbackColumn('refresh_rate', function ($value, $row) {
            return $value ? number_format($value) . ' Hz' : '-';
        });

        // دکمه مدیریت قیمت‌ها
        $crud->setActionButton('مدیریت قیمت', 'glyphicon glyphicon-usd', function ($row) {
            return base_url('products/module/prices/' . $row);
        });

        $crud->callbackBeforeUpdate(function ($row) {
            $row->data['price_irr'] = str_replace(',', '', $row->data['price_irr']);
            $row->data['price_buy'] = str_replace(',', '', $row->data['price_buy']);
            return $row;
        });

        $crud->callbackBeforeInsert(function ($row) {
            $row->data['price_irr'] = str_replace(',', '', $row->data['price_irr']);
            $row->data['price_buy'] = str_replace(',', '', $row->data['price_buy']);
            return $row;
        });

        // خروجی
        $output = $crud->render();

        // تنظیم title
        $output->title = "مدیریت ماژول‌ها";

        // نمایش با template شما
        echo view('parts/header');
        echo view('parts/side');
        echo view('parts/crud', (array)$output);
        return view('parts/footer');
    }

    /**
     * نمایش و مدیریت قیمت‌های یک ماژول
     */
    public function prices($moduleId)
    {
        $crud = new GroceryCrud();

        $crud->setLanguage("Persian");
        $crud->setTheme('bootstrap');
        $crud->setTable('module_prices');
        $crud->setSubject('قیمت ماژول', 'قیمت‌های ماژول');

        // فیلتر بر اساس module_id
        $crud->where('module_prices.module_id', $moduleId);

        // ستون‌های قابل نمایش
        $crud->columns([
            'module_prices.id',
            'module_prices.price_irr',
            'module_prices.effective_date',
            'module_prices.created_by'
        ]);

        // فیلدهای قابل ویرایش
        $crud->fields([
            'module_id',
            'price_irr',
            'effective_date',
            'created_by'
        ]);

        // مخفی کردن module_id (مقدار ثابت)
        $crud->fieldType('module_id', 'hidden');
        // $crud->callbackAddForm(function ($data) use ($moduleId) {
        //     $data['module_id'] = $moduleId;
        //     return $data;
        // });

        // تنظیم برچسب‌ها
        $crud->displayAs('module_prices.id', "شناسه");
        $crud->displayAs('module_prices.price_irr', "قیمت (ریال)");
        $crud->displayAs('module_prices.effective_date', "تاریخ اعتبار");
        $crud->displayAs('module_prices.created_by', "ثبت کننده");

        // اعتبارسنجی
        // $crud->setRules([
        //     'price_irr' => 'required|numeric|greater_than[0]',
        //     'effective_date' => 'required'
        // ]);

        // تنظیمات
        $crud->setRead();
        $crud->setAdd();
        $crud->setEdit();
        $crud->setDelete();

        // سفارشی‌سازی
        $crud->defaultOrdering('module_prices.effective_date', 'desc');

        // فرمت‌سازی
        $crud->callbackColumn('price_irr', function ($value, $row) {
            return $value ? number_format($value, 0, '', ',') : 'نامشخص';
        });

        // $crud->callbackColumn('module_prices.effective_date', function ($value, $row) {
        //     return verta($value)->format('Y/m/d');
        // });

        $output = $crud->render();
        $output->title = "مدیریت قیمت‌های ماژول";

        echo view('parts/header');
        echo view('parts/side');
        echo view('parts/crud', (array)$output);
        return view('parts/footer');
    }
}
