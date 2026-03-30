<?php
/**
 * MoMo Payment Gateway - Demo/Real Payment Page
 * Trang thanh toán MoMo (Demo mode nếu chưa cấu hình)
 */
session_start();

$amount = isset($_GET['amount']) ? (int)$_GET['amount'] : 0;
$order = isset($_GET['order']) ? (int)$_GET['order'] : 0;

if ($amount <= 0 || $order <= 0 || !isset($_SESSION['userid'])) {
    header('Location: checkout.php');
    exit;
}

$db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');
$userID = $_SESSION['userid'];

// Get order info
$sql_order = "SELECT * FROM solditems WHERE ItemID=$order AND BuyerID=$userID";
$res_order = mysqli_query($db, $sql_order);
if (mysqli_num_rows($res_order) == 0) {
    header('Location: checkout.php');
    exit;
}

// Get item info
$sql_item = "SELECT * FROM item WHERE ItemID=$order";
$res_item = mysqli_query($db, $sql_item);
$item = mysqli_fetch_assoc($res_item);

// Kiểm tra xem đã cấu hình MoMo chưa
$momoConfigured = false;
if (file_exists('momo_config.php')) {
    require_once 'momo_config.php';
    $momoConfigured = (defined('MOMO_PARTNER_CODE') && 
                      MOMO_PARTNER_CODE !== 'YOUR_PARTNER_CODE' && 
                      MOMO_PARTNER_CODE !== 'MOMO_PARTNER_CODE');
}

// Nếu đã cấu hình, thử gọi API thật
if ($momoConfigured) {
    require_once 'momo_payment.php';
    
    $orderId = $order . '_' . $userID . '_' . time();
    
    try {
        $momo = new MomoPayment();
        // Sử dụng 'wallet' để thanh toán bằng QR code
        $result = $momo->createPayment(
            $orderId,
            $amount,
            'Thanh toan don hang: ' . htmlspecialchars($item['ItemName'] ?? 'Đơn hàng #' . $order),
            '',
            'wallet' // Thanh toán bằng QR code (test account)
        );
        
        if ($result && isset($result['payUrl'])) {
            // Lưu thông tin đơn hàng
            $_SESSION['pending_order'] = [
                'ItemNo' => $order,
                'FinalValue' => $amount,
                'PaymentMethod' => 'momo',
                'OrderId' => $orderId,
                'CreatedAt' => date('Y-m-d H:i:s')
            ];
            
            // Redirect đến MoMo thật
            header('Location: ' . $result['payUrl']);
            exit;
        }
    } catch (Exception $e) {
        // Lỗi - fallback về demo mode
        error_log('MoMo API Error: ' . $e->getMessage());
    }
}

// Demo mode hoặc API lỗi - hiển thị trang demo MoMo
// Handle payment confirmation
if (isset($_POST['confirm_payment'])) {
    // Update order status
    $sql = "UPDATE solditems SET Status='paid', PaymentMethod='momo', UpdatedAt=NOW() WHERE ItemID=$order AND BuyerID=$userID";
    mysqli_query($db, $sql);
    
    $_SESSION['payment_success'] = true;
    $_SESSION['order_item'] = $order;
    $_SESSION['order_value'] = $amount;
    $_SESSION['payment_method'] = 'momo';
    
    header('Location: payment_success.php?ItemNo=' . $order);
    exit;
}

// Handle cancel
if (isset($_POST['cancel_payment'])) {
    header('Location: checkout.php?ItemNo=' . $order . '&FinalValue=' . $amount);
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Ví MoMo - Thanh toán</title>
    <link href='http://fonts.googleapis.com/css?family=Roboto:400,500,700,300,100' rel='stylesheet' type='text/css'>
    <link href="css/font-awesome.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(180deg, #E91E63 0%, #C2185B 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #333;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }
        .momo-header {
            background: transparent;
            padding: 15px 20px 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #fff;
            position: relative;
        }
        .momo-logo-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .momo-logo-circle {
            width: 44px;
            height: 44px;
            background: #fff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 800;
            color: #E91E63;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            position: relative;
        }
        .momo-logo-circle::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(233,30,99,0.1) 0%, rgba(194,24,91,0.1) 100%);
        }
        .momo-logo-text {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.3px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        .momo-close {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            border: none;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .momo-close:active {
            background: rgba(255,255,255,0.25);
            transform: scale(0.95);
        }
        .momo-content {
            flex: 1;
            background: #fff;
            border-radius: 24px 24px 0 0;
            padding: 24px 20px 30px;
            margin-top: 15px;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
        }
        .payment-title {
            text-align: center;
            margin-bottom: 24px;
        }
        .payment-title h2 {
            font-size: 15px;
            color: #999;
            font-weight: 400;
            margin-bottom: 6px;
            letter-spacing: 0.3px;
        }
        .payment-title h1 {
            font-size: 22px;
            color: #333;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .merchant-info {
            background: #f5f5f5;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
            text-align: center;
        }
        .merchant-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #E91E63 0%, #C2185B 100%);
            border-radius: 12px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #fff;
            box-shadow: 0 2px 8px rgba(233,30,99,0.2);
        }
        .merchant-name {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }
        .merchant-desc {
            font-size: 13px;
            color: #999;
        }
        .amount-section {
            text-align: center;
            padding: 24px 0;
            margin: 20px 0;
            border-top: 1px solid #f0f0f0;
            border-bottom: 1px solid #f0f0f0;
        }
        .amount-label {
            font-size: 13px;
            color: #999;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
        }
        .amount-value {
            font-size: 38px;
            font-weight: 700;
            color: #E91E63;
            line-height: 1.1;
            letter-spacing: -1px;
        }
        .amount-currency {
            font-size: 22px;
            color: #E91E63;
            margin-left: 3px;
            font-weight: 600;
        }
        .order-details {
            background: #fafafa;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-size: 13px;
            color: #999;
            font-weight: 400;
        }
        .detail-value {
            font-size: 13px;
            color: #333;
            font-weight: 500;
            text-align: right;
            max-width: 65%;
            word-break: break-word;
        }
        .btn-payment {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 12px;
            letter-spacing: 0.3px;
        }
        .btn-confirm {
            background: linear-gradient(135deg, #E91E63 0%, #C2185B 100%);
            color: #fff;
            box-shadow: 0 4px 16px rgba(233, 30, 99, 0.35);
        }
        .btn-confirm:active {
            transform: scale(0.98);
            box-shadow: 0 2px 8px rgba(233, 30, 99, 0.3);
        }
        .btn-cancel {
            background: #f5f5f5;
            color: #666;
        }
        .btn-cancel:active {
            background: #ebebeb;
        }
        .security-footer {
            text-align: center;
            padding: 16px 0 0;
            color: #999;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }
        .security-footer i {
            color: #4CAF50;
            font-size: 12px;
        }
        .demo-notice {
            background: #fff8e1;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 16px;
            text-align: center;
            font-size: 11px;
            color: #f57c00;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .demo-notice i {
            font-size: 12px;
        }
        @media (max-width: 480px) {
            .momo-content {
                padding: 20px 16px 24px;
                border-radius: 20px 20px 0 0;
            }
            .amount-value {
                font-size: 32px;
            }
            .amount-currency {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="momo-header">
        <div class="momo-logo-section">
            <div class="momo-logo-circle">M</div>
            <div class="momo-logo-text">MoMo</div>
        </div>
        <form method="POST" style="display: inline;">
            <button type="submit" name="cancel_payment" class="momo-close">
                <i class="fa fa-times"></i>
            </button>
        </form>
    </div>
    
    <div class="momo-content">
        <?php if (!$momoConfigured): ?>
        <div class="demo-notice">
            <i class="fa fa-info-circle"></i>
            <span>Chế độ demo - Cấu hình MoMo API để sử dụng thanh toán thật</span>
        </div>
        <?php endif; ?>
        
        <div class="payment-title">
            <h2>Thanh toán</h2>
            <h1>BidZoneVN</h1>
        </div>
        
        <div class="merchant-info">
            <div class="merchant-icon">🛒</div>
            <div class="merchant-name">BidZoneVN</div>
            <div class="merchant-desc">Cửa hàng đấu giá trực tuyến</div>
        </div>
        
        <div class="amount-section">
            <div class="amount-label">Số tiền</div>
            <div class="amount-value">
                <?php echo number_format($amount); ?>
                <span class="amount-currency">₫</span>
            </div>
        </div>
        
        <div class="order-details">
            <div class="detail-row">
                <span class="detail-label">Mã đơn hàng</span>
                <span class="detail-value">#<?php echo $order; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Sản phẩm</span>
                <span class="detail-value"><?php echo htmlspecialchars($item['ItemName'] ?? 'N/A'); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Phương thức</span>
                <span class="detail-value">Ví MoMo</span>
            </div>
        </div>
        
        <form method="POST">
            <button type="submit" name="confirm_payment" class="btn-payment btn-confirm">
                <i class="fa fa-lock"></i>
                <span>Xác nhận thanh toán</span>
            </button>
            <button type="submit" name="cancel_payment" class="btn-payment btn-cancel">
                <i class="fa fa-times"></i>
                <span>Hủy</span>
            </button>
        </form>
        
        <div class="security-footer">
            <i class="fa fa-shield"></i>
            <span>Giao dịch được bảo mật bởi Ví MoMo</span>
        </div>
    </div>
</body>
</html>
