<link rel="stylesheet" href="<?= base_url() ?>assets/css/jquery.dataTables.min.css">
<script src="<?= base_url() ?>assets/js/jquery-3.6.0.min.js"></script>
<script src="<?= base_url() ?>assets/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>assets/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url() ?>assets/js/sidebar-menu.js"></script>
<script src="<?= base_url() ?>assets/js/simplebar.min.js"></script>
<script src="<?= base_url() ?>assets/js/custom/custom.js"></script>

<?php

function getStatusDetails($status)
{

    $status = trim($status, "+\"' ");

    return $status;

    switch ($status) {
        case 'draft':
            return ['color' => '#6c757d', 'text' => 'پیش‌نویس'];
        case 'calculating':
            return ['color' => '#17a2b8', 'text' => 'در حال محاسبه'];
        case 'quoted':
            return ['color' => '#007bff', 'text' => 'پیشنهاد قیمت'];
        case 'approved':
            return ['color' => '#28a745', 'text' => 'تأیید شده'];
        case 'completed':
            return ['color' => '#20c997', 'text' => 'تکمیل شده'];
        case 'inprogress':
            return ['color' => '#ffc107', 'text' => 'در حال اجرا'];
        default:
            return ['color' => '#6c757d', 'text' => 'نامشخص'];
    }

    
}

// نحوه استفاده در سمت سرور (مثلاً برای ارسال داده به datatable)
// فرض کنید $projectStatus متغیر وضعیت پروژه است
// $statusDetails = getStatusDetails($projectStatus);
// echo '<span style="background-color:' . $statusDetails['color'] . '; color: white; padding: 5px; border-radius: 3px;">' . $statusDetails['text'] . '</span>';

?>

<script>

function getStatusDetails(status) {
  // Trim whitespace, plus signs, and quotes
  status = status.replace(/^[\s+"']+|[\s+"']+$/g, '');

  switch (status) {
    case 'draft':
      return { color: '#6c757d', text: 'پیش‌نویس' };
    case 'calculating':
      return { color: '#17a2b8', text: 'در حال محاسبه' };
    case 'quoted':
      return { color: '#007bff', text: 'پیشنهاد قیمت' };
    case 'approved':
      return { color: '#28a745', text: 'تأیید شده' };
    case 'completed':
      return { color: '#20c997', text: 'تکمیل شده' };
    case 'inprogress':
      return { color: '#ffc107', text: 'در حال اجرا' };
    default:
      return { color: '#6c757d', text: 'نامشخص' };
  }
}

</script>



<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card bg-white border-0 rounded-10 mb-4">
                <div class="card-body p-4 table-responsive">
                    <h4 class="fs-18 mb-4"> مدیریت پروژه ها</h4>

                    <table id="projectsTable" class="display" style="width:100%">
                        <thead>
                            <tr>
                                <th>شناسه</th>
                                <th>کد پروژه</th>
                                <th>نام پروژه</th>
                                <th>استان</th>
                                <th>شهر</th>
                                <th>وضعیت</th>
                                <th>تاریخ شروع</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                    </table>

                    <script>
                        var base = '<?= base_url() ?>';

                        $(document).ready(function() {
                            $('#projectsTable').DataTable({
                                ajax: {
                                    url: "<?= site_url('api/v1/projects/get') ?>?customer_id=<?php if(isset($_GET['customer_id'])){echo $_GET['customer_id'];}; ?>search=<?= $_GET['search'] ?>&from_date=<?= $_GET['from_date'] ?>&to_date=<?= $_GET['to_date'] ?>",
                                    dataSrc: 'data'
                                },
                                columns: [{
                                        data: 'id'
                                    },
                                    {
                                        data: 'project_code'
                                    },
                                    {
                                        data: 'project_name'
                                    },
                                    {
                                        data: 'province'
                                    },
                                    {
                                        data: 'city'
                                    },
                                    {
                                        data: 'status', // نام فیلد وضعیت از داده‌های JSON
                                        render: function(data, type, row) {
                                        return '<div style="color:'+getStatusDetails(row.status).color+' ">'+getStatusDetails(row.status).text+'</div>';
                                        }
                                    },
                                    {
                                        data: 'start_date'
                                    },
                                    {
                                        data: null,
                                        orderable: false,
                                        searchable: false,
                                        className: "text-center",
                                        render: function(data, type, row, meta) {
                                            return `
                                        <div class="dropdown action-opt">
                                            <button class="btn bg p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end bg-white border box-shadow">
                                                <li>
                                                    <a data-bs-toggle="modal" data-bs-target="#updateStatus" data-id="${row.id}" data-status="${row.status}" class="dropdown-item" href="javascript:;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-share-2"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                                                        </i> تغییر وضعیت
                                                    </a>
                                                </li>

                                                <li>
                                                    <a  data-bs-target="#TrancactionList" class="dropdown-item" data-id="${row.id}" href="<?= base_url() ?>Project/Finance/${row.id}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                                                        محاسبات مالی
                                                    </a>
                                                </li>


                                               
                                                <li>
                                                    <a data-bs-toggle="modal" data-bs-target="#ViewItem" class="dropdown-item view_item" href="javascript:;" data-id="${row.id}">
                                                        <svg class="feather feather-link-2" xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" width="512" height="512">
                                                            <path fill="#5b5b98" d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z" />
                                                        </svg>
                                                        نمایش
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item editBTN" data-id="${row.id}" href="javascript:;" data-toggle="modal" data-target="#staticBackdrop">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                                        ویرایش
                                                    </a>
                                                </li>
                                                <li>
                                                    <a data-bs-toggle="modal" data-bs-target="#TrancactionList" class="dropdown-item" data-id="${row.id}" href="javascript:;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                                                        تراکنش ها
                                                    </a>
                                                </li>
                                                <li>
                                                    <a data-bs-toggle="modal" data-bs-target="#TrancactionAddModal" class="dropdown-item" data-id="${row.id}" data-dfare="${row.driverCustomFare || ''}" data-cfare="${row.CustomFare || ''}" href="javascript:;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-plus"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="12" y1="18" x2="12" y2="12"></line><line x1="9" y1="15" x2="15" y2="15"></line></svg>
                                                        افزودن تراکنش
                                                    </a>
                                                </li>
                                                <li>
                                                    <a data-bs-toggle="modal" data-bs-target="#Delete" class="dropdown-item" data-id="${row.id}" href="javascript:;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                                        حذف
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="${base}TripsDetail/${row.id}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24"><path fill="#5b5b98" d="m18.5,17c0,.829-.671,1.5-1.5,1.5s-1.5-.671-1.5-1.5.671-1.5,1.5-1.5,1.5.671,1.5,1.5Zm5.207,6.707c-.195.195-.451.293-.707.293s-.512-.098-.707-.293l-1.822-1.822c-.981.699-2.177,1.115-3.471,1.115-3.308,0-6-2.692-6-6s2.692-6,6-6,6,2.692,6,6c0,1.294-.416,2.49-1.115,3.471l1.822,1.822c.391.391.391,1.023,0,1.414Zm-2.966-5.878c.334-.501.334-1.157,0-1.659-.632-.949-1.82-2.171-3.741-2.171-1.97,0-3.168,1.284-3.787,2.241-.294.454-.294,1.064,0,1.518.62.957,1.819,2.241,3.787,2.241,2.193,0,3.453-1.738,3.741-2.171Zm-9.741,5.171c0,.553-.448,1-1,1h-5c-2.757,0-5-2.243-5-5V5C0,2.243,2.243,0,5,0h4.515c1.871,0,3.629.729,4.95,2.051l3.484,3.484c.889.888,1.522,2.001,1.833,3.217.076.3.011.617-.179.861s-.481.387-.79.387h-5.813c-1.654,0-3-1.346-3-3V2.023c-.16-.016-.322-.023-.485-.023h-4.515c-1.654,0-3,1.346-3,3v14c0,1.654,1.346,3,3,3h5c.552,0,1,.447,1,1Zm1-16c0,.552.449,1,1,1h4.339c-.22-.383-.489-.736-.804-1.051l-3.484-3.484c-.318-.318-.671-.588-1.051-.806v4.341Z"/></svg>
                                                        جزئیات
                                                    </a>
                                                </li>
                                               
                                                <li>
                                                    <a class="dropdown-item PishfactorBTN" data-id="${row.id}" href="javascript:;" >
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                                        پیش فاکتور
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item factorBTN" data-id="${row.id}" href="javascript:;" >
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                                        فاکتور رسمی
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        `;
                                        }
                                    }
                                ],
                                "language": {
                                    "decimal": "",
                                    "emptyTable": "موردی یافت نشد",
                                    "info": "نمایش _START_ از _END_ تا _TOTAL_ مورد",
                                    "infoEmpty": "نمایش 0 از 0 تا 0 مورد",
                                    "infoFiltered": "(فیلتر از _MAX_ مورد)",
                                    "infoPostFix": "",
                                    "thousands": ",",
                                    "lengthMenu": "نمایش _MENU_ مورد",
                                    "loadingRecords": "بارگذاری...",
                                    "processing": "آماده سازی...",
                                    "search": "جستجو:",
                                    "zeroRecords": "موردی یافت نشد",
                                    "paginate": {
                                        "first": "اولین",
                                        "last": "آخرین",
                                        "next": "بعدی",
                                        "previous": "قبلی"
                                    },
                                },
                            });
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>