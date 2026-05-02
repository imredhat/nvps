<div class="container"> <!-- یا container اگر عرض ثابت می‌خواهید -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card bg-white border-0 rounded-10 mb-4">
                <div class="card-body p-4">
                    
                    <!-- بخش عنوان و دکمه افزودن -->
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-20 mb-20">
                        <h4 class="fw-semibold fs-18 mb-0">خرید های من</h4>
                        
                        <!-- دکمه افزودن خرید -->
                        <a href="<?= base_url('/admin/purchase/add') ?>" class="btn btn-primary py-2 px-3 px-sm-4 text-white fs-14 fw-semibold rounded-3">
                            <i class="ri-add-line text-white me-1"></i> <!-- me-1 برای فاصله سمت چپ آیکون -->
                            <span>خرید اکانت</span>
                        </a>
                        <!-- توجه: دکمه‌ای که offcanvas رو باز می‌کنه، نیازی نیست لینک باشه. اگر offcanvas مد نظر شماست، کد زیر جایگزین <a> شود -->
                        <!-- <button class="btn btn-primary py-2 px-3 px-sm-4 text-white fs-14 fw-semibold rounded-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                            <i class="ri-add-line text-white me-1"></i>
                            <span>خرید اکانت</span>
                        </button> -->
                    </div>

                  

                    <!-- محتوای تب‌ها -->
                    <div class="tab-content" id="myTabContent">
                        <!-- تب پیش‌نمایش (جدول) -->
                        <div class="tab-pane fade show active" id="preview-tab-pane" role="tabpanel" aria-labelledby="preview-tab">
                            <div class="default-table-area mt-4"> <!-- mt-4 برای فاصله بالای جدول -->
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
                                                <td data-label="ردیف"><?= $S['id'] ?></td>
                                                <td data-label="سرویس">
                                                    <?= $S['service_name'] ?>
                                                    <?php 
                                                    $afterDash = substr($S['link'], strrpos($S['link'], '-') + 1);
                                                    ?>
                                                    <span class="badge bg-info text-white rounded-1 fw-semibold"><?= $afterDash ?></span>
                                                </td>
                                                <td data-label="لینک">
                                                    <button class="btn btn-sm btn-outline-primary" onclick="copyLink('<?= htmlspecialchars($S['link']); ?>')">
                                                        کپی لینک
                                                    </button>
                                                </td>
                                                <td data-label="ساب">
                                                    <button class="btn btn-sm btn-outline-success" onclick="copyLink('<?= htmlspecialchars($S['link_sub']); ?>')">
                                                        کپی لینک
                                                    </button>
                                                </td>
                                                <td data-label="تاریخ خرید"><?= $S['created_at'] ?></td>
                                            </tr>
                                        <?php endforeach; ?>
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
</div><!-- /.container-fluid -->

<!-- CSS که قبلا ارائه شد برای responsive-card-table -->




<script>
    function copyLink(link) {
        navigator.clipboard.writeText(link).then(() => {
            alert("لینک کپی شد!");
        });
    }
</script>

<style>
 /* --- استایل‌های مشترک برای دسکتاپ و موبایل --- */
.responsive-card-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 0.5rem; /* کمی فاصله کمتر از بالا */
  font-size: 0.9rem; /* کمی کوچکتر کردن فونت کلی برای جمع‌وجورتر شدن */
}

.responsive-card-table th,
.responsive-card-table td {
  padding: 0.6rem 0.75rem; /* کاهش padding داخلی سلول‌ها */
  text-align: right;
  vertical-align: top;
}

/* --- استایل‌های حالت دسکتاپ (معمولی) --- */
.responsive-card-table thead {
  display: table-header-group;
  background-color: #f2f2f2; /* رنگ هدر کمی تیره‌تر و ساده‌تر */
}

.responsive-card-table th {
  font-weight: 600; /* کمی وزن کمتر برای فونت هدر */
  border-bottom: 2px solid #ccc;
}

.responsive-card-table tbody tr {
  border-bottom: 1px solid #eee;
}

.responsive-card-table td {
  border-bottom: none;
}


/* --- استایل‌های حالت موبایل (کارتی) --- */
@media (max-width: 767.98px) {

  .responsive-card-table thead {
    display: none;
  }

  /* والد جدول برای اسکرول */
  .scrollable-table-wrapper { /* یا default-table-area */
    max-height: 450px; /* کمی کوتاه‌تر کردن ناحیه اسکرول */
    overflow-y: auto;
    border: none; /* حذف کردن خط دور ناحیه اسکرول برای سادگی */
    border-radius: 8px; /* گوشه‌های گرد برای ناحیه اسکرول */
    box-shadow: 0 2px 8px rgba(0,0,0,0.08); /* سایه ملایم‌تر */
    background-color: #fff; /* پس‌زمینه سفید برای ناحیه اسکرول */
    padding: 0.5rem; /* کمی padding داخلی برای کل ناحیه */
  }

  /* ردیف‌ها (کارت‌ها) */
  .responsive-card-table tbody tr {
    display: block;
    margin-bottom: 0.8rem; /* فاصله کمتر بین کارت‌ها */
    border: 1px solid #e0e0e0; /* حاشیه کمی نازک‌تر و روشن‌تر */
    box-shadow: none; /* حذف سایه از خود کارت‌ها، چون والد سایه دارد */
    padding: 0.8rem; /* فضای داخلی کمتر کارت */
    background-color: #f9f9f9; /* پس‌زمینه کمی متفاوت برای کارت‌ها */
    border-radius: 6px; /* گوشه‌های گرد برای کارت‌ها */
  }

  /* سلول‌ها */
  .responsive-card-table td {
    display: block;
    text-align: right;
    padding-left: 45%; /* کمی کمتر کردن فضا برای لیبل */
    position: relative;
    border: none;
    padding-top: 0.5rem;
    padding-bottom: 0.5rem;
    min-height: 35px; /* حداقل ارتفاع کمتر */
    font-size: 0.85rem; /* فونت کمی کوچکتر برای محتوای کارت */
  }

  /* data-label (عنوان ستون) */
  .responsive-card-table td::before {
    content: attr(data-label);
    position: absolute;
    left: 10px;
    width: calc(45% - 20px); /* تطابق با padding-left سلول */
    padding-right: 5px; /* کمی فضای بیشتر برای متن لیبل */
    font-weight: 500; /* وزن فونت کمتر برای لیبل */
    color: #555; /* رنگ تیره‌تر برای لیبل */
    text-align: left;
    white-space: nowrap;
    font-size: 0.8rem; /* فونت کوچکتر برای لیبل */
  }

  /* استایل برای دکمه‌ها یا لینک‌ها در حالت موبایل (اگر وجود دارند) */
  .responsive-card-table td .btn,
  .responsive-card-table td a {
     font-size: 0.8rem; /* فونت کوچکتر برای دکمه‌ها/لینک‌ها */
     padding: 0.4rem 0.6rem; /* padding کمتر برای دکمه‌ها */
     border-radius: 4px; /* گوشه‌های گرد برای دکمه‌ها */
  }

  /* استایل برای موبایل‌های خیلی کوچک‌تر */
  @media (max-width: 575.98px) {
    .responsive-card-table td {
      padding-left: 0;
      text-align: center;
      min-height: 30px;
      font-size: 0.8rem;
    }
    .responsive-card-table td::before {
      position: static;
      display: block;
      width: 100%;
      margin-bottom: 0.4rem; /* فاصله کمتر */
      text-align: center;
      padding-right: 0;
      left: auto;
      content: attr(data-label) ": ";
      font-weight: 600; /* وزن بیشتر برای لیبل در حالت وسط‌چین */
      color: #333; /* رنگ تیره‌تر */
      font-size: 0.78rem;
    }
    .responsive-card-table tbody tr {
      padding: 0.7rem;
      margin-bottom: 0.7rem; /* فاصله کمتر */
    }
    .scrollable-table-wrapper {
       max-height: 400px; /* کمی کوتاه‌تر کردن ناحیه اسکرول */
       padding: 0.3rem;
    }
     .responsive-card-table td .btn,
     .responsive-card-table td a {
        width: 90%; /* دکمه‌ها عرض بیشتری بگیرند */
        margin: 0.2rem auto; /* وسط‌چین کردن دکمه */
     }
  }
}


</style>