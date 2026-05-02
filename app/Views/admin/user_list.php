<div class="m-auto py-5" style="max-width: 1024; width: 1024px;">
    <div class="col-lg-12">
        <div class="card bg-white border-0 rounded-10 mb-4">
            <div class="card-body p-4">
                <div class="d-sm-flex text-center justify-content-between align-items-center border-bottom pb-20 mb-20">
                    <h4 class="fw-semibold fs-18 mb-sm-0">همکاران</h4>





                    <a href="<?= base_url('/admin/users/add') ?>">
                        <button class="border-0 btn btn-primary py-2 px-3 px-sm-4 text-white fs-14 fw-semibold rounded-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                            <span class="py-sm-1 d-block text-white"> <i class="ri-add-line text-white"></i> <span>افزودن همکار</span> </span></a>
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
                                            <th scope="col">نام</th>
                                            <th scope="col">فروشگاه</th>
                                            <th scope="col">نام کاربری</th>
                                            <th scope="col">معرف</th>
                                            <th scope="col">نوع</th>
                                            <th scope="col">موجودی</th>
                                            <th scope="col">عملیات</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php foreach ($Users as $S): ?>
                                            <tr>
                                                <th scope="col"><?= $S['id'] ?></th>
                                                <th scope="col"><?= $S['name'] ?></th>
                                                <th scope="col"><?= $S['shop_name'] ?></th>
                                                <th scope="col"><?= $S['user'] ?></th>
                                                <th scope="col"><?= $S['refral'] ?></th>
                                                <th scope="col"><?= $S['type'] ?></th>
                                                <th scope="col"><?= number_format($S['wallet']) ?></th>

                                                <th scope="col">

                                                    <a data-userid="<?= $S['id'] ?>" data-bs-toggle="modal" data-bs-target="#chargeModal" href="<?= base_url('/admin/users/charge/') . $S['id'] ?>">شارژ</a> |
                                                    <a href="<?= base_url('/admin/users/edit/') . $S['id'] ?>">ویرایش</a> |
                                                    <a href="<?= base_url('/admin/users/remove/') . $S['id'] ?>">حذف</a>

                                                </th>
                                            </tr>
                                        <?php endforeach; ?>




                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>




<div class="tab-pane fade show active" id="preview-tab-pane" role="tabpanel" aria-labelledby="preview-tab" tabindex="0">

    <div class="modal fade" id="chargeModal" tabindex="-1" aria-labelledby="chargeModalLable" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="chargeModalLable">شارژ کاربر</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="<?= base_url('admin/users/charge') ?>" method="post">


                    <div class="modal-body">
                        <div class="card bg-white border-0 rounded-10 mb-4">
                            <div class="card-body p-4">

                                <div class="form-group mb-4"> <label class="label">مبلغ (تومان)</label>
                                    <input id="amount" type="text" name="amount" class="form-control h-58" placeholder="1.000.000" />
                                    <input type="hidden" name="userid" />
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger text-white" data-bs-dismiss="modal">بستن</button>
                        <button type="submit" id="updateWallet" class="btn btn-primary text-white">ذخیره تغییرات</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>




<?php if (session()->getFlashdata('error')): ?>


    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast fade show" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header"> RAZEM <strong class="me-auto"></strong> <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button> </div>
            <div class="toast-body"> <?= session()->getFlashdata('error') ?></div>
        </div>
    </div>




<?php endif; ?>


<?php if (session()->getFlashdata('sucsess')): ?>


    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast fade show" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header"> RAZEM <strong class="me-auto"></strong> <button type="button" class="btn-close aler" data-bs-dismiss="toast" aria-label="Close"></button> </div>
            <div class="toast-body"> <?= session()->getFlashdata('sucsess') ?></div>
        </div>
    </div>




<?php endif; ?>