<!-- Bootstrap CSS -->
<link href="<?= base_url() ?>assets/css/bootstrap.min.css" rel="stylesheet">
<!-- Remix Icon -->
<link href="<?= base_url() ?>assets/css/remixicon.css" rel="stylesheet">
<link href="<?= base_url() ?>assets/css/app.css" rel="stylesheet">



</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card bg-white border-0 rounded-10 mb-4">
                    <div class="card-body p-4">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="preview-tab-pane" role="tabpanel" aria-labelledby="preview-tab" tabindex="0">
                                <!-- Wizard Steps -->
                                <ul class="nav nav-tabs justify-content-between border-0 mb-4 wizard-tabs" id="myTabstep" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link wh-48 bg-primary bg-opacity-10 rounded-circle p-0 active" id="step1-tab" data-bs-toggle="tab" data-bs-target="#step1-tab-pane" type="button" role="tab" aria-controls="step1-tab-pane" aria-selected="true">
                                            <span class="fs-20 fw-bold text-primary">1</span>
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link wh-48 bg-primary bg-opacity-10 rounded-circle p-0" id="step2-tab" data-bs-toggle="tab" data-bs-target="#step2-tab-pane" type="button" role="tab" aria-controls="step2-tab-pane" aria-selected="false" tabindex="-1">
                                            <span class="fs-20 fw-bold text-primary">2</span>
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link wh-48 bg-primary bg-opacity-10 rounded-circle p-0" id="step3-tab" data-bs-toggle="tab" data-bs-target="#step3-tab-pane" type="button" role="tab" aria-controls="step3-tab-pane" aria-selected="false" tabindex="-1">
                                            <span class="fs-20 fw-bold text-primary">3</span>
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link wh-48 bg-primary bg-opacity-10 rounded-circle p-0" id="step4-tab" data-bs-toggle="tab" data-bs-target="#step4-tab-pane" type="button" role="tab" aria-controls="step4-tab-pane" aria-selected="false" tabindex="-1">
                                            <span class="fs-20 fw-bold text-primary">4</span>
                                        </button>
                                    </li>

                                 
                                </ul>

                                <!-- Tab Content -->
                                <div class="tab-content" id="myTabstepContent">
                                    <!-- مرحله 1: انتخاب ماژول -->
                                    <div class="tab-pane fade active show" id="step1-tab-pane" role="tabpanel" aria-labelledby="step1-tab" tabindex="0">
                                        <h4 class="fs-18 fw-semibold">مرحله ۱: انتخاب نوع ماژول</h4>
                                        <p class="text-gray-light mb-4">نوع محیط و ماژول مورد نظر را انتخاب کنید</p>

                                        <div class="row mb-4">
                                            <div class="col-lg-12">
                                                <div class="btn-group w-100" role="group">
                                                    <input type="radio" class="btn-check" name="environmentType" id="indoorRadio" value="indoor" checked>
                                                    <label class="btn btn-outline-primary py-3" for="indoorRadio">ایندور (Indoor)</label>
                                                    <input type="radio" class="btn-check" name="environmentType" id="outdoorRadio" value="outdoor">
                                                    <label class="btn btn-outline-primary py-3" for="outdoorRadio">اوت دور (Outdoor)</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-4">
                                            <div class="col-lg-12">
                                                <label class="label">نوع محصول</label>
                                                <div class="btn-group w-100" role="group">
                                                    <input type="radio" class="btn-check" name="productType" id="productModule" value="module" checked>
                                                    <label class="btn btn-outline-primary py-3" for="productModule">ماژول</label>

                                                    <input type="radio" class="btn-check" name="productType" id="productCabinet" value="cabinet">
                                                    <label class="btn btn-outline-primary py-3" for="productCabinet">کابینت</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="modulePanel" class="row">

                                            <div id="modulesList" class="row">
                                                <!-- ماژول‌ها با جاوااسکریپت نمایش داده می‌شوند -->
                                            </div>


                                            <div id="moduleBasedSection">
                                                <div class="row mb-4">
                                                    <div class="col-lg-12">
                                                        <label class="label">نوع محاسبه</label>
                                                        <div class="btn-group w-100" role="group">
                                                            <input type="radio" class="btn-check" name="moduleCalcType" id="moduleArea" value="area" checked>
                                                            <label class="btn btn-outline-secondary py-2" for="moduleArea">مساحت (Area)</label>

                                                            <input type="radio" class="btn-check" name="moduleCalcType" id="modulePixel" value="pixel">
                                                            <label class="btn btn-outline-secondary py-2" for="modulePixel">پیکسل (Pixel)</label>

                                                            <input type="radio" class="btn-check" name="moduleCalcType" id="moduleCount" value="count">
                                                            <label class="btn btn-outline-secondary py-2" for="moduleCount">تعداد ماژول</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- فرم بر اساس مساحت -->

                                                <div id="areaInputs">
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="form-group mb-4">
                                                                <label class="label">طول (cm)</label>
                                                                <div class="form-group position-relative">
                                                                    <input type="number" class="form-control text-dark ps-5 h-58" id="moduleLength" placeholder="مثلاً 1280" value="640">
                                                                    <i class="ri-arrow-left-right-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group mb-4">
                                                                <label class="label">عرض (cm)</label>
                                                                <div class="form-group position-relative">
                                                                    <input type="number" class="form-control text-dark ps-5 h-58" id="moduleWidth" placeholder="مثلاً 640" value="320">
                                                                    <i class="ri-arrow-up-down-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- فرم بر اساس پیکسل -->
                                                <div id="pixelInputs" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="form-group mb-4">
                                                                <label class="label">طول (px)</label>
                                                                <div class="form-group position-relative">
                                                                    <input type="number" class="form-control text-dark ps-5 h-58" id="pixelLength" placeholder="مثلاً 640">
                                                                    <i class="ri-arrow-left-right-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group mb-4">
                                                                <label class="label">عرض (px)</label>
                                                                <div class="form-group position-relative">
                                                                    <input type="number" class="form-control text-dark ps-5 h-58" id="pixelWidth" placeholder="مثلاً 320">
                                                                    <i class="ri-arrow-up-down-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                                <!-- فرم بر اساس تعداد ماژول -->
                                                <div id="countInputs" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="form-group mb-4">
                                                                <label class="label">تعداد افقی</label>
                                                                <div class="form-group position-relative">
                                                                    <input type="number" class="form-control text-dark ps-5 h-58" id="horizontalCount" placeholder="مثلاً 4" value="15">
                                                                    <i class="ri-arrow-left-right-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group mb-4">
                                                                <label class="label">تعداد عمودی</label>
                                                                <div class="form-group position-relative">
                                                                    <input type="number" class="form-control text-dark ps-5 h-58" id="verticalCount" placeholder="مثلاً 4" value="8">
                                                                    <i class="ri-arrow-up-down-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Aspect Ratio -->
                                            <div class="row mb-4">
                                                <div class="col-lg-12">
                                                    <label class="label">نسبت ابعاد (Aspect Ratio)</label>
                                                    <div class="d-flex flex-wrap gap-2" id="aspectRatioList">
                                                        <!-- با جاوااسکریپت پر می‌شود -->
                                                    </div>

                                                    <div id="pm"></div>
                                                </div>
                                            </div>
                                        </div>





































                                        <!-- بخش انتخاب کابینت (مخفی در ابتدا) -->
                                        <div id="cabinetSelectionSection" style="display: none;">
                                            <h5 class="mt-4 mb-3">انتخاب کابینت</h5>
                                            <div id="cabinetsList" class="row">
                                                <!-- کابینت‌ها با جاوااسکریپت نمایش داده می‌شوند -->
                                            </div>

                                            <div class="info-box" id="selectedCabinetInfo" style="display: none;">
                                                <h6 class="fw-bold">کابینت انتخاب شده:</h6>
                                                <p class="mb-1" id="selectedCabinetName"></p>
                                                <p class="mb-0 small text-primary" id="selectedCabinetDetails"></p>
                                            </div>




                                            <div class="row mb-4">
                                                <div class="col-lg-12">
                                                    <label class="label">نوع محاسبه کابینت</label>
                                                    <div class="btn-group w-100" role="group">
                                                        <input type="radio" class="btn-check" name="cabinetCalcType" id="cabinetArea" value="area" checked>
                                                        <label class="btn btn-outline-secondary py-2" for="cabinetArea">مساحت (Area)</label>

                                                        <input type="radio" class="btn-check" name="cabinetCalcType" id="cabinetPixel" value="pixel">
                                                        <label class="btn btn-outline-secondary py-2" for="cabinetPixel">پیکسل (Pixel)</label>

                                                        <input type="radio" class="btn-check" name="cabinetCalcType" id="cabinetCount" value="count">
                                                        <label class="btn btn-outline-secondary py-2" for="cabinetCount">تعداد کابینت</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- فرم بر اساس مساحت کابینت -->
                                            <div id="cabinetAreaInputs">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group mb-4">
                                                            <label class="label">طول صفحه (cm)</label>
                                                            <div class="form-group position-relative">
                                                                <input type="number" class="form-control text-dark ps-5 h-58" id="cabinetLength" placeholder="مثلاً 5120" value="5120">
                                                                <i class="ri-arrow-left-right-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group mb-4">
                                                            <label class="label">عرض صفحه (cm)</label>
                                                            <div class="form-group position-relative">
                                                                <input type="number" class="form-control text-dark ps-5 h-58" id="cabinetScreenWidth" placeholder="مثلاً 2560" value="2560">
                                                                <i class="ri-arrow-up-down-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- فرم بر اساس پیکسل کابینت -->
                                            <div id="cabinetPixelInputs" style="display: none;">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group mb-4">
                                                            <label class="label">طول صفحه (px)</label>
                                                            <div class="form-group position-relative">
                                                                <input type="number" class="form-control text-dark ps-5 h-58" id="cabinetPixelLength" placeholder="مثلاً 2560">
                                                                <i class="ri-arrow-left-right-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group mb-4">
                                                            <label class="label">عرض صفحه (px)</label>
                                                            <div class="form-group position-relative">
                                                                <input type="number" class="form-control text-dark ps-5 h-58" id="cabinetPixelWidth" placeholder="مثلاً 1280">
                                                                <i class="ri-arrow-up-down-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- فرم بر اساس تعداد کابینت -->
                                            <div id="cabinetCountInputs" style="display: none;">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group mb-4">
                                                            <label class="label">تعداد افقی کابینت</label>
                                                            <div class="form-group position-relative">
                                                                <input type="number" class="form-control text-dark ps-5 h-58" id="cabinetHorizontalCount" placeholder="مثلاً 4" value="4">
                                                                <i class="ri-grid-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group mb-4">
                                                            <label class="label">تعداد عمودی کابینت</label>
                                                            <div class="form-group position-relative">
                                                                <input type="number" class="form-control text-dark ps-5 h-58" id="cabinetVerticalCount" placeholder="مثلاً 4" value="4">
                                                                <i class="ri-grid-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>







                                        </div>



















                                        <div class="info-box" id="selectedModuleInfo" style="display: none;">
                                            <h6 class="fw-bold">ماژول انتخاب شده:</h6>
                                            <p class="mb-0  small text-primary" id="selectedModuleDetails"></p>
                                            <p class="mb-1 ltr EN" id="selectedModuleName"></p>
                                        </div>

                                        <div class="col-lg-12 mt-4">
                                            <div class="form-group d-flex gap-3 justify-content-between">
                                                <button class="btn btn-primary bg-primary bg-opacity-10 text-primary py-3 px-5 fw-semibold border-0" disabled>قبلی</button>
                                                <button class="btn btn-primary py-3 px-5 fw-semibold text-white" id="goToStep2">بعدی</button>
                                            </div>
                                        </div>
                                    </div>









                                    <!-- مرحله 3: انتخاب کنترلر -->
                                    <div class="tab-pane fade" id="step2-tab-pane" role="tabpanel" aria-labelledby="step2-tab" tabindex="0">
                                        <h4 class="fs-18 fw-semibold">مرحله ۳: انتخاب سیستم کنترل</h4>
                                        <p class="text-gray-light mb-4">برند کنترلر مورد نظر را انتخاب کنید</p>

                                        <div class="row" id="controllerList">
                                            <!-- با جاوااسکریپت پر می‌شود -->
                                        </div>








                                        <h4 class="fs-18 fw-semibold">نوع دریافت و ارسال</h4>

                                        <div class="row" id="controllerList">
                                            <div class="row" id="controllerList">
                                                <div class="col-lg-3 col-md-6 mb-3 bg-green">
                                                    <div class="card module-card" data-mode="online">
                                                        <div class="card-body text-center">
                                                            <h5 class="card-title fw-bold">آنلاین</h5>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-6 mb-3">
                                                    <div class="card module-card " data-mode="offline">
                                                        <div class="card-body text-center">
                                                            <h5 class="card-title fw-bold">آفلاین</h5>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-3 col-md-6 mb-3">
                                                    <div class="card module-card " data-mode="both">
                                                        <div class="card-body text-center">
                                                            <h5 class="card-title fw-bold">هردو</h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="receiverList" class="row"></div>



                                        <!-- بخش اطلاعات کیفیت (اضافه شده) -->
                                        <div id="final-details">
                                            <!-- بخش‌های زیر توسط جاوااسکریپت پر می‌شوند -->
                                            <!-- کیفیت تصویر و نسبت ابعاد -->
                                            <!-- اطلاعات کارت‌ها -->
                                            <!-- اطلاعات پاور -->
                                            <!-- اطلاعات پردازنده‌ها -->
                                        </div>

                                        <div class="receiver"></div>



                                        <div class="col-lg-12 mt-4">
                                            <div class="form-group d-flex gap-3 justify-content-between">
                                                <button class="btn btn-primary bg-primary bg-opacity-10 text-primary py-3 px-5 fw-semibold border-0" id="backToStep1">قبلی</button>
                                                <button class="btn btn-primary py-3 px-5 fw-semibold text-white" id="goToStep3">بعدی</button>
                                            </div>
                                        </div>



                                    </div>




                                    <!-- مرحله 4: نمایش محاسبات نهایی -->
                                    <div class="tab-pane fade" id="step3-tab-pane" role="tabpanel" aria-labelledby="step3-tab" tabindex="0">
                                        <h4 class="fs-18 fw-semibold">مرحله ۴: مصالح تلویزیون</h4>
                                        <p class="text-gray-light mb-4">جزئیات فنی پروژه</p>

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="card bg-light border-0 rounded-10 mb-4">
                                                    <div class="card-body">
                                                        <h6 class="fw-bold">اطلاعات ماژول انتخاب شده</h6>
                                                        <hr>
                                                        <p><strong>کد ماژول:</strong> <span id="finalModuleCode">-</span></p>
                                                        <p><strong>نام:</strong> <span id="finalModuleName">-</span></p>
                                                        <p><strong>پیکسل پیچ:</strong> <span id="finalPixelPitch">-</span></p>
                                                        <p><strong> مصرف برق در متر مربع:</strong> <span id="finalPower">-</span></p>
                                                        <p><strong>روشنایی:</strong> <span id="finalBrightness">-</span></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="card bg-light border-0 rounded-10 mb-4">
                                                    <div class="card-body">
                                                        <h6 class="fw-bold">اطلاعات صفحه نمایش</h6>
                                                        <hr>
                                                        <p><strong>ابعاد (cm):</strong> <span id="finalScreenSize">-</span></p>
                                                        <p><strong>پیکسل (px):</strong> <span id="finalScreenPixel">-</span></p>
                                                        <p><strong>تعداد ماژول/کابینت:</strong> <span id="finalScreenCount">-</span></p>
                                                        <p><strong>مساحت (m²):</strong> <span id="finalArea">-</span></p>
                                                        <p><strong>تعداد پیکسل کل:</strong> <span id="finalTotalPixel">-</span></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="receiver"></div>

                                        <!-- بخش اطلاعات کیفیت (اضافه شده) -->
                                        <div id="all-details">
                                            <!-- بخش‌های زیر توسط جاوااسکریپت پر می‌شوند -->
                                            <!-- کیفیت تصویر و نسبت ابعاد -->
                                            <!-- اطلاعات کارت‌ها -->
                                            <!-- اطلاعات پاور -->
                                            <!-- اطلاعات پردازنده‌ها -->
                                        </div>




                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card bg-light border-0 rounded-10 mb-4">
                                                    <div class="card-body">
                                                        <h6 class="fw-bold">اطلاعات کنترلر</h6>
                                                        <hr>
                                                        <p><strong>برند:</strong> <span id="finalControllerBrand">-</span></p>
                                                        <p><strong>تعداد کنترلر مورد نیاز:</strong> <span id="finalControllerCount">-</span></p>
                                                    </div>


                                                </div>
                                            </div>
                                        </div>


                                        <div class="financeDetail"></div>



                                        <div class="col-lg-12 mt-4">
                                            <div class="form-group d-flex gap-3 justify-content-between">
                                                <button class="btn btn-primary bg-primary bg-opacity-10 text-primary py-3 px-5 fw-semibold border-0" id="backToStep2">قبلی</button>
                                                <button class="btn btn-primary py-3 px-5 fw-semibold text-white" id="goToStep4">بعدی</button>
                                            </div>
                                        </div>


                                    </div>




                                    <!-- مرحله 5: ثبت اولیه اطلاعات -->
                                    <div class="tab-pane fade" id="step4-tab-pane" role="tabpanel" aria-labelledby="step4-tab" tabindex="0">
                                        <h4 class="fs-18 fw-semibold">مرحله 5: اطلاعات پروژه</h4>
                                        <p class="text-gray-light mb-4">اطلاعات نهایی پروژه</p>




                                        <div id="areaInputs">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="form-group mb-4">
                                                        <label class="label">عنوان پروژه</label>
                                                        <div class="form-group position-relative">
                                                            <input type="text" name="project_title" class="form-control text-dark ps-5 h-58" placeholder="مثلاً پروژه شهرداری منطقه 2" id="project_title">
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-lg-12">
                                                    <div class="form-group mb-4">
                                                        <label class="label">انتخاب مشتری</label>
                                                        <div class="form-group position-relative">
                                                            <select class="form-control chosen text-dark ps-5 h-58" style="width: 100%;" name="customer" id="customer">
                                                                <option selected disabled>انتخاب مشتری</option>

                                                                <?php if (isset($AllCustomers)): foreach ($AllCustomers as $C): ?>
                                                                        <option value="<?= $C['id'] ?>"><?= $C['first_name'] . ' ' . $C['last_name'] ?></option>
                                                                <?php endforeach;
                                                                endif; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-lg-6">
                                                    <div class="form-group mb-4">
                                                        <label class="label">استان پروژه</label>
                                                        <div class="form-group position-relative">
                                                            <input type="text" name="province" class="form-control text-dark ps-5 h-58" placeholder="استان" id="province">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group mb-4">
                                                        <label class="label">شهر پروژه</label>
                                                        <div class="form-group position-relative">
                                                            <input type="text" name="city" class="form-control text-dark ps-5 h-58" placeholder="شهر" id="city">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="form-group mb-4">
                                                        <label class="label">وضعیت پروژه</label>
                                                        <div class="form-group position-relative">
                                                            <select class="form-control text-dark ps-5 h-58" style="width: 100%;" name="status" id="status">
                                                                <option selected disabled>انتخاب وضعیت</option>
                                                                <option value="draft">پیش نویس</option>
                                                                <option value="calculating">درحال محاسبه</option>
                                                                <option value="quoted">اطلاع رسانی شده</option>
                                                                <option value="approved">تایید شده</option>
                                                                <option value="inprogress">درحال انجام</option>
                                                                <option value="completed">به پایان رسیده</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-lg-12">
                                                    <div class="form-group mb-4">
                                                        <label class="label">آدرس پروژه</label>
                                                        <div class="form-group position-relative">
                                                            <input type="text" name="project_address" class="form-control text-dark ps-5 h-58" placeholder="آدرس دقیق" id="address">
                                                        </div>
                                                    </div>
                                                </div>




                                                <div class="col-lg-4">
                                                    <div class="form-group mb-4">
                                                        <label class="label">تاریخ ارائه</label>
                                                        <div class="form-group position-relative">
                                                            <input data-jdp type="text" name="offer_date" class="form-control text-dark ps-5 h-58" placeholder="تاریخ ارائه" autocomplete="off" id="offer_date">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group mb-4">
                                                        <label class="label">تاریخ شروع</label>
                                                        <div class="form-group position-relative">
                                                            <input data-jdp type="text" name="start_date" class="form-control text-dark ps-5 h-58" placeholder="تاریخ شروع" autocomplete="off" id="start_date">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="form-group mb-4">
                                                        <label class="label">تاریخ اتمام</label>
                                                        <div class="form-group position-relative">
                                                            <input data-jdp type="text" name="end_date" class="form-control text-dark ps-5 h-58" placeholder="تاریخ اتمام" autocomplete="off" id="end_date">
                                                        </div>
                                                    </div>
                                                </div>












                                            </div>
                                        </div>




                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <button type="submit" id="final" class="btn  btn-primary py-3 px-5 fw-semibold text-white w-100">تأیید و ثبت نهایی</button>
                                            </div>
                                        </div>


                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js -->
    <script src="<?= base_url() ?>assets/js/jquery-3.6.0.min.js"></script>
    <script src="<?= base_url() ?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() ?>assets/js/addNew.js"></script>

    <script src="<?= base_url() ?>/assets/js/feather.min.js"></script>

    <script src="<?= base_url() ?>assets/js/sidebar-menu.js"></script>
    <script src="<?= base_url() ?>assets/js/simplebar.min.js"></script>
    <script src="<?= base_url() ?>assets/js/custom/custom.js"></script>





    <link rel="stylesheet" href="<?= base_url() ?>assets/JalaliDatePicker-main/dist/jalalidatepicker.min.css">
    <script type="text/javascript" src="<?= base_url() ?>assets/JalaliDatePicker-main/dist/jalalidatepicker.min.js"></script>

    <link rel="stylesheet" href="<?= base_url() ?>assets/chosen/chosen.css">
    <script type="text/javascript" src="<?= base_url() ?>assets/chosen/chosen.jquery.min.js"></script>

    <script>
        jalaliDatepicker.startWatch();
        $(".chosen").chosen();
    </script>

    <style>
        .selex{
            background: darkturquoise;
        }
        hr{
            width: 70% !important;
        }
        .processor-card{
            cursor: pointer;
        }
        .border-primary{
            background: powderblue !important;
        }
    </style>