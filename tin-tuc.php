<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tin tức - BidZoneVN</title>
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
        .news-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #CD853F 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
            box-shadow: 0 4px 20px rgba(139, 69, 19, 0.3);
        }
        .news-header h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .news-header p {
            font-size: 1.3rem;
            opacity: 0.95;
        }
        .news-categories {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .news-categories h3 {
            font-size: 1.3rem;
            color: #8B4513;
            margin-bottom: 20px;
            font-weight: 700;
        }
        .category-btn {
            display: block;
            padding: 12px 20px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border: 2px solid transparent;
            border-radius: 8px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 1.1rem;
        }
        .category-btn:hover, .category-btn.active {
            background: #fff8f0;
            border-color: #8B4513;
            color: #8B4513;
            transform: translateX(5px);
            text-decoration: none;
        }
        .news-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }
        .news-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .news-content {
            padding: 25px;
        }
        .news-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
            font-size: 1.05rem;
            color: #999;
        }
        .news-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .news-category {
            display: inline-block;
            padding: 5px 12px;
            background: linear-gradient(135deg, #8B4513 0%, #CD853F 100%);
            color: white;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .news-title {
            font-size: 1.7rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        .news-title a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s;
        }
        .news-title a:hover {
            color: #8B4513;
        }
        .news-excerpt {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 1.15rem;
        }
        .read-more {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #8B4513;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 1.1rem;
        }
        .read-more:hover {
            gap: 12px;
            color: #CD853F;
            text-decoration: none;
        }
        .featured-news {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 40px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }
        .featured-news .news-image {
            height: 400px;
        }
        .featured-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.4);
        }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }
        .pagination a {
            padding: 10px 18px;
            background: white;
            border: 2px solid #ddd;
            border-radius: 8px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s;
        }
        .pagination a:hover, .pagination a.active {
            background: #8B4513;
            border-color: #8B4513;
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="news-header">
        <div class="container">
            <h1><i class="fa fa-newspaper-o"></i> Tin tức</h1>
            <p>Cập nhật tin tức mới nhất về đấu giá và thị trường</p>
        </div>
    </div>

    <div id="all">
        <div id="content">
            <div class="container">
                <div class="row">
                    <!-- Sidebar -->
                    <div class="col-md-3">
                        <div class="news-categories">
                            <h3>Danh mục</h3>
                            <a href="#" class="category-btn active">
                                <i class="fa fa-newspaper-o"></i> Tất cả tin tức
                            </a>
                            <a href="#" class="category-btn">
                                <i class="fa fa-gavel"></i> Tin đấu giá
                            </a>
                            <a href="#" class="category-btn">
                                <i class="fa fa-lightbulb-o"></i> Hướng dẫn
                            </a>
                            <a href="#" class="category-btn">
                                <i class="fa fa-trophy"></i> Sự kiện
                            </a>
                            <a href="#" class="category-btn">
                                <i class="fa fa-line-chart"></i> Thị trường
                            </a>
                            <a href="#" class="category-btn">
                                <i class="fa fa-bell"></i> Thông báo
                            </a>
                        </div>

                        <!-- Banner -->
                        <div class="banner">
                            <a href="#">
                                <img src="img/bannerauction.webp" alt="Banner" class="img-responsive" style="border-radius: 16px;">
                            </a>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="col-md-9">
                        <!-- Featured News -->
                        <div class="featured-news" style="position: relative;">
                            <span class="featured-badge">🔥 Nổi bật</span>
                            <img src="img/banner1.jpg" alt="Featured" class="news-image">
                            <div class="news-content">
                                <span class="news-category">Tin đấu giá</span>
                                <h2 class="news-title">
                                    <a href="#">Phiên đấu giá đặc biệt: Bộ sưu tập đồng hồ cổ hiếm có</a>
                                </h2>
                                <div class="news-meta">
                                    <span><i class="fa fa-calendar"></i> 15/12/2024</span>
                                    <span><i class="fa fa-user"></i> Admin</span>
                                    <span><i class="fa fa-eye"></i> 1,234 lượt xem</span>
                                </div>
                                <p class="news-excerpt">
                                    Sự kiện đấu giá đặc biệt với bộ sưu tập đồng hồ cổ từ thế kỷ 19-20. Các sản phẩm đến từ các thương hiệu nổi tiếng như Patek Philippe, Rolex, Omega với giá khởi điểm hấp dẫn. Đây là cơ hội hiếm có cho các nhà sưu tập và người yêu thích đồng hồ cổ...
                                </p>
                                <a href="#" class="read-more">
                                    Đọc tiếp <i class="fa fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- News Grid -->
                        <div class="row">
                            <!-- News 1 -->
                            <div class="col-md-6">
                                <div class="news-card">
                                    <img src="img/product1.jpg" alt="News" class="news-image">
                                    <div class="news-content">
                                        <span class="news-category">Hướng dẫn</span>
                                        <h3 class="news-title">
                                            <a href="#">5 mẹo đấu giá thành công cho người mới</a>
                                        </h3>
                                        <div class="news-meta">
                                            <span><i class="fa fa-calendar"></i> 14/12/2024</span>
                                            <span><i class="fa fa-eye"></i> 856 lượt xem</span>
                                        </div>
                                        <p class="news-excerpt">
                                            Bạn mới tham gia đấu giá? Đây là 5 mẹo giúp bạn tăng cơ hội thắng và tiết kiệm chi phí...
                                        </p>
                                        <a href="#" class="read-more">
                                            Đọc tiếp <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- News 2 -->
                            <div class="col-md-6">
                                <div class="news-card">
                                    <img src="img/product2.jpg" alt="News" class="news-image">
                                    <div class="news-content">
                                        <span class="news-category">Thị trường</span>
                                        <h3 class="news-title">
                                            <a href="#">Thị trường đấu giá điện tử tăng trưởng mạnh</a>
                                        </h3>
                                        <div class="news-meta">
                                            <span><i class="fa fa-calendar"></i> 13/12/2024</span>
                                            <span><i class="fa fa-eye"></i> 642 lượt xem</span>
                                        </div>
                                        <p class="news-excerpt">
                                            Báo cáo mới nhất cho thấy thị trường đấu giá trực tuyến tại Việt Nam tăng trưởng 45% trong năm 2024...
                                        </p>
                                        <a href="#" class="read-more">
                                            Đọc tiếp <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- News 3 -->
                            <div class="col-md-6">
                                <div class="news-card">
                                    <img src="img/product3.jpg" alt="News" class="news-image">
                                    <div class="news-content">
                                        <span class="news-category">Sự kiện</span>
                                        <h3 class="news-title">
                                            <a href="#">Sự kiện Black Friday: Giảm giá đến 50%</a>
                                        </h3>
                                        <div class="news-meta">
                                            <span><i class="fa fa-calendar"></i> 12/12/2024</span>
                                            <span><i class="fa fa-eye"></i> 1,523 lượt xem</span>
                                        </div>
                                        <p class="news-excerpt">
                                            Chương trình khuyến mãi lớn nhất năm với hàng ngàn sản phẩm giảm giá sâu. Đừng bỏ lỡ!
                                        </p>
                                        <a href="#" class="read-more">
                                            Đọc tiếp <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- News 4 -->
                            <div class="col-md-6">
                                <div class="news-card">
                                    <img src="img/product4.jpg" alt="News" class="news-image">
                                    <div class="news-content">
                                        <span class="news-category">Thông báo</span>
                                        <h3 class="news-title">
                                            <a href="#">Cập nhật chính sách bảo mật mới</a>
                                        </h3>
                                        <div class="news-meta">
                                            <span><i class="fa fa-calendar"></i> 11/12/2024</span>
                                            <span><i class="fa fa-eye"></i> 432 lượt xem</span>
                                        </div>
                                        <p class="news-excerpt">
                                            BidZoneVN cập nhật chính sách bảo mật để đảm bảo an toàn thông tin người dùng tốt hơn...
                                        </p>
                                        <a href="#" class="read-more">
                                            Đọc tiếp <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- News 5 -->
                            <div class="col-md-6">
                                <div class="news-card">
                                    <img src="img/product5.jpg" alt="News" class="news-image">
                                    <div class="news-content">
                                        <span class="news-category">Tin đấu giá</span>
                                        <h3 class="news-title">
                                            <a href="#">Bức tranh hiếm được bán với giá kỷ lục</a>
                                        </h3>
                                        <div class="news-meta">
                                            <span><i class="fa fa-calendar"></i> 10/12/2024</span>
                                            <span><i class="fa fa-eye"></i> 987 lượt xem</span>
                                        </div>
                                        <p class="news-excerpt">
                                            Bức tranh của họa sĩ nổi tiếng đã được bán với giá 2.5 tỷ đồng, phá vỡ kỷ lục trước đó...
                                        </p>
                                        <a href="#" class="read-more">
                                            Đọc tiếp <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- News 6 -->
                            <div class="col-md-6">
                                <div class="news-card">
                                    <img src="img/product6.jpg" alt="News" class="news-image">
                                    <div class="news-content">
                                        <span class="news-category">Hướng dẫn</span>
                                        <h3 class="news-title">
                                            <a href="#">Cách nhận biết sản phẩm chính hãng</a>
                                        </h3>
                                        <div class="news-meta">
                                            <span><i class="fa fa-calendar"></i> 09/12/2024</span>
                                            <span><i class="fa fa-eye"></i> 756 lượt xem</span>
                                        </div>
                                        <p class="news-excerpt">
                                            Hướng dẫn chi tiết cách kiểm tra và nhận biết sản phẩm chính hãng khi tham gia đấu giá...
                                        </p>
                                        <a href="#" class="read-more">
                                            Đọc tiếp <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <div class="pagination">
                            <a href="#" class="active">1</a>
                            <a href="#">2</a>
                            <a href="#">3</a>
                            <a href="#">4</a>
                            <a href="#">5</a>
                            <a href="#"><i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/front.js"></script>
    <script>
        // Category filter
        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
