<!-- app/Views/receiver_price_history.php -->
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تاریخچه قیمت رسیور</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">تاریخچه قیمت: <?= $receiver->model ?? '' ?></h4>
            </div>
            <div class="card-body">
                <?php if (empty($history)): ?>
                    <div class="alert alert-info">تاریخچه‌ای برای این رسیور وجود ندارد.</div>
                <?php else: ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>تاریخ</th>
                                <th>قیمت قبلی</th>
                                <th>قیمت جدید</th>
                                <th>تغییرات</th>
                                <th>توسط</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $item): ?>
                            <tr>
                                <td><?= $item->changed_at ?? '' ?></td>
                                <td><?= number_format($item->old_price ?? 0) ?> تومان</td>
                                <td><?= number_format($item->new_price ?? 0) ?> تومان</td>
                                <td>
                                    <?php 
                                    $change = ($item->new_price ?? 0) - ($item->old_price ?? 0);
                                    $class = $change > 0 ? 'text-success' : ($change < 0 ? 'text-danger' : '');
                                    ?>
                                    <span class="<?= $class ?>">
                                        <?= $change > 0 ? '+' : '' ?><?= number_format($change) ?> تومان
                                    </span>
                                </td>
                                <td><?= $item->changed_by ?? 'system' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
                
                <a href="<?= base_url('products/receiver') ?>" class="btn btn-secondary">بازگشت</a>
            </div>
        </div>
    </div>
</body>
</html>