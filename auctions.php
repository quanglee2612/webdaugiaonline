<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phiên đấu giá - BidZoneVN</title>
    <link href='http://fonts.googleapis.com/css?family=Roboto:400,500,700,300,100' rel='stylesheet' type='text/css'>
    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/style.default.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <link rel="shortcut icon" href="favicon.png">
    <style>
        body {
            background: linear-gradient(135deg, #f5f1ed 0%, #e8ddd3 100%);
            font-size: 20px;
        }
        
        .auctions-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #CD853F 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(139, 69, 19, 0.3);
        }
        
        .auctions-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0 0 10px 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .auctions-header p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin: 0;
        }
        
        .auction-tabs {
            background: white;
            border-radius: 12px;
            padding: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            gap: 8px;
        }
        
        .tab-btn {
            flex: 1;
            padding: 18px 24px;
            border: none;
            background: transparent;
            color: #666;
            font-weight: 600;
            font-size: 1.3rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .tab-btn span {
            font-size: 1.5rem;
        }
        
        .tab-btn:hover {
            background: #f5f5f5;
        }
        
        .tab-btn.active {
            background: linear-gradient(135deg, #8B4513 0%, #CD853F 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(139, 69, 19, 0.3);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .auction-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .auction-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            position: relative;
        }
        
        .auction-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .auction-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 10px 18px;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .badge-live {
            background: linear-gradient(135deg, #ff4444 0%, #cc0000 100%);
            color: white;
            animation: pulse 2s infinite;
        }
        
        .badge-coming {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: white;
        }
        
        .badge-ended {
            background: linear-gradient(135deg, #9e9e9e 0%, #616161 100%);
            color: white;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .auction-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        
        .auction-info {
            padding: 22px;
        }
        
        .auction-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin: 0 0 15px 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.4;
        }
        
        .auction-price {
            font-size: 2rem;
            font-weight: 700;
            color: #8B4513;
            margin-bottom: 12px;
        }
        
        .auction-timer {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #666;
            font-size: 1.15rem;
            margin-bottom: 18px;
        }
        
        .auction-timer i {
            color: #CD853F;
            font-size: 1.3rem;
        }
        
        .auction-stats {
            display: flex;
            justify-content: space-between;
            padding-top: 15px;
            margin-bottom: 15px;
            border-top: 2px solid #f0f0f0;
            font-size: 1.05rem;
            color: #999;
        }
        
        .auction-stats i {
            font-size: 1.1rem;
        }
        
        .btn-view {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #8B4513 0%, #CD853F 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn-view i {
            font-size: 1.3rem;
        }
        
        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 69, 19, 0.4);
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.3;
        }
        
        .empty-state h3 {
            font-size: 1.4rem;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            font-size: 1.1rem;
        }
        
        @media (max-width: 768px) {
            .auction-grid {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                gap: 20px;
            }
            
            .tab-btn {
                font-size: 0.9rem;
                padding: 12px 10px;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <?php
    $db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    $now = date('Y-m-d H:i:s');
    
    // Get live auctions
    $sql_live = "SELECT i.*, COUNT(b.BidderID) as bid_count 
                 FROM item i 
                 LEFT JOIN bids b ON i.ItemID = b.ItemID 
                 WHERE i.EndTime > '$now' 
                 GROUP BY i.ItemID 
                 ORDER BY i.EndTime ASC";
    $result_live = mysqli_query($db, $sql_live);
    
    // Get ended auctions
    $sql_ended = "SELECT i.*, s.FinalValue, u.Username as winner 
                  FROM item i 
                  LEFT JOIN solditems s ON i.ItemID = s.ItemID 
                  LEFT JOIN user u ON s.BuyerID = u.UserID 
                  WHERE i.EndTime <= '$now' 
                  ORDER BY i.EndTime DESC 
                  LIMIT 20";
    $result_ended = mysqli_query($db, $sql_ended);
    ?>

    <div class="auctions-header">
        <div class="container">
            <h1><i class="fa fa-gavel"></i> Phiên đấu giá</h1>
            <p>Theo dõi và tham gia các phiên đấu giá đang diễn ra</p>
        </div>
    </div>

    <div id="all">
        <div id="content">
            <div class="container">
                <div class="auction-tabs">
                    <button class="tab-btn active" onclick="switchTab('live')">
                        <span>🔴</span> Đang diễn ra
                    </button>
                    <button class="tab-btn" onclick="switchTab('ended')">
                        <span>⚫</span> Đã kết thúc
                    </button>
                </div>

                <!-- Live Auctions Tab -->
                <div id="live-tab" class="tab-content active">
                    <div class="auction-grid">
                        <?php
                        if (mysqli_num_rows($result_live) > 0) {
                            while ($item = mysqli_fetch_assoc($result_live)) {
                                $time_left = strtotime($item['EndTime']) - time();
                                $days = floor($time_left / 86400);
                                $hours = floor(($time_left % 86400) / 3600);
                                $minutes = floor(($time_left % 3600) / 60);
                                
                                $time_text = '';
                                if ($days > 0) $time_text = $days . ' ngày ' . $hours . ' giờ';
                                else if ($hours > 0) $time_text = $hours . ' giờ ' . $minutes . ' phút';
                                else $time_text = $minutes . ' phút';
                                
                                echo '
                                <div class="auction-card">
                                    <span class="auction-badge badge-live">🔴 LIVE</span>
                                    <img src="' . htmlspecialchars($item['PhotosID']) . '" alt="' . htmlspecialchars($item['ItemName']) . '" class="auction-image">
                                    <div class="auction-info">
                                        <h3 class="auction-title">' . htmlspecialchars($item['ItemName']) . '</h3>
                                        <div class="auction-price">' . number_format($item['CurrentPrice'] > 0 ? $item['CurrentPrice'] : $item['StartingPrice']) . 'đ</div>
                                        <div class="auction-timer">
                                            <i class="fa fa-clock-o"></i>
                                            <span>Còn ' . $time_text . '</span>
                                        </div>
                                        <div class="auction-stats">
                                            <span><i class="fa fa-users"></i> ' . $item['bid_count'] . ' lượt đấu</span>
                                            <span><i class="fa fa-tag"></i> Giá mua: ' . number_format($item['ExpectedPrice']) . 'đ</span>
                                        </div>
                                        <a href="detail.php?ItemNo=' . $item['ItemID'] . '" class="btn-view">
                                            <i class="fa fa-gavel"></i> Tham gia đấu giá
                                        </a>
                                    </div>
                                </div>';
                            }
                        } else {
                            echo '
                            <div class="empty-state" style="grid-column: 1/-1;">
                                <i class="fa fa-inbox"></i>
                                <h3>Chưa có phiên đấu giá nào đang diễn ra</h3>
                                <p>Hãy quay lại sau hoặc <a href="addlisting.php">tạo phiên đấu giá mới</a></p>
                            </div>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Ended Auctions Tab -->
                <div id="ended-tab" class="tab-content">
                    <div class="auction-grid">
                        <?php
                        if (mysqli_num_rows($result_ended) > 0) {
                            while ($item = mysqli_fetch_assoc($result_ended)) {
                                $final_price = $item['FinalValue'] ?? ($item['CurrentPrice'] > 0 ? $item['CurrentPrice'] : $item['StartingPrice']);
                                $winner = $item['winner'] ?? 'Không có';
                                
                                echo '
                                <div class="auction-card">
                                    <span class="auction-badge badge-ended">⚫ KẾT THÚC</span>
                                    <img src="' . htmlspecialchars($item['PhotosID']) . '" alt="' . htmlspecialchars($item['ItemName']) . '" class="auction-image">
                                    <div class="auction-info">
                                        <h3 class="auction-title">' . htmlspecialchars($item['ItemName']) . '</h3>
                                        <div class="auction-price">' . number_format($final_price) . 'đ</div>
                                        <div class="auction-timer">
                                            <i class="fa fa-trophy"></i>
                                            <span>Người thắng: ' . htmlspecialchars($winner) . '</span>
                                        </div>
                                        <div class="auction-stats">
                                            <span><i class="fa fa-calendar"></i> ' . date('d/m/Y', strtotime($item['EndTime'])) . '</span>
                                        </div>
                                        <a href="detail.php?ItemNo=' . $item['ItemID'] . '" class="btn-view">
                                            <i class="fa fa-eye"></i> Xem chi tiết
                                        </a>
                                    </div>
                                </div>';
                            }
                        } else {
                            echo '
                            <div class="empty-state" style="grid-column: 1/-1;">
                                <i class="fa fa-inbox"></i>
                                <h3>Chưa có phiên đấu giá nào kết thúc</h3>
                            </div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        function switchTab(tab) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            
            // Show selected tab
            document.getElementById(tab + '-tab').classList.add('active');
            event.target.closest('.tab-btn').classList.add('active');
        }
    </script>

    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/front.js"></script>
</body>
</html>
