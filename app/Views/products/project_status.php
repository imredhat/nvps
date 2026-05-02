<!-- app/Views/products/project_status.php -->
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدیریت وضعیت پروژه‌ها</title>
    
    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'IRANSans', 'Vazir', Tahoma, sans-serif;
            background-color: #f8f9fa;
        }
        
        .status-header {
            background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        
        .status-title {
            font-size: 24px;
            font-weight: 700;
            color: #1e2329;
            margin-bottom: 8px;
        }
        
        .status-subtitle {
            color: #474d57;
            font-size: 14px;
        }
        
        .table-responsive {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .color-sample {
            display: inline-block;
            width: 24px;
            height: 24px;
            border-radius: 4px;
            vertical-align: middle;
        }
        
        .status-stats {
            display: flex;
            gap: 16px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .stat-item {
            background: white;
            border-radius: 12px;
            padding: 12px 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
            flex: 1;
            min-width: 120px;
        }
        
        .stat-number {
            font-size: 20px;
            font-weight: 700;
            color: #0052cc;
        }
        
        .stat-label {
            color: #474d57;
            font-size: 13px;
            margin-top: 4px;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- هدر -->
        <div class="status-header">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1 class="status-title">
                        <i class="fas fa-tasks ms-2" style="color: #0052cc;"></i>
                        مدیریت وضعیت پروژه‌ها
                    </h1>
                    <p class="status-subtitle">
                        تعریف و مدیریت وضعیت‌های مختلف پروژه
                    </p>
                </div>
            </div>
            
            <!-- آمار سریع -->
            <div class="status-stats">
                <div class="stat-item">
                    <div class="stat-number">10</div>
                    <div class="stat-label">تعداد کل وضعیت‌ها</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">10</div>
                    <div class="stat-label">وضعیت فعال</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">0</div>
                    <div class="stat-label">وضعیت غیرفعال</div>
                </div>
            </div>
        </div>

        <!-- Grocery CRUD Output -->
        <div class="table-responsive">
            <?= $output ?? '' ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>