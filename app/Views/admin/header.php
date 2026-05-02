<!DOCTYPE html>
<html class="rtl">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="<?= base_url() ?>assets/css/remixicon.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/sweetalert.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/rangeslider.css">

    <link rel="stylesheet" href="<?= base_url() ?>assets/css/style.css">



    <title>Razem </title>
</head>

<body>


    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand text-white" href="#">Razem</a>

            <ul class="navbar-nav">
                <button style="float: right;" class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <li style="float: right;margin-left: 20px;" class="nav-item">
                        <a class="nav-link text-white active" aria-current="page">تومان <?= number_format($admin['wallet']) ?> </a>
                    </li>
                    <li style="float: left;" class="nav-item">
                        <span class="navbar-toggler-icon"></span>
                    </li>


            </ul>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-white active" aria-current="page" href="<?= base_url('/admin') ?>">خانه</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white active" aria-current="page" href="<?= base_url('/admin/purchase') ?>">سفارشات</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white active" aria-current="page" href="<?= base_url('/admin/services') ?>">سرویس</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white active" aria-current="page" href="<?= base_url('/admin/accounts') ?>">اکانت</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white active" aria-current="page" href="<?= base_url('/admin/users') ?>">کاربران</a>
                    </li>

                     <li class="nav-item">
                        <a class="nav-link text-white active" aria-current="page" href="<?= base_url('/admin/sale') ?>">فروش</a>
                    </li>



                </ul>
                <form class="d-flex" role="search">


                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link text-white active" aria-current="page">تومان <?= number_format($admin['wallet']) ?> </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white active" aria-current="page">| <?= $admin['name'] ?> |</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white active" aria-current="page" href="<?= base_url('/admin/logout') ?>">خروج</a>
                        </li>



                    </ul>
                </form>
            </div>
        </div>
    </nav>



    <style>
        @media only screen and (max-width: 768px) {
            .mw-510 {
                width: 100% !important;
            }
        }
    </style>