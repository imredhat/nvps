<!-- Bootstrap CSS -->
<link href="<?= base_url() ?>assets/css/bootstrap.min.css" rel="stylesheet">
<!-- Remix Icon -->
<link href="<?= base_url() ?>assets/css/remixicon.css" rel="stylesheet">
<link href="<?= base_url() ?>assets/css/app.css" rel="stylesheet">


<script src="<?= base_url() ?>assets/js/sidebar-menu.js"></script>
<script src="<?= base_url() ?>assets/js/simplebar.min.js"></script>
<script src="<?= base_url() ?>assets/js/custom/custom.js"></script>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card bg-white border-0 rounded-10 mb-4">
                    <div class="card-body p-4">

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="preview-tab-pane" role="tabpanel" aria-labelledby="preview-tab" tabindex="0">

                                <!-- Tab Content -->
                                <div class="tab-content" id="myTabstepContent">

                                    <h4 class="fs-18 fw-semibold">محاسبات مالی</h4>
                                    <p class="text-gray-light mb-4">اطلاعات نهایی پروژه</p>




                                    <?php if (!empty($Project)): ?>
                                        <?php foreach ($Project as $item): ?>

                                            <?php
                                            // تعیین رنگ و ترجمه وضعیت
                                            switch ($item['status']) {
                                                case 'draft':
                                                    $statusColor = '#6c757d';
                                                    $statusText = 'پیش‌نویس';
                                                    break;
                                                case 'calculating':
                                                    $statusColor = '#17a2b8';
                                                    $statusText = 'در حال محاسبه';
                                                    break;
                                                case 'quoted':
                                                    $statusColor = '#007bff';
                                                    $statusText = 'پیشنهاد قیمت';
                                                    break;
                                                case 'approved':
                                                    $statusColor = '#28a745';
                                                    $statusText = 'تأیید شده';
                                                    break;
                                                case 'completed':
                                                    $statusColor = '#20c997';
                                                    $statusText = 'تکمیل شده';
                                                    break;
                                                case 'inprogress':
                                                    $statusColor = '#ffc107';
                                                    $statusText = 'در حال اجرا';
                                                    break;
                                                default:
                                                    $statusColor = '#6c757d';
                                                    $statusText = 'نامشخص';
                                            }
                                            ?>

                                            <div style="border:1px solid #007bff; padding:15px; margin-bottom:15px; border-radius:8px; background:#f8f9fa;">
                                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                                                    <h3 style="margin:0; font-size:1.3em;">عنوان پروژه :
                                                        <?= esc($item['project_name'] ?? 'بدون نام'); ?>
                                                    </h3>
                                                    <span style="background:<?= $statusColor ?>; color:#fff; padding:5px 10px; border-radius:5px; font-size:0.85em;">
                                                        <?= esc($statusText); ?>
                                                    </span>
                                                </div>

                                                <div style="display:flex; flex-wrap:wrap; justify-content:space-between;">
                                                    <!-- ستون چپ -->
                                                    <div style="flex:0 0 48%;">
                                                        <p><strong>کد پروژه:</strong> <?= esc($item['project_code']); ?></p>
                                                        <p><strong>مکان اجرا:</strong> <?= esc($item['province']); ?> - <?= esc($item['city']); ?></p>
                                                        <p><strong>ابعاد:</strong>
                                                            <?= esc($item['screen_width_cm']); ?>cm × <?= esc($item['screen_height_cm']); ?>cm
                                                            (<?= esc($item['screen_area_m2']); ?> m²)
                                                        </p>
                                                    </div>

                                                    <!-- ستون راست -->
                                                    <div style="flex:0 0 48%;">
                                                        <p><strong>ماژول:</strong> <?= esc($item['module_name']); ?></p>
                                                        <p><strong>کنترلر:</strong> <?= esc($item['controller_brand']); ?></p>
                                                        <p><strong>رزولوشن:</strong>
                                                            <?= esc($item['screen_pixels_width']); ?>×<?= esc($item['screen_pixels_height']); ?>
                                                            (<?= esc($item['screen_quality']); ?>)
                                                        </p>
                                                    </div>
                                                </div>


                                            </div>

                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p>هیچ پروژه‌ای برای نمایش وجود ندارد.</p>
                                    <?php endif; ?>





                                    <style>
                                        h1 {
                                            background: aliceblue;
                                            padding: 20px;
                                            font-size: 25px;
                                            text-align: center;
                                        }

                                        .item {
                                            padding: 20px 0px;
                                        }

                                        .item-row {
                                            display: flex;
                                            align-items: center;
                                            margin-bottom: 15px;
                                            padding: 10px;
                                            border: 1px solid #eee;
                                            border-radius: 5px;
                                            height: 60px;
                                        }

                                        .item-row span,
                                        .item-row input {
                                            margin-left: 15px;
                                        }

                                        .item-row input[type="checkbox"] {
                                            margin-right: 10px;
                                            width: 20px;
                                            height: 20px;
                                            margin-top: -10px;
                                        }

                                        .item-row input[type="number"],
                                        .item-row input[type="text"] {
                                            width: 100px;
                                            padding: 5px;
                                        }




                                        .items_overhead {
                                            display: flex;
                                            align-items: center;
                                            margin-bottom: 15px;
                                            padding: 10px;
                                            border: 1px solid #eee;
                                            border-radius: 5px;
                                            height: 60px;
                                        }

                                        .items_overhead span,
                                        .items_overhead input {
                                            margin-left: 15px;
                                        }

                                        .items_overhead input[type="checkbox"] {
                                            margin-right: 10px;
                                            width: 20px;
                                            height: 20px;
                                            margin-top: -10px;
                                        }

                                        .items_overhead input[type="number"],
                                        .items_overhead input[type="text"] {
                                            width: 100px;
                                            padding: 5px;
                                        }


                                        .total-price {
                                            font-size: 1.5em;
                                            font-weight: bold;
                                            margin-top: 20px;
                                            padding: 15px;
                                            background-color: #f0f0f0;
                                            border-radius: 5px;
                                            text-align: center;
                                        }

                                        .total-price {
                                            position: fixed;
                                            bottom: 0;
                                            left: 0;
                                            width: 100%;
                                            background-color: #f0f0f0;
                                            padding: 15px 20px;
                                            text-align: center;
                                            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
                                            z-index: 1000;
                                        }

                                        .labor-tag {
                                            background-color: #ffc107;
                                            /* رنگ زرد */
                                            color: #333;
                                            padding: 2px 8px;
                                            border-radius: 3px;
                                            font-size: 0.8em;
                                        }


                                        .col-md-6 input[type="text"] {
                                            width: 100%;
                                            padding: 5px;
                                        }

                                        .card-body p span {
                                            direction: rtl;
                                        }
                                    </style>

                                    <div class="container mt-4">


                                        <form method="post" action="<?= base_url() ?>Project/AddFinance">
                                            <div id="itemsContainer">
                                                <?php if (isset($items)): ?>
                                                    <h1>لیست مصالح و خدمات پروژه</h1>


                                                    <?php foreach ($items as $item): ?>
                                                        <div class="item-row" id="item-row-<?= $item['id'] ?>">
                                                            <input name="item-checkbox-<?= $item['id'] ?>" type="checkbox" class="item-checkbox" data-id="<?= $item['id'] ?>"
                                                                data-name="<?= htmlspecialchars($item['item_name']) ?>"
                                                                data-unit="<?= htmlspecialchars($item['unit_type']) ?>"
                                                                data-base-price="<?= $item['base_price'] ?>"
                                                                data-is-labor="<?= $item['is_labor'] ?>">

                                                            <span class="item" style="flex-grow: 1;"><?= htmlspecialchars($item['item_name']) ?> (<?= htmlspecialchars($item['unit_type']) ?>)</span>
                                                            <?php if ($item['is_labor']): ?>
                                                                <span class="labor-tag">اجرا</span>
                                                            <?php endif; ?>

                                                            <!-- فیلدهای این آیتم فقط در صورت فعال بودن checkbox نمایش داده می شوند -->
                                                            <div id="item-details-<?= $item['id'] ?>" style="display: none;">
                                                                <input name="items-item-quantity-<?= $item['id'] ?>" type="number" class="item-quantity" data-id="<?= $item['id'] ?>" placeholder="تعداد" value="1" min="1">
                                                                <input name="items-unit-price-<?= $item['id'] ?>" type="text" class="item-unit-price" data-id="<?= $item['id'] ?>" placeholder="قیمت واحد" value="<?= number_format($item['base_price']) ?>">
                                                                <input name="item-final-price-<?= $item['id'] ?>" type="hidden" value="0">
                                                                <span class="item-final-price">0</span>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>




                                                <?php if (isset($items_labor)): ?>
                                                    <h1 style="background-color: #ffc107;">خدمات اجرایی</h1>


                                                    <?php foreach ($items_labor as $item): ?>
                                                        <div class="item-row" id="item-row-<?= $item['id'] ?>">
                                                            <input name="item-checkbox-<?= $item['id'] ?>" type="checkbox" class="item-checkbox" data-id="<?= $item['id'] ?>"
                                                                data-name="<?= htmlspecialchars($item['item_name']) ?>"
                                                                data-unit="<?= htmlspecialchars($item['unit_type']) ?>"
                                                                data-base-price="<?= $item['base_price'] ?>"
                                                                data-is-labor="<?= $item['is_labor'] ?>">

                                                            <span class="item" style="flex-grow: 1;"><?= htmlspecialchars($item['item_name']) ?> (<?= htmlspecialchars($item['unit_type']) ?>)</span>
                                                            <?php if ($item['is_labor']): ?>
                                                                <span class="labor-tag">اجرا</span>
                                                            <?php endif; ?>

                                                            <!-- فیلدهای این آیتم فقط در صورت فعال بودن checkbox نمایش داده می شوند -->
                                                            <div id="item-details-<?= $item['id'] ?>" style="display: none;">
                                                                <input name="items-item-quantity-<?= $item['id'] ?>" type="number" class="item-quantity" data-id="<?= $item['id'] ?>" placeholder="تعداد" value="1" min="1">
                                                                <input name="items-unit-price-<?= $item['id'] ?>" type="text" class="item-unit-price" data-id="<?= $item['id'] ?>" placeholder="قیمت واحد" value="<?= number_format($item['base_price']) ?>">
                                                                <input name="item-final-price-<?= $item['id'] ?>" type="hidden" value="0">
                                                                <span class="item-final-price">0</span>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>






                                                <div class="edari">
                                                    <?php if (isset($items_overhead)): ?>
                                                        <h1 style="background-color: #007bff;color:white">هزینه های سرمایه</h1>


                                                        <?php foreach ($items_overhead as $item): ?>
                                                            <div class="item-row" id="item-row-<?= 200 + $item['id'] ?>">
                                                                <input name="over-head-checkbox-<?= $item['id'] ?>" type="checkbox" class="item-checkbox" data-id="<?= 200 + $item['id'] ?>"
                                                                    data-name="<?= htmlspecialchars($item['item_name']) ?>"
                                                                    data-unit="<?= htmlspecialchars($item['calculation_method']) ?>"
                                                                    data-type="<?= htmlspecialchars($item['unit_type']) ?>"
                                                                    data-base-price="<?= $item['value'] ?>">

                                                                <span class="item" style="flex-grow: 1;"><?= htmlspecialchars($item['item_name']) ?> (<?= htmlspecialchars($item['calculation_method']) ?>)</span>


                                                                <!-- فیلدهای این آیتم فقط در صورت فعال بودن checkbox نمایش داده می شوند -->
                                                                <div id="item-details-<?= 200 + $item['id'] ?>" style="display: none;">
                                                                    <input name="overHead-unit-price-<?= $item['id'] ?>" type="text" class="item-unit-price" data-id="<?= 200 + $item['id'] ?>" placeholder="قیمت واحد" value="<?= number_format($item['value']) ?>">
                                                                    <input name="overHead-final-price-<?= $item['id'] ?>" type="hidden" value="0">
                                                                    <span class="item-final-price">0</span>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </div>








                                                <?php if (isset($items_dayli)): ?>
                                                    <h1 style="background-color: yellow;">ایاب ذهاب و غذا</h1>


                                                    <?php foreach ($items_dayli as $item): ?>
                                                        <div class="item-row" id="item-row-<?= 400 + $item['id'] ?>">
                                                            <input name="dayli-checkbox-<?= $item['id'] ?>" type="checkbox" class="item-checkbox" data-id="<?= 400 + $item['id'] ?>"
                                                                data-name="<?= htmlspecialchars($item['item_name']) ?>"
                                                                data-unit="<?= htmlspecialchars($item['unit_type']) ?>"
                                                                data-base-price="<?= $item['base_price'] ?>">

                                                            <span class="item" style="flex-grow: 1;"><?= htmlspecialchars($item['item_name']) ?> (<?= htmlspecialchars($item['unit_type']) ?>)</span>


                                                            <!-- فیلدهای این آیتم فقط در صورت فعال بودن checkbox نمایش داده می شوند -->
                                                            <div id="item-details-<?= 400 + $item['id'] ?>" style="display: none;">
                                                                <input name="dayli-item-quantity-<?= $item['id'] ?>" type="number" class="item-quantity" data-id="<?= 400 + $item['id'] ?>" placeholder="تعداد" value="1" min="1">
                                                                <input name="dayli-unit-price-<?= $item['id'] ?>" type="text" class="item-unit-price" data-id="<?= 400 + $item['id'] ?>" placeholder="قیمت واحد" value="<?= number_format($item['base_price']) ?>">
                                                                <input name="dayli-final-price-<?= $item['id'] ?>" type="hidden" value="0">
                                                                <span class="item-final-price">0</span>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>





                                                <?php if (isset($settings_all)): ?>
                                                    <h1 style="background-color: yellow;">مالی و سود</h1>

                                                    <div class="row">

                                                        <div class="col-md-6 item-row">
                                                            <div class="col-md-6">
                                                                <label for="setting-month">تعداد ماه</label>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input name="setting-month" type="text" class="item-setting" id="month" name="setting-month" value="1">
                                                            </div>
                                                        </div>


                                                        <?php foreach ($settings_all as $s):
                                                           
                                                            $status = $s['is_system'] == 1  ? '' : 'disabled';
                                                            ?>
                                                            <div class="col-md-6 item-row">
                                                                <div class="col-md-6">
                                                                    <label for="setting-<?= $s['setting_key'] ?>"><?= $s['label'] ?></label>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <input <?= $status ?> name="setting-<?= $s['setting_key'] ?>" type="text" class="item-setting" id="<?= $s['setting_key'] ?>" name="<?= $s['setting_key'] ?>" value="<?= $s['setting_value'] ?>">
                                                                </div>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                    </div>








                                            </div>

                                            <div class="total-price">
                                                مبلغ نهایی کل پروژه: <span id="totalPriceDisplay">0</span> ریال
                                            </div>


                                            <input type="hidden" value="0" name="totalPrice" id="totalPrice" />
                                            <input type="hidden" value="<?= $Project[0]['id'] ?>" name="project_id" id="project_id" />


                                    </div>


















                                    <div style="border:1px solid #007bff; padding:15px; margin-bottom:15px; border-radius:8px; background:#f8f9fa;">
                                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                                            <h3 id="" style="margin:0; font-size:1.3em;">اطلاعات سود
                                            </h3>

                                        </div>



                                        <div style="display:flex; flex-wrap:wrap; justify-content:space-between;">
                                            <!-- ستون چپ -->
                                            <div style="flex:0 0 48%;">
                                                <p id="sode_khale"><strong>سود خالص:</strong> <span>300</span> </p>
                                                <p id="sode_na_khales"><strong>سود نا خالص:</strong> <span>300</span> </p>
                                                <p id="sode_eghtesadi"><strong>سود اقتصادی:</strong> <span>300</span> </p>
                                                <p id="hazine_manfaat"><strong>هزینه منفعت:</strong> <span>300</span> </p>
                                                <p id="hazine_risk"><strong>هزینه ریسک:</strong> <span>300</span> </p>
                                            </div>

                                            <!-- ستون راست -->
                                            <div style="flex:0 0 48%;">
                                                <p id="darsad_sode_khales"><strong>درصد سود خالص:</strong> <span>300</span> </p>
                                                <p id="darsade_sode_nakhales"><strong>درصد سود نا خالص:</strong> <span>300</span> </p>
                                                <p id="khab_pol"><strong>هزینه خواب پول:</strong> <span>300</span> </p>
                                                <p id="markup_sod"><strong>مارکاپ سود نسبت به هزینه:</strong> <span>300</span> </p>
                                                <p id="margin_sod"><strong>مارجین سود نسبت به فروش:</strong> <span>300</span> </p>

                                            </div>
                                        </div>




                                    </div>









                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <button type="submit" id="final" class="btn  btn-primary py-3 px-5 fw-semibold text-white w-100">تأیید و ثبت نهایی</button>
                                        </div>
                                    </div>

                                    </form>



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
    <script src="<?= base_url() ?>assets/js/popper.min.js"></script>

    <?php
    // if (!empty($Project[0]['total_price_financed']) && $Project[0]['total_price_financed'] > 0) {
    //     $total = $Project[0]['total_price_financed'];
    // } else {
    $total = $Project[0]['totalPrice'];
    // }

    ?>


    <script>
        function formatCurrency(amount) {
            return new Intl.NumberFormat('fa-IR', {
                style: 'currency',
                currency: 'IRR'
            }).format(amount).replace('﷼', 'تومان').replace('‎', '');
        }





        $(document).ready(function() {
            let selectedItems = {};
            let Price = <?= $total ?>;
            let settings = <?= json_encode($settings) ?>;


            function updateTotalPrice() {
                totalPrice = Price;
                Object.values(selectedItems).forEach(item => {
                    totalPrice += item.final_price;
                });
                $('#totalPriceDisplay').text(formatCurrency(totalPrice));
                $('#totalPrice').val((totalPrice));
                updateFinance();

            }

            function updateFinance() {

                let kharid = <?= $Project[0]['totalPrice']; ?> ?? 0; // هزینه خرید
                let forosh = kharid * (1 + (settings.proffit / 100)); // فروش
                let daramad = totalPrice * (1 + (settings.proffit / 100)); // درآمد کل پروژه = قیمت کل نهایی

                let capital = totalPrice ?? 0; // اصل سرمایه
                let months = $("#month").val() ?? 1; // تعداد ماه خواب پول
                let edari = calcEdari(totalPrice);



                // سود ناخالص = فروش - خرید
                let sode_na_khales = daramad - totalPrice;
                let sode_khales = sode_na_khales - edari;

                let marginPrice = (totalPrice * (1 + settings.margin / 100)) - totalPrice;
                let marginPrecent = (marginPrice / forosh) * 100;

                let markUp_Price = (totalPrice * (1 + settings.markup / 100)) - totalPrice;
                let markUp_Precent = (markUp_Price / kharid) * 100;

                let manfaatPrice = daramad * settings.manfaat;
                let riskPrice = settings.risk * totalPrice;

                // سود اقتصادی = درآمد کل - هزینه کل
                let sode_eghtesadi = daramad - totalPrice;

                // درصد سود خالص
                let darsad_sode_khales = (settings.tavarom > 0) ? (sode_khales / forosh) * 100 : 0;

                // درصد سود ناخالص
                let darsad_sode_na_khales = (settings.tavarom > 0) ? (sode_na_khales / forosh) * 100 : 0;

                // هزینه خواب پول = (تورم / 100) × اصل سرمایه × تعداد ماه
                let khab_pol = (settings.tavarom / 100) * totalPrice * months;



                // ---------------------------------------------------
                // 4) درج در HTML

                $('#sode_khale span').text(formatPrice((sode_khales)) + " ریال ");
                $('#sode_na_khales span').text(formatPrice((sode_na_khales)) + " ریال "); // فرض کردیم قیمته
                $('#sode_eghtesadi span').text(formatPrice((sode_eghtesadi)) + " ریال "); // فرض کردیم قیمته
                $('#hazine_manfaat span').text(formatPrice(manfaatPrice) + " ریال "); // فرض کردیم قیمته
                $('#hazine_risk span').text(formatPrice((riskPrice)) + " ریال "); // فرض کردیم قیمته

                $('#darsad_sode_khales span').text(darsad_sode_khales + " %");
                $('#darsade_sode_nakhales span').text(darsad_sode_na_khales + " %");
                $('#khab_pol span').text(formatPrice((khab_pol)) + " ریال "); // فرض کردیم قیمته
                $('#markup_sod span').text(markUp_Precent + " %");
                $('#margin_sod span').text(marginPrecent + " %");

            }


            $('.item-setting').on('input', function() {

                val = $(this).val();
                name = $(this).attr("id");
                settings[name] = val;

                console.log(name);

                updateTotalPrice();
            });

            $('.item').click(function(e) {
                let checkbox = $(this).prev(".item-checkbox");

                const itemId = (checkbox.data('id'));
                const isChecked = checkbox.is(':checked');
                const basePrice = (checkbox.data('base-price'));
                const itemName = checkbox.data('name');
                const itemType = checkbox.data('type');

                var check_name = (checkbox.attr('name'));
                type = check_name.split('-')[0];
                type_id = check_name.split('-').pop();



                // let check = $(this).children(".item-checkbox");

                if (!isChecked) {
                    checkbox.prop('checked', !checkbox.prop('checked'));
                    checkbox.trigger('change');

                    $(`body #item-details-${itemId}`).show();
                    selectedItems[itemId] = {
                        quantity: ($(`#item-quantity-${itemId}`).val() || 1),
                        unit_price: ($(`#item-unit-price-${itemId}`).val() || basePrice),
                        item_type: itemType,
                        name: itemName
                    };



                    if (itemType) {

                        if (itemType == "Fixed") {
                            selectedItems[itemId].final_price = selectedItems[itemId].unit_price;
                        }
                        if (itemType == "Percentage") {
                            selectedItems[itemId].final_price = (selectedItems[itemId].unit_price * totalPrice) / 100;
                        }

                    } else {
                        selectedItems[itemId].final_price = selectedItems[itemId].quantity * selectedItems[itemId].unit_price;
                    }
                    $(`#item-details-${itemId} .item-final-price`).text(formatCurrency(selectedItems[itemId].final_price));
                    $(`input[name='`+type+`-final-price-${type_id}']`).val(selectedItems[itemId].final_price);


                } else {
                    // مخفی کردن فیلدهای جزئیات آیتم
                    checkbox.prop('checked', !checkbox.prop('checked'));
                    checkbox.trigger('change');

                    $(`body #item-details-${itemId}`).hide();
                    delete selectedItems[itemId];
                }
                updateTotalPrice();

            });

            // هندلر برای تغییر چک‌باکس
            $('.item-checkbox').change(function() {
                const itemId = ($(this).data('id'));
                const isChecked = $(this).is(':checked');
                const basePrice = ($(this).data('base-price'));
                const itemName = $(this).data('name');
                const itemType = $(this).data('type');

                var check_name = ($(this).attr('name'));
                type = check_name.split('-')[0];
                type_id = check_name.split('-').pop();


                if (isChecked) {
                    // نمایش فیلدهای جزئیات آیتم
                    $(`#item-details-${itemId}`).show();
                    selectedItems[itemId] = {
                        quantity: ($(`#item-quantity-${itemId}`).val() || 1),
                        unit_price: $(`#item-unit-price-${itemId}`).val() || basePrice,
                        item_type: itemType,
                        name: itemName
                    };



                    if (itemType) {

                        if (itemType == "Fixed") {
                            selectedItems[itemId].final_price = selectedItems[itemId].unit_price;
                        }
                        if (itemType == "Percentage") {
                            selectedItems[itemId].final_price = ((selectedItems[itemId].unit_price * totalPrice) / 100);
                        }

                    } else {
                        selectedItems[itemId].final_price = selectedItems[itemId].quantity * selectedItems[itemId].unit_price;
                    }
                    $(`#item-details-${itemId} .item-final-price`).text(formatCurrency(selectedItems[itemId].final_price));
                    $(`input[name='`+type+`-final-price-${type_id}']`).val(selectedItems[itemId].final_price);



                } else {
                    // مخفی کردن فیلدهای جزئیات آیتم
                    $(`#item-details-${itemId}`).hide();
                    delete selectedItems[itemId];
                }
                updateTotalPrice();
            });

            // هندلر برای تغییر تعداد
            $('.item-quantity').on('input', function() {
                const itemId = ($(this).data('id'));

                var check_name = ($(this).attr('name'));
                type = check_name.split('-')[0];
                type_id = check_name.split('-').pop();

                // alert(type);

                if (selectedItems[itemId]) {

                    const newQuantity = ($(this).val() || 1);
                    selectedItems[itemId].quantity = newQuantity;
                    selectedItems[itemId].final_price = newQuantity * selectedItems[itemId].unit_price;
                    $(`#item-details-${itemId} .item-final-price`).text(formatCurrency(selectedItems[itemId].final_price));
                    $(`input[name='`+type+`-final-price-${type_id}']`).val(selectedItems[itemId].final_price);
                    // console.log((`input[name='`+type+`-final-price-${itemId}']`));



                    updateTotalPrice();
                }
            });

            // هندلر برای تغییر قیمت واحد (و ارسال به سرور هنگام خروج از فیلد)
            $('.item-unit-price').on('input', function() {
                const itemId = ($(this).data('id'));
                const newUnitPrice = ($(this).val() || 0);

                var check_name = ($(this).attr('name'));
                type = check_name.split('-')[0];
                type_id = check_name.split('-').pop();



                if (selectedItems[itemId]) {
                    if (selectedItems[itemId].item_type) {
                        if (selectedItems[itemId].item_type == "Percentage") {
                            selectedItems[itemId].unit_price = newUnitPrice;
                            selectedItems[itemId].final_price = ((selectedItems[itemId].unit_price * totalPrice) / 100);
                            $(`#item-details-${itemId} .item-final-price`).text(formatCurrency(selectedItems[itemId].final_price));
                            $(`input[name='` + type + `-final-price-${type_id}']`).val(selectedItems[itemId].final_price);

                        } else {
                            selectedItems[itemId].unit_price = newUnitPrice;
                            selectedItems[itemId].final_price = selectedItems[itemId].unit_price;
                            $(`#item-details-${itemId} .item-final-price`).text(formatCurrency(selectedItems[itemId].final_price));
                            $(`input[name='` + type + `-final-price-${type_id}']`).val(selectedItems[itemId].final_price);
                        }

                    } else {
                        selectedItems[itemId].unit_price = newUnitPrice;
                        selectedItems[itemId].final_price = selectedItems[itemId].quantity * newUnitPrice;
                        $(`#item-details-${itemId} .item-final-price`).text(formatCurrency(selectedItems[itemId].final_price));
                        $(`input[name='` + type + `-final-price-${type_id}']`).val(selectedItems[itemId].final_price);
                    }

                    // console.log(selectedItems[itemId]);
                }


                updateTotalPrice();
            }).on('blur', function() {
                var itemId = ($(this).data('id'));
                const newUnitPrice = ($(this).val());
                var url = "";

                if (selectedItems[itemId] && $(this).val()) {


                    if (selectedItems[itemId].item_type) {
                        itemId = itemId - 200;
                        url = "/project/update-overhead-price";
                    } else {
                        url = "/project/update-item-price";
                    }

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            id: itemId,
                            price: newUnitPrice
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                console.log('Price updated successfully:', response.message);
                            } else {
                                console.error('Failed to update price:', response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX Error:', status, error);
                            // alert('خطا در ارتباط با سرور.');
                        }
                    });
                }
            });

            // مقداردهی اولیه قیمت کل




            function calcEdari(totalPrice) {
                let totalAdded = 0;

                // let itemId = 200 + item['id'];
                // let checkbox = $('input.item-checkbox[data-id="' + itemId + '"]');


                $('.edari .item-checkbox').each(function() {
                    // بررسی می‌کنیم که آیا checkbox تیک خورده است
                    if ($(this).prop('checked')) {

                        let basePrice = ($(this).attr('data-base-price'));
                        if ($(this).data("type") == "Percentage") {
                            if (!isNaN(basePrice)) {
                                totalAdded += basePrice * totalPrice / 100;
                            }
                        } else {
                            if (!isNaN(basePrice)) {
                                totalAdded += basePrice;
                            }
                        }



                    }
                });

                return {
                    base: totalPrice,
                    added: totalAdded,
                    finalTotal: totalPrice + totalAdded
                };
            }




            const preloadedItems = <?php echo json_encode($OldItems); ?>;

            console.log(preloadedItems);
            if (preloadedItems.length > 0) {
                preload_data(preloadedItems);
            } else {
                updateTotalPrice();
            }

            function formatPrice(price) {
                return (price).toLocaleString('fa-IR');
            }


            function preload_data(preloadedItems) {
                preloadedItems.forEach(item => {
                    let itemId = parseInt(item.item_id);
                    const itemType = item.type.toLowerCase();
                    let detailsSelector = '#item-details-' + itemId;

                    let checkboxSelector = '';

                    switch (itemType) {
                        case 'dayli':
                            // itemId = 400 + itemId;
                            detailsSelector = '#item-details-' + itemId;
                            checkboxSelector = 'input[name="dayli-checkbox-' + itemId + '"]';
                            break;
                        case 'overhead':
                            // itemId = 200 + itemId;
                            detailsSelector = '#item-details-' + itemId;
                            checkboxSelector = 'input[name="over-head-checkbox-' + itemId + '"]';
                            break;
                        case 'item':
                            checkboxSelector = 'input[name="item-checkbox-' + itemId + '"]';
                            break;
                        default:
                            checkboxSelector = '';
                    }

                    
                    const checkbox = $(checkboxSelector);
                    const detailsDiv = $(detailsSelector);
                    
                    console.log(checkboxSelector);

                    if (checkbox.length && detailsDiv.length) {
                        checkbox.prop('checked', true);

                        detailsDiv.show();

                        if (item.quantity !== null && detailsDiv.find('.item-quantity').length)
                            detailsDiv.find('.item-quantity').val(item.quantity);

                        if (detailsDiv.find('.item-unit-price').length)
                            detailsDiv.find('.item-unit-price').val(item.unit_price.toLocaleString());

                        // console.log(checkbox);
                        // فعال‌سازی رویداد تغییر برای محاسبه قیمت کل
                        // checkbox.prop('checked', true);
                        // checkbox.trigger('change');
                        // checkbox.prop('checked', !checkbox.prop('checked')); // یا true / false بسته به نیاز

                        // بعد رویداد change را تریگر کن
                        checkbox.trigger('change');



                    }
                });


                // پس از همه‌ی فعال‌سازی‌ها، کل مبلغ را محاسبه کن
                if (typeof calculateTotalPrice === 'function') {
                    updateTotalPrice();
                }
            }


        });
    </script>