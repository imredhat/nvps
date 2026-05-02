<?php
// app/Controllers/SettingsController.php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\GroceryCrud;

class Settings extends BaseController
{
    public function index()
    {
        return view('settings');
    }

    public function All()
    {
        $crud = new GroceryCrud();

        $crud->setLanguage("Persian");
        $crud->setTheme('bootstrap');
        $crud->setTable('tbl_finance');
        $crud->setSubject('آیتم مالی', 'آیتم مالی');

        // ستون‌های قابل نمایش در لیست
        $crud->columns([
            'id',
            'setting_key',
            'label',
            'setting_value',
            'setting_type',
            'group',
            'sort_order'
        ]);

        // فیلدهای قابل ویرایش
        $crud->fields([
            'setting_key',
            'setting_value',
            'setting_type',
            'group',
            'label',
            'description',
            'options',
            'sort_order'
        ]);

        // فیلتر بر اساس سیستمی بودن یا نبودن
        // $crud->where('is_system', '0'); // فقط تنظیمات غیرسیستمی رو نشون بده

        // تنظیم برچسب‌های فارسی
        $crud->displayAs('id', "شناسه");
        $crud->displayAs('setting_key', "کلید تنظیم");
        $crud->displayAs('setting_value', "مقدار");
        $crud->displayAs('setting_type', "نوع داده");
        $crud->displayAs('group', "گروه");
        $crud->displayAs('label', "عنوان");
        $crud->displayAs('description', "توضیحات");
        $crud->displayAs('options', "گزینه‌ها (JSON)");
        $crud->displayAs('is_system', "سیستمی");
        $crud->displayAs('sort_order', "ترتیب");
        $crud->displayAs('created_at', "تاریخ ایجاد");
        $crud->displayAs('updated_at', "تاریخ بروزرسانی");

        // تنظیم نوع فیلدها
        $crud->fieldType('setting_type', 'dropdown', [
            'string' => 'متن',
            'integer' => 'عدد صحیح',
            'float' => 'درصد',
            'boolean' => 'بولی (true/false)',
            'json' => 'JSON',
            'array' => 'آرایه'
        ]);

        $crud->fieldType('is_system', 'dropdown', [
            '0' => '❌ غیرسیستمی',
            '1' => '⚠️ سیستمی'
        ]);

        $crud->fieldType('group', 'dropdown', [
            'profit' => '💰 سود',
            'tax' => '🧾 مالیات',
            'edare' => '🔧 اداری',
            'general' => '🔧 عمومی'
        ]);

        // اعتبارسنجی
        // $crud->setRules([
        //     'setting_key' => 'required|min_length[3]|max_length[100]',
        //     'setting_value' => 'required',
        //     'group' => 'required',
        //     'label' => 'required'
        // ]);

        // تنظیمات نمایش


        $crud->callbackColumn('setting_type', function ($value, $row) {
            $types = [
                'string' => '📝 متن',
                'integer' => '🔢 عدد',
                'float' => '⚖️ درصد',
                'boolean' => '✅ بولی',
                'json' => '📊 JSON',
                'array' => '📋 آرایه'
            ];
            return $types[$value] ?? $value;
        });

        $crud->callbackColumn('group', function ($value, $row) {
            $groups = [
                'profit' => '💰 سود',
                'tax' => '🧾 مالیات',
                'material' => '📦 متریال',
                'power' => '⚡ پاور',
                'general' => '🔧 عمومی'
            ];
            return $groups[$value] ?? $value;
        });

        // جستجو
        $crud->setSubject('تنظیم', 'تنظیمات');
        // $crud->setRelation('group', 'settings', 'group');

        // فیلتر
        // $crud->Where('group IS NOT NULL');


        // سفارشی‌سازی
        // $crud-> order_by ('sort_order', 'asc');
        // $crud->order_by('settings.group', 'asc'); // ⚠️ اصلاح


        // سفارشی‌سازی
        // $crud->order_by('sort_order', 'asc');
        // $crud->order_by('group', 'asc');

        // دکمه‌های اضافی
        // $crud->addButton('کپی', 'duplicate', 'glyphicon glyphicon-copy', function ($row) {
        //     return base_url('settings/duplicate/' . $row->id);
        // });

        // خروجی
        $output = $crud->render();
        $output->title = "تنظیمات";


        echo view('parts/header');
        echo view('parts/side');
        echo view('parts/crud', (array)$output);
        return view('parts/footer');
    }

    /**
     * متد کپی تنظیمات
     */
    public function duplicate($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('settings');

        // دریافت رکورد اصلی
        $original = $builder->where('id', $id)->get()->getRowArray();

        if ($original) {
            unset($original['id']);
            unset($original['created_at']);
            unset($original['updated_at']);

            $original['setting_key'] = $original['setting_key'] . '_copy_' . time();
            $original['is_system'] = 0;
            $original['created_at'] = date('Y-m-d H:i:s');

            $builder->insert($original);

            session()->setFlashdata('success', '✅ تنظیمات با موفقیت کپی شد.');
        }

        return redirect()->to('/settings');
    }

    /**
     * متد خروجی JSON
     */
    public function export()
    {
        $db = \Config\Database::connect();
        $settings = $db->table('settings')->get()->getResultArray();

        $export = [
            'type' => 'header',
            'version' => '5.1.3',
            'comment' => 'Export from LED Calculator',
            'data' => $settings
        ];

        $this->response->setHeader('Content-Type', 'application/json');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="settings_export.json"');

        return $this->response->setJSON($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * متد ریست کش تنظیمات
     */
    public function clearCache()
    {
        $cache = \Config\Services::cache();
        $cache->delete('led_settings_all');

        session()->setFlashdata('success', '✅ کش تنظیمات با موفقیت پاک شد.');

        return redirect()->to('/settings');
    }
}
