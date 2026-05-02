<?php
// app/Controllers/Api/PriceController.php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ModulePricesModel;
use App\Models\ModuleCatalogModel;

class PriceController extends ResourceController
{
    use ResponseTrait;

    protected $format = 'json';
    protected $priceModel;
    protected $moduleModel;

    public function __construct()
    {
        $this->priceModel = new ModulePricesModel();
        $this->moduleModel = new ModuleCatalogModel();
    }

    /**
     * =====================================================
     * دریافت قیمت جاری یک ماژول
     * GET /api/v1/prices/module/:moduleId/current
     * =====================================================
     */
    public function getCurrentPrice($moduleId)
    {
        try {
            $price = $this->priceModel->getCurrentPrice($moduleId);

            if (!$price) {
                return $this->failNotFound('قیمتی برای این ماژول یافت نشد');
            }

            return $this->respond([
                'status' => 'success',
                'data' => $price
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
     * دریافت تاریخچه قیمت ماژول
     * GET /api/v1/prices/module/:moduleId/history
     * =====================================================
     */
    public function getPriceHistory($moduleId)
    {
        try {
            $limit = $this->request->getGet('limit') ?? 20;
            $page = $this->request->getGet('page') ?? 1;
            $offset = ($page - 1) * $limit;

            $history = $this->priceModel->getPriceHistory($moduleId, $limit, $offset);
            $total = $this->priceModel->where('module_id', $moduleId)->countAllResults();

            return $this->respond([
                'status' => 'success',
                'data' => $history,
                'pagination' => [
                    'total' => $total,
                    'per_page' => (int)$limit,
                    'current_page' => (int)$page,
                    'last_page' => ceil($total / $limit)
                ]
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
     * ثبت قیمت جدید
     * POST /api/v1/prices
     * =====================================================
     */
    public function create()
    {
        $rules = [
            'module_id' => 'required|is_natural_no_zero',
            'price_irr' => 'required|numeric|greater_than[0]',
            'effective_date' => 'permit_empty|valid_date'
        ];

        if (!$this->validate($rules)) {
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در اعتبارسنجی',
                'errors' => $this->validator->getErrors()
            ], 400);
        }

        try {
            $moduleId = $this->request->getPost('module_id');
            $price = $this->request->getPost('price_irr');
            $effectiveDate = $this->request->getPost('effective_date') ?? date('Y-m-d');
            $note = $this->request->getPost('note');
            $createdBy = $this->request->getPost('created_by') ?? 'system';

            // بررسی وجود ماژول
            $module = $this->moduleModel->find($moduleId);
            if (!$module) {
                return $this->failNotFound('ماژول مورد نظر یافت نشد');
            }

            $result = $this->priceModel->addNewPrice(
                $moduleId,
                $price,
                $effectiveDate,
                $createdBy,
                $note
            );

            if ($result['status'] === 'success') {
                return $this->respond([
                    'status' => 'success',
                    'message' => $result['message'],
                    'data' => [
                        'id' => $result['id'],
                        'module_id' => $moduleId,
                        'price_irr' => $price,
                        'effective_date' => $effectiveDate
                    ]
                ], 201);
            }

            return $this->fail($result['message'], 400);
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * بروزرسانی قیمت
     * PUT /api/v1/prices/:id
     * =====================================================
     */
    public function update($id = null)
    {
        if (!$id) {
            return $this->fail('شناسه قیمت الزامی است', 400);
        }

        $rules = [
            'price_irr' => 'permit_empty|numeric|greater_than[0]',
            'effective_date' => 'permit_empty|valid_date'
        ];

        if (!$this->validate($rules)) {
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در اعتبارسنجی',
                'errors' => $this->validator->getErrors()
            ], 400);
        }

        try {
            $price = $this->request->getPost('price_irr');
            $effectiveDate = $this->request->getPost('effective_date');
            $note = $this->request->getPost('note');
            $updatedBy = $this->request->getPost('updated_by') ?? 'system';

            $result = $this->priceModel->updatePrice(
                $id,
                $price,
                $effectiveDate,
                $updatedBy,
                $note
            );

            if ($result['status'] === 'success') {
                return $this->respond([
                    'status' => 'success',
                    'message' => $result['message']
                ]);
            }

            return $this->fail($result['message'], 400);
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * حذف قیمت
     * DELETE /api/v1/prices/:id
     * =====================================================
     */
    public function delete($id = null)
    {
        if (!$id) {
            return $this->fail('شناسه قیمت الزامی است', 400);
        }

        try {
            $result = $this->priceModel->deletePrice($id);

            if ($result['status'] === 'success') {
                return $this->respond([
                    'status' => 'success',
                    'message' => $result['message']
                ]);
            }

            return $this->fail($result['message'], 400);
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * دریافت همه قیمت‌های جاری
     * GET /api/v1/prices/current
     * =====================================================
     */
    public function getAllCurrentPrices()
    {
        try {
            $prices = $this->priceModel->getAllCurrentPrices();

            return $this->respond([
                'status' => 'success',
                'data' => $prices,
                'count' => count($prices)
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
     * دریافت ماژول‌های بدون قیمت
     * GET /api/v1/prices/modules-without-price
     * =====================================================
     */
    public function getModulesWithoutPrice()
    {
        try {
            $modules = $this->priceModel->getModulesWithoutPrice();

            return $this->respond([
                'status' => 'success',
                'data' => $modules,
                'count' => count($modules)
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
     * دریافت آمار قیمت‌ها
     * GET /api/v1/prices/statistics
     * =====================================================
     */
    public function getStatistics()
    {
        try {
            $moduleId = $this->request->getGet('module_id');
            $statistics = $this->priceModel->getPriceStatistics($moduleId);

            return $this->respond([
                'status' => 'success',
                'data' => $statistics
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
     * دریافت روند قیمت ماهانه
     * GET /api/v1/prices/trend/:moduleId
     * =====================================================
     */
    public function getPriceTrend($moduleId)
    {
        try {
            $months = $this->request->getGet('months') ?? 12;
            $trend = $this->priceModel->getMonthlyPriceTrend($moduleId, $months);

            return $this->respond([
                'status' => 'success',
                'data' => $trend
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
     * دریافت مقایسه با میانگین
     * GET /api/v1/prices/compare/:moduleId
     * =====================================================
     */
    public function compareWithAverage($moduleId)
    {
        try {
            $comparison = $this->priceModel->compareWithAverage($moduleId);

            if (!$comparison) {
                return $this->failNotFound('اطلاعات کافی برای مقایسه وجود ندارد');
            }

            return $this->respond([
                'status' => 'success',
                'data' => $comparison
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
     * واردات انبوه قیمت‌ها
     * POST /api/v1/prices/bulk-import
     * =====================================================
     */
    public function bulkImport()
    {
        $rules = [
            'prices' => 'required',
            'prices.*.module_id' => 'required|is_natural_no_zero',
            'prices.*.price_irr' => 'required|numeric|greater_than[0]'
        ];

        if (!$this->validate($rules)) {
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در اعتبارسنجی',
                'errors' => $this->validator->getErrors()
            ], 400);
        }

        try {
            $prices = $this->request->getPost('prices');
            $createdBy = $this->request->getPost('created_by') ?? 'system';

            $results = $this->priceModel->bulkImport($prices, $createdBy);

            return $this->respond([
                'status' => 'success',
                'message' => 'واردات انبوه با موفقیت انجام شد',
                'data' => $results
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
     * دریافت گزارش تغییرات قیمت
     * GET /api/v1/prices/report/changes
     * =====================================================
     */
    public function getPriceChangeReport()
    {
        $rules = [
            'from_date' => 'required|valid_date',
            'to_date' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در اعتبارسنجی',
                'errors' => $this->validator->getErrors()
            ], 400);
        }

        try {
            $fromDate = $this->request->getGet('from_date');
            $toDate = $this->request->getGet('to_date');

            $report = $this->priceModel->getPriceChangeReport($fromDate, $toDate);

            return $this->respond([
                'status' => 'success',
                'data' => $report,
                'summary' => [
                    'total_changes' => count($report),
                    'from_date' => $fromDate,
                    'to_date' => $toDate
                ]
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
     * دریافت آخرین بروزرسانی‌ها
     * GET /api/v1/prices/last-updates
     * =====================================================
     */
    public function getLastUpdates()
    {
        try {
            $moduleId = $this->request->getGet('module_id');
            $updates = $this->priceModel->getLastUpdateInfo($moduleId);

            return $this->respond([
                'status' => 'success',
                'data' => $updates
            ]);
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function updatePrice()
    {
        $price = $this->request->getPost('price');
        $type_id = $this->request->getPost('type_id');
        $type = $this->request->getPost('type');

        if ($type === 'modules') {
            $model = new ('App\Models\ModuleCatalogModel');
            $model->update($type_id, ['price_irr' => (float)$price]);
            return $this->response->setJSON(['success' => true, 'message' => 'قیمت با موفقیت به‌روز شد.']);
        }

        if ($type === 'processor') {
            $model = new ('App\Models\ProcessorModel');
            $model->update($type_id, ['price_irr' => (float)$price]);
            return $this->response->setJSON(['success' => true, 'message' => 'قیمت با موفقیت به‌روز شد.']);
        }
        if ($type === 'power') {
            $model = new ('App\Models\PowerCatalogModel');
            $model->update($type_id, ['price_irr' => (float)$price]);
            return $this->response->setJSON(['success' => true, 'message' => 'قیمت با موفقیت به‌روز شد.']);
        }
        if ($type === 'controller') {
            $model = new ('App\Models\ReceiverCatalogModel');
            $model->update($type_id, ['price_irr' => (float)$price]);
            return $this->response->setJSON(['success' => true, 'message' => 'قیمت با موفقیت به‌روز شد.']);
        }
    }
}
