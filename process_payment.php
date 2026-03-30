<?php
session_start();

if (!isset($_SESSION['userid']) || !isset($_POST['ItemNo']) || !isset($_POST['FinalValue'])) {
    header('Location: index.php');
    exit;
}

$db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');
$ItemNo = (int)$_POST['ItemNo'];
$FinalValue = (int)$_POST['FinalValue'];
$PaymentMethod = $_POST['payment_method'] ?? 'vnpay';
$userID = $_SESSION['userid'];
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Verify solditems exists
$sql_verify = "SELECT * FROM solditems WHERE ItemID=$ItemNo AND BuyerID=$userID";
$res_verify = mysqli_query($db, $sql_verify);
if (!$res_verify || mysqli_num_rows($res_verify) == 0) {
    $_SESSION['payment_error'] = 'Đơn hàng không tồn tại. Vui lòng kiểm tra lại.';
    header('Location: checkout.php?ItemNo=' . $ItemNo . '&FinalValue=' . $FinalValue . '&error=1');
    exit;
}

// Handle different payment methods
if ($PaymentMethod === 'vnpay') {
    // Redirect to VNPay gateway
    // This is a placeholder - actual implementation requires VNPay API
    $_SESSION['pending_order'] = [
        'ItemNo' => $ItemNo,
        'FinalValue' => $FinalValue,
        'PaymentMethod' => 'vnpay',
        'CreatedAt' => date('Y-m-d H:i:s')
    ];
    
    // Placeholder redirect (replace with actual VNPay URL)
    $vnpay_url = "https://sandbox.vnpayment.vn/paygate"; // Replace with real VNPay endpoint
    $vnpay_return_url = "http://" . $_SERVER['HTTP_HOST'] . "/autionproject/vnpay_return.php";
    
    $_SESSION['vnpay_redirect'] = true;
    header('Location: vnpay_gateway.php?amount=' . $FinalValue . '&order=' . $ItemNo);
    exit;

} elseif ($PaymentMethod === 'momo') {
    // Tích hợp MoMo Payment
    $momoConfigured = false;
    
    // Kiểm tra xem đã cấu hình MoMo chưa
    if (file_exists('momo_config.php')) {
        require_once 'momo_config.php';
        $momoConfigured = (defined('MOMO_PARTNER_CODE') && 
                          MOMO_PARTNER_CODE !== 'YOUR_PARTNER_CODE' && 
                          MOMO_PARTNER_CODE !== 'MOMO_PARTNER_CODE');
    }
    
    if ($momoConfigured) {
        // Sử dụng MoMo API thật
        require_once 'momo_payment.php';
        
        // Lấy thông tin sản phẩm
        $sql_item = "SELECT ItemName FROM item WHERE ItemID=$ItemNo";
        $res_item = mysqli_query($db, $sql_item);
        $item = mysqli_fetch_assoc($res_item);
        $itemName = $item['ItemName'] ?? 'Đơn hàng #' . $ItemNo;
        
        // Tạo orderId duy nhất (ItemID_UserID_Timestamp)
        $orderId = $ItemNo . '_' . $userID . '_' . time();
        
        // Tạo request thanh toán MoMo
        try {
            $momo = new MomoPayment();
            // Sử dụng 'card' để thanh toán bằng thẻ ATM/Credit Card
            // Sử dụng 'wallet' để thanh toán bằng QR code
            $result = $momo->createPayment(
                $orderId,
                $FinalValue,
                'Thanh toan don hang: ' . $itemName,
                '',
                'wallet' // Thanh toán bằng QR (vì test account không hỗ trợ card)
            );
            
            if ($result && isset($result['payUrl'])) {
                // Lưu thông tin đơn hàng vào session
                $_SESSION['pending_order'] = [
                    'ItemNo' => $ItemNo,
                    'FinalValue' => $FinalValue,
                    'PaymentMethod' => 'momo',
                    'OrderId' => $orderId,
                    'CreatedAt' => date('Y-m-d H:i:s')
                ];
                
                // Redirect đến trang thanh toán MoMo
                header('Location: ' . $result['payUrl']);
                exit;
            } else {
                // Lỗi khi tạo request thanh toán - Báo lỗi rõ ràng
                $errorMsg = 'Không thể tạo yêu cầu thanh toán MoMo.';
                if (isset($result['localMessage'])) {
                    $errorMsg = $result['localMessage'];
                } elseif (isset($result['message'])) {
                    $errorMsg = $result['message'];
                }
                
                $_SESSION['payment_error'] = $errorMsg;
                header('Location: checkout.php?ItemNo=' . $ItemNo . '&BuyerID=' . $_SESSION['userid'] . '&FinalValue=' . $FinalValue . '&error=momo_failed');
                exit;
            }
        } catch (Exception $e) {
            // Lỗi exception - Báo lỗi
            $_SESSION['payment_error'] = 'Lỗi kết nối MoMo: ' . $e->getMessage();
            header('Location: checkout.php?ItemNo=' . $ItemNo . '&BuyerID=' . $_SESSION['userid'] . '&FinalValue=' . $FinalValue . '&error=momo_exception');
            exit;
        }
    } else {
        // Chưa cấu hình MoMo - Báo lỗi
        $_SESSION['payment_error'] = 'Hệ thống thanh toán MoMo chưa được cấu hình. Vui lòng chọn phương thức thanh toán khác.';
        header('Location: checkout.php?ItemNo=' . $ItemNo . '&BuyerID=' . $_SESSION['userid'] . '&FinalValue=' . $FinalValue . '&error=momo_not_configured');
        exit;
    }

} else {
    // COD or Bank Transfer - confirm immediately
    mysqli_begin_transaction($db);
    
    try {
        $status = ($PaymentMethod === 'cod') ? 'pending_delivery' : 'pending_payment';
        
        // Try to update with Status column
        $sql_update = "UPDATE solditems SET Status='$status', PaymentMethod='$PaymentMethod', UpdatedAt=NOW() 
                       WHERE ItemID=$ItemNo AND BuyerID=$userID";
        
        if (!mysqli_query($db, $sql_update)) {
            // Fallback if Status column doesn't exist
            $sql_update = "UPDATE solditems SET PaymentMethod='$PaymentMethod' 
                           WHERE ItemID=$ItemNo AND BuyerID=$userID";
            mysqli_query($db, $sql_update);
        }
        
        mysqli_commit($db);
        
        // Set success and redirect
        $_SESSION['payment_success'] = true;
        $_SESSION['order_item'] = $ItemNo;
        $_SESSION['order_value'] = $FinalValue;
        $_SESSION['payment_method'] = $PaymentMethod;
        
        header('Location: payment_success.php?ItemNo=' . $ItemNo);
        exit;
        
    } catch (Exception $e) {
        mysqli_rollback($db);
        $_SESSION['payment_error'] = htmlspecialchars($e->getMessage());
        header('Location: checkout.php?ItemNo=' . $ItemNo . '&FinalValue=' . $FinalValue . '&error=1');
        exit;
    }
}

mysqli_close($db);
?>
