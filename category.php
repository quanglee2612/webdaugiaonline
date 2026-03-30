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

    <!-- theme stylesheet -->
    <link href="css/style.default.css" rel="stylesheet" id="theme-stylesheet">

    <!-- your stylesheet with modifications -->
    <link href="css/custom.css" rel="stylesheet">

    <script src="js/respond.min.js"></script>

    <link rel="shortcut icon" href="favicon.png">

    <script>
        function changeSorting(sortValue) {
            const urlParams = new URLSearchParams(window.location.search);
            const categoryId = urlParams.get('CategoryID');
            const limit = urlParams.get('limit') || '12';
            
            window.location.href = `?CategoryID=${categoryId}&limit=${limit}&sort=${sortValue}`;
        }
    </script>

</head>

<body>
    
    <?php include 'header.php';?>

    <?php 
                $db = mysqli_connect('localhost','root','','shop')
                or die('Error connecting to MySQL server.');

                 $CategoryID = isset($_GET['CategoryID']) ? (int)$_GET['CategoryID'] : 0;
                 
                 // Get category name
                 $query2 = "SELECT * FROM category Where CategoryID=$CategoryID";
                 $result2 = mysqli_query($db, $query2);
                 $CategoryName = mysqli_fetch_array($result2);
                 
                 // If category not found, redirect to home
                 if (!$CategoryName) {
                     header('Location: index.php');
                     exit;
                 }
                 
                 // Get filter parameters
                 $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
                 $sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'name';
                 
                 // Build ORDER BY clause
                 $orderBy = "ORDER BY ";
                 switch($sortBy) {
                     case 'price_low':
                         $orderBy .= "CurrentPrice ASC";
                         break;
                     case 'price_high':
                         $orderBy .= "CurrentPrice DESC";
                         break;
                     case 'name':
                         $orderBy .= "ItemName ASC";
                         break;
                     case 'newest':
                         $orderBy .= "ItemID DESC";
                         break;
                     default:
                         $orderBy .= "ItemName ASC";
                 }
                 
                 // Count total items in category
                 $countQuery = "SELECT COUNT(*) as total FROM item WHERE CategoryID=$CategoryID";
                 $countResult = mysqli_query($db, $countQuery);
                 $totalItems = mysqli_fetch_array($countResult)['total'];
                 
                 // Get items in this category with filters
                 $query = "SELECT * FROM item WHERE CategoryID=$CategoryID $orderBy";
                 if($limit > 0) {
                     $query .= " LIMIT $limit";
                 }
                 $result = mysqli_query($db, $query);
                 $list = mysqli_fetch_array($result);
                 
                 // Calculate display info
                 $displayedItems = ($limit > 0 && $limit < $totalItems) ? $limit : $totalItems;
                 
                 // Get all categories for sidebar
                 $query1 = "SELECT * FROM category ";
                 $result1 = mysqli_query($db, $query1);
                 $categories = mysqli_fetch_array($result1);
                                      
                            ?>

    <div id="all">

        <div id="content">
            <div class="container">

                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li><a href="index.php">Trang chủ</a>
                        </li>
                        <li><?php echo $CategoryName['Category'];?></li>
                    </ul>
                </div>



                <div class="col-md-3">
                    <!-- Modern Category Sidebar -->
                    <div class="category-sidebar">
                        <div class="sidebar-card">
                            <div class="sidebar-header">
                                <h3><i class="fa fa-list"></i> Danh mục sản phẩm</h3>
                            </div>
                            <div class="category-list">
                                <?php
                                // Emoji mapping for categories
                                $category_emojis = [
                                    1 => '💻', // Thiết bị điện tử
                                    2 => '⌚', // Đồng hồ
                                    3 => '📱', // Điện thoại
                                    4 => '✨', // Thời trang
                                    5 => '👗', // Quần áo
                                    6 => '👟', // Giày
                                    7 => '🍽️'  // Phòng bếp
                                ];
                                
                                while($categories) { 
                                    $emoji = isset($category_emojis[$categories['CategoryID']]) ? $category_emojis[$categories['CategoryID']] : '🏷️';
                                    $isActive = ($categories['CategoryID'] == $CategoryID) ? 'active' : '';
                                ?>
                                    <a href="category.php?CategoryID=<?php echo $categories['CategoryID'] ?>" 
                                       class="category-item <?php echo $isActive; ?>">
                                        <span class="category-emoji"><?php echo $emoji; ?></span>
                                        <span class="category-name"><?php echo $categories['Category']; ?></span>
                                        <i class="fa fa-chevron-right"></i>
                                    </a>
                                <?php $categories = $result1->fetch_assoc(); } ?>
                            </div>
                        </div>

                        <!-- Auction Banner -->
                        <div class="sidebar-banner">
                            <div class="banner-content">
                                <h4>🔥 Đấu giá HOT</h4>
                                <p>Tham gia ngay để có cơ hội sở hữu sản phẩm với giá tốt nhất!</p>
                                <a href="auctions.php" class="btn-banner">Xem ngay</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-9">
                    <!-- Modern Category Header -->
                    <div class="category-header">
                        <div class="category-title">
                            <h1><?php echo $CategoryName['Category']; ?></h1>
                            <p class="category-desc">Đấu giá trên nhiều loại mặt hàng. Mua chúng với giá thấp nhất!</p>
                        </div>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-number"><?php echo $totalItems; ?></span>
                                <span class="stat-label">Sản phẩm</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number"><?php echo $displayedItems; ?></span>
                                <span class="stat-label">Hiển thị</span>
                            </div>
                        </div>
                    </div>

                    <!-- Modern Filter Bar -->
                    <div class="filter-bar">
                        <div class="filter-left">
                            <div class="view-options">
                                <span class="filter-label">Hiển thị:</span>
                                <div class="btn-group">
                                    <a href="?CategoryID=<?php echo $CategoryID; ?>&limit=12&sort=<?php echo $sortBy; ?>" 
                                       class="filter-btn <?php echo ($limit == 12) ? 'active' : ''; ?>">12</a>
                                    <a href="?CategoryID=<?php echo $CategoryID; ?>&limit=24&sort=<?php echo $sortBy; ?>" 
                                       class="filter-btn <?php echo ($limit == 24) ? 'active' : ''; ?>">24</a>
                                    <a href="?CategoryID=<?php echo $CategoryID; ?>&limit=0&sort=<?php echo $sortBy; ?>" 
                                       class="filter-btn <?php echo ($limit == 0) ? 'active' : ''; ?>">Tất cả</a>
                                </div>
                            </div>
                        </div>
                        <div class="filter-right">
                            <div class="sort-options">
                                <span class="filter-label">Sắp xếp:</span>
                                <select class="sort-select" onchange="changeSorting(this.value)">
                                    <option value="name" <?php echo ($sortBy == 'name') ? 'selected' : ''; ?>>Tên A-Z</option>
                                    <option value="price_low" <?php echo ($sortBy == 'price_low') ? 'selected' : ''; ?>>Giá thấp → cao</option>
                                    <option value="price_high" <?php echo ($sortBy == 'price_high') ? 'selected' : ''; ?>>Giá cao → thấp</option>
                                    <option value="newest" <?php echo ($sortBy == 'newest') ? 'selected' : ''; ?>>Mới nhất</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Modern Product Grid -->
                    <div class="products-grid">
                        <?php 
                        if($list) {
                            while($list) { 
                        ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <a href="detail.php?ItemNo=<?php echo $list['ItemID'] ?>">
                                        <img src="<?php echo $list['PhotosID']; ?>" alt="<?php echo $list['ItemName']; ?>">
                                    </a>
                                    <div class="product-overlay">
                                        <div class="quick-actions">
                                            <a href="detail.php?ItemNo=<?php echo $list['ItemID'] ?>" class="quick-view" title="Xem nhanh">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="#" class="add-wishlist" title="Yêu thích">
                                                <i class="fa fa-heart-o"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-badge">
                                        <span class="badge-hot">HOT</span>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3 class="product-title">
                                        <a href="detail.php?ItemNo=<?php echo $list['ItemID'] ?>"><?php echo $list['ItemName']; ?></a>
                                    </h3>
                                    <div class="product-price">
                                        <span class="current-price"><?php echo number_format($list['CurrentPrice']); ?>đ</span>
                                        <span class="price-label">Giá hiện tại</span>
                                    </div>
                                    <div class="product-actions">
                                        <a href="detail.php?ItemNo=<?php echo $list['ItemID'] ?>" class="btn-detail">
                                            <i class="fa fa-info-circle"></i> Chi tiết
                                        </a>
                                        <a href="detail.php?ItemNo=<?php echo $list['ItemID'] ?>" class="btn-buy">
                                            <i class="fa fa-gavel"></i> Đấu giá
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            $list = $result->fetch_assoc(); 
                            }
                        } else {
                        ?>
                            <div class="no-products">
                                <div class="no-products-content">
                                    <i class="fa fa-search"></i>
                                    <h3>Không tìm thấy sản phẩm</h3>
                                    <p>Hiện tại chưa có sản phẩm nào trong danh mục này.</p>
                                    <a href="index.php" class="btn-back">Về trang chủ</a>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <!-- /.products -->

                    <div class="pages">

                        <p class="loadMore">
                            <a href="#" class="btn btn-primary btn-lg"><i class="fa fa-chevron-down"></i> Tải thêm</a>
                        </p>

                        <ul class="pagination">
                            <li><a href="#">&laquo;</a>
                            </li>
                            <li class="active"><a href="#">1</a>
                            </li>
                            <li><a href="#">2</a>
                            </li>
                            <li><a href="#">3</a>
                            </li>
                            <li><a href="#">4</a>
                            </li>
                            <li><a href="#">5</a>
                            </li>
                            <li><a href="#">&raquo;</a>
                            </li>
                        </ul>
                    </div>


                </div>
                <!-- /.col-md-9 -->
                

            </div>
            <!-- /.container -->
        </div>
        <!-- /#content -->
<?php include 'footer.php';?>
    

    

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






</body>

</html>