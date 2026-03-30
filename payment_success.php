<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thanh toán thành công - BidZoneVN</title>
    <link href='http://fonts.googleapis.com/css?family=Roboto:400,500,700,300,100' rel='stylesheet' type='text/css'>
    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <link href="css/style.default.css" rel="stylesheet" id="theme-stylesheet">
    <link rel="shortcut icon" href="favicon.png">
    <style>
        .success-container {
            max-width: 600px;
            margin: 60px auto;
            padding: 40px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(45,45,68,0.1);
            text-align: center;
        }
        .success-icon {
            font-size: 4rem;
            color: #4caf50;
            margin-bottom: 20px;
        }
        .success-title {
            font-size: 1.8rem;
            color: var(--deep);
            margin-bottom: 10px;
            font-weight: 700;
        }
        .success-message {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .action-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
        }
        .btn-action {
            padding: 12px 28px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-continue {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #fff;
        }
        .btn-continue:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255,107,53,0.3);
            color: #fff;
        }
        .btn-order {
            background: #f0f0f0;
            color: var(--deep);
        }
        .btn-order:hover {
            background: #e0e0e0;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div id="all">
        <div id="content">
            <div class="container">
                <div class="success-container">
                    <div class="success-icon">✓</div>
                    <h1 class="success-title">Đơn hàng đã xác nhận!</h1>
                    <p class="success-message">
                        Cảm ơn bạn đã hoàn tất thao tác xác nhận.<br>
                        Chúng tôi đã gửi email xác nhận đến địa chỉ email của bạn.
                    </p>

                    <div style="background: #e8f5e9; padding: 15px; border-radius: 8px; margin-bottom: 30px; text-align: left;">
                        <strong style="color: #2e7d32; display: block; margin-bottom: 10px;">📌 Các bước tiếp theo:</strong>
                        <ol style="margin: 0; padding-left: 20px; color: #333;">
                            <li>Kiểm tra email xác nhận đơn hàng</li>
                            <li>Liên hệ với người bán để xử lý vận chuyển</li>
                            <li>Hoàn tất thanh toán theo phương thức bạn chọn</li>
                            <li>Theo dõi trạng thái đơn hàng tại Lịch sử mua hàng</li>
                        </ol>
                    </div>

                    <div class="action-buttons">
                        <a href="index.php" class="btn-action btn-continue">Quay lại trang chủ</a>
                        <a href="usershop.php" class="btn-action btn-order">Lịch sử mua hàng</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
