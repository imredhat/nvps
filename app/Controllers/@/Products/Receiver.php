<?php
// app/Controllers/ReceiverController.php
namespace App\Controllers\Products;

use App\Controllers\BaseController;
use App\Libraries\GroceryCrud;

class Receiver extends BaseController
{
    public function index()
    {
        return view('receiver');
    }

    public function All()
    {
        $crud = new GroceryCrud();

        $crud->setLanguage("Persian");
        $crud->setTheme('bootstrap');
        $crud->setTable('receiver_catalog');
        $crud->setSubject('رسیور', 'رسیورها');
        $crud->defaultOrdering("receiver_catalog.id", "desc");

        // ستون‌های قابل نمایش در لیست
        $crud->columns([
            'id',
            'receiver_code',
            'model',
            'brand',
            'type',
            'max_pixels',
            'max_width',
            'max_height',
            'hubs_count',
            'price_irr',
            'is_active'
        ]);

        // فیلدهای قابل ویرایش
        $crud->fields([
            'receiver_code',
            'model',
            'brand',
            'type',
            'max_pixels',
            'max_width',
            'max_height',
            'max_fps',
            'scan_mode',
            'data_interface',
            'power_consumption',
            'temperature_range',
            'hubs_count',
            'output_ports',
            'price_irr',
            'warranty_months',
            'dimensions',
            'weight',
            'description',
            'is_active'
        ]);

        // تنظیم برچسب‌های فارسی
        $crud->displayAs('id', "شناسه");
        $crud->displayAs('receiver_code', "کد رسیور");
        $crud->displayAs('model', "مدل");
        $crud->displayAs('brand', "برند");
        $crud->displayAs('type', "نوع");
        $crud->displayAs('max_pixels', "حداکثر پیکسل");
        $crud->displayAs('max_width', "حداکثر عرض (پیکسل)");
        $crud->displayAs('max_height', "حداکثر ارتفاع (پیکسل)");
        $crud->displayAs('max_fps', "حداکثر فریم بر ثانیه");
        $crud->displayAs('scan_mode', "حالت اسکن");
        $crud->displayAs('data_interface', "رابط داده");
        $crud->displayAs('power_consumption', "مصرف برق (وات)");
        $crud->displayAs('temperature_range', "محدوده دمای کاری");
        $crud->displayAs('hubs_count', "تعداد خروجی HUB");
        $crud->displayAs('output_ports', "تعداد پورت خروجی");
        $crud->displayAs('price_irr', "قیمت (ریال)");
        $crud->displayAs('warranty_months', "گارانتی (ماه)");
        $crud->displayAs('dimensions', "ابعاد");
        $crud->displayAs('weight', "وزن (kg)");
        $crud->displayAs('description', "توضیحات");
        $crud->displayAs('is_active', "وضعیت");
        $crud->displayAs('created_by', "ایجاد کننده");
        $crud->displayAs('updated_by', "بروزرسانی کننده");
        $crud->displayAs('created_at', "تاریخ ایجاد");
        $crud->displayAs('updated_at', "تاریخ بروزرسانی");

        // تنظیم نوع فیلدها
        $crud->fieldType('brand', 'dropdown', [
            'Nova' => '🎯 Nova',
            'Colorlight' => '🌈 Colorlight',
            'Linsn' => '⚡ Linsn',
            'Huidu' => '🌙 Huidu',
        ]);

        $crud->fieldType('type', 'dropdown', [
            'standard' => '📊 استاندارد',
            'fine_pitch' => '✨ فاین پیچ',
            'outdoor' => '🌳 اوت‌دور',
            'rental' => '🎪 رنتال',
            '3d' => '🎮 سه‌بعدی'
        ]);

        $crud->fieldType('is_active', 'dropdown', [
            '1' => '✅ فعال',
            '0' => '❌ غیرفعال'
        ]);

        $crud->fieldType('scan_mode', 'dropdown', [
            '1/16' => '1/16',
            '1/8' => '1/8',
            '1/4' => '1/4',
            '1/2' => '1/2',
            'static' => 'استاتیک'
        ]);

        $crud->fieldType('data_interface', 'dropdown', [
            'Ethernet' => '🌐 Ethernet',
            'Fiber' => '🔦 فیبر نوری',
            'HDMI' => '📺 HDMI',
            'DP' => '🖥️ DisplayPort',
            'SDI' => '🎥 SDI'
        ]);



        // تنظیمات نمایش
        $crud->setRead();
        $crud->setAdd();
        $crud->setEdit();
        $crud->setDelete();

        // فیلتر
        $crud->where('receiver_catalog.is_active', '1'); // فقط رسیورهای فعال

        // سفارشی‌سازی
        $crud->defaultOrdering('receiver_catalog.brand', 'asc');
        $crud->defaultOrdering('receiver_catalog.max_pixels', 'asc');

        // فرمت‌سازی ستون‌ها
        $crud->callbackColumn('price_irr', function ($value, $row) {
            return $value ? number_format($value, 0, '', ',') : 'نامشخص';
        });

        $crud->callbackColumn('receiver_catalog.max_pixels', function ($value, $row) {
            return number_format($value);
        });

        $crud->callbackColumn('receiver_catalog.is_active', function ($value, $row) {
            return $value == 1 ? '<span class="badge bg-success">✅ فعال</span>' :
                '<span class="badge bg-danger">❌ غیرفعال</span>';
        });

        $crud->callbackColumn('receiver_catalog.brand', function ($value, $row) {
            $brands = [
                'Nova' => '🎯 Nova',
                'Colorlight' => '🌈 Colorlight',
                'Linsn' => '⚡ Linsn',
                'Mooncell' => '🌙 Mooncell',
                'Brompton' => '🇬🇧 Brompton',
                'Magnimage' => '📺 Magnimage'
            ];
            return $brands[$value] ?? $value;
        });

        $crud->callbackColumn('receiver_catalog.type', function ($value, $row) {
            $types = [
                'standard' => '📊 استاندارد',
                'fine_pitch' => '✨ فاین پیچ',
                'outdoor' => '🌳 اوت‌دور',
                'rental' => '🎪 اجاره‌ای',
                '3d' => '🎮 سه‌بعدی'
            ];
            return $types[$value] ?? $value;
        });

        $crud->callbackColumn('receiver_catalog.hubs_count', function ($value, $row) {
            return '<span class="badge bg-info">' . $value . ' پورت</span>';
        });

        $crud->callbackColumn('receiver_catalog.max_width', function ($value, $row) {
            return $value ? number_format($value) . ' px' : '-';
        });

        $crud->callbackColumn('receiver_catalog.max_height', function ($value, $row) {
            return $value ? number_format($value) . ' px' : '-';
        });
        $crud->callbackColumn('price_irr', function ($value, $row) {
            return $value ? number_format($value, 0, '', ',') : 'نامشخص';
        });

        // دکمه‌های اضافی
        // ✅ روش صحیح برای Grocery CRUD جدید
        $crud->setActionButton('کپی', 'glyphicon glyphicon-copy', function ($row) {
            return base_url('products/receiver/duplicate/' . $row);
        });

        $crud->setActionButton('تاریخچه قیمت', 'glyphicon glyphicon-time', function ($row) {
            return base_url('products/receiver/price-history/' . $row);
        });
        // جستجو
        $crud->setSubject('رسیور', 'رسیورها');

        // خروجی
        $output = $crud->render();
        $output->title = "مدیریت رسیور";


        echo view('parts/header');
        echo view('parts/side');
        echo view('parts/crud', (array)$output);
        return view('parts/footer');
    }

    /**
     * کپی رسیور
     */
    public function duplicate($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('receiver_catalog');

        $original = $builder->where('id', $id)->get()->getRowArray();

        if ($original) {
            unset($original['id']);
            unset($original['created_at']);
            unset($original['updated_at']);

            $original['receiver_code'] = $original['receiver_code'] . '_COPY_' . date('Ymd');
            $original['model'] = $original['model'] . ' (کپی)';
            $original['created_at'] = date('Y-m-d H:i:s');

            $builder->insert($original);

            session()->setFlashdata('success', '✅ رسیور با موفقیت کپی شد.');
        }

        return redirect()->to('products/receiver');
    }

    /**
     * تاریخچه قیمت
     */
    public function priceHistory($id)
    {
        $db = \Config\Database::connect();

        // دریافت اطلاعات رسیور
        $receiver = $db->table('receiver_catalog')
            ->where('id', $id)
            ->get()
            ->getRow();

        if (!$receiver) {
            session()->setFlashdata('error', '❌ رسیور مورد نظر یافت نشد.');
            return redirect()->to('/receiver');
        }

        // دریافت تاریخچه قیمت از جدول price_history (اگه وجود داره)
        $history = $db->table('receiver_price_history')
            ->where('receiver_id', $id)
            ->orderBy('changed_at', 'DESC')
            ->get()
            ->getResult();

        $data = [
            'receiver' => $receiver,
            'history' => $history
        ];

        return view('products/receiver_price_history', $data);
    }

    /**
     * خروجی JSON
     */
    public function export()
    {
        $db = \Config\Database::connect();
        $receivers = $db->table('receiver_catalog')->get()->getResultArray();

        $this->response->setHeader('Content-Type', 'application/json');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="receivers_export.json"');

        return $this->response->setJSON($receivers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
