<?php
/**
 * API: Lấy giá hiện tại và danh sách người đấu giá
 * Dùng cho real-time update
 */

header('Content-Type: application/json');

$db = mysqli_connect('localhost', 'root', '', 'shop') or die(json_encode(['error' => 'Database connection failed']));

$itemId = isset($_GET['itemId']) ? (int)$_GET['itemId'] : 0;

if ($itemId <= 0) {
    echo json_encode(['error' => 'Invalid item ID']);
    exit;
}

// Lấy thông tin sản phẩm
$sql = "SELECT CurrentPrice, StartingPrice FROM item WHERE ItemID = $itemId";
$result = mysqli_query($db, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode(['error' => 'Item not found']);
    exit;
}

$item = mysqli_fetch_assoc($result);

// Lấy danh sách người đấu giá (chỉ giá cao nhất của mỗi người)
$sql_bids = "SELECT b.BidderID, u.Username, MAX(b.BidAmount) as BidAmount 
            FROM bids b 
            LEFT JOIN user u ON b.BidderID=u.UserID 
            WHERE b.ItemID='$itemId' 
            GROUP BY b.BidderID, u.Username
            ORDER BY MAX(b.BidAmount) DESC
            LIMIT 10";
$res_bids = mysqli_query($db, $sql_bids);

$bidders = [];
if ($res_bids && mysqli_num_rows($res_bids) > 0) {
    while ($bidRow = mysqli_fetch_assoc($res_bids)) {
        $bidders[] = [
            'username' => htmlspecialchars($bidRow['Username'] ?: 'Khách'),
            'amount' => (int)$bidRow['BidAmount'],
            'amountFormatted' => number_format($bidRow['BidAmount'])
        ];
    }
}

// Trả về JSON
echo json_encode([
    'success' => true,
    'currentPrice' => (int)$item['CurrentPrice'],
    'currentPriceFormatted' => number_format($item['CurrentPrice']),
    'startingPrice' => (int)$item['StartingPrice'],
    'bidders' => $bidders,
    'biddersCount' => count($bidders),
    'timestamp' => time()
]);

mysqli_close($db);
?>
