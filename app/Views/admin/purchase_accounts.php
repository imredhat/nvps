<?php if (isset($accounts)): foreach ($accounts as $a): ?>

        <?php $afterDash = substr($a['account_link'], strrpos($a['account_link'], '-') + 1); ?>

        <div class="card bg-white border-0 rounded-10 mt-2">
            <div class="card-body p-4">
                <div class="mb-4"> <span class="badge bg-success bg-opacity-50 rounded-1 text-dark py-2 px-3 fs-13 fw-semibold">خرید جدید</span> </div>
                <h3 class="mb-3 fs-16 fw-semibold">اکانت <span class="badge text-bg-info py-1 px-2 text-white rounded-1 fw-semibold fs-12"><?= $afterDash ?></span></h3>
                <p class="mb-20">
                    <?= $a['account_sub'] ?>
                </p>

                <a onclick="copyLink('<?= $a['account_link']; ?>')" href="#" class="btn btn-primary py-2 px-4 bg-primary bg-opacity-10 fw-semibold text-primary border-0 hover-bg"> کپی لینک سرور </a>
                <a onclick="copyLink('<?= $a['account_sub']; ?>')" href="#" class="btn btn-primary py-2 px-4 bg-primary bg-opacity-10 fw-semibold text-primary border-0 hover-bg"> کپی لینک ساب </a>
            </div>
        </div>



<?php endforeach;
endif; ?>




</div>
</div>
</div>


