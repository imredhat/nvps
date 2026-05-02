 

 <div class="container-fluid">

     <div class="main-content d-flex flex-column px-0">

         <div class="m-auto mw-510 py-5">

             <div class="d-flex align-items-center gap-4 mb-3">

                 <h4 class="fs-3 mb-0">خرید سرویس</h4>

             </div>



             <form action="<?= base_url() ?>user/purchase/add" method="post">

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

                                     <option value="<?= $S['id'] ?>"><?= $S['name'] ?></option>

                                 <?php endforeach; ?>

                             </select>

                         </div>

                         <div class="form-group mb-0">

                             <label class="label">تعداد</label>

                             <div class="form-group">

                                 <div class="password-wrapper position-relative">

                                     <div class="product-quantity w-100 bg-e2e8f0">

                                         <div class="add-to-cart-counter gap-2 justify-content-between">

                                             <button type="submit" class="minusBtn"></button>

                                             <input name="qty" type="text" size="25" value="1" class="count">

                                             <button type="submit" class="plusBtn"></button>

                                         </div>

                                     </div>

                                 </div>

                             </div>

                         </div>

                     </div>

                 </div>



                 <button class="btn btn-primary fs-16 fw-semibold text-dark heading-fornt py-2 py-md-3 px-4 text-white w-100">خرید</button>

             </form>

         </div>





     </div>

 </div>



 <script src="<?= base_url() ?>assets/js/jquery-3.6.0.min.js"></script>



 <script src="<?= base_url() ?>assets/js/bootstrap.bundle.min.js"></script>



 <script src="<?= base_url() ?>assets/js/rangeslider.min.js"></script>

 <script src="<?= base_url() ?>assets/js/custom/custom.js"></script>





 <script>

     try {

         var resultEl = document.querySelector(".resultSet"),

             plusMinusWidgets = document.querySelectorAll(".add-to-cart-counter");

         for (var i = 0; i < plusMinusWidgets.length; i++) {

             plusMinusWidgets[i].querySelector(".minusBtn").addEventListener("click", clickHandler);

             plusMinusWidgets[i].querySelector(".plusBtn").addEventListener("click", clickHandler);

             // plusMinusWidgets[i].querySelector(".count").addEventListener("change", changeHandler);

         }



         function clickHandler(event) {

             event.preventDefault();

             var countEl = event.target.parentNode.querySelector(".count");

             if (event.target.className.match(/\bminusBtn\b/)) {

                 countEl.value = Number(countEl.value) - 1;



             } else if (event.target.className.match(/\bplusBtn\b/)) {

                 if (event.target.className.match(/\bpss\b/)) {

                     countEl.value = Number(countEl.value) + 1;



                 } else {

                     countEl.value = Number(countEl.value) + 1;

                 }

             }

             triggerEvent(countEl, "change");

         };



         function triggerEvent(el, type) {

             if ('createEvent' in document) {

                 var e = document.createEvent('HTMLEvents');

                 e.initEvent(type, false, true);

                 el.dispatchEvent(e);

             } else {

                 var e = document.createEventObject();

                 e.eventType = type;

                 el.fireEvent('on' + e.eventType, e);

             }

         }

     } catch {}

 </script>