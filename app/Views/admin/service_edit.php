 <div class="container-fluid">
     <div class="main-content d-flex flex-column px-0">
         <div class="m-auto mw-510">
             <form action="<?= base_url() ?>admin/services/update/<?= $Service['id'] ?>" method="post">
                 <div class="d-flex align-items-center gap-4 mb-3">
                     <h6 class="fs-3 mb-0">افزودن سرویس</h6>
                 </div>

                 <div class="d-sm-flex gap-3 mb-4" style="width: 400px;">


                     <?php if (session()->getFlashdata('error')): ?>
                         <div class="alert alert-danger" style="width: 100%;">
                             <?= session()->getFlashdata('error') ?>
                         </div>
                     <?php endif; ?>

                 </div>


                 <div class="card bg-white border-0 rounded-10 mb-4">
                     <div class="card-body p-4">
                         <div class="form-group mb-4"> <label class="label">نام سرویس</label>
                             <input type="text" name="name" class="form-control h-58" placeholder="نام سرویس" value="<?= $Service['name'] ?>">
                         </div>



                         <div class="form-group mb-2"> <label class="label">قیمت</label>
                             <div class="form-group">
                                 <div class="password-wrapper position-relative">
                                     <input type="text" name="price" class="form-control h-58" placeholder="قیمت" value="<?= $Service['price'] ?>">
                                 </div>
                             </div>
                         </div>



                         <div class="form-group mb-0"> <label class="label">ردیف</label>
                             <div class="form-group">
                                 <div class="password-wrapper position-relative">
                                     <input type="text" name="ord" class="form-control h-58" placeholder="ردیف" value="<?= $Service['ord'] ?>">
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>





                 <button class="btn btn-primary fs-16 fw-semibold text-dark heading-fornt py-2 py-md-3 px-4 text-white w-100">بروزرسانی</button>
             </form>
         </div>


     </div>
 </div>