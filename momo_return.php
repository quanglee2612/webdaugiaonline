<?php
/**
 * MoMo Payment Return Handler
 * Xử lý khi người dùng quay lại từ MoMo
 */
session_start();

require_once 'momo_config.php';
require_once 'momo_payment.php';

$db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');

// Lấy dữ liệu từ MoMo
$partnerCode = $_GET['partnerCode'] ?? '';
$accessKey = $_GET['accessKey'] ?? '';
$orderId = $_GET['orderId'] ?? '';
$errorCode = $_GET['errorCode'] ?? '';
$message = $_GET['message'] ?? '';
$transId = $_GET['transId'] ?? '';
$amount = $_GET['amount'] ?? 0;
$orderInfo = $_GET['orderInfo'] ?? '';
$orderType = $_GET['orderType'] ?? '';
$localMessage = $_GET['localMessage'] ?? '';
$responseTime = $_GET['responseTime'] ?? '';
$payType = $_GET['payType'] ?? '';
$extraData = $_GET['extraData'] ?? '';
$signature = $_GET['signature'] ?? '';

// Xác thực signature
$momo = new MomoPayment();
$data = array(
    'partnerCode' => $partnerCode,
    'accessKey' => $accessKey,
    'requestId' => '',
    'amount' => $amount,
    'orderId' => $orderId,
    'orderInfo' => $orderInfo,
    'orderType' => $orderType,
    'transId' => $transId,
    'message' => $message,
    'localMessage' => $localMessage,
    'responseTime' => $responseTime,
    'errorCode' => $errorCode,
    'payType' => $payType,
    'extraData' => $extraData,
    'signature' => $signature
);

// Kiểm tra errorCode
if ($errorCode == 0) {
    // Thanh toán thành công
    // Xác thực signature
    if ($momo->verifySignature($data)) {
        // Cập nhật trạng thái đơn hàng
        $orderIdParts = explode('_', $orderId);
        $itemId = isset($orderIdParts[0]) ? (int)$orderIdParts[0] : 0;
        $userId = isset($_SESSION['userid']) ? $_SESSION['userid'] : 0;
        
        if ($itemId > 0 && $userId > 0) {
            $sql = "UPDATE solditems SET Status='paid', PaymentMethod='momo', UpdatedAt=NOW() 
                    WHERE ItemID=$itemId AND BuyerID=$userId";
            mysqli_query($db, $sql);
            
            $_SESSION['payment_success'] = true;
            $_SESSION['order_item'] = $itemId;
            $_SESSION['order_value'] = $amount;
            $_SESSION['payment_method'] = 'momo';
            $_SESSION['momo_trans_id'] = $transId;
            
            header('Location: payment_success.php?ItemNo=' . $itemId);
            exit;
        }
    } else {
        $_SESSION['payment_error'] = 'Xác thực thanh toán thất bại.';
    }
} else {
    // Thanh toán thất bại
    $orderIdParts = explode('_', $orderId);
    $itemId = isset($orderIdParts[0]) ? (int)$orderIdParts[0] : 0;
    
    $_SESSION['payment_error'] = 'Thanh toán thất bại: ' . $localMessage;
    if ($itemId > 0) {
        header('Location: checkout.php?ItemNo=' . $itemId . '&FinalValue=' . $amount . '&error=1');
    } else {
        header('Location: index.php');
    }
    exit;
}

mysqli_close($db);
?>

