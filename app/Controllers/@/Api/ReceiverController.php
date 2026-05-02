<?php

namespace App\Controllers\Api;

use App\Models\ReceiverCatalogModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\RESTful\ResourceController;

class ReceiverController extends ResourceController
{
    use ResponseTrait;

    protected $modelName = ReceiverCatalogModel::class;
    protected $format    = 'json';


    public function index()
    {
        $filters = $this->request->getGet(); // دریافت پارامترهای فیلتر از URL
        $limit = $this->request->getGet('limit') ?? 100;
        $offset = $this->request->getGet('offset') ?? 0;

        $data = $this->model->getReceivers($filters, $limit, $offset);

        return $this->respond($data);
    }

    /**
     * دریافت اطلاعات یک رسیور خاص با کد
     * GET /api/v1/receivers/{receiverCode}
     */
    public function show($receiverCode = null)
    {
        $receiver = $this->model->getReceiverByCode($receiverCode);

        if ($receiver) {
            return $this->respond($receiver);
        } else {
            return $this->failNotFound('Receiver not found.');
        }
    }

    /**
     * ایجاد رسیور جدید
     * POST /api/v1/receivers
     * @bodyParam receiver_code string required
     * @bodyParam model string required
     * @bodyParam brand string required
     * @bodyParam type string required (standard, fine_pitch, outdoor, rental, 3d)
     * @bodyParam max_pixels int required
     * @bodyParam price_irr double required
     * ... سایر فیلدها ...
     */
    public function create()
    {
        // دریافت داده‌های ورودی از درخواست POST
        $data = $this->request->getPost();
        // یا برای JSON payload: $data = $this->request->getJSON(true);

        // اعتبارسنجی داده‌ها بر اساس قوانین مدل
        if (!$this->model->validate($data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        // ذخیره رسیور جدید
        $id = $this->model->insert($data);

        if ($id) {
            // دریافت اطلاعات رسیور ذخیره شده برای بازگرداندن
            $newReceiver = $this->model->find($id);
            return $this->respondCreated($newReceiver, 'Receiver created successfully.');
        } else {
            return $this->failServerError('Failed to create receiver.');
        }
    }

    /**
     * به‌روزرسانی اطلاعات یک رسیور موجود
     * PUT /api/v1/receivers/{id}
     */
    public function update($id = null)
    {
        $data = $this->request->getRawInput(); // برای PUT/PATCH بهتر است از getRawInput استفاده کرد

        // دریافت رسیور فعلی برای اطمینان از وجود داشتن
        $receiver = $this->model->find($id);
        if (!$receiver) {
            return $this->failNotFound('Receiver not found.');
        }

        // اگر receiver_code در داده‌های ورودی وجود داشت و با کد فعلی متفاوت بود،
        // باید اعتبارسنجی is_unique را برای کدهای دیگر اعمال کنیم.
        // در اینجا برای سادگی، فرض می‌کنیم receiver_code تغییر نمی‌کند یا سیستم به صورت خودکار آن را مدیریت می‌کند.
        // برای مدیریت کامل‌تر، ممکن است نیاز به بازتعریف قوانین اعتبارسنجی در اینجا باشد.

        // دریافت داده‌های ورودی
        $inputData = $this->request->getRawInput();

        // اعتبارسنجی (با در نظر گرفتن اینکه id موجود است)
        // توجه: اعتبارسنجی is_unique نیاز به تنظیم دارد تا id فعلی را نادیده بگیرد.
        // در مدل، اینکار با `id,{id}` انجام شده است.
        if (!$this->model->validate($inputData, $id)) {
             return $this->failValidationErrors($this->model->errors());
        }

        // به‌روزرسانی رسیور
        if ($this->model->update($id, $inputData)) {
            $updatedReceiver = $this->model->find($id);
            return $this->respondUpdated($updatedReceiver, 'Receiver updated successfully.');
        } else {
            return $this->failServerError('Failed to update receiver.');
        }
    }

    /**
     * حذف یک رسیور
     * DELETE /api/v1/receivers/{id}
     */
    public function delete($id = null)
    {
        $receiver = $this->model->find($id);

        if (!$receiver) {
            return $this->failNotFound('Receiver not found.');
        }

        if ($this->model->delete($id)) {
            return $this->respondDeleted(['message' => 'Receiver deleted successfully.']);
        } else {
            return $this->failServerError('Failed to delete receiver.');
        }
    }

    // --- توابع کمکی بر اساس متدهای مدل ---

    /**
     * دریافت لیست رسیورها بر اساس برند
     * GET /api/v1/receivers/by-brand/{brand}
     */
    public function getReceiversByBrand($brand)
    {
        $receivers = $this->model->getReceiversByBrand($brand);
        return $this->respond($receivers);
    }

    /**
     * دریافت لیست رسیورها بر اساس نوع
     * GET /api/v1/receivers/by-type/{type}
     */
    public function getReceiversByType($type)
    {
        $receivers = $this->model->getReceiversByType($type);
        return $this->respond($receivers);
    }

    /**
     * دریافت رسیور پیشنهادی بر اساس پارامترها
     * GET /api/v1/receivers/suggested
     * ?total_pixels=...&width_pixels=...&height_pixels=...&environment=...
     */
    public function getSuggestedReceiver()
    {
        $totalPixels = $this->request->getGet('total_pixels');
        $widthPixels = $this->request->getGet('width_pixels');
        $heightPixels = $this->request->getGet('height_pixels');
        $environment = $this->request->getGet('environment') ?? 'indoor';

        if (!$totalPixels || !$widthPixels || !$heightPixels) {
            return $this->failBadRequest('Missing required parameters: total_pixels, width_pixels, height_pixels.');
        }

        $receiver = $this->model->getRecommendedReceiver($totalPixels, $widthPixels, $heightPixels, $environment);

        return $this->respond($receiver ?? ['message' => 'No suitable receiver found.']);
    }

    /**
     * محاسبه تعداد رسیور مورد نیاز
     * GET /api/v1/receivers/calculate-count
     * ?total_pixels=...&receiver_capacity=...
     */
    public function calculateReceiverCount()
    {
        $totalPixels = $this->request->getGet('total_pixels');
        $receiverCapacity = $this->request->getGet('receiver_capacity');

        if (!$totalPixels || !$receiverCapacity) {
            return $this->failBadRequest('Missing required parameters: total_pixels, receiver_capacity.');
        }

        $countData = $this->model->calculateReceiverCount($totalPixels, $receiverCapacity);
        return $this->respond($countData);
    }

    /**
     * دریافت برندها
     * GET /api/v1/receivers/brands
     */
    public function getBrands()
    {
        return $this->respond($this->model->getBrands());
    }

     /**
     * دریافت محدوده پیکسل‌ها
     * GET /api/v1/receivers/pixel-ranges
     */
    public function getPixelRanges()
    {
        return $this->respond($this->model->getPixelRanges());
    }
}
