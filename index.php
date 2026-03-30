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

    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/owl.carousel.css" rel="stylesheet">
    <link href="css/owl.theme.css" rel="stylesheet">

    <link href="css/style.default.css" rel="stylesheet" id="theme-stylesheet">

    <link href="css/custom.css" rel="stylesheet">

    <script src="js/respond.min.js"></script>

    <link rel="shortcut icon" href="favicon.png">



</head>

<body>

 	<?php $db = mysqli_connect('localhost','root','','shop')
		or die('Error connecting to MySQL server.'); 

		$query1 = "SELECT * FROM category ";
		$result1 = mysqli_query($db, $query1);
		$categories = mysqli_fetch_array($result1);

        // Lấy dữ liệu danh mục để hiển thị icon
        $category_list = [];
        $category_query = mysqli_query($db, "SELECT * FROM category");
        while ($cat = mysqli_fetch_assoc($category_query)) {
            $category_list[] = $cat;
        }
        // Map CategoryID -> Font Awesome icon (chọn các icon phổ biến để chắc chắn hiển thị)
        $category_icons = [
            1 => ['type' => 'emoji', 'value' => '💻'], // Thiết bị điện tử
            2 => ['type' => 'emoji', 'value' => '⌚'], // Đồng hồ
            3 => ['type' => 'emoji', 'value' => '📱'], // Điện thoại
            4 => ['type' => 'emoji', 'value' => '✨'], // Thời trang
            5 => ['type' => 'emoji', 'value' => '👗'], // Quần áo
            6 => ['type' => 'emoji', 'value' => '👟'], // Giày
            7 => ['type' => 'emoji', 'value' => '🍽️'] // Phòng bếp
        ];

	?>
	<?php include 'header.php';?>

    

    <div id="all">

        <div id="content">

            <section class="hero-auction">
                <div class="hero-auction__background">
                    <img src="img/banner1.jpg" alt="Đấu giá" class="hero-auction__bg-image">
                    <div class="hero-auction__overlay"></div>
                </div>
                
                <div class="hero-auction__floating-icons">
                    <div class="floating-icon floating-icon--1">
                        <div class="icon-circle">
                            <i class="fa fa-university"></i>
                        </div>
                    </div>
                    <div class="floating-icon floating-icon--2">
                        <div class="icon-circle">
                            <i class="fa fa-book"></i>
                        </div>
                    </div>
                    <div class="floating-icon floating-icon--3">
                        <div class="icon-circle">
                            <i class="fa fa-balance-scale"></i>
                        </div>
                    </div>
                    <div class="floating-icon floating-icon--4">
                        <div class="icon-circle">
                            <i class="fa fa-gavel"></i>
                        </div>
                    </div>
                    <div class="floating-icon floating-icon--5">
                        <div class="icon-circle">
                            <i class="fa fa-cube"></i>
                        </div>
                    </div>
                </div>

                <div class="container">
                    <div class="hero-auction__content">
                        <h1 class="hero-auction__title">CÔNG TY ĐẤU GIÁ HỢP DANH ĐẤU GIÁ VIỆT NAM</h1>
                        <h2 class="hero-auction__subtitle">TRANG THÔNG TIN ĐẤU GIÁ TRỰC TUYẾN</h2>
                        <p class="hero-auction__description">
                            Tham gia đấu giá trực tuyến với quy trình minh bạch, an toàn và hiệu quả. 
                            Chúng tôi kết nối người mua và người bán thông qua nền tảng công nghệ hiện đại.
                        </p>
                        <div class="hero-auction__actions">
                            <a href="register.php" class="btn-hero btn-hero--primary">Đăng ký ngay</a>
                            <a href="#hot" class="btn-hero btn-hero--secondary">Tìm hiểu thêm</a>
                        </div>
                    </div>
                </div>
            </section>

            
            <div id="advantages">

                <div class="container">
                    <div class="same-height-row">
                        <div class="col-sm-4">
                            <div class="box same-height clickable">
                                <div class="icon"><i class="fa fa-heart"></i>
                                </div>

                                <h3><a href="#">Hỗ trợ 24/7</a></h3>
                                <p>Chúng tôi sẽ cung cấp dịch vụ tốt nhất cho khách hàng.</p>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="box same-height clickable">
                                <div class="icon"><i class="fa fa-tags"></i>
                                </div>

                                <h3><a href="#">Giá tốt nhất</a></h3>
                                <p>Chúng tôi sẽ cung cấp những sản phẩm với đầy ưu đãi.</p>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="box same-height clickable">
                                <div class="icon"><i class="fa fa-thumbs-up"></i>
                                </div>

                                <h3><a href="#">Giao dịch an toàn </a></h3>
                                <p>Những dịch vụ tốt nhất để phục vụ khách hàng.</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>






            <?php 

				$query = "SELECT * FROM item order by ItemID DESC";
				$result = mysqli_query($db, $query);
				$row = mysqli_fetch_array($result);

			?>

            

            <?php 
				$query3 = "SELECT * FROM category";
				$result3 = mysqli_query($db, $query3);
				$row3 = mysqli_fetch_array($result3);

				while($row3) { 

				$query5 = "SELECT * FROM item Where CategoryID=$row3[CategoryID]";
				$result5 = mysqli_query($db, $query5);
				$row5 =mysqli_fetch_array($result5);


			?>

             <div id="hot">

                <div class="box">
                    <div class="container">
                        <div class="col-md-12">
                            <h2><?php echo $row3['Category'];?></h2>
                        </div>
                    </div>
                </div>

                <div class="container">
                    <div class="product-slider">
                        

                <?php
				while($row5) { 
				
					?>

				 <div class="item">
                            <div class="product-card-simple">
                                <a href="detail.php?ItemNo=<?php echo $row5['ItemID'] ?>" class="product-card-link">
                                    <div class="product-card-image">
                                        <img src="<?php echo $row5['PhotosID'];?>" alt="<?php echo htmlspecialchars($row5['ItemName']); ?>">
                                        <?php
                                        $endTime = strtotime($row5['EndTime']);
                                        $now = time();
                                        $timeLeft = $endTime - $now;
                                        
                                        if ($timeLeft <= 0) {
                                            echo '<div class="auction-ended-badge">
                                                    <i class="fa fa-times-circle"></i>
                                                    <span>ĐÃ KẾT THÚC</span>
                                                  </div>';
                                        }
                                        ?>
                                    </div>
                                    <div class="product-card-info">
                                        <h3 class="product-card-title"><?php echo htmlspecialchars($row5['ItemName']); ?></h3>
                                        
                                        <div class="price-info">
                                            <div class="current-price">
                                                <span class="price-label">Giá hiện tại:</span>
                                                <span class="price-value"><?php echo number_format($row5['CurrentPrice']); ?>đ</span>
                                            </div>

                                        </div>
                                        
                                        <div class="auction-timer">
                                            <?php
                                            $endTime = strtotime($row5['EndTime']);
                                            $now = time();
                                            $timeLeft = $endTime - $now;
                                            
                                            if ($timeLeft > 0) {
                                                $days = floor($timeLeft / 86400);
                                                $hours = floor(($timeLeft % 86400) / 3600);
                                                $minutes = floor(($timeLeft % 3600) / 60);
                                                
                                                if ($days > 0) {
                                                    echo '<i class="fa fa-clock-o"></i> Còn ' . $days . ' ngày ' . $hours . 'h';
                                                } elseif ($hours > 0) {
                                                    echo '<i class="fa fa-clock-o"></i> Còn ' . $hours . 'h ' . $minutes . 'p';
                                                } else {
                                                    echo '<i class="fa fa-clock-o" style="color:#d9534f;"></i> <span style="color:#d9534f;">Còn ' . $minutes . ' phút</span>';
                                                }
                                            } else {
                                                echo '<i class="fa fa-times-circle" style="color:#999;"></i> <span style="color:#999;">Đã kết thúc</span>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                       <?php $row5 = $result5->fetch_assoc();}
					?>

					</div>
                </div>

                
               

            </div>
             <?php $row3 = $result3->fetch_assoc();}
					?>

           


            <div class="box text-center" data-animate="fadeInUp">
                <div class="container">
                    <div class="col-md-12">
                        <h3 class="text-uppercase">Sở hữu sản phẩm có giá ưu đãi.</h3>

                        <p class="lead">Bắt đầu đấu giá để dành chiến thắng
                        </p>
                    </div>
                </div>
            </div>

           

            


        </div>
     

       <?php include 'footer.php';?>
    

    <script src="//code.tidio.co/f8plljupcxuvlgydwzyx74bstbwnbepq.js" async></script>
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