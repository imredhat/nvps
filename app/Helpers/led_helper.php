<?php
// app/Helpers/led_helper.php

if (!function_exists('format_price')) {
    function format_price($price)
    {
        return number_format($price, 0, '', ',') . ' تومان';
    }
}

if (!function_exists('calculate_aspect_ratio')) {
    function calculate_aspect_ratio($width, $height)
    {
        $gcd = function($a, $b) use (&$gcd) {
            return $b ? $gcd($b, $a % $b) : $a;
        };
        
        $divisor = $gcd($width, $height);
        return ($width / $divisor) . ':' . ($height / $divisor);
    }
}

if (!function_exists('pixel_pitch_to_mm')) {
    function pixel_pitch_to_mm($pixel_pitch)
    {
        return (float) str_replace('P', '', $pixel_pitch);
    }
}

if (!function_exists('generate_project_code')) {
    function generate_project_code()
    {
        $date = date('Ymd');
        $model = new \App\Models\ProjectModel();
        
        $lastProject = $model->select('project_code')
                            ->like('project_code', "LED-{$date}", 'after')
                            ->orderBy('id', 'DESC')
                            ->first();
        
        if ($lastProject) {
            $lastNumber = (int)substr($lastProject['project_code'], -3);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }
        
        return "LED-{$date}-{$newNumber}";
    }
}

if (!function_exists('calculate_power_consumption')) {
    function calculate_power_consumption($totalModules, $modulePower, $powerFactor = 0.8)
    {
        $totalPower = $totalModules * $modulePower;
        $actualPower = $totalPower * $powerFactor;
        
        return [
            'total_power_watt' => $totalPower,
            'actual_power_watt' => $actualPower,
            'power_per_m2' => $totalPower / 10 // تخمینی
        ];
    }
}

if (!function_exists('iran_currency')) {
    function iran_currency($amount)
    {
        $negative = $amount < 0;
        $amount = abs($amount);
        
        $units = ['', 'هزار', 'میلیون', 'میلیارد', 'تریلیون'];
        $unitIndex = 0;
        
        while ($amount >= 1000 && $unitIndex < count($units) - 1) {
            $amount /= 1000;
            $unitIndex++;
        }
        
        return ($negative ? 'منفی ' : '') . 
               round($amount, 2) . ' ' . 
               $units[$unitIndex] . ' تومان';
    }
}