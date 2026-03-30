<?php
    session_start();

    if (!isset($_SESSION['userid'])) {
        header('Location: index.php');
    }

    $db = mysqli_connect('localhost','root','','shop');
    if(!$db){
        die("Kết nối thất bại !");
    }

    // Only admin (status==2) can delete items
    if(!isset($_SESSION['status']) || $_SESSION['status'] != 2){
        $_SESSION['dl_error'] = 'Không có quyền xóa (chỉ admin được phép).';
        header('location:userItems.php?CategoryID=admin');
        exit;
    }

    if(isset($_GET['ItemID'])){
        $ItemID = (int)$_GET['ItemID'];

        $sql2 = "SELECT * FROM item WHERE ItemID='$ItemID'";
        $result2 = mysqli_query($db,$sql2);
        $infoItem = mysqli_fetch_array($result2);

        if(!$infoItem){
            $_SESSION['dl_error'] = 'Sản phẩm không tồn tại.';
            mysqli_close($db);
            header('location:userItems.php?CategoryID=admin');
            exit;
        }

        // Admin is allowed to delete items even if there are bids.
        // Delete related records (bids, auto_bids, auto_bid_history) inside a transaction.
        mysqli_begin_transaction($db);
        $ok = true;

        $res1 = mysqli_query($db, "DELETE FROM bids WHERE ItemID = '$ItemID'");
        if($res1 === false) $ok = false;

        $res2 = mysqli_query($db, "DELETE FROM auto_bids WHERE ItemID = '$ItemID'");
        if($res2 === false) $ok = false;

        // Some implementations store history of auto bids with ItemID
        $res3 = mysqli_query($db, "DELETE FROM auto_bid_history WHERE ItemID = '$ItemID'");
        if($res3 === false) $ok = false;

        // Also delete sold items (orders/payments) that reference this item to satisfy FK constraints
        $res4 = mysqli_query($db, "DELETE FROM solditems WHERE ItemID = '$ItemID'");
        if($res4 === false) $ok = false;

        $sql = "DELETE FROM item WHERE ItemID='$ItemID'";
        $result = mysqli_query($db,$sql);
        if($result === false) $ok = false;

        if($ok){
            mysqli_commit($db);
            $_SESSION['dl_success']='xoá thành công';
        } else {
            mysqli_rollback($db);
            // For debugging, capture DB error (do not expose to users in production)
            // $dbError = mysqli_error($db);
            $_SESSION['dl_error']='xoá thất bại';
        }

        mysqli_close($db);

        if(!headers_sent()){
            header('location:userItems.php?CategoryID='.$infoItem['CategoryID']);
        }
        
    }



?>