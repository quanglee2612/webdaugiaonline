<?php 
session_start(); 

if(isset($_SESSION['userid'])){
    header('Location: index.php');
}   

?>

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
        BidZoneVN - Đăng nhập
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



</head>

<body>

    <?php include 'header.php';?>


    <div id="all">

        <div id="content">
            <div class="container">

                <div class="col-md-12">

                    <ul class="breadcrumb">
                        <li><a href="index.php">Trang chủ</a>
                        </li>
                        <li>Đăng nhập</li>
                    </ul>

                </div>

                <div class="col-md-12">
                    <div class="box">
                        <h1>Đăng nhập</h1>

                        <hr>
                        <p class="lead">Bạn chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>

                        <?php 
                        if(isset($_GET['err']) && $_GET['err'] == 1) {
                            echo '
                            <div class="alert alert-danger">
                                <strong>Error!</strong> Tài khoản hoặc mật khẩu không tồn tại.
                            </div>
                            ';
                        }
                        if(isset($_GET['value']) || isset($_GET['success'])){
                            echo '
                            <div class="alert alert-success">
                                <strong>Thành công!</strong> Vui lòng đăng nhập.
                            </div>
                            ';
                        }
                        // OAuth / Google helper feedback
                        if (isset($_GET['err']) && $_GET['err'] === 'oauth_config') {
                            echo '<div class="alert alert-info">';
                            echo '<strong>Chưa cấu hình OAuth:</strong> Google Sign-In chưa được thiết lập. '; 
                            echo 'Vui lòng sao chép <code>config.php.example</code> thành <code>config.php</code> và điền <em>Client ID</em> và <em>Client Secret</em>. '; 
                            echo 'Xem hướng dẫn trong file <code>config.php.example</code> hoặc liên hệ admin.</div>';
                        }
                        if (isset($_GET['err']) && $_GET['err'] === 'oauth') {
                            echo '<div class="alert alert-danger">';
                            echo '<strong>Lỗi OAuth:</strong> Không thể hoàn tất đăng nhập Google. Kiểm tra Client ID/Secret và Redirect URI trong Google Cloud Console.';
                            echo '</div>';
                        }
                        ?>
                        <form action="process_login.php" method="post">
                            <div class="form-group">
                                <label for="email">Tài khoản</label>
                                <input type="text" class="form-control" id="email" name="username">
                            </div>
                            <div class="form-group">
                                <label for="password">Mật khẩu</label>
                                <input type="password" class="form-control" id="password" name="password">
                            </div>
                            <div class="text-center">
                                <button type="submit" name="cmdlogin" class="btn btn-primary"><i class="fa fa-sign-in"></i> Đăng nhập</button>
                            </div>
                        </form>
                        <hr>
                        <div class="text-center">
                            <p>Hoặc đăng nhập bằng</p>
                            <a class="btn google-btn" href="google_auth.php" aria-label="Đăng nhập với Google">
                                <span class="google-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <path fill="#EA4335" d="M24 9.5c3.9 0 7.1 1.4 9.4 3.3l7-7C35.9 2 30.4 0 24 0 14 0 5.6 5.6 1.9 13.7l8.1 6.3C11.8 14 17.4 9.5 24 9.5z"/>
                                        <path fill="#34A853" d="M46.5 24.5c0-1.5-.1-2.6-.3-3.7H24v7.1h12.7c-.5 3-2.7 6-7 7.9l8.1 6.3C44.9 38.8 46.5 32.9 46.5 24.5z"/>
                                        <path fill="#4A90E2" d="M10 29.9c-.9-2.6-1.3-5.4-1-8.4L1 15.3C.3 17.3 0 19.6 0 22c0 2.4.3 4.7 1 6.7l9-.8z"/>
                                        <path fill="#FBBC05" d="M24 48c6.4 0 11.9-2.1 16-5.8l-8.1-6.3c-2.2 1.5-5.4 2.9-7.9 2.9-6.6 0-12.2-4.5-14-10.6l-9 6.9C5.6 42.4 14 48 24 48z"/>
                                    </svg>
                                </span>
                                <span>Đăng nhập với Google</span>
                            </a>
                        </div>
                    </div>
                </div>


            </div>
            <!-- /.container -->
        </div>
        


        
    <?php include 'footer.php';?>

    

 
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






