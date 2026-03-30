<?php
session_start();

// VNPay Gateway Placeholder
// In production, integrate actual VNPay API here
// This is a demo that redirects back to success after a delay

$amount = isset($_GET['amount']) ? (int)$_GET['amount'] : 0;
$order = isset($_GET['order']) ? (int)$_GET['order'] : 0;

if ($amount <= 0 || $order <= 0) {
    header('Location: checkout.php');
    exit;
}

// In a real implementation, you would:
// 1. Create a VNPay payment request
// 2. Redirect to VNPay payment page
// 3. VNPay returns to this page with status
// 4. Verify the signature and status
// 5. Update order status accordingly

// For demo purposes, we'll just confirm the payment
$db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');
$userID = $_SESSION['userid'] ?? 0;

if ($userID > 0) {
    // Update order status
    $sql = "UPDATE solditems SET Status='paid', PaymentMethod='vnpay' WHERE ItemID=$order AND BuyerID=$userID";
    mysqli_query($db, $sql);
    
    $_SESSION['payment_success'] = true;
    header('Location: payment_success.php?ItemNo=' . $order);
    exit;
}

header('Location: index.php');
?>
