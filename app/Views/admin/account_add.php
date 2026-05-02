 <div class="container-fluid">
     <div class="main-content d-flex flex-column px-0">
         <div class="m-auto mw-510">
             <form action="<?= base_url() ?>admin/accounts/add" method="post">
                 <div class="d-flex align-items-center gap-4 mb-3">
                     <h6 class="fs-3 mb-0">افزودن اکانت</h6>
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
                         <div class="form-group mb-4"> <label class="label">انتخاب سرویس</label>
                             <select class="form-control h-58" name="service">
                                 <?php foreach ($Service as $S): ?>
                                     <option value="<?= $S['id'] ?>"><?= $S['name'] ?> [ موجودی : <?= $S['qty'] ?> عدد ]</option>
                                 <?php endforeach; ?>
                             </select>
                         </div>

                         <div class="form-group mb-2"> <label class="label">ساب</label>
                             <div class="form-group">
                                 <div class="password-wrapper position-relative">
                                     <input type="text" name="sub" class="form-control h-58" placeholder="ساب">
                                 </div>
                             </div>
                         </div>


                         <div class="form-group mb-2"> <label class="label">لینک</label>
                             <div class="form-group">
                                 <div class="password-wrapper position-relative">
                                     <input type="text" name="link" class="form-control h-58" placeholder="لینک">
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