<?php
// Kiểm tra database nhanh
$db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại: ' . mysqli_connect_error());

echo "<h2>Kiểm tra Database</h2>";

// Check bảng auto_bids
$result = mysqli_query($db, "SHOW TABLES LIKE 'auto_bids'");
if (mysqli_num_rows($result) > 0) {
    echo "✅ Bảng auto_bids tồn tại<br>";
} else {
    echo "❌ Bảng auto_bids KHÔNG tồn tại<br>";
    echo "<p style='color:red;'>Vui lòng chạy SQL trong file: database/auto_bid_table.sql</p>";
}

// Check bảng auto_bid_history
$result = mysqli_query($db, "SHOW TABLES LIKE 'auto_bid_history'");
if (mysqli_num_rows($result) > 0) {
    echo "✅ Bảng auto_bid_history tồn tại<br>";
} else {
    echo "❌ Bảng auto_bid_history KHÔNG tồn tại<br>";
}

// Check cột IsAutoBid
$result = mysqli_query($db, "SHOW COLUMNS FROM bids LIKE 'IsAutoBid'");
if (mysqli_num_rows($result) > 0) {
    echo "✅ Cột IsAutoBid tồn tại trong bảng bids<br>";
} else {
    echo "❌ Cột IsAutoBid KHÔNG tồn tại trong bảng bids<br>";
}

// Check file process_auto_bid.php
if (file_exists('process_auto_bid.php')) {
    echo "✅ File process_auto_bid.php tồn tại<br>";
} else {
    echo "❌ File process_auto_bid.php KHÔNG tồn tại<br>";
}

// Check file auto_bid_handler.php
if (file_exists('auto_bid_handler.php')) {
    echo "✅ File auto_bid_handler.php tồn tại<br>";
} else {
    echo "❌ File auto_bid_handler.php KHÔNG tồn tại<br>";
}

mysqli_close($db);
?>
