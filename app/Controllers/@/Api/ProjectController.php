<?php
// app/Controllers/Api/ProjectController.php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ProjectModel;
use App\Models\CustomerModel;
use App\Models\ProjectSpecsModel;
use App\Models\ProjectMaterialsModel;
use App\Models\ProjectOperationalCostsModel;
use App\Models\ProjectFinancialCostsModel;
use App\Models\ProjectProfitModel;
use App\Models\ProjectLogModel;
use App\Models\ModuleCatalogModel;
use App\Models\PowerCatalogModel;
use App\Models\ReceiverCatalogModel;

class ProjectController extends ResourceController
{
    use ResponseTrait;

    protected $format = 'json';
    protected $projectModel;
    protected $customerModel;
    protected $specsModel;
    protected $materialsModel;
    protected $operationalModel;
    protected $financialModel;
    protected $profitModel;
    protected $logModel;

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
        $this->customerModel = new CustomerModel();
        $this->specsModel = new ProjectSpecsModel();
        $this->materialsModel = new ProjectMaterialsModel();
        $this->operationalModel = new ProjectOperationalCostsModel();
        $this->financialModel = new ProjectFinancialCostsModel();
        $this->profitModel = new ProjectProfitModel();
        $this->logModel = new ProjectLogModel();
    }

    /**
     * =====================================================
     * دریافت لیست تمام پروژه‌ها با فیلتر و جستجو
     * GET /api/v1/projects
     * =====================================================
     */
    public function index()
    {
        try {
            // دریافت پارامترهای فیلتر
            $status = $this->request->getGet('status');
            $customerId = $this->request->getGet('customer_id');
            $environment = $this->request->getGet('environment');
            $pixelPitch = $this->request->getGet('pixel_pitch');
            $fromDate = $this->request->getGet('from_date');
            $toDate = $this->request->getGet('to_date');
            $search = $this->request->getGet('search');
            $limit = $this->request->getGet('limit') ?? 20;
            $page = $this->request->getGet('page') ?? 1;
            $sortBy = $this->request->getGet('sort_by') ?? 'created_at';
            $sortDir = $this->request->getGet('sort_dir') ?? 'DESC';

            $filters = [
                'status' => $status,
                'customer_id' => $customerId,
                'environment' => $environment,
                'pixel_pitch' => $pixelPitch,
                'from_date' => $fromDate,
                'to_date' => $toDate,
                'search' => $search,
                'limit' => $limit,
                'page' => $page,
                'sort_by' => $sortBy,
                'sort_dir' => $sortDir
            ];

            $projects = $this->projectModel->getAllProjects($filters);

            $total = $this->projectModel->getTotalProjects($filters);

            return $this->respond([
                'status' => 'success',
                'data' => $projects,
                'pagination' => [
                    'total' => $total,
                    'per_page' => (int)$limit,
                    'current_page' => (int)$page,
                    'last_page' => ceil($total / $limit)
                ],
                'filters' => [
                    'status' => $status,
                    'customer_id' => $customerId,
                    'environment' => $environment,
                    'pixel_pitch' => $pixelPitch,
                    'from_date' => $fromDate,
                    'to_date' => $toDate,
                    'search' => $search
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', '[ProjectController::index] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در دریافت لیست پروژه‌ها',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * دریافت اطلاعات کامل یک پروژه
     * GET /api/v1/projects/:id
     * =====================================================
     */
    public function show($id = null)
    {
        if (!$id) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        try {
            $project = $this->projectModel->getProjectSummary($id);

            if (!$project) {
                return $this->failNotFound('پروژه مورد نظر یافت نشد');
            }

            // دریافت تمام جزئیات پروژه
            $specs = $this->specsModel->where('project_id', $id)->first();
            $materials = $this->materialsModel->where('project_id', $id)->first();
            $operational = $this->operationalModel->where('project_id', $id)->first();
            $financial = $this->financialModel->where('project_id', $id)->first();
            $profit = $this->profitModel->where('project_id', $id)->first();
            $logs = $this->logModel->where('project_id', $id)->orderBy('created_at', 'DESC')->limit(20)->findAll();

            // دریافت اطلاعات مشتری
            $customer = $this->customerModel->find($project['customer_id']);

            return $this->respond([
                'status' => 'success',
                'data' => [
                    'project' => $project,
                    'customer' => $customer,
                    'specifications' => $specs,
                    'materials' => $materials,
                    'operational_costs' => $operational,
                    'financial_costs' => $financial,
                    'profit_calculation' => $profit,
                    'recent_logs' => $logs,
                    'completion_percentage' => $this->calculateCompletionPercentage($project, $specs, $materials, $operational, $financial, $profit)
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', '[ProjectController::show] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در دریافت اطلاعات پروژه',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * ایجاد پروژه جدید
     * POST /api/v1/projects
     * =====================================================
     */
    public function create()
    {
        $jsonInput = $this->request->getJSON(true);

        if (empty($jsonInput)) {
            return $this->fail('هیچ داده‌ای ارسال نشده است.', 400);
        }

        $model = model(ProjectModel::class);

        try {
            // اگر JSON شامل چند آیتم است ⇒ درج دسته‌ای
            if (isset($jsonInput[0]) && is_array($jsonInput[0])) {


                $date = date('Ymd');
                $prefix = 'PRJ';

                $lastProject = $model
                    ->like('project_code', "{$prefix}-{$date}", 'after')
                    ->orderBy('project_id', 'DESC')
                    ->first();


                if ($lastProject) {
                    $parts = explode('-', $lastProject['project_code']);
                    $lastNumber = (int)end($parts);
                    $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
                } else {
                    $newNumber = '001';
                }


                $jsonInput[0]['project_code'] = "{$prefix}-{$date}-{$newNumber}";

                // print_r($jsonInput);die();



                $model->insertBatch($jsonInput);

                $get_last = $model -> orderBy('id' , 'DESC') -> first();
                $last_id = $get_last['id'];
                
                
                $count = count($jsonInput);
                return $this->respondCreated([
                    'id' => $last_id,
                    'message' => "{$count} رکورد با موفقیت درج شد ✅"
                ]);
            }
            // اگر فقط یک شیء است ⇒ درج تکی
            else {
                $model->insert($jsonInput);
                $insertID = $model->getInsertID();

                return $this->respondCreated([
                    'id' => $insertID,
                    'message' => 'رکورد dddddddddddبا موفقیت درج شد ✅'
                ]);
            }
        } catch (\Throwable $e) {
            return $this->failServerError('خطا در درج داده: ' . $e->getMessage());
        }
    }


    public function All()
    {
        echo view('parts/header');
        echo view('parts/side');
        echo view('project/list');
        return view('parts/footer');
    }

    public function Current()
    {
        echo view('parts/header');
        echo view('parts/side');
        echo view('project/current');
        return view('parts/footer');
    }

    /**
     * =====================================================
     * بروزرسانی اطلاعات پروژه
     * PUT /api/v1/projects/:id
     * =====================================================
     */
    public function update($id = null)
    {
        if (!$id) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        try {
            $project = $this->projectModel->find($id);
            if (!$project) {
                return $this->failNotFound('پروژه مورد نظر یافت نشد');
            }

            $data = [];
            $fields = [
                'project_name',
                'project_type',
                'province',
                'city',
                'execution_address',
                'offer_date',
                'start_date',
                'end_date',
                'status'
            ];

            foreach ($fields as $field) {
                $value = $this->request->getPost($field);
                if ($value !== null) {
                    $data[$field] = $value;
                }
            }

            if (empty($data)) {
                return $this->fail('هیچ داده‌ای برای بروزرسانی ارسال نشده است', 400);
            }

            $updated = $this->projectModel->update($id, $data);

            if ($updated) {
                // ثبت لاگ
                $changes = [];
                foreach ($data as $key => $value) {
                    if ($project[$key] != $value) {
                        $changes[$key] = [
                            'old' => $project[$key],
                            'new' => $value
                        ];
                    }
                }

                if (!empty($changes)) {
                    $this->logModel->insert([
                        'project_id' => $id,
                        'action' => 'update',
                        'description' => 'اطلاعات پروژه بروزرسانی شد',
                        'details' => json_encode($changes, JSON_UNESCAPED_UNICODE),
                        'created_by' => $this->request->getPost('updated_by') ?? 'system'
                    ]);
                }

                return $this->respond([
                    'status' => 'success',
                    'message' => 'پروژه با موفقیت بروزرسانی شد',
                    'data' => ['id' => $id]
                ]);
            }

            return $this->fail('خطا در بروزرسانی پروژه', 400);
        } catch (\Exception $e) {
            log_message('error', '[ProjectController::update] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در بروزرسانی پروژه',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * حذف پروژه
     * DELETE /api/v1/projects/:id
     * =====================================================
     */
    public function delete($id = null)
    {
        if (!$id) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        try {
            $project = $this->projectModel->find($id);
            if (!$project) {
                return $this->failNotFound('پروژه مورد نظر یافت نشد');
            }

            // بررسی وضعیت پروژه
            if (!in_array($project['status'], ['draft', 'archived'])) {
                return $this->fail('این پروژه قابل حذف نیست', 400);
            }

            $db = \Config\Database::connect();
            $db->transStart();

            // حذف پروژه (Cascade خودکار انجام می‌شود)
            $deleted = $this->projectModel->delete($id, true);

            if (!$deleted) {
                throw new \Exception('خطا در حذف پروژه');
            }

            $db->transComplete();

            return $this->respond([
                'status' => 'success',
                'message' => 'پروژه با موفقیت حذف شد'
            ]);
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', '[ProjectController::delete] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در حذف پروژه',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * تغییر وضعیت پروژه
     * POST /api/v1/projects/:id/change-status
     * =====================================================
     */
    public function changeStatus($id = null)
    {
        if (!$id) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        $rules = [
            'status' => 'required',
            'reason' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در اعتبارسنجی',
                'errors' => $this->validator->getErrors()
            ], 400);
        }

        try {
            $project = $this->projectModel->find($id);
            if (!$project) {
                return $this->failNotFound('پروژه مورد نظر یافت نشد');
            }

            $newStatus = $this->request->getPost('status');
            $oldStatus = $project['status'];

            $updated = $this->projectModel->update($id, [
                'status' => $newStatus,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            if ($updated) {
                // ثبت لاگ
                $this->logModel->insert([
                    'project_id' => $id,
                    'action' => 'change_status',
                    'description' => "وضعیت پروژه از {$oldStatus} به {$newStatus} تغییر یافت",
                    'details' => json_encode([
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus,
                        'reason' => $this->request->getPost('reason')
                    ], JSON_UNESCAPED_UNICODE),
                    'created_by' => $this->request->getPost('changed_by') ?? 'system'
                ]);

                // اگر پروژه تکمیل شد، تاریخ پایان ثبت کن
                if ($newStatus === 'completed') {
                    $this->projectModel->update($id, ['end_date' => date('Y-m-d')]);
                }

                return $this->respond([
                    'status' => 'success',
                    'message' => 'وضعیت پروژه با موفقیت تغییر یافت',
                    'data' => [
                        'id' => $id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus
                    ]
                ]);
            }

            return $this->fail('خطا در تغییر وضعیت پروژه', 400);
        } catch (\Exception $e) {
            log_message('error', '[ProjectController::changeStatus] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در تغییر وضعیت پروژه',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * کپی کردن پروژه
     * POST /api/v1/projects/:id/duplicate
     * =====================================================
     */
    public function duplicate($id = null)
    {
        if (!$id) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        try {
            $project = $this->projectModel->find($id);
            if (!$project) {
                return $this->failNotFound('پروژه مورد نظر یافت نشد');
            }

            $specs = $this->specsModel->where('project_id', $id)->first();
            $materials = $this->materialsModel->where('project_id', $id)->first();
            $operational = $this->operationalModel->where('project_id', $id)->first();
            $financial = $this->financialModel->where('project_id', $id)->first();

            $db = \Config\Database::connect();
            $db->transStart();

            // ایجاد پروژه جدید
            $newProjectData = [
                'customer_id' => $project['customer_id'],
                'project_name' => $project['project_name'] . ' (کپی)',
                'project_type' => $project['project_type'],
                'province' => $project['province'],
                'city' => $project['city'],
                'execution_address' => $project['execution_address'],
                'offer_date' => date('Y-m-d'),
                'created_by' => $this->request->getPost('created_by') ?? 'system',
                'status' => 'draft'
            ];

            $newProjectId = $this->projectModel->insert($newProjectData);

            // کپی مشخصات فنی
            if ($specs) {
                $specs['project_id'] = $newProjectId;
                unset($specs['id']);
                $this->specsModel->insert($specs);
            }

            // کپی متریال
            if ($materials) {
                $materials['project_id'] = $newProjectId;
                unset($materials['id']);
                $this->materialsModel->insert($materials);
            }

            // کپی هزینه‌های عملیاتی
            if ($operational) {
                $operational['project_id'] = $newProjectId;
                unset($operational['id']);
                $this->operationalModel->insert($operational);
            }

            // کپی هزینه‌های مالی
            if ($financial) {
                $financial['project_id'] = $newProjectId;
                unset($financial['id']);
                $this->financialModel->insert($financial);
            }

            // ثبت لاگ
            $this->logModel->insert([
                'project_id' => $newProjectId,
                'action' => 'duplicate',
                'description' => "پروژه از {$project['project_code']} کپی شد",
                'details' => json_encode(['source_project_id' => $id], JSON_UNESCAPED_UNICODE),
                'created_by' => $newProjectData['created_by']
            ]);

            $db->transComplete();

            return $this->respond([
                'status' => 'success',
                'message' => 'پروژه با موفقیت کپی شد',
                'data' => [
                    'new_project_id' => $newProjectId,
                    'new_project_code' => $this->projectModel->find($newProjectId)['project_code']
                ]
            ], 201);
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', '[ProjectController::duplicate] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در کپی پروژه',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * دریافت گزارش کامل پروژه
     * GET /api/v1/projects/:id/report
     * =====================================================
     */
    public function report($id = null)
    {
        if (!$id) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        try {
            $project = $this->projectModel->getProjectSummary($id);
            if (!$project) {
                return $this->failNotFound('پروژه مورد نظر یافت نشد');
            }

            $specs = $this->specsModel->where('project_id', $id)->first();
            $materials = $this->materialsModel->where('project_id', $id)->first();
            $operational = $this->operationalModel->where('project_id', $id)->first();
            $financial = $this->financialModel->where('project_id', $id)->first();
            $profit = $this->profitModel->where('project_id', $id)->first();
            $customer = $this->customerModel->find($project['customer_id']);

            // محاسبه خلاصه مالی
            $totalCost = 0;
            $totalCost += $materials['total_materials_cost'] ?? 0;
            $totalCost += $operational['total_operational_cost'] ?? 0;
            $totalCost += $financial['total_financial_cost'] ?? 0;

            $finalPrice = $profit['final_price'] ?? 0;
            $profit_amount = $finalPrice - $totalCost;
            $profit_percent = $totalCost > 0 ? round(($profit_amount / $totalCost) * 100, 2) : 0;

            // تولید گزارش متریال
            $materialReport = $this->generateMaterialReport($materials, $specs);

            return $this->respond([
                'status' => 'success',
                'data' => [
                    'project_info' => [
                        'id' => $project['id'],
                        'code' => $project['project_code'],
                        'name' => $project['project_name'],
                        'status' => $project['status'],
                        'created_at' => $project['created_at'],
                        'offer_date' => $project['offer_date']
                    ],
                    'customer_info' => [
                        'id' => $customer['id'],
                        'name' => $customer['company_name'] ?? $customer['first_name'] . ' ' . $customer['last_name'],
                        'national_id' => $customer['national_id'],
                        'mobile' => $customer['mobile'],
                        'phone' => $customer['phone'],
                        'address' => $customer['address']
                    ],
                    'technical_specs' => $specs ? [
                        'environment' => $specs['environment'] == 'indoor' ? 'ایندور' : 'اوت‌دور',
                        'pixel_pitch' => $specs['pixel_pitch'],
                        'screen_size' => $specs['screen_length'] . ' x ' . $specs['screen_height'] . ' mm',
                        'area' => round($specs['total_area'], 2) . ' m²',
                        'resolution' => $specs['pixels_length'] . ' x ' . $specs['pixels_height'],
                        'total_pixels' => number_format($specs['total_pixels']),
                        'module' => [
                            'model' => $specs['selected_module_id'] ? 'دارد' : 'ندارد',
                            'count' => ($specs['modules_per_length'] ?? 0) . ' x ' . ($specs['modules_per_height'] ?? 0),
                            'total' => ($specs['modules_per_length'] ?? 0) * ($specs['modules_per_height'] ?? 0)
                        ]
                    ] : null,
                    'materials' => $materialReport,
                    'costs' => [
                        'materials_cost' => $materials['total_materials_cost'] ?? 0,
                        'materials_cost_formatted' => number_format($materials['total_materials_cost'] ?? 0) . ' تومان',
                        'operational_cost' => $operational['total_operational_cost'] ?? 0,
                        'operational_cost_formatted' => number_format($operational['total_operational_cost'] ?? 0) . ' تومان',
                        'financial_cost' => $financial['total_financial_cost'] ?? 0,
                        'financial_cost_formatted' => number_format($financial['total_financial_cost'] ?? 0) . ' تومان',
                        'total_cost' => $totalCost,
                        'total_cost_formatted' => number_format($totalCost) . ' تومان'
                    ],
                    'profit' => $profit ? [
                        'final_price' => $finalPrice,
                        'final_price_formatted' => number_format($finalPrice) . ' تومان',
                        'profit_amount' => $profit_amount,
                        'profit_amount_formatted' => number_format($profit_amount) . ' تومان',
                        'profit_percent' => $profit_percent . '%',
                        'target_profit_percent' => $profit['target_profit_percent'] . '%',
                        'risk_reserve' => $profit['risk_reserve_amount'] ?? 0,
                        'capital_cost' => $profit['capital_cost_amount'] ?? 0,
                        'inflation_cost' => $profit['inflation_cost'] ?? 0,
                        'warranty_cost' => $profit['warranty_cost'] ?? 0
                    ] : null,
                    'generated_at' => date('Y-m-d H:i:s'),
                    'generated_by' => $this->request->getGet('generated_by') ?? 'system'
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', '[ProjectController::report] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در دریافت گزارش پروژه',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * دریافت آمار پروژه‌ها
     * GET /api/v1/projects/statistics/summary
     * =====================================================
     */
    public function getStatistics()
    {
        try {
            $year = $this->request->getGet('year') ?? date('Y');
            $month = $this->request->getGet('month') ?? date('m');

            $db = \Config\Database::connect();

            // آمار کلی
            $overall = $db->query("
                SELECT 
                    COUNT(*) as total_projects,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_projects,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_projects,
                    SUM(CASE WHEN status = 'quoted' THEN 1 ELSE 0 END) as quoted_projects,
                    SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft_projects,
                    SUM(CASE WHEN status = 'contracted' THEN 1 ELSE 0 END) as contracted_projects,
                    SUM(pp.final_price) as total_contract_value,
                    AVG(pp.target_profit_percent) as avg_profit_percent,
                    SUM(ps.total_area) as total_screen_area
                FROM projects p
                LEFT JOIN project_profit pp ON p.id = pp.project_id
                LEFT JOIN project_specs ps ON p.id = ps.project_id
                WHERE YEAR(p.created_at) = ? AND MONTH(p.created_at) = ?
            ", [$year, $month])->getRowArray();

            // آمار ماهانه
            $monthlyStats = $db->query("
                SELECT 
                    DATE_FORMAT(p.created_at, '%Y-%m') as month,
                    COUNT(*) as project_count,
                    SUM(pp.final_price) as total_value,
                    AVG(pp.target_profit_percent) as avg_profit,
                    SUM(ps.total_area) as total_area
                FROM projects p
                LEFT JOIN project_profit pp ON p.id = pp.project_id
                LEFT JOIN project_specs ps ON p.id = ps.project_id
                WHERE p.created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                GROUP BY DATE_FORMAT(p.created_at, '%Y-%m')
                ORDER BY month DESC
            ")->getResultArray();

            // پرکاربردترین پیکسل پیچ‌ها
            $popularPitches = $db->query("
                SELECT ps.pixel_pitch, COUNT(*) as count
                FROM project_specs ps
                JOIN projects p ON ps.project_id = p.id
                WHERE YEAR(p.created_at) = ? AND MONTH(p.created_at) = ?
                GROUP BY ps.pixel_pitch
                ORDER BY count DESC
                LIMIT 5
            ", [$year, $month])->getResultArray();

            // آمار تفکیک استان
            $provinceStats = $db->query("
                SELECT p.province, COUNT(*) as count
                FROM projects p
                WHERE YEAR(p.created_at) = ? AND MONTH(p.created_at) = ?
                GROUP BY p.province
                ORDER BY count DESC
                LIMIT 5
            ", [$year, $month])->getResultArray();

            // پروژه‌های اخیر
            $recentProjects = $this->projectModel
                ->select('
                    projects.id, projects.project_code, projects.project_name,
                    projects.status, projects.created_at,
                    customers.company_name,
                    CONCAT(customers.first_name, " ", customers.last_name) as customer_name,
                    project_profit.final_price
                ')
                ->join('customers', 'customers.id = projects.customer_id', 'left')
                ->join('project_profit', 'project_profit.project_id = projects.id', 'left')
                ->orderBy('projects.created_at', 'DESC')
                ->limit(10)
                ->findAll();

            return $this->respond([
                'status' => 'success',
                'data' => [
                    'overall' => $overall,
                    'monthly_stats' => $monthlyStats,
                    'popular_pitches' => $popularPitches,
                    'province_stats' => $provinceStats,
                    'recent_projects' => $recentProjects,
                    'period' => [
                        'year' => $year,
                        'month' => $month
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', '[ProjectController::getStatistics] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در دریافت آمار پروژه‌ها',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * جستجوی پروژه‌ها
     * GET /api/v1/projects/search/:keyword
     * =====================================================
     */
    public function search($keyword = null)
    {
        if (!$keyword) {
            return $this->fail('کلمه کلیدی برای جستجو الزامی است', 400);
        }

        try {
            $limit = $this->request->getGet('limit') ?? 20;

            $projects = $this->projectModel
                ->select('
                    projects.id, projects.project_code, projects.project_name,
                    projects.status, projects.created_at,
                    customers.company_name,
                    CONCAT(customers.first_name, " ", customers.last_name) as customer_name,
                    customers.mobile,
                    project_specs.total_area,
                    project_specs.pixel_pitch,
                    project_profit.final_price
                ')
                ->join('customers', 'customers.id = projects.customer_id', 'left')
                ->join('project_specs', 'project_specs.project_id = projects.id', 'left')
                ->join('project_profit', 'project_profit.project_id = projects.id', 'left')
                ->groupStart()
                ->like('projects.project_name', $keyword)
                ->orLike('projects.project_code', $keyword)
                ->orLike('customers.company_name', $keyword)
                ->orLike('customers.first_name', $keyword)
                ->orLike('customers.last_name', $keyword)
                ->groupEnd()
                ->orderBy('projects.created_at', 'DESC')
                ->limit($limit)
                ->findAll();

            return $this->respond([
                'status' => 'success',
                'data' => $projects,
                'count' => count($projects),
                'keyword' => $keyword
            ]);
        } catch (\Exception $e) {
            log_message('error', '[ProjectController::search] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در جستجوی پروژه‌ها',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * دریافت لاگ‌های پروژه
     * GET /api/v1/projects/:id/logs
     * =====================================================
     */
    public function getLogs($id = null)
    {
        if (!$id) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        try {
            $project = $this->projectModel->find($id);
            if (!$project) {
                return $this->failNotFound('پروژه مورد نظر یافت نشد');
            }

            $limit = $this->request->getGet('limit') ?? 50;
            $page = $this->request->getGet('page') ?? 1;
            $offset = ($page - 1) * $limit;

            $logs = $this->logModel
                ->where('project_id', $id)
                ->orderBy('created_at', 'DESC')
                ->limit($limit, $offset)
                ->findAll();

            $total = $this->logModel->where('project_id', $id)->countAllResults();

            return $this->respond([
                'status' => 'success',
                'data' => $logs,
                'pagination' => [
                    'total' => $total,
                    'per_page' => (int)$limit,
                    'current_page' => (int)$page,
                    'last_page' => ceil($total / $limit)
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', '[ProjectController::getLogs] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در دریافت لاگ‌های پروژه',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * خروجی PDF پروژه
     * GET /api/v1/projects/:id/export-pdf
     * =====================================================
     */
    public function exportPdf($id = null)
    {
        if (!$id) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        try {
            $project = $this->projectModel->getProjectSummary($id);
            if (!$project) {
                return $this->failNotFound('پروژه مورد نظر یافت نشد');
            }

            // TODO: Generate PDF using Dompdf or similar library

            return $this->respond([
                'status' => 'success',
                'message' => 'فایل PDF با موفقیت ایجاد شد',
                'data' => [
                    'url' => base_url("uploads/projects/project_{$id}.pdf")
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', '[ProjectController::exportPdf] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در خروجی PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * خروجی Excel پروژه‌ها
     * GET /api/v1/projects/export-excel
     * =====================================================
     */
    public function exportExcel()
    {
        try {
            $filters = [
                'status' => $this->request->getGet('status'),
                'from_date' => $this->request->getGet('from_date'),
                'to_date' => $this->request->getGet('to_date')
            ];

            $projects = $this->projectModel->getAllProjects($filters);

            // TODO: Generate Excel file using PhpSpreadsheet

            return $this->respond([
                'status' => 'success',
                'message' => 'فایل Excel با موفقیت ایجاد شد',
                'data' => [
                    'url' => base_url("uploads/exports/projects_export.xlsx")
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', '[ProjectController::exportExcel] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در خروجی Excel',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * توابع کمکی
     * =====================================================
     */

    /**
     * محاسبه درصد پیشرفت پروژه
     */
    private function calculateCompletionPercentage($project, $specs, $materials, $operational, $financial, $profit)
    {
        $weights = [
            'customer_info' => 5,
            'specifications' => 20,
            'materials' => 30,
            'operational_costs' => 20,
            'financial_costs' => 15,
            'profit_calculation' => 10
        ];

        $completed = 0;

        // اطلاعات مشتری (همیشه تکمیل است چون از طریق customer_id متصل است)
        $completed += $weights['customer_info'];

        // مشخصات فنی
        if ($specs && $specs['selected_module_id']) {
            $completed += $weights['specifications'];
        }

        // متریال
        if ($materials && $materials['total_modules'] > 0) {
            $completed += $weights['materials'];
        }

        // هزینه‌های عملیاتی
        if ($operational && $operational['total_operational_cost'] > 0) {
            $completed += $weights['operational_costs'];
        }

        // هزینه‌های مالی
        if ($financial && $financial['total_financial_cost'] > 0) {
            $completed += $weights['financial_costs'];
        }

        // محاسبه سود
        if ($profit && $profit['final_price'] > 0) {
            $completed += $weights['profit_calculation'];
        }

        return $completed;
    }

    /**
     * تولید گزارش متریال
     */
    private function generateMaterialReport($materials, $specs)
    {
        if (!$materials) {
            return null;
        }

        return [
            'modules' => [
                'total' => $materials['total_modules'] ?? 0,
                'spare' => $materials['spare_modules'] ?? 0,
                'waste' => $materials['waste_modules'] ?? 0,
                'total_with_spare' => $materials['total_modules_with_spare'] ?? 0,
                'price_per_unit' => $materials['module_price_irr'] ?? 0,
                'total_price' => $materials['module_total_cost'] ?? 0
            ],
            'power_supplies' => [
                'total' => $materials['total_power'] ?? 0,
                'spare' => $materials['spare_power'] ?? 0,
                'total_with_spare' => $materials['total_power_with_spare'] ?? 0,
                'price_per_unit' => $materials['power_price_irr'] ?? 0,
                'total_price' => $materials['power_total_cost'] ?? 0
            ],
            'receivers' => [
                'count' => $materials['receiver_count'] ?? 0,
                'price_per_unit' => $materials['receiver_price_irr'] ?? 0,
                'total_price' => $materials['receiver_total_cost'] ?? 0
            ],
            'cables' => [
                'flat_cable_rolls' => $materials['flat_cable_rolls'] ?? 0,
                'flat_cable_meters' => round($materials['flat_cable_meters'] ?? 0, 1),
                'network_cable_half' => $materials['network_cable_half'] ?? 0,
                'network_cable_onehalf' => $materials['network_cable_onehalf'] ?? 0,
                'network_connectors' => $materials['network_connectors'] ?? 0,
                'pin_power_35cm' => $materials['pin_power_35cm'] ?? 0,
                'pin_power_45cm' => $materials['pin_power_45cm'] ?? 0,
                'total_price' => $materials['network_cable_cost'] + $materials['pin_power_cost'] + $materials['flat_cable_cost']
            ],
            'accessories' => [
                'magnets' => $materials['magnets'] ?? 0,
                'screws' => $materials['screws'] ?? 0,
                'ide_sockets' => $materials['ide_socket'] ?? 0,
                'power_cords' => $materials['power_cord'] ?? 0
            ],
            'structure' => [
                'iron_kg' => $materials['iron_kg'] ?? 0,
                'composite_m2' => $materials['composite_m2'] ?? 0,
                'rebar_kg' => $materials['rebar_kg'] ?? 0,
                'concrete_m3' => $materials['concrete_m3'] ?? 0
            ],
            'cabinets' => [
                '96x96' => $materials['cabinet_96x96_count'] ?? 0,
                '96x128' => $materials['cabinet_96x128_count'] ?? 0,
                'custom' => $materials['cabinet_custom_count'] ?? 0,
                'total_price' => $materials['cabinet_total_cost'] ?? 0
            ],
            'total_material_cost' => $materials['total_materials_cost'] ?? 0,
            'total_material_cost_formatted' => number_format($materials['total_materials_cost'] ?? 0) . ' تومان'
        ];
    }
}
