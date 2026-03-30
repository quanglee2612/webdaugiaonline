<?php
session_start(); 

// Check if user is admin
if(!isset($_SESSION['userid']) || !isset($_SESSION['status']) || $_SESSION['status'] != 2){
    header('Location: index.php');
    exit;
}

$db = mysqli_connect('localhost','root','','shop') or die('Error connecting to MySQL server.');

// Tính toán thống kê doanh thu
$current_month = date('Y-m');
$current_year = date('Y');

// Doanh thu tháng này
$monthly_revenue_query = "SELECT SUM(FinalValue) as monthly_revenue, COUNT(*) as monthly_orders 
                         FROM solditems 
                         WHERE DATE_FORMAT(Date, '%Y-%m') = '$current_month'";
$monthly_result = mysqli_query($db, $monthly_revenue_query);
$monthly_data = mysqli_fetch_assoc($monthly_result);

// Doanh thu năm này
$yearly_revenue_query = "SELECT SUM(FinalValue) as yearly_revenue, COUNT(*) as yearly_orders 
                        FROM solditems 
                        WHERE YEAR(Date) = '$current_year'";
$yearly_result = mysqli_query($db, $yearly_revenue_query);
$yearly_data = mysqli_fetch_assoc($yearly_result);

// Tổng doanh thu
$total_revenue_query = "SELECT SUM(FinalValue) as total_revenue, COUNT(*) as total_orders 
                       FROM solditems";
$total_result = mysqli_query($db, $total_revenue_query);
$total_data = mysqli_fetch_assoc($total_result);

// Doanh thu theo tháng (12 tháng gần nhất)
$monthly_chart_query = "SELECT DATE_FORMAT(Date, '%Y-%m') as month, 
                               SUM(FinalValue) as revenue, 
                               COUNT(*) as orders
                        FROM solditems 
                        WHERE Date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                        GROUP BY DATE_FORMAT(Date, '%Y-%m')
                        ORDER BY month DESC";
$monthly_chart_result = mysqli_query($db, $monthly_chart_query);

// Top sản phẩm bán chạy
$top_products_query = "SELECT i.ItemName, i.ItemID, SUM(s.FinalValue) as revenue, COUNT(*) as sold_count
                      FROM solditems s
                      JOIN item i ON s.ItemID = i.ItemID
                      GROUP BY s.ItemID
                      ORDER BY revenue DESC
                      LIMIT 10";
$top_products_result = mysqli_query($db, $top_products_query);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thống kê doanh thu - BidZoneVN Admin</title>
    
    <link href='http://fonts.googleapis.com/css?family=Roboto:400,500,700,300,100' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css">
    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/owl.carousel.css" rel="stylesheet">
    <link href="css/owl.theme.css" rel="stylesheet">
    <link href="css/style.default.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    
    <style>
        .stats-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .stats-header {
            background: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(45,45,68,0.15);
            text-align: center;
        }
        
        .stats-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 20px rgba(45,45,68,0.08);
            transition: transform 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #ff6b35;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: #666;
            font-weight: 600;
        }
        
        .chart-container {
            background: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(45,45,68,0.08);
        }
        
        .table-container {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(45,45,68,0.08);
        }
        
        .table-header {
            background: linear-gradient(135deg, #ff6b35 0%, #f7c548 100%);
            color: white;
            padding: 20px 25px;
            font-weight: 700;
            font-size: 1.2rem;
        }
        
        .breadcrumb {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
        }
        
        .breadcrumb a {
            color: white;
            text-decoration: none;
        }
        
        .breadcrumb a:hover {
            color: #f7c548;
        }
    </style>
</head>

<body>
    
    <div class="stats-container">
        <div class="container">
            <!-- Back Button - Fixed Position -->
            <a href="historyUser.php" style="
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1000;
                display: inline-block;
                background: linear-gradient(135deg, #ff6b35 0%, #f7c548 100%);
                color: white;
                padding: 8px 16px;
                border-radius: 20px;
                text-decoration: none;
                font-weight: 600;
                font-size: 13px;
                box-shadow: 0 2px 8px rgba(255, 107, 53, 0.3);
                transition: all 0.3s ease;
                border: none;
            " onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(255, 107, 53, 0.4)';" 
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(255, 107, 53, 0.3)';">
                <i class="fa fa-arrow-left" style="margin-right: 6px;"></i> Quay lại
            </a>
            
            <!-- Header -->
            <div class="stats-header">
                <h1><i class="fa fa-chart-line"></i> Thống kê doanh thu</h1>
                <p>Báo cáo chi tiết về doanh thu và hiệu suất kinh doanh</p>
            </div>
            
            <!-- Stats Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <div class="stat-number"><?php echo number_format($monthly_data['monthly_revenue'] ?? 0); ?>đ</div>
                        <div class="stat-label">Doanh thu tháng này</div>
                        <small class="text-muted"><?php echo $monthly_data['monthly_orders'] ?? 0; ?> đơn hàng</small>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <div class="stat-number"><?php echo number_format($yearly_data['yearly_revenue'] ?? 0); ?>đ</div>
                        <div class="stat-label">Doanh thu năm này</div>
                        <small class="text-muted"><?php echo $yearly_data['yearly_orders'] ?? 0; ?> đơn hàng</small>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <div class="stat-number"><?php echo number_format($total_data['total_revenue'] ?? 0); ?>đ</div>
                        <div class="stat-label">Tổng doanh thu</div>
                        <small class="text-muted"><?php echo $total_data['total_orders'] ?? 0; ?> đơn hàng</small>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <div class="stat-number"><?php echo number_format(($total_data['total_revenue'] ?? 0) / max(($total_data['total_orders'] ?? 1), 1)); ?>đ</div>
                        <div class="stat-label">Giá trị đơn hàng TB</div>
                        <small class="text-muted">Trung bình mỗi đơn</small>
                    </div>
                </div>
            </div>
            
            <!-- Monthly Revenue Chart -->
            <div class="chart-container">
                <h3><i class="fa fa-chart-bar"></i> Doanh thu 12 tháng gần nhất</h3>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tháng</th>
                                <th>Doanh thu</th>
                                <th>Số đơn hàng</th>
                                <th>Đơn giá TB</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($month_data = mysqli_fetch_assoc($monthly_chart_result)): ?>
                            <tr>
                                <td><?php echo date('m/Y', strtotime($month_data['month'] . '-01')); ?></td>
                                <td><strong><?php echo number_format($month_data['revenue']); ?>đ</strong></td>
                                <td><?php echo $month_data['orders']; ?></td>
                                <td><?php echo number_format($month_data['revenue'] / max($month_data['orders'], 1)); ?>đ</td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Top Products -->
            <div class="table-container">
                <div class="table-header">
                    <i class="fa fa-trophy"></i> Top 10 sản phẩm bán chạy nhất
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tên sản phẩm</th>
                                <th>Doanh thu</th>
                                <th>Số lượng bán</th>
                                <th>Giá TB</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $rank = 1;
                            while($product = mysqli_fetch_assoc($top_products_result)): 
                            ?>
                            <tr>
                                <td><strong><?php echo $rank++; ?></strong></td>
                                <td>
                                    <a href="detail.php?ItemNo=<?php echo $product['ItemID']; ?>" target="_blank">
                                        <?php echo htmlspecialchars($product['ItemName']); ?>
                                    </a>
                                </td>
                                <td><strong style="color: #ff6b35;"><?php echo number_format($product['revenue']); ?>đ</strong></td>
                                <td><?php echo $product['sold_count']; ?></td>
                                <td><?php echo number_format($product['revenue'] / $product['sold_count']); ?>đ</td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    

    
    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>