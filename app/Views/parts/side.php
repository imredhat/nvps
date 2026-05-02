<style>
    .overflow-auto {
        overflow: inherit !important;
    }
</style>


<style>
    /* استایل‌های سایدبار برای موبایل */
    @media (max-width: 768px) {
        .sidebar {
            position: fixed;
            top: 0;
            right: -300px;
            width: 280px;
            height: 100vh;
            background: white;
            box-shadow: -2px 0 10px rgba(0, 0, 0, 0.1);
            transition: right 0.3s ease;
            z-index: 1000;
            padding: 20px;
            overflow-y: auto;
        }

        .sidebar.active {
            right: 0;
        }

        .sidebar-toggle {
            display: block;
            position: fixed;
            top: 15px;
            right: 15px;
            z-index: 1001;
            background: #007bff;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .sidebar-overlay.active {
            display: block;
        }
    }

    /* برای دسکتاپ */
    @media (min-width: 769px) {

        .sidebar-toggle,
        .sidebar-overlay {
            display: none;
        }
    }
</style>

<script>
    document.querySelector('.sidebar-toggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.add('active');
        document.querySelector('.sidebar-overlay').classList.add('active');
    });

    document.querySelector('.sidebar-overlay').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.remove('active');
        document.querySelector('.sidebar-overlay').classList.remove('active');
    });
</script>


<!-- <div class="preloader" id="preloader">
    <div class="preloader">
        <div>
            <img src="
                <?php echo base_url() ?>assets/images/loader.gif" />
        </div>
    </div>
</div> -->
<div class="sidebar-area" id="sidebar-area">
    <div class="logo position-relative">
        <a href="<?php echo base_url() ?>" class="d-block text-decoration-none">
            <img src="<?php echo base_url() ?>assets/images/logo.png" alt="logo-icon" width="50">
            <span class="logo-text fw-bold text-dark">NGKLED</span>
        </a>
        <button
            class="sidebar-burger-menu bg-transparent p-0 border-0 opacity-0 z-n1 position-absolute top-50 end-0 translate-middle-y"
            id="sidebar-burger-menu">
            <i data-feather="x"></i>
        </button>
    </div>
    <aside id="layout-menu" class="layout-menu menu-vertical menu active" data-simplebar>
        <ul class="menu-inner">
            <li class="menu-item">
                <a href="<?php echo base_url() ?>" class="menu-link">
                    <i data-feather="grid" class="menu-icon tf-icons"></i>
                    <span class="title">خانه</span>
                </a>

            </li>


            <li class="menu-title small text-uppercase">
                <span class="menu-title-text">مدیریت سفارشات</span>
            </li>

            <li class="menu-item">
                <a href="<?php echo base_url() ?>Project/New" class="menu-link">
                    <svg class="feather feather-dollar-sign menu-icon tf-icons" xmlns="http://www.w3.org/2000/svg"
                        id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24">
                        <path
                            d="m12,13c0,1.657-2.686,3-6,3S0,14.657,0,13s2.686-3,6-3,6,1.343,6,3Zm0,5.5v2c0,1.995-2.579,3.5-6,3.5s-6-1.505-6-3.5v-2c0,1.971,2.5,3.5,6,3.5s6-1.529,6-3.5Zm0-4v2c0,1.995-2.579,3.5-6,3.5s-6-1.505-6-3.5v-2c0,1.971,2.5,3.5,6,3.5s6-1.529,6-3.5Zm6-8.5h-8v2h8v-2Zm1-6h-10c-2.757,0-5,2.243-5,5v3.139c.633-.091,1.302-.139,2-.139s1.367.048,2,.139v-2.139c0-1.103.897-2,2-2h8c1.103,0,2,.897,2,2v2c0,1.103-.897,2-2,2h-5.469c.655.574,1.112,1.25,1.328,2h1.14c.553,0,1,.448,1,1v1c0,.552-.447,1-1,1h-1v2h5c.553,0,1,.448,1,1s-.447,1-1,1h-5v1.5c0,1.365-.617,2.569-1.687,3.5h6.687c2.757,0,5-2.243,5-5V5c0-2.757-2.243-5-5-5Zm1,14c0,.552-.447,1-1,1s-1-.448-1-1v-1c0-.552.447-1,1-1s1,.448,1,1v1Z" />
                    </svg>





                    <span class="title">پروژه جدید </span>
                </a>
            </li>

            <li class="menu-item">
                <a href="<?php echo base_url() ?>Project" class="menu-link">
                    <svg class="feather feather-dollar-sign menu-icon tf-icons" style="margin-left: 10px;"
                        class="w-[30px] h-[30px] text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M12 2a7 7 0 0 0-7 7 3 3 0 0 0-3 3v2a3 3 0 0 0 3 3h1a1 1 0 0 0 1-1V9a5 5 0 1 1 10 0v7.083A2.919 2.919 0 0 1 14.083 19H14a2 2 0 0 0-2-2h-1a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h1a2 2 0 0 0 1.732-1h.351a4.917 4.917 0 0 0 4.83-4H19a3 3 0 0 0 3-3v-2a3 3 0 0 0-3-3 7 7 0 0 0-7-7Zm1.45 3.275a4 4 0 0 0-4.352.976 1 1 0 0 0 1.452 1.376 2.001 2.001 0 0 1 2.836-.067 1 1 0 1 0 1.386-1.442 4 4 0 0 0-1.321-.843Z"
                            clip-rule="evenodd" />
                    </svg>



                    <span class="title">پروژه ها </span>
                </a>
            </li>





            <li class="menu-item">
                <a href="<?php echo base_url() ?>Project/Current" class="menu-link">
                    <svg class="feather feather-dollar-sign menu-icon tf-icons" style="margin-left: 10px;"
                        class="w-[30px] h-[30px] text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M12 2a7 7 0 0 0-7 7 3 3 0 0 0-3 3v2a3 3 0 0 0 3 3h1a1 1 0 0 0 1-1V9a5 5 0 1 1 10 0v7.083A2.919 2.919 0 0 1 14.083 19H14a2 2 0 0 0-2-2h-1a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h1a2 2 0 0 0 1.732-1h.351a4.917 4.917 0 0 0 4.83-4H19a3 3 0 0 0 3-3v-2a3 3 0 0 0-3-3 7 7 0 0 0-7-7Zm1.45 3.275a4 4 0 0 0-4.352.976 1 1 0 0 0 1.452 1.376 2.001 2.001 0 0 1 2.836-.067 1 1 0 1 0 1.386-1.442 4 4 0 0 0-1.321-.843Z"
                            clip-rule="evenodd" />
                    </svg>



                    <span class="title">پروژه های جاری</span>
                </a>
            </li>



            <li class="menu-item">
                <a href="<?php echo base_url() ?>Search" class="menu-link">



                    <svg class="feather feather-dollar-sign menu-icon tf-icons" style="margin-left: 10px;"
                        class="w-[30px] h-[30px] text-gray-800 dark:text-white" xmlns="http://www.w3.org/2000/svg"
                        width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-search">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>



                    <span class="title">جستجوی پروژه</span>
                </a>
            </li>




            <li class="menu-title small text-uppercase">
                <span class="menu-title-text">گزارشات</span>
            </li>



            <!-- <li class="menu-item">
                <a href="<?php echo base_url() ?>Report/All" class="menu-link">



                    <svg class="feather feather-dollar-sign menu-icon tf-icons" width="800px" height="800px"
                        viewBox="0 0 512 512" version="1.1" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink">
                        <title>report-barchart</title>
                        <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g id="add" fill="#000000" transform="translate(42.666667, 85.333333)">
                                <path
                                    d="M341.333333,1.42108547e-14 L426.666667,85.3333333 L426.666667,341.333333 L3.55271368e-14,341.333333 L3.55271368e-14,1.42108547e-14 L341.333333,1.42108547e-14 Z M330.666667,42.6666667 L42.6666667,42.6666667 L42.6666667,298.666667 L384,298.666667 L384,96 L330.666667,42.6666667 Z M106.666667,85.3333333 L106.666,234.666 L341.333333,234.666667 L341.333333,256 L85.3333333,256 L85.3333333,85.3333333 L106.666667,85.3333333 Z M170.666667,149.333333 L170.666667,213.333333 L128,213.333333 L128,149.333333 L170.666667,149.333333 Z M234.666667,106.666667 L234.666667,213.333333 L192,213.333333 L192,106.666667 L234.666667,106.666667 Z M298.666667,170.666667 L298.666667,213.333333 L256,213.333333 L256,170.666667 L298.666667,170.666667 Z"
                                    id="Combined-Shape"></path>
                            </g>
                        </g>
                    </svg>



                    <span class="title">گزارش کلی</span>
                </a>
            </li> -->






            <li class="menu-item" style="">
                <a href="javascript:void(0);" class="menu-link menu-toggle active"> <svg
                        class="feather feather-dollar-sign menu-icon tf-icons" style="margin-left: 10px;;"
                        class="w-[30px] h-[30px] text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="M20 6H10m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4m16 6h-2m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4m16 6H10m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4" />
                    </svg>

                    <span class="title">مصالح مصرفی</span> </a>
                <ul class="menu-sub">

                    <li class="menu-item"> <a href="<?php echo base_url() ?>products/module" class="menu-link"> ماژول </a> </li>
                    <li class="menu-item"> <a href="<?php echo base_url() ?>products/processor" class="menu-link"> سندر </a> </li>
                    <li class="menu-item"> <a href="<?php echo base_url() ?>products/power" class="menu-link"> پاور </a> </li>
                    <li class="menu-item"> <a href="<?php echo base_url() ?>products/receiver" class="menu-link"> ریسیور </a> </li>
                    <li class="menu-item"> <a href="<?php echo base_url() ?>settings/materials" class="menu-link"> مصالح نصب </a> </li>


                </ul>
            </li>


            <li class="menu-item" style="">
                <a href="javascript:void(0);" class="menu-link menu-toggle active"> <svg
                        class="feather feather-dollar-sign menu-icon tf-icons" style="margin-left: 10px;;"
                        class="w-[30px] h-[30px] text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="M20 6H10m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4m16 6h-2m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4m16 6H10m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4" />
                    </svg>

                    <span class="title">تنظیمات مالی</span> </a>
                <ul class="menu-sub">

                    <li class="menu-item"> <a href="<?php echo base_url() ?>settings/dayli-expenses" class="menu-link">  اقامت </a> </li>
                    <li class="menu-item"> <a href="<?php echo base_url() ?>settings/overhead-expenses" class="menu-link">   اداری </a> </li>
                    <li class="menu-item"> <a href="<?php echo base_url() ?>settings/finance" class="menu-link">   سود </a> </li>

                    <li class="menu-item"> <a href="<?php echo base_url() ?>settings/services" class="menu-link"> خدمات نصب </a> </li>
                </ul>

            </li>


            <li class="menu-item" style="">
                <a href="javascript:void(0);" class="menu-link menu-toggle active"> <svg
                        class="feather feather-dollar-sign menu-icon tf-icons" style="margin-left: 10px;;"
                        class="w-[30px] h-[30px] text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="M20 6H10m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4m16 6h-2m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4m16 6H10m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4" />
                    </svg>

                    <span class="title">تنظیمات مدیریتی</span> </a>
                <ul class="menu-sub">

                    <li class="menu-item"> <a href="<?php echo base_url() ?>products/status" class="menu-link"> وضعیت پروژه </a>
                    </li>
                </ul>
            </li>





             <li class="menu-item" style="">
                <a href="javascript:void(0);" class="menu-link menu-toggle active"> 
                    <svg class="feather feather-dollar-sign menu-icon tf-icons" style="margin-left: 10px;"
                        width="1024px" height="1024px" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
                        class="icon">
                        <path
                            d="M868 732h-70.3c-4.8 0-9.3 2.1-12.3 5.8-7 8.5-14.5 16.7-22.4 24.5a353.84 353.84 0 0 1-112.7 75.9A352.8 352.8 0 0 1 512.4 866c-47.9 0-94.3-9.4-137.9-27.8a353.84 353.84 0 0 1-112.7-75.9 353.28 353.28 0 0 1-76-112.5C167.3 606.2 158 559.9 158 512s9.4-94.2 27.8-137.8c17.8-42.1 43.4-80 76-112.5s70.5-58.1 112.7-75.9c43.6-18.4 90-27.8 137.9-27.8 47.9 0 94.3 9.3 137.9 27.8 42.2 17.8 80.1 43.4 112.7 75.9 7.9 7.9 15.3 16.1 22.4 24.5 3 3.7 7.6 5.8 12.3 5.8H868c6.3 0 10.2-7 6.7-12.3C798 160.5 663.8 81.6 511.3 82 271.7 82.6 79.6 277.1 82 516.4 84.4 751.9 276.2 942 512.4 942c152.1 0 285.7-78.8 362.3-197.7 3.4-5.3-.4-12.3-6.7-12.3zm88.9-226.3L815 393.7c-5.3-4.2-13-.4-13 6.3v76H488c-4.4 0-8 3.6-8 8v56c0 4.4 3.6 8 8 8h314v76c0 6.7 7.8 10.5 13 6.3l141.9-112a8 8 0 0 0 0-12.6z" />
                    </svg>


                    <span class="title">گزارشات</span> </a>
                <ul class="menu-sub">

                    <li class="menu-item"> <a href="<?php echo base_url() ?>Transactions" class="menu-link"> تراکنش ها </a></li>
                    <li class="menu-item"> <a href="<?php echo base_url() ?>Customers" class="menu-link"> مشترکین </a></li>
                </ul>
            </li>



         


            <li class="menu-item">
                <a href="<?php echo base_url() ?>auth/logout" class="menu-link">
                    <svg class="feather feather-dollar-sign menu-icon tf-icons" style="margin-left: 10px;"
                        width="1024px" height="1024px" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
                        class="icon">
                        <path
                            d="M868 732h-70.3c-4.8 0-9.3 2.1-12.3 5.8-7 8.5-14.5 16.7-22.4 24.5a353.84 353.84 0 0 1-112.7 75.9A352.8 352.8 0 0 1 512.4 866c-47.9 0-94.3-9.4-137.9-27.8a353.84 353.84 0 0 1-112.7-75.9 353.28 353.28 0 0 1-76-112.5C167.3 606.2 158 559.9 158 512s9.4-94.2 27.8-137.8c17.8-42.1 43.4-80 76-112.5s70.5-58.1 112.7-75.9c43.6-18.4 90-27.8 137.9-27.8 47.9 0 94.3 9.3 137.9 27.8 42.2 17.8 80.1 43.4 112.7 75.9 7.9 7.9 15.3 16.1 22.4 24.5 3 3.7 7.6 5.8 12.3 5.8H868c6.3 0 10.2-7 6.7-12.3C798 160.5 663.8 81.6 511.3 82 271.7 82.6 79.6 277.1 82 516.4 84.4 751.9 276.2 942 512.4 942c152.1 0 285.7-78.8 362.3-197.7 3.4-5.3-.4-12.3-6.7-12.3zm88.9-226.3L815 393.7c-5.3-4.2-13-.4-13 6.3v76H488c-4.4 0-8 3.6-8 8v56c0 4.4 3.6 8 8 8h314v76c0 6.7 7.8 10.5 13 6.3l141.9-112a8 8 0 0 0 0-12.6z" />
                    </svg>


                    <span class="title">خروج</span>
                </a>
            </li>







        </ul>
    </aside>
</div>


<style>
    .rtl [sidebar-data-theme=sidebar-show] .sidebar-area{
        z-index: 99999;
    }

    
</style>