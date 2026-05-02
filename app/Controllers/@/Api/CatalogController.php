<?php
// app/Controllers/Api/CatalogController.php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ModuleCatalogModel;
use App\Models\PowerCatalogModel;
use App\Models\ReceiverCatalogModel;
use App\Models\GeneralMaterialsModel;
use App\Models\PixelPitchModel;
use App\Models\EnvironmentModel;
use App\Models\ProjectStatusModel;
use App\Models\AspectRatioModel;
use App\Models\ModulePricesModel;

class CatalogController extends ResourceController
{
    use ResponseTrait;

    protected $format = 'json';

    /**
     * =====================================================
     * ماژول‌ها
     * =====================================================
     */

    /**
     * دریافت لیست تمام ماژول‌ها با فیلتر
     * GET /api/v1/catalog/modules
     */
    public function modules()
    {
        try {
            $ModuleModel = new \App\Models\ModuleCatalogModel();
            
            $modules = $ModuleModel
                                ->orderBy('pixel_pitch', 'ASC')
                                ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $modules
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * =====================================================
     * پروسسور ها
     * =====================================================
     */

    /**
     * دریافت لیست تمام ماژول‌ها با فیلتر
     * GET /api/v1/catalog/processor
     */
    public function processors()
    {
        try {
            $ProcessorModel = new \App\Models\ProcessorModel();
            
            $processors = $ProcessorModel
                                ->orderBy('brand', 'ASC')
                                ->findAll();
            
            return $this->respond([ 
                'status' => 'success',
                'data' => $processors
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function controllers()
    {
        try {
            $ProcessorModel = new \App\Models\ProcessorModel();
            
            $controllers = $ProcessorModel
                                ->getControllers();            
            return $this->respond([ 
                'status' => 'success',
                'data' => $controllers
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * دریافت یک ماژول با جزئیات کامل
     * GET /api/v1/catalog/modules/:id
     */
    public function module($id)
    {
        try {
            $moduleModel = new ModuleCatalogModel();
            
            $module = $moduleModel->select('
                module_catalog.*,
                module_prices.price_irr as current_price,
                module_prices.effective_date as last_price_date
            ')
            ->join('module_prices', 'module_prices.module_id = module_catalog.id AND module_prices.effective_date = (
                SELECT MAX(effective_date) FROM module_prices mp 
                WHERE mp.module_id = module_catalog.id
            )', 'left')
            ->where('module_catalog.id', $id)
            ->first();
            
            if (!$module) {
                return $this->failNotFound('ماژول مورد نظر یافت نشد');
            }
            
            // دریافت تمام تاریخچه قیمت
            $priceModel = new ModulePricesModel();
            $priceHistory = $priceModel->where('module_id', $id)
                                      ->orderBy('effective_date', 'DESC')
                                      ->findAll();
            
            // دریافت پروژه‌های استفاده کننده از این ماژول
            $projectModel = new \App\Models\ProjectSpecsModel();
            $projects = $projectModel->select('
                projects.id,
                projects.project_code,
                projects.project_name,
                projects.status,
                projects.created_at
            ')
            ->join('projects', 'projects.id = project_specs.project_id')
            ->where('project_specs.selected_module_id', $id)
            ->orderBy('projects.created_at', 'DESC')
            ->limit(10)
            ->findAll();
            
            $module['price_history'] = $priceHistory;
            $module['projects'] = $projects;
            
            return $this->respond([
                'status' => 'success',
                'data' => $module
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ایجاد ماژول جدید
     * POST /api/v1/catalog/modules
     */
    public function createModule()
    {
        $rules = [
            'module_code' => 'required|is_unique[module_catalog.module_code]',
            'name' => 'required',
            'environment' => 'required',
            'pixel_pitch' => 'required',
            'pixels_x' => 'required|integer',
            'pixels_y' => 'required|integer',
            'module_width' => 'required|integer',
            'module_height' => 'required|integer',
            'price_irr' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        try {
            $moduleModel = new ModuleCatalogModel();
            $priceModel = new ModulePricesModel();
            
            $db = \Config\Database::connect();
            $db->transStart();
            
            // درج ماژول
            $moduleData = [
                'module_code' => $this->request->getPost('module_code'),
                'name' => $this->request->getPost('name'),
                'environment' => $this->request->getPost('environment'),
                'pixel_pitch' => $this->request->getPost('pixel_pitch'),
                'smd_type' => $this->request->getPost('smd_type'),
                'pixels_x' => $this->request->getPost('pixels_x'),
                'pixels_y' => $this->request->getPost('pixels_y'),
                'module_width' => $this->request->getPost('module_width'),
                'module_height' => $this->request->getPost('module_height'),
                'power_consumption' => $this->request->getPost('power_consumption'),
                'brightness' => $this->request->getPost('brightness'),
                'refresh_rate' => $this->request->getPost('refresh_rate'),
                'ip_rating' => $this->request->getPost('ip_rating'),
                'warranty_months' => $this->request->getPost('warranty_months') ?? 12,
                'is_active' => true
            ];
            
            $moduleId = $moduleModel->insert($moduleData);
            
            // درج قیمت اولیه
            $priceModel->insert([
                'module_id' => $moduleId,
                'price_irr' => $this->request->getPost('price_irr'),
                'effective_date' => date('Y-m-d'),
                'created_by' => $this->request->getPost('created_by') ?? 'system'
            ]);
            
            $db->transComplete();
            
            return $this->respond([
                'status' => 'success',
                'message' => 'ماژول با موفقیت ایجاد شد',
                'data' => ['id' => $moduleId]
            ], 201);
            
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * بروزرسانی قیمت ماژول
     * POST /api/v1/catalog/modules/:id/update-price
     */
    public function updateModulePrice($id)
    {
        $rules = [
            'price_irr' => 'required|numeric',
            'effective_date' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        try {
            $priceModel = new ModulePricesModel();
            
            $data = [
                'module_id' => $id,
                'price_irr' => $this->request->getPost('price_irr'),
                'effective_date' => $this->request->getPost('effective_date'),
                'created_by' => $this->request->getPost('created_by') ?? 'system'
            ];
            
            $priceModel->insert($data);
            
            // پاک کردن کش
            $cache = \Config\Services::cache();
            $cache->delete('module_price_' . $id);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'قیمت ماژول با موفقیت بروزرسانی شد'
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * پاورها
     * =====================================================
     */

    /**
     * دریافت لیست پاورها
     * GET /api/v1/catalog/powers
     */
    public function powers()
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
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * دریافت یک پاور
     * GET /api/v1/catalog/powers/:id
     */
    public function power($id)
    {
        try {
            $powerModel = new PowerCatalogModel();
            $power = $powerModel->find($id);
            
            if (!$power) {
                return $this->failNotFound('پاور مورد نظر یافت نشد');
            }
            
            return $this->respond([
                'status' => 'success',
                'data' => $power
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ایجاد پاور جدید
     * POST /api/v1/catalog/powers
     */
    public function createPower()
    {
        $rules = [
            'power_code' => 'required|is_unique[power_catalog.power_code]',
            'name' => 'required',
            'type' => 'required',
            'wattage' => 'required|integer',
            'modules_per_power' => 'required|integer',
            'price_irr' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        try {
            $powerModel = new PowerCatalogModel();
            
            $data = [
                'power_code' => $this->request->getPost('power_code'),
                'name' => $this->request->getPost('name'),
                'type' => $this->request->getPost('type'),
                'wattage' => $this->request->getPost('wattage'),
                'modules_per_power' => $this->request->getPost('modules_per_power'),
                'price_irr' => $this->request->getPost('price_irr'),
                'is_active' => true
            ];
            
            $powerId = $powerModel->insert($data);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'پاور با موفقیت ایجاد شد',
                'data' => ['id' => $powerId]
            ], 201);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * رسیور کارت‌ها
     * =====================================================
     */

    /**
     * دریافت لیست رسیورها
     * GET /api/v1/catalog/receivers
     */
    public function receivers()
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
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * دریافت یک رسیور
     * GET /api/v1/catalog/receivers/:id
     */
    public function receiver($id)
    {
        try {
            $receiverModel = new ReceiverCatalogModel();
            $receiver = $receiverModel->find($id);
            
            if (!$receiver) {
                return $this->failNotFound('رسیور مورد نظر یافت نشد');
            }
            
            return $this->respond([
                'status' => 'success',
                'data' => $receiver
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * متریال عمومی
     * =====================================================
     */

    /**
     * دریافت لیست متریال عمومی
     * GET /api/v1/catalog/materials
     */
    public function materials()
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
            
            // گروه‌بندی بر اساس دسته‌بندی
            $grouped = [];
            foreach ($materials as $material) {
                $grouped[$material['category']][] = $material;
            }
            
            return $this->respond([
                'status' => 'success',
                'data' => $materials,
                'grouped' => $grouped,
                'categories' => array_keys($grouped)
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * دریافت متریال بر اساس دسته‌بندی
     * GET /api/v1/catalog/materials/category/:category
     */
    public function materialsByCategory($category)
    {
        try {
            $materialModel = new GeneralMaterialsModel();
            
            $materials = $materialModel->where('category', $category)
                                      ->where('is_active', true)
                                      ->orderBy('name', 'ASC')
                                      ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'category' => $category,
                'data' => $materials
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * دریافت یک متریال
     * GET /api/v1/catalog/materials/:id
     */
    public function material($id)
    {
        try {
            $materialModel = new GeneralMaterialsModel();
            $material = $materialModel->find($id);
            
            if (!$material) {
                return $this->failNotFound('متریال مورد نظر یافت نشد');
            }
            
            return $this->respond([
                'status' => 'success',
                'data' => $material
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * پیکسل پیچ‌ها
     * =====================================================
     */

    /**
     * دریافت لیست پیکسل پیچ‌ها
     * GET /api/v1/catalog/pixel-pitches
     */
    public function pixelPitches()
    {
        try {
            $pitchModel = new PixelPitchModel();
            
            $isFine = $this->request->getGet('is_fine');
            $category = $this->request->getGet('category');
            $isActive = $this->request->getGet('is_active') ?? true;
            
            $query = $pitchModel->where('is_active', $isActive);
            
            if ($isFine !== null) {
                $query->where('is_fine_pitch', $isFine);
            }
            
            if ($category) {
                $query->where('category', $category);
            }
            
            $pitches = $query->orderBy('pitch_value', 'ASC')
                            ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $pitches
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * دریافت پیکسل پیچ‌های فاین
     * GET /api/v1/catalog/pixel-pitches/fine
     */
    public function finePitches()
    {
        try {
            $pitchModel = new PixelPitchModel();
            
            $pitches = $pitchModel->where('is_fine_pitch', true)
                                  ->where('is_active', true)
                                  ->orderBy('pitch_value', 'ASC')
                                  ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $pitches
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * انواع محیط
     * =====================================================
     */

    /**
     * دریافت لیست محیط‌ها
     * GET /api/v1/catalog/environments
     */
    public function environments()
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
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * وضعیت‌های پروژه
     * =====================================================
     */

    /**
     * دریافت لیست وضعیت‌های پروژه
     * GET /api/v1/catalog/project-statuses
     */
    public function projectStatuses()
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
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * نسبت‌های ابعاد
     * =====================================================
     */

    /**
     * دریافت لیست نسبت‌های ابعاد
     * GET /api/v1/catalog/aspect-ratios
     */
    public function aspectRatios()
    {
        try {
            $ratioModel = new AspectRatioModel();
            
            $isActive = $this->request->getGet('is_active') ?? true;
            
            $ratios = $ratioModel->where('is_active', $isActive)
                                ->orderBy('sort_order', 'ASC')
                                ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $ratios
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * برندهای کنترلر
     * =====================================================
     */

    /**
     * دریافت لیست برندهای کنترلر
     * GET /api/v1/catalog/controller-brands
     */
    public function controllerBrands()
    {
        try {
            $brandModel = new \App\Models\ControllerBrandModel();
            
            $brands = $brandModel->where('is_active', true)
                                ->orderBy('name', 'ASC')
                                ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $brands
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * دیتاشیت کامل کاتالوگ
     * =====================================================
     */

    /**
     * دریافت همه کاتالوگ‌ها به صورت یکجا
     * GET /api/v1/catalog/all
     */
    public function getAllCatalogs()
    {
        try {
            $cache = \Config\Services::cache();
            $cacheKey = 'catalog_all_data';
            
            if ($cached = $cache->get($cacheKey)) {
                return $this->respond([
                    'status' => 'success',
                    'from_cache' => true,
                    'data' => $cached
                ]);
            }
            
            $moduleModel = new ModuleCatalogModel();
            $powerModel = new PowerCatalogModel();
            $receiverModel = new ReceiverCatalogModel();
            $materialModel = new GeneralMaterialsModel();
            $pitchModel = new PixelPitchModel();
            $envModel = new EnvironmentModel();
            $statusModel = new ProjectStatusModel();
            $ratioModel = new AspectRatioModel();
            
            $data = [
                'modules' => [
                    'indoor' => $moduleModel->getModulesByEnvironment('indoor'),
                    'outdoor' => $moduleModel->getModulesByEnvironment('outdoor')
                ],
                'powers' => [
                    'indoor' => $powerModel->where('type', 'indoor')->where('is_active', true)->findAll(),
                    'outdoor' => $powerModel->where('type', 'outdoor')->where('is_active', true)->findAll(),
                    'fine_pitch' => $powerModel->where('type', 'fine_pitch')->where('is_active', true)->findAll()
                ],
                'receivers' => $receiverModel->where('is_active', true)->findAll(),
                'materials' => $materialModel->where('is_active', true)->findAll(),
                'pixel_pitches' => $pitchModel->where('is_active', true)->findAll(),
                'environments' => $envModel->where('is_active', true)->findAll(),
                'project_statuses' => $statusModel->where('is_active', true)->findAll(),
                'aspect_ratios' => $ratioModel->where('is_active', true)->findAll(),
                'last_update' => date('Y-m-d H:i:s')
            ];
            
            // کش به مدت 1 ساعت
            $cache->save($cacheKey, $data, 3600);
            
            return $this->respond([
                'status' => 'success',
                'from_cache' => false,
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * اکسل/خروجی
     * =====================================================
     */

    /**
     * خروجی اکسل ماژول‌ها
     * GET /api/v1/catalog/export/modules
     */
    public function exportModules()
    {
        try {
            $moduleModel = new ModuleCatalogModel();
            
            $modules = $moduleModel->select('
                module_catalog.*,
                module_prices.price_irr as current_price
            ')
            ->join('module_prices', 'module_prices.module_id = module_catalog.id AND module_prices.effective_date = (
                SELECT MAX(effective_date) FROM module_prices mp 
                WHERE mp.module_id = module_catalog.id
            )', 'left')
            ->where('module_catalog.is_active', true)
            ->orderBy('module_catalog.environment', 'ASC')
            ->orderBy('module_catalog.pixel_pitch', 'ASC')
            ->findAll();
            
            // TODO: Generate Excel file
            
            return $this->respond([
                'status' => 'success',
                'data' => $modules
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


     /**
     * =====================================================
     * برندهای کنترلر
     * =====================================================
     */

    /**
     * دریافت لیست کابینت ها
     * GET /api/v1/catalog/cabinet
     */
    public function cabinet()
    {
        try {
            $CabinetModel = new \App\Models\CabinetModel();
            
            $cabinets = $CabinetModel->where('is_active', true)
                                ->orderBy('cabinet_code', 'ASC')
                                ->findAll();
            
            return $this->respond([
                'status' => 'success',
                'data' => $cabinets
            ]);
            
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }





}