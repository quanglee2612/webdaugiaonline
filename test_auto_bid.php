<?php
/**
 * Test Auto Bid System
 * Chạy file này để test hệ thống auto bid
 */

require_once 'auto_bid_handler.php';

$db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');
$handler = new AutoBidHandler($db);

echo "<h1>Test Auto Bid System</h1>";
echo "<hr>";

// Test 1: Kiểm tra kết nối database
echo "<h2>Test 1: Kiểm tra kết nối database</h2>";
if ($db) {
    echo "✅ Kết nối database thành công<br>";
} else {
    echo "❌ Kết nối database thất bại<br>";
    exit;
}

// Test 2: Kiểm tra bảng auto_bids
echo "<h2>Test 2: Kiểm tra bảng auto_bids</h2>";
$result = mysqli_query($db, "SHOW TABLES LIKE 'auto_bids'");
if (mysqli_num_rows($result) > 0) {
    echo "✅ Bảng auto_bids tồn tại<br>";
    
    // Kiểm tra cấu trúc bảng
    $result = mysqli_query($db, "DESCRIBE auto_bids");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['Field']}</td>";
        echo "<td>{$row['Type']}</td>";
        echo "<td>{$row['Null']}</td>";
        echo "<td>{$row['Key']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ Bảng auto_bids không tồn tại. Vui lòng chạy SQL trong SETUP_AUTO_BID.txt<br>";
}

// Test 3: Kiểm tra bảng auto_bid_history
echo "<h2>Test 3: Kiểm tra bảng auto_bid_history</h2>";
$result = mysqli_query($db, "SHOW TABLES LIKE 'auto_bid_history'");
if (mysqli_num_rows($result) > 0) {
    echo "✅ Bảng auto_bid_history tồn tại<br>";
} else {
    echo "❌ Bảng auto_bid_history không tồn tại<br>";
}

// Test 4: Kiểm tra cột IsAutoBid trong bảng bids
echo "<h2>Test 4: Kiểm tra cột IsAutoBid trong bảng bids</h2>";
$result = mysqli_query($db, "SHOW COLUMNS FROM bids LIKE 'IsAutoBid'");
if (mysqli_num_rows($result) > 0) {
    echo "✅ Cột IsAutoBid tồn tại trong bảng bids<br>";
} else {
    echo "❌ Cột IsAutoBid không tồn tại. Vui lòng chạy: ALTER TABLE bids ADD COLUMN IsAutoBid BOOLEAN DEFAULT 0;<br>";
}

// Test 5: Kiểm tra các auto bids hiện tại
echo "<h2>Test 5: Danh sách auto bids hiện tại</h2>";
$result = mysqli_query($db, "SELECT ab.*, u.Username, i.ItemName 
                              FROM auto_bids ab 
                              JOIN user u ON ab.UserID = u.UserID 
                              JOIN item i ON ab.ItemID = i.ItemID 
                              WHERE ab.IsActive = 1");
if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>User</th><th>Item</th><th>Max Bid</th><th>Current Bid</th><th>Created</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['AutoBidID']}</td>";
        echo "<td>{$row['Username']}</td>";
        echo "<td>{$row['ItemName']}</td>";
        echo "<td>" . number_format($row['MaxBid']) . "đ</td>";
        echo "<td>" . number_format($row['CurrentBid']) . "đ</td>";
        echo "<td>{$row['CreatedAt']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Chưa có auto bid nào được tạo<br>";
}

// Test 6: Kiểm tra class AutoBidHandler
echo "<h2>Test 6: Kiểm tra class AutoBidHandler</h2>";
if (class_exists('AutoBidHandler')) {
    echo "✅ Class AutoBidHandler tồn tại<br>";
    
    // Kiểm tra các methods
    $methods = ['createAutoBid', 'processAutoBid', 'cancelAutoBid', 'getUserAutoBids', 'handleManualBid'];
    foreach ($methods as $method) {
        if (method_exists($handler, $method)) {
            echo "✅ Method $method tồn tại<br>";
        } else {
            echo "❌ Method $method không tồn tại<br>";
        }
    }
} else {
    echo "❌ Class AutoBidHandler không tồn tại<br>";
}

echo "<hr>";
echo "<h2>Kết luận</h2>";
echo "<p>Nếu tất cả tests đều ✅, hệ thống auto bid đã sẵn sàng!</p>";
echo "<p>Nếu có ❌, vui lòng kiểm tra lại theo hướng dẫn trong SETUP_AUTO_BID.txt</p>";

mysqli_close($db);
?>
