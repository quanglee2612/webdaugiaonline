<?php
session_start();

if (!isset($_SESSION['userid'])) {
    header('Location: login.php');
    exit;
}

require_once 'auto_bid_handler.php';
$db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');
$handler = new AutoBidHandler($db);
$autoBids = $handler->getUserAutoBids($_SESSION['userid']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đấu giá tự động của tôi - BidZoneVN</title>
    <link href='http://fonts.googleapis.com/css?family=Roboto:400,500,700,300,100' rel='stylesheet' type='text/css'>
    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.default.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f1ed 0%, #e8ddd3 100%);
            font-size: 18px;
        }
        .page-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #CD853F 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(139, 69, 19, 0.3);
        }
        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
        }
        .autobid-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .autobid-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(0,0,0,0.15);
        }
        .autobid-header {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        .autobid-image {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 12px;
        }
        .autobid-info {
            flex: 1;
        }
        .autobid-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }
        .autobid-status {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .status-winning {
            background: #d4edda;
            color: #155724;
        }
        .status-losing {
            background: #fff3cd;
            color: #856404;
        }
        .status-ended {
            background: #f8d7da;
            color: #721c24;
        }
        .autobid-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #f0f0f0;
        }
        .detail-item {
            display: flex;
            flex-direction: column;
        }
        .detail-label {
            font-size: 0.9rem;
            color: #999;
            margin-bottom: 5px;
        }
        .detail-value {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }
        .detail-value.price {
            color: #8B4513;
        }
        .btn-cancel {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-cancel:hover {
            background: #c82333;
            transform: translateY(-2px);
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 16px;
        }
        .empty-state i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
        }
        .empty-state h3 {
            font-size: 1.5rem;
            color: #666;
            margin-bottom: 10px;
        }
        .empty-state p {
            color: #999;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="page-header">
        <div class="container">
            <h1><i class="fa fa-robot"></i> Đấu giá tự động của tôi</h1>
        </div>
    </div>

    <div id="all">
        <div id="content">
            <div class="container">
                <?php if (empty($autoBids)): ?>
                    <div class="empty-state">
                        <i class="fa fa-inbox"></i>
                        <h3>Chưa có đấu giá tự động nào</h3>
                        <p>Bạn chưa kích hoạt đấu giá tự động cho sản phẩm nào</p>
                        <a href="index.php" class="btn btn-primary" style="margin-top: 20px;">
                            <i class="fa fa-search"></i> Tìm sản phẩm
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($autoBids as $autoBid): ?>
                        <div class="autobid-card">
                            <div class="autobid-header">
                                <img src="<?php echo htmlspecialchars($autoBid['PhotosID']); ?>" 
                                     alt="<?php echo htmlspecialchars($autoBid['ItemName']); ?>" 
                                     class="autobid-image">
                                <div class="autobid-info">
                                    <h3 class="autobid-title">
                                        <a href="detail.php?ItemNo=<?php echo $autoBid['ItemID']; ?>">
                                            <?php echo htmlspecialchars($autoBid['ItemName']); ?>
                                        </a>
                                    </h3>
                                    
                                    <?php if ($autoBid['IsEnded']): ?>
                                        <span class="autobid-status status-ended">
                                            <i class="fa fa-times-circle"></i> Đã kết thúc
                                        </span>
                                    <?php elseif ($autoBid['IsWinning']): ?>
                                        <span class="autobid-status status-winning">
                                            <i class="fa fa-check-circle"></i> Đang thắng
                                        </span>
                                    <?php else: ?>
                                        <span class="autobid-status status-losing">
                                            <i class="fa fa-exclamation-circle"></i> Đang thua
                                        </span>
                                    <?php endif; ?>
                                    
                                    <div class="autobid-details">
                                        <div class="detail-item">
                                            <span class="detail-label">Giá hiện tại</span>
                                            <span class="detail-value price">
                                                <?php echo number_format($autoBid['CurrentPrice']); ?>đ
                                            </span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Giá tối đa của bạn</span>
                                            <span class="detail-value price">
                                                <?php echo number_format($autoBid['MaxBid']); ?>đ
                                            </span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Giá đã đặt</span>
                                            <span class="detail-value">
                                                <?php echo number_format($autoBid['CurrentBid']); ?>đ
                                            </span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Kết thúc</span>
                                            <span class="detail-value">
                                                <?php echo date('d/m/Y H:i', strtotime($autoBid['EndTime'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <?php if (!$autoBid['IsEnded']): ?>
                                        <button class="btn-cancel" 
                                                onclick="cancelAutoBid(<?php echo $autoBid['AutoBidID']; ?>)"
                                                style="margin-top: 15px;">
                                            <i class="fa fa-times"></i> Hủy đấu giá tự động
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/front.js"></script>
    <script>
        function cancelAutoBid(autoBidId) {
            if (!confirm('Bạn có chắc muốn hủy đấu giá tự động này?')) {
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
                        location.reload();
                    } else {
                        alert('Lỗi: ' + response.message);
                    }
                },
                error: function() {
                    alert('Có lỗi xảy ra. Vui lòng thử lại.');
                }
            });
        }
    </script>
</body>
</html>
