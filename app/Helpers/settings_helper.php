<?php
// app/Helpers/settings_helper.php

use App\Models\SettingModel;

if (!function_exists('setting')) {
    /**
     * دریافت مقدار یک تنظیم
     */
    function setting($key, $default = null)
    {
        $settingsModel = new SettingModel();
        return $settingsModel->getSetting($key, $default);
    }
}

if (!function_exists('settings_group')) {
    /**
     * دریافت تنظیمات یک گروه
     */
    function settings_group($group)
    {
        $settingsModel = new SettingModel();
        return $settingsModel->getGroupSettings($group);
    }
}

if (!function_exists('project_status_name')) {
    /**
     * دریافت نام فارسی وضعیت پروژه
     */
    function project_status_name($statusCode)
    {
        $statuses = setting('project_statuses', []);
        return $statuses[$statusCode]['name'] ?? $statusCode;
    }
}

if (!function_exists('environment_name')) {
    /**
     * دریافت نام فارسی محیط
     */
    function environment_name($envCode)
    {
        $environments = setting('environments', []);
        return $environments[$envCode]['name'] ?? $envCode;
    }
}

if (!function_exists('pixel_pitch_name')) {
    /**
     * دریافت نام پیکسل پیچ
     */
    function pixel_pitch_name($pitchCode)
    {
        $pitches = setting('pixel_pitches', []);
        return $pitches[$pitchCode]['pitch_code'] ?? $pitchCode;
    }
}

if (!function_exists('is_fine_pitch')) {
    /**
     * بررسی فاین پیچ بودن
     */
    function is_fine_pitch($pitchCode)
    {
        $pitches = setting('pixel_pitches', []);
        return $pitches[$pitchCode]['is_fine_pitch'] ?? false;
    }
}

if (!function_exists('modules_per_power')) {
    /**
     * دریافت تعداد ماژول به ازای هر پاور
     */
    function modules_per_power($environment, $pixelPitch = null)
    {
        $settings = setting('modules_per_power', []);
        
        if ($pixelPitch && isset($settings[$pixelPitch])) {
            return $settings[$pixelPitch];
        }
        
        if (is_fine_pitch($pixelPitch)) {
            return $settings['fine_pitch_default'] ?? 4;
        }
        
        return $settings[$environment . '_default'] ?? 6;
    }
}

if (!function_exists('format_currency')) {
    /**
     * فرمت قیمت به ریال/تومان
     */
    function format_currency($amount, $unit = 'تومان')
    {
        return number_format($amount, 0, '', ',') . ' ' . $unit;
    }
}

if (!function_exists('calculate_waste_modules')) {
    /**
     * محاسبه ماژول ضایعات
     */
    function calculate_waste_modules($totalModules, $wastePercent = null)
    {
        if ($wastePercent === null) {
            $wastePercent = setting('default_waste_percent', 3);
        }
        
        return ceil($totalModules * $wastePercent / 100);
    }
}

if (!function_exists('calculate_spare_modules')) {
    /**
     * محاسبه ماژول یدکی
     */
    function calculate_spare_modules($totalModules)
    {
        $defaultSpare = setting('default_spare_modules', 2);
        
        if ($totalModules > 100) {
            return ceil($totalModules * 0.02); // 2% برای پروژه‌های بزرگ
        }
        
        return $defaultSpare;
    }
}