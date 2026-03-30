<?php
/**
 * MoMo Payment Notify Handler
 * Xử lý callback từ MoMo (IPN - Instant Payment Notification)
 */
require_once 'momo_config.php';
require_once 'momo_payment.php';

$db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');

// Lấy dữ liệu từ POST
$partnerCode = $_POST['partnerCode'] ?? '';
$accessKey = $_POST['accessKey'] ?? '';
$orderId = $_POST['orderId'] ?? '';
$errorCode = $_POST['errorCode'] ?? '';
$message = $_POST['message'] ?? '';
$transId = $_POST['transId'] ?? '';
$amount = $_POST['amount'] ?? 0;
$orderInfo = $_POST['orderInfo'] ?? '';
$orderType = $_POST['orderType'] ?? '';
$localMessage = $_POST['localMessage'] ?? '';
$responseTime = $_POST['responseTime'] ?? '';
$payType = $_POST['payType'] ?? '';
$extraData = $_POST['extraData'] ?? '';
$signature = $_POST['signature'] ?? '';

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

// Kiểm tra errorCode và xác thực
if ($errorCode == 0 && $momo->verifySignature($data)) {
    // Thanh toán thành công
    $orderIdParts = explode('_', $orderId);
    $itemId = isset($orderIdParts[0]) ? (int)$orderIdParts[0] : 0;
    
    if ($itemId > 0) {
        // Lấy BuyerID từ orderId hoặc database
        $sql_check = "SELECT BuyerID FROM solditems WHERE ItemID=$itemId LIMIT 1";
        $res_check = mysqli_query($db, $sql_check);
        
        if ($res_check && mysqli_num_rows($res_check) > 0) {
            $row = mysqli_fetch_assoc($res_check);
            $userId = $row['BuyerID'];
            
            // Cập nhật trạng thái đơn hàng
            $sql = "UPDATE solditems SET Status='paid', PaymentMethod='momo', UpdatedAt=NOW() 
                    WHERE ItemID=$itemId AND BuyerID=$userId";
            mysqli_query($db, $sql);
            
            // Log transaction
            $log_sql = "INSERT INTO payment_logs (order_id, trans_id, amount, payment_method, status, created_at) 
                       VALUES ('$orderId', '$transId', $amount, 'momo', 'success', NOW())";
            @mysqli_query($db, $log_sql); // @ để bỏ qua nếu bảng không tồn tại
        }
    }
    
    // Trả về response cho MoMo
    http_response_code(200);
    echo json_encode(array('status' => 'success'));
} else {
    // Thanh toán thất bại hoặc signature không hợp lệ
    http_response_code(400);
    echo json_encode(array('status' => 'error', 'message' => $localMessage));
}

mysqli_close($db);
?>

