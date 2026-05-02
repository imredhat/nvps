<?php
// app/Controllers/Api/Data.php
namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\AspectRatioModel;

class Data extends BaseController
{
    /**
     * دریافت لیست نسبت‌های ابعاد از دیتابیس
     * 
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function getAspectRatios()
    {
        // بارگذاری مدل
        $model = new AspectRatioModel();
        
        // دریافت داده‌ها با فیلتر
        $isActive = $this->request->getGet('is_active') ?? true;
        
        $ratios = $model->where('is_active', $isActive)
                        ->orderBy('sort_order', 'ASC')
                        ->findAll();
        
        // بررسی نتیجه
        if (empty($ratios)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'نسبت ابعادی یافت نشد',
                'data' => []
            ])->setStatusCode(404);
        }
        
        // فرمت‌سازی خروجی
        $formattedRatios = [];
        foreach ($ratios as $ratio) {
            $formattedRatios[] = [
                'id' => $ratio['id'],
                'ratio_code' => $ratio['ratio_code'],
                'name' => $ratio['name'],
                'width_ratio' => $ratio['width_ratio'],
                'height_ratio' => $ratio['height_ratio'],
                'display' => $ratio['ratio_code'] . ' - ' . $ratio['name'],
                'sort_order' => $ratio['sort_order'],
                'is_active' => $ratio['is_active']
            ];
        }
        
        // برگرداندن نتیجه
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'نسبت‌های ابعاد با موفقیت دریافت شدند',
            'data' => $formattedRatios,
            'total' => count($formattedRatios)
        ])->setStatusCode(200);
    }

  
    public function getAspectRatio($id)
    {
        $model = new AspectRatioModel();
        
        $ratio = $model->find($id);
        
        if (!$ratio) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'نسبت ابعاد مورد نظر یافت نشد'
            ])->setStatusCode(404);
        }
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $ratio
        ])->setStatusCode(200);
    }


}