<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card bg-white border-0 rounded-10 mb-4">
                <div class="card-body p-4">
                    <h4 class="fs-18 mb-4">محاسبه صفحه نمایش LED</h4>
                    <div class="row justify-content-center">





        <!-- نمایش فلش messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle ms-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle ms-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Grocery CRUD Output -->
        <div class="table-responsive">
            <?= $output ?? '' ?>
        </div>












                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex-grow-1"></div>
    <footer class="footer-area bg-white text-center rounded-top-10">
        <p class="fs-14">© <span class="text-primary">رزم</span>. تمام حقوق قالب محفوظ است. طراحی و توسعه
            توسط <a href="https://www.razem.ir" target="_blank">رزم</a>
        </p>
    </footer>

    <script src="<?= base_url() ?>/assets/js/jquery-3.6.0.min.js"></script>
    <script src="<?= base_url() ?>/assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() ?>/assets/js/sidebar-menu.js"></script>

    <script src="<?= base_url() ?>/assets/js/custom/custom.js"></script>

     <script>
        // اضافه کردن کلاس به جدول
        document.addEventListener('DOMContentLoaded', function() {
            const tables = document.querySelectorAll('.table');
            tables.forEach(table => {
                table.classList.add('table-hover');
            });
            
            // اضافه کردن tooltip
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>

    </body>

    </html>