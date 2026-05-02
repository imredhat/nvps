    <style>
        /* استایل‌های ریسپانسیو شده */
        .responsive-card-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        .responsive-card-table thead {
            background-color: #f2f2f2;
        }

        .responsive-card-table th,
        .responsive-card-table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: right; /* راست چین کردن متن */
        }

        .responsive-card-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Wrapper برای اسکرول در موبایل */
        .scrollable-table-wrapper {
            max-height: 500px; /* ارتفاع دلخواه برای ناحیه اسکرول */
            overflow-y: auto;
            border: 1px solid #ddd; /* برای مشخص شدن ناحیه اسکرول */
        }

        /* استایل‌های موبایل */
        @media (max-width: 767.98px) {
            .responsive-card-table thead {
                display: none; /* پنهان کردن هدر در موبایل */
            }

            .responsive-card-table,
            .responsive-card-table tbody,
            .responsive-card-table tr,
            .responsive-card-table td {
                display: block; /* نمایش هر عنصر به صورت بلاک */
                width: 100%;
            }

            .responsive-card-table tr {
                margin-bottom: 15px; /* فاصله بین کارت‌ها */
                border: 1px solid #ddd;
                padding: 10px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                background-color: #fff !important; /* برای اطمینان از نمایش پس‌زمینه سفید */
            }

            .responsive-card-table td {
                text-align: right; /* راست چین کردن محتوا */
                border: none;
                position: relative;
                padding-left: 50%; /* فضای کافی برای برچسب */
                padding-top: 8px;
                padding-bottom: 8px;
            }

            .responsive-card-table td::before {
                content: attr(data-label); /* نمایش عنوان ستون */
                position: absolute;
                left: 10px; /* موقعیت برچسب */
                width: calc(50% - 20px); /* عرض برچسب */
                padding-right: 10px;
                font-weight: bold;
                text-align: right; /* راست چین کردن برچسب */
                color: #555; /* رنگ برچسب */
            }

             /* استایل دکمه کپی در حالت موبایل */
            .copy-button {
                 font-size: 12px;
                 padding: 5px 8px !important;
             }
             .copy-button i {
                 margin-left: 5px;
             }
        }

         /* استایل‌های موبایل‌های خیلی کوچک */
        @media (max-width: 575.98px) {
            .responsive-card-table td {
                padding-left: 0; /* حذف padding سمت چپ */
                padding-right: 0;
                text-align: center; /* وسط چین کردن محتوا */
            }

            .responsive-card-table td::before {
                position: static; /* قرار دادن برچسب در حالت عادی */
                display: block;
                width: 100%;
                padding-right: 0;
                margin-bottom: 5px;
                text-align: center; /* وسط چین کردن برچسب */
            }
        }

        /* استایل دکمه خرید اکانت */
        .add-purchase-button {
            margin-bottom: 1rem;
        }
        .add-purchase-button .btn {
            padding: 0.5rem 1rem;
        }

        /* استایل دکمه کپی */
        .copy-button {
            background-color: #e0e0e0;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.2s ease;
        }

        .copy-button:hover {
            background-color: #c0c0c0;
        }
        .copy-button i {
            margin-left: 8px;
        }

        /* استایل پیغام خالی بودن لیست */
        .empty-list-message {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            font-size: 1.1rem;
        }

    </style>

<div class="container"> <!-- یا container-fluid اگر عرض کامل می‌خواهید -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card bg-white border-0 rounded-10 mb-4">
                <div class="card-body p-4">
                    
                    <!-- بخش عنوان و دکمه افزودن -->
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-20 mb-20">
                        <h4 class="fw-semibold fs-18 mb-0">خرید های من</h4>
                        
                        <!-- دکمه افزودن خرید - تغییر href به مسیر کاربر عادی -->
                        <a href="<?= base_url('/purchase/add') ?>" class="btn btn-primary py-2 px-3 px-sm-4 text-white fs-14 fw-semibold rounded-3">
                            <i class="ri-add-line text-white me-1"></i> <!-- me-1 برای فاصله سمت چپ آیکون -->
                            <span>خرید اکانت</span>
                        </a>
                        <!-- توجه: اگر offcanvas مد نظر شماست، از این دکمه به جای <a> استفاده کنید -->
                        <!-- <button class="btn btn-primary py-2 px-3 px-sm-4 text-white fs-14 fw-semibold rounded-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                            <i class="ri-add-line text-white me-1"></i>
                            <span>خرید اکانت</span>
                        </button> -->
                    </div>

                    <!-- محتوای تب‌ها -->
                    <div class="tab-content" id="myTabContent">
                        <!-- تب پیش‌نمایش (جدول) -->
                        <div class="tab-pane fade show active" id="preview-tab-pane" role="tabpanel" aria-labelledby="preview-tab">
                            <div class="default-table-area mt-4">
                                <!-- کلاس responsive-card-table به جدول اضافه شده است -->
                                <table class="table table-striped table-bordered align-middle text-center responsive-card-table" id="myTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ردیف</th>
                                            <th>سرویس</th>
                                            <th>لینک</th>
                                            <th>ساب</th>
                                            <th>تاریخ خرید</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($Account as $S): ?>
                                            <tr>
                                                <!-- data-label ها باید با عناوین ستون مطابقت داشته باشند -->
                                                <td data-label="ردیف"><?= $S['id'] ?></td>
                                                <td data-label="سرویس">
                                                    <?= $S['service_name'] ?>
                                                    <?php 
                                                    // این بخش برای استخراج بخشی از لینک است و به نظر می‌رسد درست باشد
                                                    $afterDash = substr($S['link'], strrpos($S['link'], '-') + 1);
                                                    ?>
                                                    <span class="badge bg-info text-white rounded-1 fw-semibold"><?= $afterDash ?></span>
                                                </td>
                                                <td data-label="لینک">
                                                    <button class="btn btn-sm btn-outline-primary copy-button" onclick="copyLink('<?= htmlspecialchars($S['link']); ?>')">
                                                        کپی لینک
                                                    </button>
                                                </td>
                                                <td data-label="ساب">
                                                    <button class="btn btn-sm btn-outline-success copy-button" onclick="copyLink('<?= htmlspecialchars($S['link_sub']); ?>')">
                                                        کپی لینک
                                                    </button>
                                                </td>
                                                <td data-label="تاریخ خرید"><?= $S['created_at'] ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        
                                        <!-- اگر $Account خالی بود، پیغام نمایش داده شود -->
                                        <?php if (empty($Account)): ?>
                                            <tr>
                                                <td colspan="5" class="empty-list-message">شما هیچ خرید ثبت شده‌ای ندارید.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- تب کد -->
                        <div class="tab-pane fade" id="code-tab-pane" role="tabpanel" aria-labelledby="code-tab">
                            <!-- دکمه کپی برای تب کد -->
                            <div class="position-relative">
                                <button class="btn btn-outline-primary bg-white btn-sm copy-btn position-absolute top-0 end-0 m-2" data-clipboard-target="#basicAlertsCode"> Copy </button>
                                <pre id="basicAlertsCode" class="bg-light p-3 rounded mt-3"><code>&lt;!-- کد اینجا قرار می گیرد --&gt;</code></pre>
                            </div>
                        </div>
                    </div><!-- /.tab-content -->

                </div><!-- /.card-body -->
            </div><!-- /.card -->
        </div><!-- /.col-lg-12 -->
    </div><!-- /.row -->
</div><!-- /.container -->


<!-- لینک به JavaScript Bootstrap -->

<script>
    // تابع کپی لینک با استفاده از navigator.clipboard و نمایش پیغام Toast
    function copyLink(link) {
        navigator.clipboard.writeText(link).then(() => {
            // نمایش پیغام موفقیت آمیز با Persian Toast
            PersianToast.success('لینک با موفقیت کپی شد!', {
                position: 'bottom-right', // موقعیت پیغام
                duration: 3000 // مدت زمان نمایش پیغام (میلی‌ثانیه)
            });
        }).catch(err => {
            console.error('خطا در کپی کردن لینک: ', err);
            // نمایش پیغام خطا با Persian Toast
            PersianToast.error('خطا در کپی کردن لینک!', {
                position: 'bottom-right',
                duration: 3000
            });
        });
    }

    // اگر $purchases خالی است، پیغام "شما هیچ خرید ثبت شده‌ای ندارید." را نمایش دهید
    // این قسمت را در منطق سمت سرور (PHP) مدیریت کنید.
    // مثال:
    // if (empty($purchases)) {
    //     document.querySelector('.responsive-card-table tbody').innerHTML = `
    //         <tr>
    //             <td colspan="7" class="empty-list-message">شما هیچ خرید ثبت شده‌ای ندارید.</td>
    //         </tr>
    //     `;
    // }
</script>

