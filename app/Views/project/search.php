<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card bg-white border-0 rounded-10 mb-4">
            <div class="card-body p-4">
                <h4 class="fs-18 mb-4">جستجوی پروژه</h4>

                <div class="tab-content" id="myTab3Content">
                    <div class="tab-pane fade active show" id="preview4-tab-pane" role="tabpanel" aria-labelledby="preview4-tab" tabindex="0">
                        <form class="src-form" action="<?php echo base_url() ?>Search/get" method="GET">



                            <div class="form-group mb-4 position-relative">
                                <label for="user_select" class="form-label">انتخاب مشتری</label>
                                <select name="customer_id" class="form-control bg-body-bg border-0 text-dark rounded-pill chosen">
                                    <option disabled selected value="">انتخاب مشتری...</option>
                                    <?php foreach ($User as $U): ?>
                                        <option value="<?php echo $U['id']; ?>"><?php echo $U['id'] . ' - ' . $U['first_name'] . ' ' . $U['last_name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>



                            <div class="row">
                                <label for="origin_input" class="form-label">کلمه مورد نظر</label>

                                <div class="col-sm-12 form-group mb-4 position-relative">
                                    <input name="search" type="text" class="form-control bg-body-bg border-0 text-dark rounded-pill" placeholder=" مثلا : فول کالر">
                                </div>


                            </div>

                            <div class="row">
                                <label for="contact_start_date" class="form-label">بر اساس تاریخ </label>

                                <div class="col-sm-6 form-group mb-4 position-relative">
                                    <input data-jdp autocomplete="off" type="text" id="from_date" name="from_date" class="form-control bg-body-bg border-0 text-dark rounded-pill date" placeholder="تاریخ تماس از ...">
                                </div>
                                <div class="col-sm-6 form-group mb-4 position-relative">
                                    <input data-jdp  autocomplete="off" type="text" id="to_date" name="to_date" class="form-control bg-body-bg border-0 text-dark rounded-pill date" placeholder="تاریخ تماس تا ...">
                                </div>
                            </div>



                            <div class="row">

                                <div class="col-sm-12 form-group mb-4 position-relative">
                                    <label for="trip_status" class="form-label">وضعیت پروژه</label>
                                    <select name="status" class="form-control bg-body-bg border-0 text-dark rounded-pill ">
                                        <option disabled selected value="">انتخاب وضعیت پروژه...</option>

                                        <option value="draft">پیش‌نویس</option>
                                        <option value="calculating">در حال محاسبه</option>
                                        <option value="quoted">پیشنهاد قیمت</option>
                                        <option value="approved">تأیید شده</option>
                                        <option value="completed">تکمیل شده</option>
                                        <option value="inprogress">در حال اجرا</option>
                                    </select>
                                </div>



                            </div>

                            <button class="btn btn-outline-success fw-semibold py-2 px-sm-4 hover-white print_btn" type="submit">جستجو</button>


                            <?php

                            $current_url = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                            $print_url   = str_replace("All", "All/Print", $current_url);
                            ?>
                            <!-- <a href="<?php echo $print_url ?>" class="btn btn-outline-success fw-semibold py-2 px-sm-4 hover-white print_btn"> -->




                                <!-- جستجو </a> -->

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="<?php echo base_url() ?>assets/js/jquery-3.6.0.min.js"></script>

<script src="<?php echo base_url() ?>assets/chosen/chosen.jquery.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url() ?>assets/chosen/chosen.min.css" />

<link rel="stylesheet" href="<?= base_url() ?>assets/JalaliDatePicker-main/dist/jalalidatepicker.min.css">
<script type="text/javascript" src="<?= base_url() ?>assets/JalaliDatePicker-main/dist/jalalidatepicker.min.js"></script>


<script src="<?= base_url() ?>assets/js/sidebar-menu.js"></script>
<script src="<?= base_url() ?>assets/js/simplebar.min.js"></script>
<script src="<?= base_url() ?>assets/js/custom/custom.js"></script>

<script>
    $(".chosen").chosen();
            jalaliDatepicker.startWatch();


    // $("body").on("click", ".print_btn", function(e) {

    //     e.preventDefault();
    //     // alert("dsfsdf");

    //     let formData = $(".src-form").serialize();
    //     let cururl = $(this).attr("href");
    //     cururl += "?" + formData;


    //     const width = screen.width;
    //     const height = screen.height;
    //     const left = 0;
    //     const top = 0;

    //     return window.open(cururl, '_blank', `width=${width},height=${height},top=${top},left=${left}`);

    // });
</script>


<style>
    .chosen-container.chosen-container-single {
        width: 100% !important;
    }



    a.chosen-single {
        padding: 15px !important;
        height: 50px !important;
        font-size: 15px;
    }

    li.active-result {
        font-size: 16px;
        padding: 10px !important;
    }

    b {
        margin-top: 20px;
        margin-right: -1px;
    }
</style>