<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thanh Toán - BidZoneVN</title>
    <link href='http://fonts.googleapis.com/css?family=Roboto:400,500,700,300,100' rel='stylesheet' type='text/css'>
    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <link href="css/style.default.css" rel="stylesheet" id="theme-stylesheet">
    <link rel="shortcut icon" href="favicon.png">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 25%, #CD853F 50%, #DEB887 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            font-family: 'Roboto', sans-serif;
            min-height: 100vh;
            padding: 20px 0;
        }
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .checkout-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        .checkout-header {
            text-align: center;
            margin-bottom: 35px;
            color: #fff;
        }
        .checkout-header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
            letter-spacing: -0.5px;
        }
        .checkout-header p {
            font-size: 16px;
            opacity: 0.95;
        }
        .checkout-container {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        .checkout-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            overflow: hidden;
            backdrop-filter: blur(10px);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .checkout-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0,0,0,0.2);
        }
        .card-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #CD853F 100%);
            color: #fff;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }
        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .card-header h2 {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-header h2 i {
            font-size: 24px;
        }
        .card-header.summary {
            background: linear-gradient(135deg, #CD853F 0%, #DEB887 100%);
        }
        .card-body {
            padding: 30px;
        }
        .form-group {
            margin-bottom: 22px;
            position: relative;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #555;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-group label i {
            color: #8B4513;
            font-size: 16px;
        }
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
            background: #fafafa;
        }
        .form-control:focus {
            outline: none;
            border-color: #CD853F;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(205, 133, 63, 0.1);
        }
        textarea.form-control {
            resize: vertical;
            min-height: 90px;
            font-family: inherit;
        }
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 10px;
        }
        .payment-option {
            position: relative;
            cursor: pointer;
        }
        .payment-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }
        .payment-card {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            transition: all 0.3s;
            background: #fafafa;
        }
        .payment-card:hover {
            border-color: #CD853F;
            background: #fff8f0;
            transform: translateY(-2px);
        }
        .payment-option input[type="radio"]:checked + .payment-card {
            border-color: #CD853F;
            background: linear-gradient(135deg, #fff8f0 0%, #ffeedd 100%);
            box-shadow: 0 4px 12px rgba(205, 133, 63, 0.2);
        }
        .payment-icon {
            font-size: 32px;
            margin-bottom: 8px;
        }
        .payment-name {
            font-size: 13px;
            font-weight: 600;
            color: #333;
        }
        .btn-submit {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #CD853F 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 25px;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
        }
        .btn-submit:active {
            transform: translateY(0);
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .summary-item:last-of-type {
            border-bottom: none;
        }
        .product-info {
            flex: 1;
        }
        .product-title {
            font-size: 15px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
            line-height: 1.4;
        }
        .product-meta {
            font-size: 13px;
            color: #999;
        }
        .product-price {
            font-size: 18px;
            font-weight: 700;
            color: #8B4513;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            font-size: 15px;
        }
        .summary-label {
            color: #666;
            font-weight: 500;
        }
        .summary-value {
            color: #333;
            font-weight: 600;
        }
        .summary-total {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 3px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .summary-total .summary-label {
            font-size: 18px;
            font-weight: 700;
            color: #333;
        }
        .summary-total .summary-value {
            font-size: 24px;
            font-weight: 800;
            color: #667eea;
        }
        .security-badge {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            border-radius: 10px;
            padding: 12px 16px;
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #2e7d32;
        }
        .security-badge i {
            font-size: 18px;
        }
        @media (max-width: 992px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
            .payment-methods {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 576px) {
            .payment-methods {
                grid-template-columns: 1fr;
            }
            .checkout-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div id="all">
        <div id="content">
            <div class="container">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li><a href="index.php">Trang chủ</a></li>
                        <li>Thanh toán</li>
                    </ul>
                </div>

                <div class="checkout-wrapper">
                    <div class="checkout-header">
                        <h1>✨ Hoàn Tất Đơn Hàng</h1>
                        <p>Vui lòng kiểm tra thông tin và chọn phương thức thanh toán</p>
                    </div>

                    <?php
                    $db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');
                    
                    if (!isset($_SESSION['userid'])) {
                        echo '<div class="alert alert-danger">Vui lòng <a href="login.php">đăng nhập</a> để tiếp tục.</div>';
                        exit;
                    }

                    $ItemNo = isset($_GET['ItemNo']) ? (int)$_GET['ItemNo'] : 0;
                    $FinalValue = isset($_GET['FinalValue']) ? (int)$_GET['FinalValue'] : 0;

                    if ($ItemNo <= 0 || $FinalValue <= 0) {
                        echo '<div class="alert alert-danger">Đơn hàng không hợp lệ.</div>';
                        exit;
                    }

                    // Get item info
                    $sql_item = "SELECT * FROM item WHERE ItemID=$ItemNo";
                    $res_item = mysqli_query($db, $sql_item);
                    if (!$res_item || mysqli_num_rows($res_item) == 0) {
                        echo '<div class="alert alert-danger">Sản phẩm không tồn tại.</div>';
                        exit;
                    }
                    $item = mysqli_fetch_assoc($res_item);

                    // Get user info
                    $userID = $_SESSION['userid'];
                    $sql_user = "SELECT * FROM user WHERE UserID=$userID";
                    $res_user = mysqli_query($db, $sql_user);
                    $user = mysqli_fetch_assoc($res_user);
                    
                    // Get seller info
                    $sellerName = 'Không xác định';
                    if (isset($item['SellerID']) && (int)$item['SellerID'] > 0) {
                        $sql_seller = "SELECT Username FROM user WHERE UserID=" . (int)$item['SellerID'];
                        $res_seller = mysqli_query($db, $sql_seller);
                        if ($res_seller && mysqli_num_rows($res_seller) > 0) {
                            $sellerRow = mysqli_fetch_assoc($res_seller);
                            $sellerName = htmlspecialchars($sellerRow['Username']);
                        }
                    }
                    ?>

                    <div class="checkout-container">
                        <!-- Cột trái: Thông tin giao hàng -->
                        <div class="checkout-card">
                            <div class="card-header">
                                <h2><i class="fa fa-shipping-fast"></i> Thông Tin Giao Hàng</h2>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="process_payment.php" id="checkoutForm">
                                    <input type="hidden" name="ItemNo" value="<?php echo $ItemNo; ?>">
                                    <input type="hidden" name="FinalValue" value="<?php echo $FinalValue; ?>">
                                    
                                    <div class="form-group">
                                        <label for="recipient_name"><i class="fa fa-user"></i> Tên Người Nhận</label>
                                        <input type="text" class="form-control" id="recipient_name" name="recipient_name" 
                                               value="<?php echo htmlspecialchars($user['FName'] . ' ' . $user['LName']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="phone"><i class="fa fa-phone"></i> Số Điện Thoại</label>
                                        <input type="text" class="form-control" id="phone" name="phone" 
                                               value="<?php echo htmlspecialchars($user['Contact_No']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="email"><i class="fa fa-envelope"></i> Email</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="address"><i class="fa fa-map-marker"></i> Địa Chỉ Nhận Hàng</label>
                                        <textarea class="form-control" id="address" name="address" required><?php echo htmlspecialchars($user['Address']); ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="notes"><i class="fa fa-sticky-note"></i> Ghi Chú</label>
                                        <textarea class="form-control" id="notes" name="notes" placeholder="Ghi chú cho đơn hàng (tùy chọn)"></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label><i class="fa fa-credit-card"></i> Phương Thức Thanh Toán</label>
                                        <div class="payment-methods">
                                            <label class="payment-option">
                                                <input type="radio" name="payment_method" value="cod" checked>
                                                <div class="payment-card">
                                                    <div class="payment-icon">💵</div>
                                                    <div class="payment-name">COD</div>
                                                </div>
                                            </label>
                                            <label class="payment-option">
                                                <input type="radio" name="payment_method" value="momo">
                                                <div class="payment-card">
                                                    <div class="payment-name">MoMo</div>
                                                </div>
                                            </label>
                                            <label class="payment-option">
                                                <input type="radio" name="payment_method" value="vnpay">
                                                <div class="payment-card">
                                                    <div class="payment-name">VNPay</div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn-submit">
                                        <i class="fa fa-check-circle"></i>
                                        <span>Xác Nhận Đặt Hàng</span>
                                    </button>

                                    <div class="security-badge">
                                        <i class="fa fa-shield"></i>
                                        <span>Giao dịch được bảo mật và mã hóa</span>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Cột phải: Tóm tắt đơn hàng -->
                        <div class="checkout-card">
                            <div class="card-header summary">
                                <h2><i class="fa fa-shopping-bag"></i> Tóm Tắt Đơn Hàng</h2>
                            </div>
                            <div class="card-body">
                                <div class="summary-item">
                                    <div class="product-info">
                                        <div class="product-title"><?php echo htmlspecialchars($item['ItemName']); ?></div>
                                        <div class="product-meta">Số lượng: 1 × <?php echo number_format($FinalValue); ?> ₫</div>
                                    </div>
                                    <div class="product-price"><?php echo number_format($FinalValue); ?> ₫</div>
                                </div>

                                <div class="summary-row">
                                    <span class="summary-label">Tổng tiền hàng:</span>
                                    <span class="summary-value"><?php echo number_format($FinalValue); ?> ₫</span>
                                </div>

                                <div class="summary-row">
                                    <span class="summary-label">Phí vận chuyển:</span>
                                    <span class="summary-value">0 ₫</span>
                                </div>

                                <div class="summary-total">
                                    <span class="summary-label">Tổng Thanh Toán:</span>
                                    <span class="summary-value"><?php echo number_format($FinalValue); ?> ₫</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/front.js"></script>
    
    <script>
    // Loading spinner khi submit form thanh toán
    $('#checkoutForm').on('submit', function() {
        var paymentMethod = $('input[name="payment_method"]:checked').val();
        
        if (paymentMethod === 'momo' || paymentMethod === 'vnpay') {
            // Hiển thị loading
            var $btn = $('.btn-submit');
            $btn.prop('disabled', true);
            $btn.html('<i class="fa fa-spinner fa-spin"></i> <span>Đang xử lý thanh toán...</span>');
            
            // Hiển thị overlay
            $('body').append('<div id="payment-overlay" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.7);z-index:9999;display:flex;align-items:center;justify-content:center;"><div style="background:white;padding:30px;border-radius:10px;text-align:center;"><i class="fa fa-spinner fa-spin" style="font-size:3rem;color:#d9534f;margin-bottom:15px;"></i><h3 style="margin:0;color:#333;">Đang kết nối đến cổng thanh toán...</h3><p style="margin-top:10px;color:#666;">Vui lòng đợi trong giây lát</p></div></div>');
        }
        
        return true;
    });
    </script>
</body>
</html>
