<div class="m-auto py-5" style="max-width: 1024; width: 1024px;">
    <div class="col-lg-12">
        <div class="card bg-white border-0 rounded-10 mb-4">
            <div class="card-body p-4">
                <div class="d-sm-flex text-center justify-content-between align-items-center border-bottom pb-20 mb-20">
                    <h4 class="fw-semibold fs-18 mb-sm-0">سرویس ها</h4>
                    <a href="<?= base_url('/admin/services/add') ?>">
                    <button class="border-0 btn btn-primary py-2 px-3 px-sm-4 text-white fs-14 fw-semibold rounded-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                        <span class="py-sm-1 d-block text-white"> <i class="ri-add-line text-white"></i> <span>افزودن سرویس</span> </span></a>
                    </button>
                </div>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="preview-tab-pane" role="tabpanel" aria-labelledby="preview-tab" tabindex="0">
                        <div class="default-table-area ">
                            <div class="table-responsive">
                                <table class="table align-middle" id="myTable">
                                    <thead>
                                        <tr>
                                            <th scope="col">ردیف</th>
                                            <th scope="col">سرویس</th>
                                            <th scope="col">تعداد</th>
                                            <th scope="col">ردیف</th>
                                            <th scope="col">قیمت</th>
                                            <th scope="col">عملیات</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php foreach ($Service as $S): ?>
                                            <tr>
                                                <th scope="col"><?= $S['id'] ?></th>
                                                <th scope="col"><?= $S['name'] ?></th>
                                                <th scope="col"><?= $S['qty'] ?></th>
                                                <th scope="col"><?= $S['ord'] ?></th>
                                                <th scope="col"><?= number_format($S['price']) ?> ت</th>
                                                <th scope="col">

                                                    <a href="<?= base_url('/admin/services/edit/').$S['id'] ?>">ویرایش</a> | 
                                                    <a href="<?= base_url('/admin/services/remove/').$S['id'] ?>">حذف</a>

                                                </th>
                                            </tr>
                                        <?php endforeach; ?>




                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="code-tab-pane" role="tabpanel" aria-labelledby="code-tab"
                        tabindex="0"> <button
                            class="btn btn-outline-primary bg-white btn-sm copy-btn position-absolute top-0 end-0"
                            data-clipboard-target="#basicAlertsCode"> Copy </button>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>