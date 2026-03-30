<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="robots" content="all,follow">
    <meta name="googlebot" content="index,follow,snippet,archive">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Obaju e-commerce template">
    <meta name="author" content="Ondrej Svestka | ondrejsvestka.cz">
    <meta name="keywords" content="">

    <title>
        BidZoneVN
    </title>

    <meta name="keywords" content="">

    <link href='http://fonts.googleapis.com/css?family=Roboto:400,500,700,300,100' rel='stylesheet' type='text/css'>

    <!-- styles -->
    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/owl.carousel.css" rel="stylesheet">
    <link href="css/owl.theme.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">


    <link href="css/style.default.css" rel="stylesheet" id="theme-stylesheet">


    <link href="css/custom.css" rel="stylesheet">

    <script src="js/respond.min.js"></script>

    <link rel="shortcut icon" href="favicon.png">







</head>

<body onload="countdown(year,month,day,hour,minute)">

    <?php include 'header.php'; ?>



    <?php $db = mysqli_connect('localhost', 'root', '', 'shop')
        or die('Kết nối thất bại.');

    $query1 = "SELECT * FROM category";

    $ItemNo = $_GET['ItemNo'];
    $query = "SELECT * FROM item Where ItemID=$ItemNo";
    $result = mysqli_query($db, $query);
    $row = mysqli_fetch_array($result);
    
    // Nếu chưa có ai đấu giá (CurrentPrice = 0 hoặc = StartingPrice), dùng StartingPrice
    $basePrice = ($row['CurrentPrice'] > 0 && $row['CurrentPrice'] > $row['StartingPrice']) 
                 ? $row['CurrentPrice'] 
                 : $row['StartingPrice'];
    $leastValue = $basePrice + 100000;
    $ExpectedValue = $row['ExpectedPrice'];



    ?>

    <div id="all">

        <div id="content">
            <div class="container">

                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li><a href="#">Trang chủ</a>
                        </li>

                        <li><?php echo $row['ItemName']; ?></li>
                    </ul>

                </div>

                <div class="col-md-12">

                    <div class="row" id="productMain">
                        <div class="col-sm-6">
                            <div id="mainImage">
                                <img src="<?php echo $row['PhotosID']; ?>" alt="" class="img-responsive">
                            </div>



                            <!-- Bidding Section Below Image - 2 Columns Layout -->
                            <div class="row" style="margin-top: 20px;">
                                    <!-- Left Column: Manual Bid -->
                                    <div class="col-md-6">
                                        <div style="background: #fff; border: 2px solid #5bc0de; border-radius: 12px; padding: 25px; height: 100%; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                            <h3 style="color: #5bc0de; margin-bottom: 20px; font-size: 1.8rem; font-weight: 700;">
                                                <i class="fa fa-gavel"></i> Đấu giá thủ công
                                            </h3>
                                            
                                            <form action="" method="post" id="bid">
                                                <div class="form-group">
                                                    <label style="font-weight: 600; color: #333; font-size: 1.3rem; margin-bottom: 10px; display: block;">
                                                        Nhập giá đấu của bạn:
                                                    </label>
                                                    <input type="number" 
                                                           name="bidValue" 
                                                           class="form-control" 
                                                           placeholder="VD: 1000000"
                                                           min="<?php echo $leastValue; ?>"
                                                           style="font-size: 1.4rem; padding: 15px; height: auto;">
                                                    <small style="color: #666; display: block; margin-top: 10px; font-size: 1.1rem;">
                                                        Giá tối thiểu: <?php echo number_format($leastValue); ?>đ
                                                    </small>
                                                </div>
                                                
                                                <button type="submit" 
                                                        class="btn btn-primary btn-lg" 
                                                        style="width: 100%; font-size: 1.5rem; padding: 15px; font-weight: 600; margin-top: 10px;">
                                                    <i class="fa fa-gavel"></i> Đấu giá ngay
                                                </button>
                                            </form>

                                            <div style="margin-top: 15px;">
                                                <?php
                                                function updater($value, $id, $leastValue, $ExpectedValue, $userID)
                                                {
                                                    $db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');

                                                    if ($db->connect_error) {
                                                        die("Connection failed: " . $db->connect_error);
                                                    }

                                                    $sql = "UPDATE item SET CurrentPrice='{$value}' WHERE ItemID='$id'";

                                                    if (($value < $ExpectedValue) && $value >= $leastValue && $db->query($sql) == TRUE) {
                                                        echo "<script>alert('Chúc mừng bạn đặt giá thành công!')</script>";
                                                        echo '<div class="alert alert-success" style="font-size: 1.2rem; margin-top: 15px;">
                                                                    <strong>Thành công!</strong> Giá thầu của bạn đã được đặt.
                                                                  </div>';
                                                        echo "<meta http-equiv='refresh' content='1.5'>";

                                                        $sql2 = "INSERT INTO bids (ItemID,BidderID,BidAmount)VALUES ('$id','$userID','$value') ";
                                                        if ($db->query($sql2) === TRUE) {
                                                            //echo "New record created successfully";
                                                        } else {
                                                            echo "Error: " . $sql2 . "<br>" . $db->error;
                                                        }
                                                    } else {
                                                        echo '<div class="alert alert-danger" style="font-size: 1.2rem; margin-top: 15px;">
                                                                    <strong>Giá thầu không được đặt!</strong> Số tiền đã nhập không hợp lệ!
                                                                    </div>' . $db->error;
                                                    }
                                                    
                                                    // Trigger auto bids
                                                    require_once 'auto_bid_handler.php';
                                                    $handler = new AutoBidHandler($db);
                                                    $handler->processAutoBid($id);
                                                    
                                                    $db->close();
                                                }

                                                if (isset($_POST['bidValue'])) {
                                                    if (isset($_SESSION['userid'])) {
                                                        updater($_POST['bidValue'], $ItemNo, $leastValue, $ExpectedValue, $_SESSION['userid']);
                                                    } else {
                                                        echo '<div class="alert alert-info" style="font-size: 1.2rem; margin-top: 15px;">
                                                                   <strong>Xin lỗi!</strong> Bạn cần <a href="login.php">đăng nhập</a> để đấu giá.
                                                               </div>';
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Column: Auto Bid -->
                                    <div class="col-md-6">
                                        <div style="background: #fff; border: 2px solid #5cb85c; border-radius: 12px; padding: 25px; height: 100%; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                            <h3 style="color: #5cb85c; margin-bottom: 20px; font-size: 1.8rem; font-weight: 700;">
                                                <i class="fa fa-robot"></i> Đấu giá tự động
                                            </h3>
                                            
                                            <div style="background: #f0f8f0; border-left: 4px solid #5cb85c; padding: 15px; margin-bottom: 20px; border-radius: 6px;">
                                                <p style="margin: 0; color: #555; line-height: 1.6; font-size: 1.1rem;">
                                                    Hệ thống tự động đấu giá thay bạn trong phạm vi giá tối đa.
                                                </p>
                                            </div>
                                            
                                            <form id="autoBidForm">
                                                <div class="form-group">
                                                    <label style="font-weight: 600; color: #333; font-size: 1.3rem; margin-bottom: 10px; display: block;">
                                                        Giá tối đa bạn sẵn sàng trả:
                                                    </label>
                                                    <input type="number" 
                                                           id="maxBidAmount" 
                                                           class="form-control" 
                                                           placeholder="VD: 5000000"
                                                           min="<?php echo $leastValue; ?>"
                                                           step="1"
                                                           style="font-size: 1.4rem; padding: 15px; height: auto;">
                                                    <small style="color: #666; display: block; margin-top: 10px; font-size: 1.1rem;">
                                                        Tối thiểu: <?php echo number_format($leastValue); ?>đ
                                                    </small>
                                                </div>
                                                
                                                <button type="button" 
                                                        onclick="activateAutoBid()" 
                                                        class="btn btn-success btn-lg" 
                                                        style="width: 100%; font-size: 1.5rem; padding: 15px; font-weight: 600; margin-top: 10px;">
                                                    <i class="fa fa-robot"></i> Kích hoạt tự động
                                                </button>
                                                
                                                <div id="autoBidStatus" style="margin-top: 15px;"></div>
                                            </form>
                                        </div>
                                    </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="box">
                                <h1 class="text-center"><?php echo $row['ItemName']; ?></h1>
                                <p class="goToDescription"><a href="#details" class="scroll-to">Di chuyển đến chi tiết sản phẩm, chất liệu và hướng dẫn.</a></p>

                                <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0;">
                                    <div style="margin-bottom: 15px;">
                                        <span style="font-size: 1.2rem; color: #666;">Giá khởi điểm:</span>
                                        <span style="font-size: 1.5rem; font-weight: 600; color: #333; margin-left: 10px;">
                                            <?php echo number_format($row['StartingPrice']); ?>đ
                                        </span>
                                    </div>
                                    <div>
                                        <span style="font-size: 1.2rem; color: #666;">Giá thầu hiện tại:</span>
                                        <span style="font-size: 1.8rem; font-weight: 700; color: #d9534f; margin-left: 10px;">
                                            <?php 
                                                $displayPrice = ($row['CurrentPrice'] > 0) ? $row['CurrentPrice'] : $row['StartingPrice'];
                                                echo number_format($displayPrice); 
                                            ?>đ
                                        </span>
                                    </div>
                                    <?php if ($row['CurrentPrice'] == 0 || $row['CurrentPrice'] == $row['StartingPrice']): ?>
                                        <div style="margin-top: 10px; padding: 10px; background: #fff3cd; border-left: 4px solid #ffc107; border-radius: 4px;">
                                            <i class="fa fa-info-circle" style="color: #856404;"></i>
                                            <span style="color: #856404; font-size: 1.1rem;">
                                                Chưa có ai tham gia đấu giá. Hãy là người đầu tiên!
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <br>
                                <?php
                                $conn = mysqli_connect('localhost', 'root', '', 'shop');
                                if (!$conn) {
                                    die('Kết nối thất bại');
                                }
                                $itemidd = $_GET['ItemNo'];
                                $sql_1 = "SELECT * from bids where ItemID='$itemidd'";
                                $query_1 = mysqli_query($conn, $sql_1);
                                $count_1 = mysqli_num_rows($query_1);
                                if ($count_1 > 0) {
                                    $row_1 = mysqli_fetch_assoc($query_1);
                                    $useridd = $row_1['BidderID'];
                                    $sql_2 = "SELECT * from user where UserID='$useridd'";
                                    $query_2 = mysqli_query($conn, $sql_2);
                                    $row_2 = mysqli_fetch_assoc($query_2);
                                    $name_bid = $row_2['Username'];
                                    $email=$row_2['email'];
                                } else {
                                    $name_bid = "";
                                    $email="";
                                }

                                //update time end
                                $sql_3 = "SELECT * FROM bids WHERE ItemID = '$itemidd' and BidAmount = (SELECT MAX(BidAmount) FROM bids where ItemID='$itemidd' group by ItemID)";
                                $query_3 = mysqli_query($conn, $sql_3);
                                $count_3 = mysqli_num_rows($query_3);
                                $row_3 = mysqli_fetch_assoc($query_3);
                                
                                if($count_3>0){
                                    $BuyerID = $row_3['BidderID'];
                                    $FinalValue = $row_3['BidAmount'];
                                }else{
                                    $BuyerID = null;
                                    $FinalValue  = null;
                                }
                                // If we have a winner (highest bid), fetch the winner's username/email to show correct message
                                if ($BuyerID !== null) {
                                    $sql_winner = "SELECT Username, email FROM user WHERE UserID='" . mysqli_real_escape_string($conn, $BuyerID) . "' LIMIT 1";
                                    $res_winner = mysqli_query($conn, $sql_winner);
                                    if ($res_winner && mysqli_num_rows($res_winner) > 0) {
                                        $winnerRow = mysqli_fetch_assoc($res_winner);
                                        $name_bid = $winnerRow['Username'];
                                        $email = $winnerRow['email'];
                                    }
                                }
        
                                //Get time end
                                $sql_4 = "SELECT * from item where ItemID = '$itemidd'";
                                $query_4 = mysqli_query($conn, $sql_4);
                                $row_4 = mysqli_fetch_assoc($query_4);
                                $date = $row_4['EndTime'];
                                date_default_timezone_set('Asia/Ho_Chi_Minh');

                                if(strtotime($row_4['EndTime']) <= time()){
                                    $sql_6 = "SELECT * FROM solditems where ItemID = '$itemidd'";
                                    $query_6 = mysqli_query($conn, $sql_6);
                                    $count_6 = mysqli_num_rows($query_6);
                                    
                                    // chỉ tạo bản ghi solditems khi có người thắng đấu giá
                                    if($count_6==0 && $BuyerID !== null){
                                        $sql_5 = "INSERT INTO solditems(ItemID,BuyerID,Date,FinalValue) VALUES ('$itemidd', '$BuyerID', '$date', '$FinalValue')";
                                        mysqli_query($conn, $sql_5);
                                    } 
                                }


                                ?>
                                <script type="text/javascript">
                                    var count = <?php echo $count_1 ?>;
                                    parseInt(count);
                                    if (count > 0) {
                                        var current1 = "Phiên đấu giá đã kết thúc Chúc mừng người chiến thắng : <?php echo $name_bid; ?>";
                                        var current = current1; //-->enter what you want the script to display when the target date and time are reached, limit to 20 characters
                                        var email = "<?php echo $email ?>";
                                    } else {
                                        var current2 = "Phiên đấu giá đã kết thúc Không có người chiến thắng ";
                                        var current = current2;
                                    }
                                    var year = <?php echo date('Y', strtotime($row['EndTime'])); ?>; //-->Enter the count down target date YEAR
                                    var month = <?php echo date('m', strtotime($row['EndTime'])); ?>; //-->Enter the count down target date MONTH
                                    var day = <?php echo date('d', strtotime($row['EndTime'])); ?>; //-->Enter the count down target date DAY
                                    var hour = <?php echo date('H', strtotime($row['EndTime'])); ?>; //-->Enter the count down target date HOUR (24 hour clock)
                                    var minute = <?php echo date('i', strtotime($row['EndTime'])); ?>; //-->Enter the count down target date MINUTE
                                    var tz = 7; //-->Offset for your timezone
                                    // Keep payment button visible for winner (respond.min.js will respect this flag)
                                    window.__auction_keep_payment = <?php echo (isset($_SESSION['userid']) && $BuyerID !== null && $_SESSION['userid'] == $BuyerID) ? 'true' : 'false'; ?>;
                                </script>
                                <div class="countdown-wrapper">
                                    <div id="count2" class="count-message"></div>
                                    <div class="countdown-cards">
                                        <div class="countdown-card">
                                            <div class="count-number" id="dday"></div>
                                            <div class="count-label">Ngày</div>
                                        </div>
                                        <div class="countdown-card">
                                            <div class="count-number" id="dhour"></div>
                                            <div class="count-label">Giờ</div>
                                        </div>
                                        <div class="countdown-card">
                                            <div class="count-number" id="dmin"></div>
                                            <div class="count-label">Phút</div>
                                        </div>
                                        <div class="countdown-card">
                                            <div class="count-number" id="dsec"></div>
                                            <div class="count-label">Giây</div>
                                        </div>
                                    </div>
                                </div>

                                <?php
                                // Show list of bids (all bidders) for this item - only show highest bid per user
                                $sql_bids = "SELECT b.BidderID, u.Username, MAX(b.BidAmount) as BidAmount 
                                            FROM bids b 
                                            LEFT JOIN user u ON b.BidderID=u.UserID 
                                            WHERE b.ItemID='$itemidd' 
                                            GROUP BY b.BidderID, u.Username
                                            ORDER BY MAX(b.BidAmount) DESC";
                                $res_bids = mysqli_query($conn, $sql_bids);
                                if ($res_bids && mysqli_num_rows($res_bids) > 0) {
                                    echo '<div class="bidders-list box" style="margin-top:18px; padding:14px;">';
                                    echo '<h4 style="margin-top:0;margin-bottom:10px;">Danh sách người đấu giá</h4>';
                                    echo '<ul class="list-unstyled" style="margin:0; padding:0;">';
                                    while ($bidRow = mysqli_fetch_assoc($res_bids)) {
                                        $uname = htmlspecialchars($bidRow['Username'] ?: 'Khách');
                                        $amt = number_format($bidRow['BidAmount']);
                                        $isWinner = (isset($BuyerID) && $BuyerID !== null && $bidRow['BidderID'] == $BuyerID);
                                        $liClass = $isWinner ? 'bid-item bid-winner' : 'bid-item';
                                        $winnerLabel = $isWinner ? "<span class='winner-label' style='color:var(--primary);font-weight:700;margin-left:8px;'>Người thắng</span>" : '';
                                        echo "<li class=\"$liClass\" style=\"padding:10px 0;border-bottom:1px solid rgba(45,45,68,0.06);\"><div style=\"display:flex;align-items:center;justify-content:space-between;gap:12px;\"><div><strong>$uname</strong>$winnerLabel</div><div style=\"color:var(--primary);font-weight:700;\">$amt</div></div></li>";
                                    }
                                    echo '</ul>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="bidders-list" style="margin-top:12px;"><p class="text-muted">Chưa có ai tham gia đấu giá</p></div>';
                                }
                                ?>


                                <br>




                                <p class="text-center buttons" id="bid_btn">
                                    <?php
                                    $isAuctionEnded = (isset($row_4['EndTime']) && strtotime($row_4['EndTime']) <= time());
                                    $isWinner = isset($_SESSION['userid']) && $BuyerID !== null && $_SESSION['userid'] == $BuyerID;
                                    
                                    // Kiểm tra đã mua chưa (có trong solditems = đã thanh toán)
                                    $isPaid = false;
                                    if ($isWinner) {
                                        $sql_check_paid = "SELECT * FROM solditems WHERE ItemID = $ItemNo AND BuyerID = {$_SESSION['userid']}";
                                        $result_paid = mysqli_query($conn, $sql_check_paid);
                                        $isPaid = ($result_paid && mysqli_num_rows($result_paid) > 0);
                                    }
                                    
                                    if ($isAuctionEnded && $isWinner && !$isPaid) {
                                        // User is the winner and hasn't paid yet
                                        echo '<a href="checkout.php?ItemNo=' . $ItemNo . '&BuyerID=' . $_SESSION['userid'] . '&FinalValue=' . $FinalValue . '" class="btn btn-success btn-lg" style="margin-right:10px;"><i class="fa fa-credit-card"></i> Thanh toán ngay</a>';
                                    } else if ($isAuctionEnded && $isWinner && $isPaid) {
                                        // Already paid
                                        echo '<div class="alert alert-success" style="font-size:1.2rem;"><i class="fa fa-check-circle"></i> <strong>Đã thanh toán!</strong> Bạn đã mua sản phẩm này thành công.</div>';
                                    } else if (!$isAuctionEnded) {
                                        // Auction is still running, show buy now button
                                        echo '<a href="timeEnd.php?ItemNo=' . $ItemNo . '" id="stopCountdown" class="btn btn-primary btn-lg"><i class="fa fa-shopping-cart"></i> Mua ngay với giá: ' . number_format($row['ExpectedPrice']) . 'đ</a>';
                                    } else if ($isAuctionEnded && !$isWinner) {
                                        // Auction ended but user didn't win
                                        echo '<div class="alert alert-info"><i class="fa fa-info-circle"></i> Phiên đấu giá đã kết thúc. Bạn không phải là người chiến thắng.</div>';
                                    } else {
                                        // Fallback - show nothing or error message
                                        // This shouldn't happen but acts as safety net
                                    }
                                    ?>
                                    <script type="text/javascript">
                                        var form = document.getElementById('bid');
                                        var btn_bid = document.getElementById('bid_btn');
                                        if (document.getElementById('stopCountdown')) {
                                            document.getElementById('stopCountdown').onclick = function(e) {
                                                document.getElementById('count2').innerHTML = current;
                                                form.style.display = "none";
                                                btn_bid.style.display = "none";
                                                alert('Chúc mừng bạn mua thành công!');
                                            }
                                        }
                                    </script>
                                </p>


                            </div>


                        </div>

                    </div>


                    <div class="box" id="details">

                        <p>

                        <div class="product-details-section">
                            <div class="details-header">
                                <i class="fa fa-info-circle"></i>
                                <h4>Thông tin chi tiết sản phẩm</h4>
                            </div>
                            <div class="details-content">
                                <div class="description-text">
                                    <?php echo nl2br(htmlspecialchars($row['Description'])); ?>
                                </div>
                                
                                <div class="product-specs">
                                    <div class="spec-grid">
                                        <div class="spec-item">
                                            <span class="spec-label">Mã sản phẩm:</span>
                                            <span class="spec-value">#<?php echo str_pad($row['ItemID'], 6, '0', STR_PAD_LEFT); ?></span>
                                        </div>
                                        <div class="spec-item">
                                            <span class="spec-label">Danh mục:</span>
                                            <span class="spec-value">
                                                <?php 
                                                $cat_query = "SELECT Category FROM category WHERE CategoryID = " . $row['CategoryID'];
                                                $cat_result = mysqli_query($db, $cat_query);
                                                $cat_row = mysqli_fetch_assoc($cat_result);
                                                echo $cat_row['Category'];
                                                ?>
                                            </span>
                                        </div>
                                        <div class="spec-item">
                                            <span class="spec-label">Thời gian đăng:</span>
                                            <span class="spec-value"><?php echo date('d/m/Y H:i', strtotime($row['StartTime'] ?? 'now')); ?></span>
                                        </div>
                                        <div class="spec-item">
                                            <span class="spec-label">Tình trạng:</span>
                                            <span class="spec-value status-badge">
                                                <?php 
                                                $now = time();
                                                $endTime = strtotime($row['EndTime']);
                                                if ($endTime > $now) {
                                                    echo '<span class="status-active" style="background: #28a745 !important; color: white !important; padding: 6px 16px !important; border-radius: 20px !important; font-size: 12px !important; font-weight: 900 !important; text-transform: uppercase !important; letter-spacing: 1px !important; text-shadow: 0 1px 3px rgba(0,0,0,0.4) !important; box-shadow: 0 3px 10px rgba(40, 167, 69, 0.4) !important; display: inline-block !important; min-width: 120px !important; text-align: center !important;">ĐANG ĐẤU GIÁ</span>';
                                                } else {
                                                    echo '<span class="status-ended" style="background: #6c757d !important; color: white !important; padding: 6px 16px !important; border-radius: 20px !important; font-size: 12px !important; font-weight: 900 !important; text-transform: uppercase !important; letter-spacing: 1px !important; text-shadow: 0 1px 3px rgba(0,0,0,0.4) !important; display: inline-block !important; min-width: 120px !important; text-align: center !important;">ĐÃ KẾT THÚC</span>';
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <hr>

                    </div>


                    <?php
                    $count = 1;
                    $query2 = "SELECT * FROM item Where CategoryID='$row[CategoryID]'";
                    $result = mysqli_query($db, $query2);
                    $row2 = mysqli_fetch_array($result);

                    ?>



                    <div class="row same-height-row">
                        <div class="col-md-3 col-sm-6">
                            <div class="box same-height">
                                <h3>Có thể bạn sẽ thích những sản phẩm này</h3>
                            </div>
                        </div>

                        <?php
                        while ($count <= 3 && $row2 = $result->fetch_assoc()) {


                        ?>
                            <div class="col-md-3 col-sm-6">
                                <div class="product same-height">
                                    <a href="detail.php?ItemNo=<?php echo $row2['ItemID'] ?>">
                                        <img src="<?php echo $row2['PhotosID']; ?>" alt="<?php echo $row2['ItemName']; ?>" class="img-responsive">
                                    </a>
                                    <div class="text">
                                        <h3><?php echo $row2['ItemName'] ?></h3>
                                        <p class="price">Giá : <?php 
                                            $displayPrice2 = ($row2['CurrentPrice'] > 0) ? $row2['CurrentPrice'] : $row2['StartingPrice'];
                                            echo number_format($displayPrice2); 
                                        ?>đ</p>
                                    </div>
                                </div>
                                <!-- /.product -->
                            </div>

                        <?php
                            $count++;
                        }

                        ?>



                    </div>



                </div>
                <!-- /.col-md-9 -->
            </div>
            <!-- /.container -->
        </div>
        <!-- /#content -->


        <?php include 'footer.php'; ?>



        <!-- *** SCRIPTS TO INCLUDE ***
 _________________________________________________________ -->
        <script src="js/jquery-1.11.0.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/jquery.cookie.js"></script>
        <script src="js/waypoints.min.js"></script>
        <script src="js/modernizr.js"></script>
        <script src="js/bootstrap-hover-dropdown.js"></script>
        <script src="js/owl.carousel.min.js"></script>
        <script src="js/front.js"></script>
        <script src="https://smtpjs.com/v3/smtp.js"></script>

        <!-- Auto Bid JavaScript -->
        <script>
        // Kiểm tra xem đã có auto bid chưa
        $(document).ready(function() {
            checkExistingAutoBid();
        });

        function checkExistingAutoBid() {
            $.ajax({
                url: 'process_auto_bid.php',
                method: 'POST',
                data: {
                    action: 'check_autobid',
                    itemId: <?php echo $ItemNo; ?>
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.hasAutoBid) {
                        var autoBid = response.data;
                        $('#maxBidAmount').val(Math.floor(autoBid.MaxBid));
                        $('#autoBidStatus').html(
                            '<div style="background: #d4edda; border: 2px solid #c3e6cb; padding: 20px; border-radius: 10px; color: #155724; font-size: 1.3rem; line-height: 1.8; text-align: center;">' +
                            '<i class="fa fa-check-circle" style="font-size: 1.5rem;"></i> <strong style="font-size: 1.4rem;">Đấu giá tự động đang hoạt động</strong><br>' +
                            'Giá tối đa: <strong style="font-size: 1.5rem; color: #0d4d1a;">' + formatNumber(autoBid.MaxBid) + 'đ</strong><br>' +
                            '<button onclick="cancelAutoBid(' + autoBid.AutoBidID + ')" class="btn btn-danger" style="margin-top: 15px; font-size: 1.2rem; padding: 10px 25px;">' +
                            '<i class="fa fa-times"></i> Hủy đấu giá tự động</button>' +
                            '</div>'
                        );
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error checking auto bid:', error);
                }
            });
        }

        function activateAutoBid() {
            <?php if (!isset($_SESSION['userid'])): ?>
                alert('Vui lòng đăng nhập để sử dụng tính năng này!');
                window.location.href = 'login.php';
                return;
            <?php endif; ?>
            
            var maxBid = parseFloat($('#maxBidAmount').val());
            var minBid = <?php echo $leastValue; ?>;
            
            if (!maxBid || maxBid < minBid) {
                alert('Vui lòng nhập giá tối đa hợp lệ (tối thiểu ' + formatNumber(minBid) + 'đ)');
                return;
            }
            
            if (!confirm('Bạn có chắc muốn kích hoạt đấu giá tự động với giá tối đa ' + formatNumber(maxBid) + 'đ?')) {
                return;
            }
            
            $.ajax({
                url: 'process_auto_bid.php',
                method: 'POST',
                data: {
                    action: 'create',
                    itemId: <?php echo $ItemNo; ?>,
                    maxBid: maxBid
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        checkExistingAutoBid();
                        location.reload(); // Reload để cập nhật giá
                    } else {
                        alert('Lỗi: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('AJAX Error:', error);
                    console.log('Response:', xhr.responseText);
                    alert('Có lỗi xảy ra. Vui lòng kiểm tra console để biết chi tiết.');
                }
            });
        }

        function cancelAutoBid(autoBidId) {
            if (!confirm('Bạn có chắc muốn hủy đấu giá tự động?')) {
                return;
            }
            
            $.ajax({
                url: 'process_auto_bid.php',
                method: 'POST',
                data: {
                    action: 'cancel',
                    autoBidId: autoBidId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        $('#autoBidStatus').html('');
                        $('#maxBidAmount').val('');
                    } else {
                        alert('Lỗi: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error);
                    alert('Có lỗi xảy ra. Vui lòng thử lại.');
                }
            });
        }

        function formatNumber(num) {
            // Chuyển sang số nguyên (bỏ phần thập phân)
            num = Math.floor(num);
            // Format với dấu phẩy ngăn cách hàng nghìn
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        // Real-time price update
        var currentDisplayedPrice = <?php echo $row['CurrentPrice']; ?>;
        var updateInterval;

        function updatePrice() {
            $.ajax({
                url: 'get_current_price.php',
                data: { itemId: <?php echo $ItemNo; ?> },
                dataType: 'json',
                success: function(data) {
                    if (data.success && data.currentPrice != currentDisplayedPrice) {
                        // Cập nhật giá hiện tại
                        $('.price').html('Giá thầu hiện tại: <span style="color: #d9534f;">' + data.currentPriceFormatted + 'đ</span>');
                        
                        // Cập nhật danh sách người đấu giá
                        if (data.bidders && data.bidders.length > 0) {
                            var biddersHtml = '<div class="bidders-list box" style="margin-top:18px; padding:14px;">';
                            biddersHtml += '<h4 style="margin-top:0;margin-bottom:10px;">Danh sách người đấu giá</h4>';
                            biddersHtml += '<ul class="list-unstyled" style="margin:0; padding:0;">';
                            
                            data.bidders.forEach(function(bidder, index) {
                                var isWinner = (index === 0);
                                var liClass = isWinner ? 'bid-item bid-winner' : 'bid-item';
                                var winnerLabel = isWinner ? '<span class="winner-label" style="color:var(--primary);font-weight:700;margin-left:8px;">Người thắng</span>' : '';
                                
                                biddersHtml += '<li class="' + liClass + '" style="padding:10px 0;border-bottom:1px solid rgba(45,45,68,0.06);">';
                                biddersHtml += '<div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">';
                                biddersHtml += '<div><strong>' + bidder.username + '</strong>' + winnerLabel + '</div>';
                                biddersHtml += '<div style="color:var(--primary);font-weight:700;">' + bidder.amountFormatted + '</div>';
                                biddersHtml += '</div></li>';
                            });
                            
                            biddersHtml += '</ul></div>';
                            $('.bidders-list').replaceWith(biddersHtml);
                        }
                        
                        // Hiệu ứng flash khi giá thay đổi
                        $('.price').addClass('price-updated');
                        setTimeout(function() {
                            $('.price').removeClass('price-updated');
                        }, 1000);
                        
                        currentDisplayedPrice = data.currentPrice;
                        
                        // Reload auto bid status
                        checkExistingAutoBid();
                    }
                },
                error: function() {
                    console.log('Error updating price');
                }
            });
        }

        // Bắt đầu auto-update mỗi 2 giây
        $(document).ready(function() {
            updateInterval = setInterval(updatePrice, 2000);
            
            // Dừng update khi user rời khỏi trang
            $(window).on('beforeunload', function() {
                clearInterval(updateInterval);
            });
        });
        </script>
        
        <style>
        /* Hiệu ứng flash khi giá cập nhật */
        .price-updated {
            animation: priceFlash 1s ease;
        }
        
        @keyframes priceFlash {
            0%, 100% { background-color: transparent; }
            50% { background-color: #fff3cd; }
        }
        </style>

</body>

</html>