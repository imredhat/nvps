<?php
// app/Controllers/Api/SettingController.php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\SettingModel;
use App\Models\ModuleCatalogModel;
use App\Models\PowerCatalogModel;
use App\Models\ReceiverCatalogModel;
use App\Models\GeneralMaterialsModel;
use App\Models\PixelPitchModel;
use App\Models\EnvironmentModel;
use App\Models\ProjectStatusModel;

class SettingController extends ResourceController
{
    use ResponseTrait;

    protected $format = 'json';

    /**
     * دریافت تمام تنظیمات
     */
    public function getAll()
    {
        try {
            $settingModel = new SettingModel();
            $settings = $settingModel->getAllSettings();
            
            return $this->respond([
                'status' => 'success',
                'data' => $settings
            ]);
            
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * دریافت تنظیمات یک گروه
     */
    public function getGroup($group)
    {
        try {
            $settingModel = new SettingModel();
            $settings = $settingModel->getGroupSettings($group);
            
            return $this->respond([
                'status' => 'success',
                'group' => $group,
                'data' => $settings
            ]);
            
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * بروزرسانی تنظیم
     *
     * امضای متد باید با ResourceController::update($id = null) سازگار باشد،
     * بنابراین پارامتر را $id می‌نامیم و به عنوان کلید تنظیم استفاده می‌کنیم.
     */
    public function update($id = null)
    {
        // در این پروژه از $id به عنوان کلید تنظیم استفاده می‌شود
        $key = $id;

        try {
            $settingModel = new SettingModel();
            $value = $this->request->getPost('value');
            $updatedBy = $this->request->getPost('updated_by') ?? 'system';
            
            $result = $settingModel->updateSetting($key, $value, $updatedBy);
            $settingModel->clearCache();
            
            if ($result) {
                return $this->respond([
                    'status' => 'success',
                    'message' => 'تنظیم با موفقیت بروزرسانی شد',
                    'key' => $key,
                    'value' => $value
                ]);
            }
            
            return $this->fail('خطا در بروزرسانی تنظیم');
            
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * دریافت کاتالوگ ماژول‌ها
     */
    public function getModules()
    {
        try {
            $moduleModel = new ModuleCatalogModel();
            
            $environment = $this->request->getGet('environment');
            $isActive = $this->request->getGet('is_active') ?? true;
            
            if ($environment) {
                $modules = $moduleModel->where('environment', $environment)
                                      ->where('is_active', $isActive)
                                      ->orderBy('pixel_pitch', 'ASC')
                                      ->findAll();
            } else {
                $modules = $moduleModel->where('is_active', $isActive)
                                      ->orderBy('environment', 'ASC')
                                      ->orderBy('pixel_pitch', 'ASC')
                                      ->findAll();
            }
            
            // اضافه کردن قیمت فعلی
            foreach ($modules as &$module) {
                $price = $moduleModel->getModuleWithPrice($module['id']);
                $module['current_price'] = $price['current_price'] ?? 0;
            }
            
            return $this->respond([
                'status' => 'success',
                'count' => count($modules),
                'data' => $modules
            ]);
            
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * دریافت کاتالوگ پاور
     */
    public function getPowers()
    {
        try {
            $powerModel = new PowerCatalogModel();
            
            $type = $this->request->getGet('type');
            $isActive = $this->request->getGet('is_active') ?? true;
            
            $query = $powerModel->where('is_active', $isActive);
            
            if ($type) {
                $query->where('type', $type);
            }
            
            $powers = $query->orderBy('type', 'ASC')
                           ->orderBy('wattage', 'ASC')
                           ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $powers
            ]);
            
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * دریافت کاتالوگ رسیور
     */
    public function getReceivers()
    {
        try {
            $receiverModel = new ReceiverCatalogModel();
            
            $brand = $this->request->getGet('brand');
            $isActive = $this->request->getGet('is_active') ?? true;
            
            $query = $receiverModel->where('is_active', $isActive);
            
            if ($brand) {
                $query->where('brand', $brand);
            }
            
            $receivers = $query->orderBy('brand', 'ASC')
                              ->orderBy('max_pixels', 'ASC')
                              ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $receivers
            ]);
            
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * دریافت متریال عمومی
     */
    public function getMaterials()
    {
        try {
            $materialModel = new GeneralMaterialsModel();
            
            $category = $this->request->getGet('category');
            $isActive = $this->request->getGet('is_active') ?? true;
            
            $query = $materialModel->where('is_active', $isActive);
            
            if ($category) {
                $query->where('category', $category);
            }
            
            $materials = $query->orderBy('category', 'ASC')
                              ->orderBy('name', 'ASC')
                              ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $materials
            ]);
            
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * دریافت پیکسل پیچ‌ها
     */
    public function getPixelPitches()
    {
        try {
            $pitchModel = new PixelPitchModel();
            
            $isFine = $this->request->getGet('is_fine');
            $isActive = $this->request->getGet('is_active') ?? true;
            
            $query = $pitchModel->where('is_active', $isActive);
            
            if ($isFine !== null) {
                $query->where('is_fine_pitch', $isFine);
            }
            
            $pitches = $query->orderBy('pitch_value', 'ASC')
                            ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $pitches
            ]);
            
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * دریافت انواع محیط
     */
    public function getEnvironments()
    {
        try {
            $envModel = new EnvironmentModel();
            
            $isActive = $this->request->getGet('is_active') ?? true;
            
            $environments = $envModel->where('is_active', $isActive)
                                    ->orderBy('sort_order', 'ASC')
                                    ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $environments
            ]);
            
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * دریافت وضعیت‌های پروژه
     */
    public function getProjectStatuses()
    {
        try {
            $statusModel = new ProjectStatusModel();
            
            $isActive = $this->request->getGet('is_active') ?? true;
            
            $statuses = $statusModel->where('is_active', $isActive)
                                   ->orderBy('sort_order', 'ASC')
                                   ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $statuses
            ]);
            
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }
}