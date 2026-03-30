<?php
session_start();

// Database connection
$db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['userid'];

// Handle delete product
if (isset($_POST['delete_product'])) {
    $product_id = $_POST['product_id'];
    
    // Verify that this product belongs to the current user
    $verify_query = "SELECT * FROM item WHERE ItemID = ? AND SellerID = ?";
    $verify_stmt = mysqli_prepare($db, $verify_query);
    mysqli_stmt_bind_param($verify_stmt, "ii", $product_id, $user_id);
    mysqli_stmt_execute($verify_stmt);
    $verify_result = mysqli_stmt_get_result($verify_stmt);
    
    if (mysqli_num_rows($verify_result) > 0) {
        // Check if there are bids for this product
        $bid_check_query = "SELECT COUNT(*) as cnt FROM bids WHERE ItemID = ?";
        $bid_check_stmt = mysqli_prepare($db, $bid_check_query);
        mysqli_stmt_bind_param($bid_check_stmt, "i", $product_id);
        mysqli_stmt_execute($bid_check_stmt);
        $bid_check_result = mysqli_stmt_get_result($bid_check_stmt);
        $bid_row = mysqli_fetch_assoc($bid_check_result);
        
        if ($bid_row['cnt'] > 0) {
            // Do not allow delete if bids exist
            $error_message = "Không thể xóa sản phẩm vì đã có lượt đấu giá.";
        } else {
            // Safe to delete
            $delete_query = "DELETE FROM item WHERE ItemID = ? AND SellerID = ?";
            $delete_stmt = mysqli_prepare($db, $delete_query);
            mysqli_stmt_bind_param($delete_stmt, "ii", $product_id, $user_id);
            
            if (mysqli_stmt_execute($delete_stmt)) {
                $success_message = "Sản phẩm đã được xóa thành công!";
            } else {
                $error_message = "Có lỗi xảy ra khi xóa sản phẩm!";
            }
        }
    } else {
        $error_message = "Bạn không có quyền xóa sản phẩm này!";
    }
}

// Get user's products
$query = "SELECT i.*, c.Category, 
          CASE 
              WHEN i.EndTime < NOW() THEN 'Đã kết thúc'
              WHEN i.EndTime > NOW() THEN 'Đang diễn ra'
              ELSE 'Đang diễn ra'
          END as Status,
          (SELECT COUNT(*) FROM bids WHERE ItemID = i.ItemID) as BidCount,
          (SELECT MAX(BidAmount) FROM bids WHERE ItemID = i.ItemID) as HighestBid
          FROM item i 
          LEFT JOIN category c ON i.CategoryID = c.CategoryID 
          WHERE i.SellerID = ? 
          ORDER BY i.ItemID DESC";

$stmt = mysqli_prepare($db, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm - Đấu giá Việt Nam</title>
    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/owl.carousel.css" rel="stylesheet">
    <link href="css/owl.theme.css" rel="stylesheet">

    <link href="css/style.default.css" rel="stylesheet" id="theme-stylesheet">

    <link href="css/custom.css" rel="stylesheet">
    <style>
        .page-header {
            background: linear-gradient(135deg, #8B2024 0%, #6d1a1d 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
        }
        
        .product-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
            overflow: hidden;
            transition: box-shadow 0.3s ease;
        }
        
        .product-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .product-image {
            width: 150px;
            height: 120px;
            object-fit: cover;
        }
        
        .product-info {
            padding: 15px;
        }
        
        .product-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }
        
        .product-meta {
            font-size: 13px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-active {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-ended {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .price-info {
            margin: 10px 0;
        }
        
        .current-price {
            font-size: 16px;
            font-weight: bold;
            color: #8B2024;
        }
        
        .bid-count {
            font-size: 12px;
            color: #666;
        }
        
        .action-buttons {
            margin-top: 10px;
        }
        
        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
        }
        
        .btn-delete:hover {
            background-color: #c82333;
        }
        
        .btn-view {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
        }
        
        .btn-view:hover {
            background-color: #0056b3;
            color: white;
            text-decoration: none;
        }
        
        .alert {
            margin-bottom: 20px;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            color: #ddd;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="page-header">
        <div class="container">
            <h1><i class="fa fa-cube"></i> Quản lý sản phẩm của tôi</h1>
            <p>Quản lý tất cả sản phẩm đấu giá mà bạn đã tạo</p>
        </div>
    </div>
    
    <div class="container">
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fa fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fa fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-12">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($product = mysqli_fetch_assoc($result)): ?>
                        <div class="product-card">
                            <div class="row">
                                <div class="col-md-2">
                                    <img src="<?php echo htmlspecialchars($product['PhotosID']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['ItemName']); ?>" 
                                         class="product-image">
                                </div>
                                <div class="col-md-7">
                                    <div class="product-info">
                                        <div class="product-title">
                                            <?php echo htmlspecialchars($product['ItemName']); ?>
                                        </div>
                                        <div class="product-meta">
                                            <i class="fa fa-tag"></i> <?php echo htmlspecialchars($product['Category']); ?>
                                        </div>
                                        <div class="product-meta">
                                            <i class="fa fa-calendar-times-o"></i> 
                                            Kết thúc: <?php echo date('d/m/Y H:i', strtotime($product['EndTime'])); ?>
                                        </div>
                                        <div class="product-meta">
                                            <span class="status-badge <?php 
                                                echo $product['Status'] == 'Đang diễn ra' ? 'status-active' : 'status-ended'; 
                                            ?>">
                                                <?php echo $product['Status']; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="product-info">
                                        <div class="price-info">
                                            <div class="product-meta">Giá khởi điểm:</div>
                                            <div style="font-weight: bold; color: #666;">
                                                <?php echo number_format($product['StartingPrice'], 0, ',', '.'); ?> VNĐ
                                            </div>
                                        </div>
                                        <?php if ($product['HighestBid']): ?>
                                            <div class="price-info">
                                                <div class="product-meta">Giá cao nhất:</div>
                                                <div class="current-price">
                                                    <?php echo number_format($product['HighestBid'], 0, ',', '.'); ?> VNĐ
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        <div class="bid-count">
                                            <i class="fa fa-gavel"></i> <?php echo $product['BidCount']; ?> lượt đấu giá
                                        </div>
                                        <div class="action-buttons">
                                            <a href="detail.php?ItemNo=<?php echo $product['ItemID']; ?>" 
                                               class="btn-view">
                                                <i class="fa fa-eye"></i> Xem
                                            </a>
                                            <?php if ($product['Status'] != 'Đang diễn ra' && $product['BidCount'] == 0): ?>
                                                <button type="button" class="btn-delete" 
                                                        onclick="confirmDelete(<?php echo $product['ItemID']; ?>, '<?php echo htmlspecialchars($product['ItemName']); ?>')">
                                                    <i class="fa fa-trash"></i> Xóa
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted" style="font-size: 11px;">
                                                    <i class="fa fa-info-circle"></i> Không thể xóa khi đang có người đấu giá
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa fa-cube"></i>
                        <h3>Chưa có sản phẩm nào</h3>
                        <p>Bạn chưa tạo sản phẩm đấu giá nào. Hãy bắt đầu tạo sản phẩm đầu tiên của bạn!</p>
                        <a href="addlisting.php" class="btn btn-primary">
                            <i class="fa fa-plus-circle"></i> Tạo sản phẩm đấu giá
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Xác nhận xóa sản phẩm</h4>
                </div>
                <div class="modal-body">
                    <p>Bạn có chắc chắn muốn xóa sản phẩm "<span id="productName"></span>" không?</p>
                    <p class="text-danger"><strong>Lưu ý:</strong> Hành động này không thể hoàn tác!</p>
                </div>
                <div class="modal-footer">
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="product_id" id="deleteProductId">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Hủy</button>
                        <button type="submit" name="delete_product" class="btn btn-danger">
                            <i class="fa fa-trash"></i> Xóa sản phẩm
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    
    <script>
        function confirmDelete(productId, productName) {
            $('#deleteProductId').val(productId);
            $('#productName').text(productName);
            $('#deleteModal').modal('show');
        }
    </script>
</body>
</html>