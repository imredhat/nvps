 <div class="container-fluid">
     <div class="main-content d-flex flex-column px-0">
         <div class="m-auto mw-510">
             <form action="<?= base_url() ?>admin/users/new" method="post">
                 <div class="d-flex align-items-center gap-4 mb-3">
                     <h6 class="fs-3 mb-0">افزودن همکار</h6>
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
                         

                         <div class="form-group mb-2"> <label class="label">نام</label>
                             <div class="form-group">
                                 <div class="password-wrapper position-relative">
                                     <input type="text" name="name" class="form-control h-58" >
                                 </div>
                             </div>
                         </div>


                         <div class="form-group mb-2"> <label class="label">نام فروشگاه</label>
                             <div class="form-group">
                                 <div class="password-wrapper position-relative">
                                     <input type="text" name="shop_name" class="form-control h-58" >
                                 </div>
                             </div>
                         </div>


                         <div class="form-group mb-2"> <label class="label">نام کاربری</label>
                             <div class="form-group">
                                 <div class="password-wrapper position-relative">
                                     <input type="text" name="user" class="form-control h-58" >
                                 </div>
                             </div>
                         </div>


                         <div class="form-group mb-2"> <label class="label">رمز عبور</label>
                             <div class="form-group">
                                 <div class="password-wrapper position-relative">
                                     <input type="text" name="pass" class="form-control h-58" >
                                 </div>
                             </div>
                         </div>


                         <div class="form-group mb-2"> <label class="label">معرف</label>
                             <div class="form-group">
                                 <div class="password-wrapper position-relative">
                                     <input type="text" name="refral" class="form-control h-58" >
                                 </div>
                             </div>
                         </div>


                         <div class="form-group mb-2"> <label class="label">کیف پول</label>
                             <div class="form-group">
                                 <div class="password-wrapper position-relative">
                                     <input type="text" name="wallet" class="form-control h-58" >
                                 </div>
                             </div>
                         </div>





                     </div>
                 </div>





                 <button class="btn btn-primary fs-16 fw-semibold text-dark heading-fornt py-2 py-md-3 px-4 text-white w-100">افزودن</button>
             </form>
         </div>


     </div>
 </div>