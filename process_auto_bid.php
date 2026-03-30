<?php
session_start();
require_once 'auto_bid_handler.php';

header('Content-Type: application/json');

// Kiểm tra đăng nhập
if (!isset($_SESSION['userid'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để sử dụng tính năng này']);
    exit;
}

$db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');
$handler = new AutoBidHandler($db);
$userId = $_SESSION['userid'];

// Xử lý các action
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'create':
        $itemId = (int)$_POST['itemId'];
        $maxBid = (float)$_POST['maxBid'];
        
        $result = $handler->createAutoBid($itemId, $userId, $maxBid);
        echo json_encode($result);
        break;
        
    case 'cancel':
        $autoBidId = (int)$_POST['autoBidId'];
        
        $result = $handler->cancelAutoBid($autoBidId, $userId);
        echo json_encode($result);
        break;
        
    case 'get_user_autobids':
        $autoBids = $handler->getUserAutoBids($userId);
        echo json_encode(['success' => true, 'data' => $autoBids]);
        break;
        
    case 'check_autobid':
        $itemId = (int)$_POST['itemId'];
        
        $sql = "SELECT * FROM auto_bids WHERE ItemID = $itemId AND UserID = $userId AND IsActive = 1";
        $result = mysqli_query($db, $sql);
        
        if (mysqli_num_rows($result) > 0) {
            $autoBid = mysqli_fetch_assoc($result);
            echo json_encode(['success' => true, 'hasAutoBid' => true, 'data' => $autoBid]);
        } else {
            echo json_encode(['success' => true, 'hasAutoBid' => false]);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action không hợp lệ']);
}

mysqli_close($db);
?>
