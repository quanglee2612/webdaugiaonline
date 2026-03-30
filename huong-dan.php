<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hướng dẫn - BidZoneVN</title>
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
        .guide-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #CD853F 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
            box-shadow: 0 4px 20px rgba(139, 69, 19, 0.3);
        }
        .guide-header h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .guide-header p {
            font-size: 1.3rem;
            opacity: 0.95;
        }
        .guide-nav {
            background: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .guide-nav h3 {
            font-size: 1.5rem;
            color: #8B4513;
            margin-bottom: 20px;
            font-weight: 700;
        }
        .guide-nav ul {
            list-style: none;
            padding: 0;
        }
        .guide-nav li {
            margin-bottom: 12px;
        }
        .guide-nav a {
            color: #333;
            text-decoration: none;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .guide-nav a:hover {
            background: #fff8f0;
            color: #8B4513;
            transform: translateX(5px);
        }
        .guide-section {
            background: white;
            border-radius: 16px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .guide-section h2 {
            font-size: 2rem;
            color: #8B4513;
            margin-bottom: 25px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .guide-section h3 {
            font-size: 1.5rem;
            color: #333;
            margin: 30px 0 15px;
            font-weight: 600;
        }
        .guide-section p {
            font-size: 1.25rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 15px;
        }
        .guide-section ul, .guide-section ol {
            font-size: 1.25rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 20px;
        }
        .guide-section li {
            margin-bottom: 10px;
        }
        .step-box {
            background: linear-gradient(135deg, #fff8f0 0%, #ffeedd 100%);
            border-left: 4px solid #8B4513;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .step-box h4 {
            color: #8B4513;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 1.35rem;
        }
        .step-box p, .step-box ul, .step-box li {
            font-size: 1.2rem;
        }
        .tip-box {
            background: #e8f5e9;
            border-left: 4px solid #4caf50;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .tip-box strong {
            color: #2e7d32;
        }
        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .warning-box strong {
            color: #856404;
        }
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 12px;
            margin: 20px 0;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        .faq-item {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .faq-item:hover {
            background: #fff8f0;
            box-shadow: 0 4px 12px rgba(139, 69, 19, 0.1);
        }
        .faq-question {
            font-weight: 700;
            color: #8B4513;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .faq-answer {
            margin-top: 15px;
            color: #555;
            line-height: 1.8;
            display: none;
            font-size: 1.2rem;
        }
        .faq-answer ul, .faq-answer li {
            font-size: 1.2rem;
        }
        .faq-item.active .faq-answer {
            display: block;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="guide-header">
        <div class="container">
            <h1><i class="fa fa-book"></i> Hướng dẫn sử dụng</h1>
            <p>Tìm hiểu cách tham gia đấu giá và sử dụng BidZoneVN</p>
        </div>
    </div>

    <div id="all">
        <div id="content">
            <div class="container">
                <div class="row">
                    <!-- Sidebar Navigation -->
                    <div class="col-md-3">
                        <div class="guide-nav">
                            <h3>Mục lục</h3>
                            <ul>
                                <li><a href="#gioi-thieu"><i class="fa fa-home"></i> Giới thiệu</a></li>
                                <li><a href="#dang-ky"><i class="fa fa-user-plus"></i> Đăng ký tài khoản</a></li>
                                <li><a href="#dau-gia"><i class="fa fa-gavel"></i> Cách đấu giá</a></li>
                                <li><a href="#thanh-toan"><i class="fa fa-credit-card"></i> Thanh toán</a></li>
                                <li><a href="#tao-dau-gia"><i class="fa fa-plus-circle"></i> Tạo đấu giá</a></li>
                                <li><a href="#faq"><i class="fa fa-question-circle"></i> Câu hỏi thường gặp</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="col-md-9">
                        <!-- Giới thiệu -->
                        <div id="gioi-thieu" class="guide-section">
                            <h2><i class="fa fa-home"></i> Giới thiệu về BidZoneVN</h2>
                            <p>BidZoneVN là nền tảng đấu giá trực tuyến hàng đầu Việt Nam, kết nối người mua và người bán thông qua hệ thống đấu giá minh bạch, an toàn và hiệu quả.</p>
                            
                            <h3>Tại sao chọn BidZoneVN?</h3>
                            <ul>
                                <li><strong>Minh bạch:</strong> Mọi giao dịch đều được ghi nhận và công khai</li>
                                <li><strong>An toàn:</strong> Hệ thống bảo mật cao, thanh toán qua các cổng uy tín</li>
                                <li><strong>Đa dạng:</strong> Nhiều danh mục sản phẩm từ điện tử đến thời trang</li>
                                <li><strong>Hỗ trợ 24/7:</strong> Đội ngũ chăm sóc khách hàng luôn sẵn sàng</li>
                            </ul>

                            <div class="tip-box">
                                <strong><i class="fa fa-lightbulb-o"></i> Mẹo:</strong> Đọc kỹ hướng dẫn trước khi tham gia đấu giá để có trải nghiệm tốt nhất!
                            </div>
                        </div>

                        <!-- Đăng ký -->
                        <div id="dang-ky" class="guide-section">
                            <h2><i class="fa fa-user-plus"></i> Đăng ký tài khoản</h2>
                            
                            <div class="step-box">
                                <h4>Bước 1: Truy cập trang đăng ký</h4>
                                <p>Nhấn vào nút "Đăng ký" ở góc trên bên phải hoặc truy cập: <a href="register.php">register.php</a></p>
                            </div>

                            <div class="step-box">
                                <h4>Bước 2: Điền thông tin</h4>
                                <ul>
                                    <li>Họ và tên</li>
                                    <li>Địa chỉ email</li>
                                    <li>Số điện thoại</li>
                                    <li>Địa chỉ nhận hàng</li>
                                    <li>Tên đăng nhập và mật khẩu</li>
                                </ul>
                            </div>

                            <div class="step-box">
                                <h4>Bước 3: Xác nhận và hoàn tất</h4>
                                <p>Nhấn "Đăng ký" và bạn có thể đăng nhập ngay lập tức!</p>
                            </div>

                            <div class="warning-box">
                                <strong><i class="fa fa-exclamation-triangle"></i> Lưu ý:</strong> Sử dụng email và số điện thoại thật để nhận thông báo về đấu giá và đơn hàng.
                            </div>
                        </div>

                        <!-- Cách đấu giá -->
                        <div id="dau-gia" class="guide-section">
                            <h2><i class="fa fa-gavel"></i> Cách tham gia đấu giá</h2>
                            
                            <h3>Quy trình đấu giá</h3>
                            
                            <div class="step-box">
                                <h4>Bước 1: Tìm sản phẩm</h4>
                                <p>Duyệt qua các danh mục hoặc sử dụng tìm kiếm để tìm sản phẩm bạn quan tâm.</p>
                            </div>

                            <div class="step-box">
                                <h4>Bước 2: Xem chi tiết</h4>
                                <p>Nhấn vào sản phẩm để xem:</p>
                                <ul>
                                    <li>Mô tả chi tiết</li>
                                    <li>Giá khởi điểm</li>
                                    <li>Giá hiện tại</li>
                                    <li>Thời gian kết thúc</li>
                                    <li>Số lượt đấu giá</li>
                                </ul>
                            </div>

                            <div class="step-box">
                                <h4>Bước 3: Đặt giá</h4>
                                <p>Nhập giá cao hơn giá hiện tại ít nhất 250,000đ và nhấn "Đấu giá".</p>
                            </div>

                            <div class="step-box">
                                <h4>Bước 4: Theo dõi</h4>
                                <p>Theo dõi phiên đấu giá và đặt giá cao hơn nếu bị vượt qua.</p>
                            </div>

                            <div class="step-box">
                                <h4>Bước 5: Thắng đấu giá</h4>
                                <p>Nếu bạn là người đặt giá cao nhất khi hết thời gian, bạn thắng!</p>
                            </div>

                            <div class="tip-box">
                                <strong><i class="fa fa-lightbulb-o"></i> Mẹo đấu giá:</strong>
                                <ul>
                                    <li>Đặt giá vào phút cuối để tăng cơ hội thắng</li>
                                    <li>Đặt ngân sách tối đa trước khi đấu giá</li>
                                    <li>Theo dõi nhiều sản phẩm cùng lúc</li>
                                    <li>Đọc kỹ mô tả và điều kiện sản phẩm</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Thanh toán -->
                        <div id="thanh-toan" class="guide-section">
                            <h2><i class="fa fa-credit-card"></i> Thanh toán</h2>
                            
                            <h3>Các phương thức thanh toán</h3>
                            
                            <div class="step-box">
                                <h4><i class="fa fa-money"></i> COD (Thanh toán khi nhận hàng)</h4>
                                <p>Thanh toán bằng tiền mặt khi nhận hàng. Phù hợp cho người mua lần đầu.</p>
                            </div>

                            <div class="step-box">
                                <h4><i class="fa fa-mobile"></i> MoMo</h4>
                                <p>Thanh toán qua ví điện tử MoMo. Nhanh chóng và an toàn.</p>
                                <ul>
                                    <li>Quét mã QR</li>
                                    <li>Xác nhận thanh toán</li>
                                    <li>Hoàn tất trong vài giây</li>
                                </ul>
                            </div>

                            <div class="step-box">
                                <h4><i class="fa fa-bank"></i> VNPay</h4>
                                <p>Thanh toán qua thẻ ATM/Credit Card. Hỗ trợ tất cả ngân hàng Việt Nam.</p>
                            </div>

                            <div class="warning-box">
                                <strong><i class="fa fa-shield"></i> Bảo mật:</strong> Mọi giao dịch đều được mã hóa và bảo mật. Chúng tôi không lưu trữ thông tin thẻ của bạn.
                            </div>
                        </div>

                        <!-- Tạo đấu giá -->
                        <div id="tao-dau-gia" class="guide-section">
                            <h2><i class="fa fa-plus-circle"></i> Tạo phiên đấu giá</h2>
                            
                            <p>Bạn muốn bán sản phẩm? Tạo phiên đấu giá của riêng bạn!</p>
                            
                            <div class="step-box">
                                <h4>Bước 1: Đăng nhập</h4>
                                <p>Đảm bảo bạn đã đăng nhập vào tài khoản.</p>
                            </div>

                            <div class="step-box">
                                <h4>Bước 2: Vào "Tạo đấu giá"</h4>
                                <p>Nhấn vào menu người dùng → "Tạo đấu giá" hoặc truy cập: <a href="addlisting.php">addlisting.php</a></p>
                            </div>

                            <div class="step-box">
                                <h4>Bước 3: Điền thông tin sản phẩm</h4>
                                <ul>
                                    <li>Chọn danh mục</li>
                                    <li>Tên sản phẩm</li>
                                    <li>Mô tả chi tiết</li>
                                    <li>Upload ảnh</li>
                                    <li>Giá khởi điểm</li>
                                    <li>Giá mua đứt (tùy chọn)</li>
                                    <li>Thời gian kết thúc</li>
                                </ul>
                            </div>

                            <div class="step-box">
                                <h4>Bước 4: Đăng phiên đấu giá</h4>
                                <p>Kiểm tra lại thông tin và nhấn "Thêm sản phẩm".</p>
                            </div>

                            <div class="tip-box">
                                <strong><i class="fa fa-camera"></i> Mẹo chụp ảnh:</strong>
                                <ul>
                                    <li>Chụp ở nơi có ánh sáng tốt</li>
                                    <li>Chụp nhiều góc độ</li>
                                    <li>Làm nổi bật điểm đặc biệt của sản phẩm</li>
                                    <li>Ảnh rõ nét, không mờ</li>
                                </ul>
                            </div>
                        </div>

                        <!-- FAQ -->
                        <div id="faq" class="guide-section">
                            <h2><i class="fa fa-question-circle"></i> Câu hỏi thường gặp</h2>
                            
                            <div class="faq-item">
                                <div class="faq-question">
                                    <i class="fa fa-chevron-right"></i>
                                    Tôi có thể hủy đấu giá sau khi đã đặt giá không?
                                </div>
                                <div class="faq-answer">
                                    Không, sau khi đặt giá bạn không thể hủy. Vui lòng cân nhắc kỹ trước khi đấu giá.
                                </div>
                            </div>

                            <div class="faq-item">
                                <div class="faq-question">
                                    <i class="fa fa-chevron-right"></i>
                                    Phí đấu giá là bao nhiêu?
                                </div>
                                <div class="faq-answer">
                                    Người mua không mất phí. Người bán chỉ mất phí khi bán thành công (3% giá trị đơn hàng).
                                </div>
                            </div>

                            <div class="faq-item">
                                <div class="faq-question">
                                    <i class="fa fa-chevron-right"></i>
                                    Tôi thắng đấu giá nhưng không muốn mua nữa thì sao?
                                </div>
                                <div class="faq-answer">
                                    Bạn có trách nhiệm thanh toán khi thắng đấu giá. Nếu không thanh toán, tài khoản có thể bị khóa.
                                </div>
                            </div>

                            <div class="faq-item">
                                <div class="faq-question">
                                    <i class="fa fa-chevron-right"></i>
                                    Làm sao để biết tôi thắng đấu giá?
                                </div>
                                <div class="faq-answer">
                                    Bạn sẽ nhận email và thông báo trên website. Ngoài ra có thể kiểm tra trong "Lịch sử đấu giá".
                                </div>
                            </div>

                            <div class="faq-item">
                                <div class="faq-question">
                                    <i class="fa fa-chevron-right"></i>
                                    Tôi có thể mua đứt sản phẩm không?
                                </div>
                                <div class="faq-answer">
                                    Có, nếu sản phẩm có giá "Mua ngay", bạn có thể mua đứt mà không cần đấu giá.
                                </div>
                            </div>

                            <div class="faq-item">
                                <div class="faq-question">
                                    <i class="fa fa-chevron-right"></i>
                                    Làm sao để liên hệ hỗ trợ?
                                </div>
                                <div class="faq-answer">
                                    Bạn có thể liên hệ qua:
                                    <ul>
                                        <li>Email: BidZoneVN@gmail.com</li>
                                        <li>Hotline: 0775 159 575</li>
                                        <li>Trang liên hệ: <a href="contact.php">contact.php</a></li>
                                    </ul>
                                </div>
                            </div>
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
        // FAQ Toggle
        document.querySelectorAll('.faq-item').forEach(item => {
            item.addEventListener('click', function() {
                this.classList.toggle('active');
                const icon = this.querySelector('.fa-chevron-right');
                if (this.classList.contains('active')) {
                    icon.classList.remove('fa-chevron-right');
                    icon.classList.add('fa-chevron-down');
                } else {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-right');
                }
            });
        });

        // Smooth scroll
        document.querySelectorAll('.guide-nav a').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
