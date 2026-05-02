<?php
// app/Controllers/Api/OperationalCostController.php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ProjectOperationalCostsModel;
use App\Models\ProjectModel;
use App\Models\ProjectSpecsModel;
use App\Models\ProjectMaterialsModel;

class OperationalCostController extends ResourceController
{
    use ResponseTrait;

    protected $format = 'json';
    protected $operationalModel;
    protected $projectModel;
    protected $specsModel;
    protected $materialsModel;

    public function __construct()
    {
        $this->operationalModel = new ProjectOperationalCostsModel();
        $this->projectModel = new ProjectModel();
        $this->specsModel = new ProjectSpecsModel();
        $this->materialsModel = new ProjectMaterialsModel();
    }

    /**
     * =====================================================
     * دریافت هزینه‌های عملیاتی یک پروژه
     * GET /api/v1/projects/:projectId/operational
     * =====================================================
     */
    public function get($projectId = null)
    {
        if (!$projectId) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        try {
            // بررسی وجود پروژه
            $project = $this->projectModel->find($projectId);
            if (!$project) {
                return $this->failNotFound('پروژه مورد نظر یافت نشد');
            }

            $costs = $this->operationalModel->where('project_id', $projectId)->first();

            if (!$costs) {
                // برگرداندن ساختار خالی با مقادیر پیش‌فرض
                $costs = [
                    'project_id' => $projectId,
                    'installation_workers' => 2,
                    'installation_days' => 3,
                    'installation_daily_rate' => 2500000,
                    'installation_total' => 0,
                    'electrician_workers' => 1,
                    'electrician_days' => 2,
                    'electrician_daily_rate' => 2800000,
                    'electrician_total' => 0,
                    'technical_workers' => 1,
                    'technical_days' => 2,
                    'technical_daily_rate' => 3000000,
                    'technical_total' => 0,
                    'calibration_cost' => 1500000,
                    'testing_cost' => 1000000,
                    'crane_hours' => 4,
                    'crane_hourly_rate' => 1200000,
                    'crane_total' => 0,
                    'scaffolding_days' => 3,
                    'scaffolding_daily_rate' => 800000,
                    'scaffolding_total' => 0,
                    'consumables_cost' => 2000000,
                    'transportation_cost' => 0,
                    'miscellaneous_cost' => 0,
                    'accommodation_cost' => 0,
                    'food_cost' => 0,
                    'ticket_cost' => 0,
                    'fuel_cost' => 0,
                    'total_operational_cost' => 0
                ];
            }

            return $this->respond([
                'status' => 'success',
                'data' => $costs
            ]);

        } catch (\Exception $e) {
            log_message('error', '[OperationalCostController::get] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در دریافت هزینه‌های عملیاتی',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * ذخیره هزینه‌های عملیاتی پروژه
     * POST /api/v1/projects/:projectId/operational
     * =====================================================
     */
    public function save($projectId = null)
    {
        if (!$projectId) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        $rules = [
            'installation_workers' => 'permit_empty|integer|greater_than_equal_to[0]',
            'installation_days' => 'permit_empty|integer|greater_than_equal_to[0]',
            'installation_daily_rate' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'electrician_workers' => 'permit_empty|integer|greater_than_equal_to[0]',
            'electrician_days' => 'permit_empty|integer|greater_than_equal_to[0]',
            'electrician_daily_rate' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'technical_workers' => 'permit_empty|integer|greater_than_equal_to[0]',
            'technical_days' => 'permit_empty|integer|greater_than_equal_to[0]',
            'technical_daily_rate' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'calibration_cost' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'testing_cost' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'crane_hours' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'crane_hourly_rate' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'scaffolding_days' => 'permit_empty|integer|greater_than_equal_to[0]',
            'scaffolding_daily_rate' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'consumables_cost' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'transportation_cost' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'miscellaneous_cost' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'accommodation_cost' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'food_cost' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'ticket_cost' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'fuel_cost' => 'permit_empty|numeric|greater_than_equal_to[0]'
        ];

        if (!$this->validate($rules)) {
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در اعتبارسنجی',
                'errors' => $this->validator->getErrors()
            ], 400);
        }

        try {
            // بررسی وجود پروژه
            $project = $this->projectModel->find($projectId);
            if (!$project) {
                return $this->failNotFound('پروژه مورد نظر یافت نشد');
            }

            $db = \Config\Database::connect();
            $db->transStart();

            // دریافت داده‌های موجود
            $existing = $this->operationalModel->where('project_id', $projectId)->first();

            // آماده‌سازی داده‌ها
            $data = [
                'project_id' => $projectId
            ];

            // فیلدهای نصب
            $data['installation_workers'] = $this->request->getPost('installation_workers') ?? ($existing['installation_workers'] ?? 2);
            $data['installation_days'] = $this->request->getPost('installation_days') ?? ($existing['installation_days'] ?? 3);
            $data['installation_daily_rate'] = $this->request->getPost('installation_daily_rate') ?? ($existing['installation_daily_rate'] ?? 2500000);
            $data['installation_total'] = $data['installation_workers'] * $data['installation_days'] * $data['installation_daily_rate'];

            // فیلدهای برق‌کار
            $data['electrician_workers'] = $this->request->getPost('electrician_workers') ?? ($existing['electrician_workers'] ?? 1);
            $data['electrician_days'] = $this->request->getPost('electrician_days') ?? ($existing['electrician_days'] ?? 2);
            $data['electrician_daily_rate'] = $this->request->getPost('electrician_daily_rate') ?? ($existing['electrician_daily_rate'] ?? 2800000);
            $data['electrician_total'] = $data['electrician_workers'] * $data['electrician_days'] * $data['electrician_daily_rate'];

            // فیلدهای تکنسین
            $data['technical_workers'] = $this->request->getPost('technical_workers') ?? ($existing['technical_workers'] ?? 1);
            $data['technical_days'] = $this->request->getPost('technical_days') ?? ($existing['technical_days'] ?? 2);
            $data['technical_daily_rate'] = $this->request->getPost('technical_daily_rate') ?? ($existing['technical_daily_rate'] ?? 3000000);
            $data['technical_total'] = $data['technical_workers'] * $data['technical_days'] * $data['technical_daily_rate'];

            // کالیبراسیون و تست
            $data['calibration_cost'] = $this->request->getPost('calibration_cost') ?? ($existing['calibration_cost'] ?? 1500000);
            $data['testing_cost'] = $this->request->getPost('testing_cost') ?? ($existing['testing_cost'] ?? 1000000);

            // جرثقیل
            $data['crane_hours'] = $this->request->getPost('crane_hours') ?? ($existing['crane_hours'] ?? 4);
            $data['crane_hourly_rate'] = $this->request->getPost('crane_hourly_rate') ?? ($existing['crane_hourly_rate'] ?? 1200000);
            $data['crane_total'] = $data['crane_hours'] * $data['crane_hourly_rate'];

            // داربست
            $data['scaffolding_days'] = $this->request->getPost('scaffolding_days') ?? ($existing['scaffolding_days'] ?? 3);
            $data['scaffolding_daily_rate'] = $this->request->getPost('scaffolding_daily_rate') ?? ($existing['scaffolding_daily_rate'] ?? 800000);
            $data['scaffolding_total'] = $data['scaffolding_days'] * $data['scaffolding_daily_rate'];

            // سایر هزینه‌ها
            $data['consumables_cost'] = $this->request->getPost('consumables_cost') ?? ($existing['consumables_cost'] ?? 2000000);
            $data['transportation_cost'] = $this->request->getPost('transportation_cost') ?? ($existing['transportation_cost'] ?? 0);
            $data['miscellaneous_cost'] = $this->request->getPost('miscellaneous_cost') ?? ($existing['miscellaneous_cost'] ?? 0);
            
            // هزینه‌های اقامت و رفت و آمد
            $data['accommodation_cost'] = $this->request->getPost('accommodation_cost') ?? ($existing['accommodation_cost'] ?? 0);
            $data['food_cost'] = $this->request->getPost('food_cost') ?? ($existing['food_cost'] ?? 0);
            $data['ticket_cost'] = $this->request->getPost('ticket_cost') ?? ($existing['ticket_cost'] ?? 0);
            $data['fuel_cost'] = $this->request->getPost('fuel_cost') ?? ($existing['fuel_cost'] ?? 0);

            // محاسبه جمع کل
            $data['total_operational_cost'] = 
                $data['installation_total'] +
                $data['electrician_total'] +
                $data['technical_total'] +
                $data['calibration_cost'] +
                $data['testing_cost'] +
                $data['crane_total'] +
                $data['scaffolding_total'] +
                $data['consumables_cost'] +
                $data['transportation_cost'] +
                $data['miscellaneous_cost'] +
                $data['accommodation_cost'] +
                $data['food_cost'] +
                $data['ticket_cost'] +
                $data['fuel_cost'];

            if ($existing) {
                $this->operationalModel->update($existing['id'], $data);
                $message = 'هزینه‌های عملیاتی با موفقیت بروزرسانی شد';
            } else {
                $this->operationalModel->insert($data);
                $message = 'هزینه‌های عملیاتی با موفقیت ثبت شد';
            }

            // بروزرسانی وضعیت پروژه
            $this->projectModel->update($projectId, [
                'status' => 'calculating',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $db->transComplete();

            return $this->respond([
                'status' => 'success',
                'message' => $message,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', '[OperationalCostController::save] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در ذخیره هزینه‌های عملیاتی',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * محاسبه خودکار هزینه‌ها بر اساس متراژ و مشخصات پروژه
     * POST /api/v1/projects/:projectId/operational/calculate
     * =====================================================
     */
    public function calculate($projectId = null)
    {
        if (!$projectId) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        try {
            // دریافت مشخصات پروژه
            $specs = $this->specsModel->where('project_id', $projectId)->first();

            if (!$specs) {
                return $this->fail('لطفا ابتدا مشخصات فنی پروژه را وارد کنید', 400);
            }

            $materials = $this->materialsModel->where('project_id', $projectId)->first();

            $totalArea = $specs['total_area'] ?? 0;
            $totalModules = $materials['total_modules'] ?? 0;
            $environment = $specs['environment'] ?? 'indoor';
            $pixelPitch = $specs['pixel_pitch'] ?? 'P2';
            $modulesPerLength = $specs['modules_per_length'] ?? 0;
            $modulesPerHeight = $specs['modules_per_height'] ?? 0;

            // محاسبه بر اساس متراژ و تعداد ماژول
            $installationWorkers = max(2, ceil($totalArea / 8)); // هر 8 متر مربع 1 نفر
            $installationDays = max(2, ceil($totalModules / 60)); // هر 60 ماژول 1 روز
            
            // تنظیم نرخ‌ها بر اساس محیط
            if ($environment === 'outdoor') {
                $installationDailyRate = 2800000; // اوت‌دور گران‌تر
                $electricianDailyRate = 3000000;
                $technicalDailyRate = 3200000;
                $craneHours = ceil($totalArea / 15); // هر 15 متر مربع 1 ساعت جرثقیل
                $scaffoldingDays = $installationDays + 1;
                
                // پروژه‌های شهرستان
                $isProvincial = ($specs['province'] ?? '') !== 'تهران';
                $accommodationNights = $installationDays * $installationWorkers;
                $accommodationCost = $isProvincial ? $accommodationNights * 1200000 : 0;
                $foodCost = $isProvincial ? ($installationDays * ($installationWorkers + 1) * 400000) : 0;
                $ticketCost = $isProvincial ? ($installationWorkers * 1500000) : 0;
                $fuelCost = $isProvincial ? 2000000 : 0;
                
            } elseif (in_array($pixelPitch, ['P0.9', 'P1.25', 'P1.53', 'P1.56', 'P1.667', 'P1.86', 'P1.875', 'P1.9'])) {
                // فاین پیچ - نیاز به دقت بالاتر
                $installationDailyRate = 3200000;
                $electricianDailyRate = 3200000;
                $technicalDailyRate = 3500000;
                $craneHours = ceil($totalArea / 20);
                $scaffoldingDays = $installationDays + 2;
                
                $isProvincial = ($specs['province'] ?? '') !== 'تهران';
                $accommodationNights = $installationDays * ($installationWorkers + 1);
                $accommodationCost = $isProvincial ? $accommodationNights * 1500000 : 0;
                $foodCost = $isProvincial ? ($installationDays * ($installationWorkers + 2) * 450000) : 0;
                $ticketCost = $isProvincial ? (($installationWorkers + 1) * 1800000) : 0;
                $fuelCost = $isProvincial ? 2500000 : 0;
                
            } else {
                // ایندور
                $installationDailyRate = 2500000;
                $electricianDailyRate = 2800000;
                $technicalDailyRate = 3000000;
                $craneHours = 0; // ایندور معمولاً جرثقیل نیاز ندارد
                $scaffoldingDays = $installationDays;
                
                $isProvincial = ($specs['province'] ?? '') !== 'تهران';
                $accommodationNights = $installationDays * $installationWorkers;
                $accommodationCost = $isProvincial ? $accommodationNights * 1000000 : 0;
                $foodCost = $isProvincial ? ($installationDays * ($installationWorkers + 1) * 350000) : 0;
                $ticketCost = $isProvincial ? ($installationWorkers * 1200000) : 0;
                $fuelCost = $isProvincial ? 1500000 : 0;
            }

            // محاسبه تعداد برق‌کار مورد نیاز
            $electricianWorkers = max(1, ceil($installationWorkers / 2));
            
            // محاسبه هزینه حمل
            $transportationCost = $totalArea * 45000; // هر متر مربع 45000 تومان
            if ($isProvincial) {
                $transportationCost *= 1.5; // 50% اضافه برای شهرستان
            }

            // هزینه مصرفی
            $consumablesCost = $totalModules * 6000; // هر ماژول 6000 تومان

            // کالیبراسیون و تست
            $calibrationCost = $totalArea * 120000; // هر متر مربع 120000 تومان
            $testingCost = $totalModules * 2500; // هر ماژول 2500 تومان

            $data = [
                'installation_workers' => $installationWorkers,
                'installation_days' => $installationDays,
                'installation_daily_rate' => $installationDailyRate,
                'electrician_workers' => $electricianWorkers,
                'electrician_days' => $installationDays,
                'electrician_daily_rate' => $electricianDailyRate,
                'technical_workers' => 1,
                'technical_days' => $installationDays,
                'technical_daily_rate' => $technicalDailyRate,
                'calibration_cost' => $calibrationCost,
                'testing_cost' => $testingCost,
                'crane_hours' => $craneHours,
                'crane_hourly_rate' => 1200000,
                'scaffolding_days' => $scaffoldingDays,
                'scaffolding_daily_rate' => 800000,
                'consumables_cost' => $consumablesCost,
                'transportation_cost' => $transportationCost,
                'accommodation_cost' => $accommodationCost ?? 0,
                'food_cost' => $foodCost ?? 0,
                'ticket_cost' => $ticketCost ?? 0,
                'fuel_cost' => $fuelCost ?? 0,
                'miscellaneous_cost' => $totalArea * 20000 // هر متر مربع 20000 تومان هزینه متفرقه
            ];

            // محاسبه totals
            $data['installation_total'] = $data['installation_workers'] * $data['installation_days'] * $data['installation_daily_rate'];
            $data['electrician_total'] = $data['electrician_workers'] * $data['electrician_days'] * $data['electrician_daily_rate'];
            $data['technical_total'] = $data['technical_workers'] * $data['technical_days'] * $data['technical_daily_rate'];
            $data['crane_total'] = $data['crane_hours'] * $data['crane_hourly_rate'];
            $data['scaffolding_total'] = $data['scaffolding_days'] * $data['scaffolding_daily_rate'];

            $data['total_operational_cost'] = 
                $data['installation_total'] +
                $data['electrician_total'] +
                $data['technical_total'] +
                $data['calibration_cost'] +
                $data['testing_cost'] +
                $data['crane_total'] +
                $data['scaffolding_total'] +
                $data['consumables_cost'] +
                $data['transportation_cost'] +
                $data['accommodation_cost'] +
                $data['food_cost'] +
                $data['ticket_cost'] +
                $data['fuel_cost'] +
                $data['miscellaneous_cost'];

            return $this->respond([
                'status' => 'success',
                'message' => 'محاسبه خودکار با موفقیت انجام شد',
                'data' => $data,
                'calculation_basis' => [
                    'total_area' => round($totalArea, 2),
                    'total_modules' => $totalModules,
                    'environment' => $environment,
                    'pixel_pitch' => $pixelPitch,
                    'is_provincial' => $isProvincial ?? false,
                    'modules_per_row' => $modulesPerLength,
                    'modules_per_column' => $modulesPerHeight
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', '[OperationalCostController::calculate] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در محاسبه خودکار',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * دریافت گزارش کامل هزینه‌های عملیاتی
     * GET /api/v1/projects/:projectId/operational/report
     * =====================================================
     */
    public function report($projectId = null)
    {
        if (!$projectId) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        try {
            $costs = $this->operationalModel->where('project_id', $projectId)->first();
            
            if (!$costs) {
                return $this->failNotFound('هزینه‌ای برای این پروژه ثبت نشده است');
            }

            $specs = $this->specsModel->where('project_id', $projectId)->first();
            $project = $this->projectModel->getProjectSummary($projectId);

            $total = $costs['total_operational_cost'];
            $area = $specs['total_area'] ?? 1;

            // تفکیک هزینه‌ها
            $breakdown = [
                'نصب' => [
                    'amount' => $costs['installation_total'],
                    'percent' => $total > 0 ? round(($costs['installation_total'] / $total) * 100, 2) : 0,
                    'details' => [
                        'تعداد نصاب' => $costs['installation_workers'] . ' نفر',
                        'روز کاری' => $costs['installation_days'] . ' روز',
                        'دستمزد روزانه' => number_format($costs['installation_daily_rate']) . ' تومان'
                    ]
                ],
                'برق‌کار' => [
                    'amount' => $costs['electrician_total'],
                    'percent' => $total > 0 ? round(($costs['electrician_total'] / $total) * 100, 2) : 0,
                    'details' => [
                        'تعداد برق‌کار' => $costs['electrician_workers'] . ' نفر',
                        'روز کاری' => $costs['electrician_days'] . ' روز',
                        'دستمزد روزانه' => number_format($costs['electrician_daily_rate']) . ' تومان'
                    ]
                ],
                'تکنسین LED' => [
                    'amount' => $costs['technical_total'],
                    'percent' => $total > 0 ? round(($costs['technical_total'] / $total) * 100, 2) : 0,
                    'details' => [
                        'تعداد تکنسین' => $costs['technical_workers'] . ' نفر',
                        'روز کاری' => $costs['technical_days'] . ' روز',
                        'دستمزد روزانه' => number_format($costs['technical_daily_rate']) . ' تومان'
                    ]
                ],
                'کالیبراسیون و تست' => [
                    'amount' => $costs['calibration_cost'] + $costs['testing_cost'],
                    'percent' => $total > 0 ? round((($costs['calibration_cost'] + $costs['testing_cost']) / $total) * 100, 2) : 0,
                    'details' => [
                        'کالیبراسیون' => number_format($costs['calibration_cost']) . ' تومان',
                        'تست' => number_format($costs['testing_cost']) . ' تومان'
                    ]
                ],
                'جرثقیل و داربست' => [
                    'amount' => $costs['crane_total'] + $costs['scaffolding_total'],
                    'percent' => $total > 0 ? round((($costs['crane_total'] + $costs['scaffolding_total']) / $total) * 100, 2) : 0,
                    'details' => [
                        'جرثقیل' => $costs['crane_hours'] . ' ساعت - ' . number_format($costs['crane_total']) . ' تومان',
                        'داربست' => $costs['scaffolding_days'] . ' روز - ' . number_format($costs['scaffolding_total']) . ' تومان'
                    ]
                ],
                'مصرفی و حمل' => [
                    'amount' => $costs['consumables_cost'] + $costs['transportation_cost'],
                    'percent' => $total > 0 ? round((($costs['consumables_cost'] + $costs['transportation_cost']) / $total) * 100, 2) : 0,
                    'details' => [
                        'مصرفی' => number_format($costs['consumables_cost']) . ' تومان',
                        'حمل و نقل' => number_format($costs['transportation_cost']) . ' تومان'
                    ]
                ],
                'اقامت و رفت و آمد' => [
                    'amount' => ($costs['accommodation_cost'] ?? 0) + ($costs['food_cost'] ?? 0) + ($costs['ticket_cost'] ?? 0) + ($costs['fuel_cost'] ?? 0),
                    'percent' => $total > 0 ? round((($costs['accommodation_cost'] ?? 0 + $costs['food_cost'] ?? 0 + $costs['ticket_cost'] ?? 0 + $costs['fuel_cost'] ?? 0) / $total) * 100, 2) : 0,
                    'details' => [
                        'اسکان' => number_format($costs['accommodation_cost'] ?? 0) . ' تومان',
                        'غذا' => number_format($costs['food_cost'] ?? 0) . ' تومان',
                        'بلیت' => number_format($costs['ticket_cost'] ?? 0) . ' تومان',
                        'سوخت' => number_format($costs['fuel_cost'] ?? 0) . ' تومان'
                    ]
                ],
                'سایر' => [
                    'amount' => $costs['miscellaneous_cost'] ?? 0,
                    'percent' => $total > 0 ? round(($costs['miscellaneous_cost'] / $total) * 100, 2) : 0
                ]
            ];

            return $this->respond([
                'status' => 'success',
                'data' => [
                    'project_info' => [
                        'id' => $project['id'] ?? $projectId,
                        'code' => $project['project_code'] ?? '',
                        'name' => $project['project_name'] ?? '',
                        'customer' => $project['customer_name'] ?? ''
                    ],
                    'specs' => [
                        'area' => round($specs['total_area'] ?? 0, 2) . ' متر مربع',
                        'pixel_pitch' => $specs['pixel_pitch'] ?? '',
                        'environment' => $specs['environment'] == 'indoor' ? 'ایندور' : 'اوت‌دور'
                    ],
                    'costs' => $costs,
                    'breakdown' => $breakdown,
                    'summary' => [
                        'total_cost' => $total,
                        'total_cost_formatted' => number_format($total) . ' تومان',
                        'cost_per_m2' => round($total / $area, 0),
                        'cost_per_m2_formatted' => number_format(round($total / $area, 0)) . ' تومان',
                        'labor_cost' => $costs['installation_total'] + $costs['electrician_total'] + $costs['technical_total'],
                        'equipment_cost' => $costs['crane_total'] + $costs['scaffolding_total'],
                        'welfare_cost' => ($costs['accommodation_cost'] ?? 0) + ($costs['food_cost'] ?? 0) + ($costs['ticket_cost'] ?? 0) + ($costs['fuel_cost'] ?? 0),
                        'other_cost' => $costs['consumables_cost'] + $costs['transportation_cost'] + $costs['miscellaneous_cost'] + $costs['calibration_cost'] + $costs['testing_cost']
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', '[OperationalCostController::report] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در دریافت گزارش',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * دریافت لیست نرخ‌های پیش‌فرض
     * GET /api/v1/operational/default-rates
     * =====================================================
     */
    public function getDefaultRates()
    {
        try {
            $rates = [
                'indoor' => [
                    'installation_daily_rate' => 2500000,
                    'electrician_daily_rate' => 2800000,
                    'technical_daily_rate' => 3000000,
                    'crane_hourly_rate' => 1200000,
                    'scaffolding_daily_rate' => 800000,
                    'accommodation_night_rate' => 1000000,
                    'meal_rate' => 350000,
                    'ticket_rate' => 1200000,
                    'fuel_cost' => 1500000,
                    'consumables_per_module' => 5000,
                    'calibration_per_m2' => 100000,
                    'testing_per_module' => 2000,
                    'transportation_per_m2' => 45000
                ],
                'outdoor' => [
                    'installation_daily_rate' => 2800000,
                    'electrician_daily_rate' => 3000000,
                    'technical_daily_rate' => 3200000,
                    'crane_hourly_rate' => 1200000,
                    'scaffolding_daily_rate' => 800000,
                    'accommodation_night_rate' => 1200000,
                    'meal_rate' => 400000,
                    'ticket_rate' => 1500000,
                    'fuel_cost' => 2000000,
                    'consumables_per_module' => 6000,
                    'calibration_per_m2' => 120000,
                    'testing_per_module' => 2500,
                    'transportation_per_m2' => 50000
                ],
                'fine_pitch' => [
                    'installation_daily_rate' => 3200000,
                    'electrician_daily_rate' => 3200000,
                    'technical_daily_rate' => 3500000,
                    'crane_hourly_rate' => 1200000,
                    'scaffolding_daily_rate' => 800000,
                    'accommodation_night_rate' => 1500000,
                    'meal_rate' => 450000,
                    'ticket_rate' => 1800000,
                    'fuel_cost' => 2500000,
                    'consumables_per_module' => 8000,
                    'calibration_per_m2' => 150000,
                    'testing_per_module' => 3000,
                    'transportation_per_m2' => 60000
                ],
                'provincial_multiplier' => 1.5,
                'workers_per_8m2' => 1,
                'modules_per_day_per_worker' => 60,
                'crane_hours_per_15m2_outdoor' => 1,
                'crane_hours_per_20m2_fine' => 1
            ];

            return $this->respond([
                'status' => 'success',
                'data' => $rates,
                'last_update' => date('Y-m-d')
            ]);

        } catch (\Exception $e) {
            log_message('error', '[OperationalCostController::getDefaultRates] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در دریافت نرخ‌ها',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * حذف هزینه‌های عملیاتی
     * DELETE /api/v1/projects/:projectId/operational
     * =====================================================
     */
    public function delete($projectId = null)
    {
        if (!$projectId) {
            return $this->fail('شناسه پروژه الزامی است', 400);
        }

        try {
            $costs = $this->operationalModel->where('project_id', $projectId)->first();
            
            if (!$costs) {
                return $this->failNotFound('هزینه‌ای برای این پروژه یافت نشد');
            }

            $deleted = $this->operationalModel->delete($costs['id']);

            if ($deleted) {
                return $this->respond([
                    'status' => 'success',
                    'message' => 'هزینه‌های عملیاتی با موفقیت حذف شد'
                ]);
            }

            return $this->fail('خطا در حذف هزینه‌ها', 400);

        } catch (\Exception $e) {
            log_message('error', '[OperationalCostController::delete] ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'خطا در حذف هزینه‌های عملیاتی',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}