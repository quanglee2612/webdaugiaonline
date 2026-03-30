
<?php
    // Secure buy-now (mua ngay) handler
    session_start();
    if (!isset($_SESSION['userid'])) {
        header('Location: login.php');
        exit;
    }

    $db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');
    $ItemNo = isset($_GET['ItemNo']) ? (int)$_GET['ItemNo'] : 0;

    if ($ItemNo <= 0) {
        die('Sản phẩm không hợp lệ.');
    }

    // Get item info
    $sql_item = "SELECT * FROM item WHERE ItemID=" . $ItemNo;
    $res_item = mysqli_query($db, $sql_item);
    if (!$res_item || mysqli_num_rows($res_item) == 0) {
        die('Sản phẩm không tồn tại.');
    }
    $item = mysqli_fetch_assoc($res_item);

    // Check if already sold
    $sql_check = "SELECT * FROM solditems WHERE ItemID=" . $ItemNo;
    $res_check = mysqli_query($db, $sql_check);
    if (mysqli_num_rows($res_check) > 0) {
        die('Sản phẩm này đã được bán rồi.');
    }

    // Check seller != buyer
    if ($item['SellerID'] == $_SESSION['userid']) {
        die('Bạn không thể mua chính sản phẩm của mình.');
    }

    // Start transaction
    mysqli_begin_transaction($db);

    try {
        $userID = $_SESSION['userid'];
        $price = $item['ExpectedPrice'];
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $now = date('Y-m-d H:i:s');

        // Insert into bids
        $sql_bid = "INSERT INTO bids (ItemID, BidderID, BidAmount) VALUES ($ItemNo, $userID, $price)";
        if (!mysqli_query($db, $sql_bid)) {
            throw new Exception('Error inserting bid.');
        }

        // Insert into solditems (without Status column as it doesn't exist in the table)
        $sql_sold = "INSERT INTO solditems (ItemID, BuyerID, Date, FinalValue) 
                     VALUES ($ItemNo, $userID, '$now', $price)";
        if (!mysqli_query($db, $sql_sold)) {
            throw new Exception('Error inserting solditems: ' . mysqli_error($db));
        }

        // Update item end time
        $sql_update = "UPDATE item SET EndTime='$now', CurrentPrice=$price WHERE ItemID=$ItemNo";
        if (!mysqli_query($db, $sql_update)) {
            throw new Exception('Error updating item.');
        }

        mysqli_commit($db);

        // Redirect to checkout page
        header("Location: checkout.php?ItemNo=$ItemNo&BuyerID=$userID&FinalValue=$price");
        exit;

    } catch (Exception $e) {
        mysqli_rollback($db);
        die('Lỗi khi xử lý: ' . htmlspecialchars($e->getMessage()));
    }

    mysqli_close($db);
?>
