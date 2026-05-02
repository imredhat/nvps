<?php
// app/Controllers/Products/Processor.php
namespace App\Controllers\Products;

use App\Controllers\BaseController;
use App\Libraries\GroceryCrud;

class Processors extends BaseController
{
    public function All()
    {
        $crud = new GroceryCrud();

        $crud->setLanguage("Persian");
        $crud->setTheme('bootstrap');
        $crud->setTable('processor_catalog');
        $crud->setSubject('پردازنده', 'پردازنده‌ها');

        // ستون‌های قابل نمایش در لیست
        $crud->columns([
            'id',
            'processor_code',
            'model',
            'brand',
            'network_ports',
            'max_pixels',
            'max_width',
            'max_height',
            'price_irr',
        ]);

        // فیلدهای قابل ویرایش
        $crud->fields([
            'processor_code',
            'model',
            'brand',
            'type',
            'network_ports',
            'max_pixels',
            'max_width',
            'max_height',
            'max_fps',
            'input_interfaces',
            'output_interfaces',
            'power_consumption',
            'audio_support',
            'hdcp_support',
            'genlock_support',
            'networking',
            'price_irr',
            'warranty_months',
            'description',
            'is_active'
        ]);

        // تنظیم برچسب‌های فارسی
        $crud->displayAs('id', "شناسه");
        $crud->displayAs('processor_code', "کد پردازنده");
        $crud->displayAs('model', "مدل");
        $crud->displayAs('brand', "برند");
        $crud->displayAs('type', "نوع");
        $crud->displayAs('network_ports', "تعداد پورت شبکه");
        $crud->displayAs('max_pixels', "حداکثر پیکسل قابل پشتیبانی");
        $crud->displayAs('max_width', "حداکثر عرض (پیکسل)");
        $crud->displayAs('max_height', "حداکثر ارتفاع (پیکسل)");
        $crud->displayAs('max_fps', "حداکثر فریم بر ثانیه");
        $crud->displayAs('input_interfaces', "ورودی‌ها");
        $crud->displayAs('output_interfaces', "خروجی‌ها");
        $crud->displayAs('power_consumption', "مصرف برق (وات)");
        $crud->displayAs('audio_support', "پشتیبانی از صدا");
        $crud->displayAs('hdcp_support', "پشتیبانی از HDCP");
        $crud->displayAs('genlock_support', "پشتیبانی از Genlock");
        $crud->displayAs('networking', "نوع شبکه");
        $crud->displayAs('price_irr', "قیمت (ریال)");
        $crud->displayAs('warranty_months', "گارانتی (ماه)");
        $crud->displayAs('description', "توضیحات");
        $crud->displayAs('is_active', "فعال");
        $crud->displayAs('created_by', "ایجاد کننده");
        $crud->displayAs('updated_by', "بروزرسانی کننده");
        $crud->displayAs('created_at', "تاریخ ایجاد");
        $crud->displayAs('updated_at', "تاریخ بروزرسانی");

        // تنظیم نوع فیلدها
        $crud->fieldType('type', 'dropdown', [
            'sending_card' => 'کارت ارسال',
            'video_processor' => 'پردازنده ویدئو',
            'receiving_card' => 'کارت دریافت',
            'box_player' => 'باکس پلیر'
        ]);

        $crud->fieldType('brand', 'dropdown', [
            'Nova' => 'Nova',
            'Huidu' => 'Huidu',
            'Brompton' => 'Brompton',
            'Colorlight' => 'Colorlight',
            'Linsn' => 'Linsn',
            'other' => 'سایر'
        ]);

        $crud->fieldType('audio_support', 'dropdown', [
            '0' => 'ندارد',
            '1' => 'دارد'
        ]);

        $crud->fieldType('hdcp_support', 'dropdown', [
            '0' => 'ندارد',
            '1' => 'دارد'
        ]);

        $crud->fieldType('genlock_support', 'dropdown', [
            '0' => 'ندارد',
            '1' => 'دارد'
        ]);

        $crud->fieldType('is_active', 'dropdown', [
            '1' => 'فعال',
            '0' => 'غیرفعال'
        ]);

        $crud->fieldType('input_interfaces', 'multiselect', [
            'HDMI' => 'HDMI',
            'HDMI 1.4' => 'HDMI 1.4',
            'HDMI 2.0' => 'HDMI 2.0',
            'DVI' => 'DVI',
            'DP' => 'DisplayPort',
            'USB' => 'USB',
            'SDI' => 'SDI',
            'SDI x2' => 'SDI x2',
            'SDI x4' => 'SDI x4',
            'Fiber' => 'فیبر نوری',
            'Audio' => 'صدا'
        ]);

        $crud->fieldType('output_interfaces', 'multiselect', [
            'Ethernet' => 'Ethernet',
            'Ethernet x4' => 'Ethernet x4',
            'Ethernet x6' => 'Ethernet x6',
            'Ethernet x8' => 'Ethernet x8',
            'Ethernet x10' => 'Ethernet x10',
            'Ethernet x12' => 'Ethernet x12',
            'Ethernet x16' => 'Ethernet x16',
            'Ethernet x24' => 'Ethernet x24',
            'Ethernet x32' => 'Ethernet x32',
            'Ethernet x40' => 'Ethernet x40',
            'Fiber' => 'فیبر نوری',
            'Fiber x2' => 'فیبر نوری x2',
            'Fiber x4' => 'فیبر نوری x4'
        ]);

        $crud->fieldType('networking', 'dropdown', [
            'Ethernet' => 'Ethernet',
            'Fiber' => 'فیبر نوری',
            'Ethernet, Fiber' => 'Ethernet و فیبر نوری'
        ]);

        // تنظیمات نمایش
        $crud->setRead();
        $crud->setAdd();
        $crud->setEdit();
        $crud->setDelete();

        // سفارشی‌سازی مرتب‌سازی
        $crud->defaultOrdering('brand', 'asc');
        $crud->defaultOrdering('model', 'asc');

        // فرمت‌سازی ستون‌ها
        $crud->callbackColumn('price_irr', function ($value, $row) {
            return $value ? number_format($value, 0, '', ',') : 'نامشخص';
        });

        $crud->callbackColumn('type', function ($value, $row) {
            $types = [
                'sending_card' => 'کارت ارسال',
                'video_processor' => 'پردازنده ویدئو',
                'receiving_card' => 'کارت دریافت'
            ];
            return isset($types[$value]) ? $types[$value] : $value;
        });

        $crud->callbackColumn('max_pixels', function ($value, $row) {
            return $value ? number_format($value) : '-';
        });

        $crud->callbackColumn('max_width', function ($value, $row) {
            return $value ? number_format($value) . ' px' : '-';
        });

        $crud->callbackColumn('max_height', function ($value, $row) {
            return $value ? number_format($value) . ' px' : '-';
        });

        $crud->callbackColumn('power_consumption', function ($value, $row) {
            return $value ? number_format($value) . ' W' : '-';
        });

        $crud->callbackColumn('audio_support', function ($value, $row) {
            return $value ? '<span class="badge badge-success">دارد</span>' : '<span class="badge badge-secondary">ندارد</span>';
        });

        $crud->callbackColumn('hdcp_support', function ($value, $row) {
            return $value ? '<span class="badge badge-success">دارد</span>' : '<span class="badge badge-secondary">ندارد</span>';
        });

        $crud->callbackColumn('genlock_support', function ($value, $row) {
            return $value ? '<span class="badge badge-success">دارد</span>' : '<span class="badge badge-secondary">ندارد</span>';
        });

        $crud->callbackColumn('is_active', function ($value, $row) {
            return $value ? '<span class="badge badge-success">فعال</span>' : '<span class="badge badge-danger">غیرفعال</span>';
        });

        $crud->callbackColumn('input_interfaces', function ($value, $row) {
            if (!$value) return '-';
            $interfaces = explode(',', $value);
            $badges = '';
            foreach ($interfaces as $interface) {
                $badges .= '<span class="badge badge-info mr-1">' . trim($interface) . '</span>';
            }
            return $badges;
        });

        $crud->callbackColumn('output_interfaces', function ($value, $row) {
            if (!$value) return '-';
            $interfaces = explode(',', $value);
            $badges = '';
            foreach ($interfaces as $interface) {
                $badges .= '<span class="badge badge-primary mr-1">' . trim($interface) . '</span>';
            }
            return $badges;
        });



        // خروجی
        $output = $crud->render();

        // تنظیم title
        $output->title = "مدیریت پردازنده‌ها";

        // نمایش با template شما
        echo view('parts/header');
        echo view('parts/side');
        echo view('parts/crud', (array)$output);
        return view('parts/footer');
    }
}
