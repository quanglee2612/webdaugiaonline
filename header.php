<!-- Font Awesome CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- Top Bar -->
<div id="top-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="contact-info">
                    <span><i class="fa fa-phone"></i> 0775 159 575</span>
                    <span><i class="fa fa-envelope"></i> BidZoneVN@gmail.com</span>
                </div>
            </div>
            <div class="col-md-6 text-right">
                <div class="top-links">
                    <a href="#">Tin tức</a>
                    <a href="contact.php">Liên hệ</a>
                    <a href="#">Giới thiệu</a>
                    <div class="lang-toggle">
                        <span class="lang-vi active">VI</span>
                        <span class="lang-separator">|</span>
                        <span class="lang-en">EN</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Navigation -->
<header class="main-header">
    <div class="container">
        <div class="header-content">
            <!-- Logo -->
            <div class="logo-container">
                <a href="index.php" class="logo">
                    <img src="img/logo.png" alt="Dau Gia Viet Nam" class="logo-img">
                </a>
            </div>

            <!-- Main Menu -->
            <nav class="main-nav">
                <ul class="nav-menu">
                    <li><a href="index.php">Trang chủ</a></li>
                    <li class="has-dropdown">
                        <a href="category.php">Sản phẩm đấu giá <i class="fa fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <?php
                            // Get categories from database
                            $db_header = mysqli_connect('localhost','root','','shop');
                            if($db_header) {
                                $query_cat = "SELECT * FROM category ORDER BY CategoryID";
                                $result_cat = mysqli_query($db_header, $query_cat);
                                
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
                                
                                while($cat = mysqli_fetch_assoc($result_cat)) {
                                    $emoji = isset($category_emojis[$cat['CategoryID']]) ? $category_emojis[$cat['CategoryID']] : '🏷️';
                                    echo '<li><a href="category.php?CategoryID=' . $cat['CategoryID'] . '"><span style="font-size:16px;">' . $emoji . '</span> ' . htmlspecialchars($cat['Category']) . '</a></li>';
                                }
                                mysqli_close($db_header);
                            }
                            ?>
                        </ul>
                    </li>
                    <li><a href="auctions.php">Phiên đấu giá</a></li>
                    <li><a href="huong-dan.php">Hướng dẫn</a></li>
                    <li><a href="tin-tuc.php">Tin tức</a></li>
                </ul>
            </nav>

            <!-- Header Right -->
            <div class="header-right">
                <div class="datetime">
                    <div class="time" id="current-time">20:40:31</div>
                    <div class="date" id="current-date">27/11/2025</div>
                </div>
                
                <?php if(isset($_SESSION['userid'])): ?>
                    <!-- User logged in -->
                    <div class="user-menu">
                        <div class="user-dropdown">
                            <button class="user-btn">
                                <i class="fa fa-user-circle"></i>
                                <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                                <i class="fa fa-chevron-down"></i>
                            </button>
                            <ul class="user-dropdown-menu">
                                <li><a href="usershop.php"><i class="fa fa-cog"></i> Cài đặt</a></li>
                                <li><a href="my-auto-bids.php"><i class="fa fa-robot"></i> Đấu giá tự động</a></li>
                                <li><a href="addlisting.php"><i class="fa fa-plus-circle"></i> Tạo đấu giá</a></li>
                                <li><a href="my-products.php"><i class="fa fa-cube"></i> Quản lý sản phẩm</a></li>
                                <?php if(isset($_SESSION['status']) && $_SESSION['status'] == 2): ?>
                                    <li class="divider"></li>
                                    <li class="dropdown-header"><i class="fa fa-shield"></i> Quản trị viên</li>
                                    <li><a href="revenue_stats.php"><i class="fa fa-chart-line"></i> Thống kê doanh thu</a></li>
                                    <li><a href="order_management.php"><i class="fa fa-shopping-bag"></i> Quản lý đơn hàng</a></li>
                                    <li><a href="historyUser.php"><i class="fa fa-users"></i> Quản lý người dùng</a></li>
                                    <li><a href="order_management.php"><i class="fa fa-cube"></i> Quản lý sản phẩm</a></li>
                                <?php endif; ?>
                                <li class="divider"></li>
                                <li><a href="logout.php"><i class="fa fa-sign-out"></i> Đăng xuất</a></li>
                            </ul>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- User not logged in -->
                    <div class="auth-buttons">
                        <a href="login.php" class="btn-login">Đăng nhập</a>
                        <a href="register.php" class="btn-register">Đăng ký</a>
                    </div>
                <?php endif; ?>
                
                <div class="wifi-icon">
                    <i class="fa fa-wifi"></i>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Include header JavaScript -->
<script src="js/header.js"></script>

<!-- FORCE FIX LOGIN BUTTON COLORS -->
<style>
/* Override all Bootstrap button styles for login/register */
.btn-login,
a.btn-login,
.auth-buttons .btn-login,
.auth-actions .btn-login,
.navbar-nav.navbar-right li a.btn-login,
.header-right .auth-buttons .btn-login {
    background-color: #8B2024 !important;
    background: #8B2024 !important;
    color: white !important;
    border: 1px solid #8B2024 !important;
    border-color: #8B2024 !important;
    transition: all 0.3s ease !important;
}

.btn-login:hover,
a.btn-login:hover,
.auth-buttons .btn-login:hover,
.auth-actions .btn-login:hover,
.navbar-nav.navbar-right li a.btn-login:hover,
.header-right .auth-buttons .btn-login:hover,
.btn-login:active,
.btn-login:focus,
.btn-login:visited {
    background-color: #6d1a1d !important;
    background: #6d1a1d !important;
    color: white !important;
    border-color: #6d1a1d !important;
    border: 1px solid #6d1a1d !important;
    text-decoration: none !important;
    outline: none !important;
    box-shadow: none !important;
}

.btn-register,
a.btn-register,
.auth-buttons .btn-register {
    background-color: white !important;
    color: #8B2024 !important;
    border: 1px solid #8B2024 !important;
    transition: all 0.3s ease !important;
}

.btn-register:hover,
a.btn-register:hover,
.auth-buttons .btn-register:hover,
.btn-register:active,
.btn-register:focus {
    background-color: #8B2024 !important;
    color: white !important;
    border-color: #8B2024 !important;
    text-decoration: none !important;
    outline: none !important;
}

/* Fix login form buttons - only for login/register pages */
form[action*="login"] .btn-primary,
form[action*="register"] .btn-primary,
button[name="cmdlogin"].btn-primary,
button[name="cmdregister"].btn-primary {
    background-color: #8B2024 !important;
    background: #8B2024 !important;
    border-color: #8B2024 !important;
    color: white !important;
}

form[action*="login"] .btn-primary:hover,
form[action*="register"] .btn-primary:hover,
button[name="cmdlogin"].btn-primary:hover,
button[name="cmdregister"].btn-primary:hover,
form[action*="login"] .btn-primary:active,
form[action*="register"] .btn-primary:active,
button[name="cmdlogin"].btn-primary:active,
button[name="cmdregister"].btn-primary:active {
    background-color: #6d1a1d !important;
    background: #6d1a1d !important;
    border-color: #6d1a1d !important;
    color: white !important;
    outline: none !important;
    box-shadow: none !important;
}

/* Restore original colors for auction/buy buttons */
.btn-primary:not(form[action*="login"] .btn-primary):not(form[action*="register"] .btn-primary):not(button[name="cmdlogin"]):not(button[name="cmdregister"]) {
    background-color: #ff6b35 !important;
    background: #ff6b35 !important;
    border-color: #ff6b35 !important;
    color: white !important;
}

.btn-primary:not(form[action*="login"] .btn-primary):not(form[action*="register"] .btn-primary):not(button[name="cmdlogin"]):not(button[name="cmdregister"]):hover {
    background-color: #e45b2b !important;
    background: #e45b2b !important;
    border-color: #e45b2b !important;
    color: white !important;
}
</style>

<!-- User Dropdown Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const userDropdown = document.querySelector('.user-dropdown');
    const userBtn = document.querySelector('.user-btn');
    const dropdownMenu = document.querySelector('.user-dropdown-menu');
    
    if (userBtn && dropdownMenu) {
        let isOpen = false;
        
        // Toggle dropdown on click
        userBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            isOpen = !isOpen;
            
            if (isOpen) {
                dropdownMenu.style.display = 'block';
                userBtn.classList.add('active');
            } else {
                dropdownMenu.style.display = 'none';
                userBtn.classList.remove('active');
            }
        });
        
        // Keep dropdown open when hovering over it
        if (userDropdown) {
            userDropdown.addEventListener('mouseenter', function() {
                if (!isOpen) {
                    dropdownMenu.style.display = 'block';
                    userBtn.classList.add('active');
                }
            });
            
            userDropdown.addEventListener('mouseleave', function() {
                if (!isOpen) {
                    dropdownMenu.style.display = 'none';
                    userBtn.classList.remove('active');
                }
            });
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (isOpen && !userDropdown.contains(e.target)) {
                isOpen = false;
                dropdownMenu.style.display = 'none';
                userBtn.classList.remove('active');
            }
        });
    }
});
</script>

