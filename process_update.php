<?php 
session_start(); 
ob_start(); // Start output buffering

if(!isset($_SESSION['userid'])){
    header('Location: index.php');
    exit;
}  

// Handle form submission first, before any HTML output
if(isset($_POST['update-btn'])){
    $ItemID = $_GET['ItemID'];
    $ItemName = $_POST['ItemName'];
    $StartingPrice = $_POST['StartingPrice'];
    $ExpectedPrice = $_POST['ExpectedPrice'];
    $CurrentPrice = $_POST['CurrentPrice'];
    $Description = $_POST['Description'];
    $EndTime = $_POST['EndTime'];
    date_default_timezone_set('Asia/Ho_Chi_Minh');

    if($StartingPrice > $ExpectedPrice || $CurrentPrice > $ExpectedPrice){
        $_SESSION['update_error'] = 'Cập nhật giá thất bại! Giá không được vượt quá giá cao nhất.';
    } else if($StartingPrice >= 50000000 && $ExpectedPrice != ($StartingPrice * 5)){
        $_SESSION['update_error'] = 'Sản phẩm trên 50 triệu: Giá dự kiến phải bằng chính xác 5 lần giá khởi điểm!';
    } else if(time() > strtotime($EndTime)){
        $_SESSION['update_error'] = 'Cập nhật thời gian thất bại! Thời gian phải lớn hơn thời gian hiện tại.';
    } else {
        $db = mysqli_connect('localhost','root','','shop');
        if(!$db){
            die('Kết nối thất bại');
        }
        
        $ItemName = mysqli_real_escape_string($db, $ItemName);
        $Description = mysqli_real_escape_string($db, $Description);
        
        $sql2 = "UPDATE `item` SET ItemName='$ItemName', StartingPrice='$StartingPrice', ExpectedPrice='$ExpectedPrice', CurrentPrice='$CurrentPrice', Description='$Description', EndTime='$EndTime' WHERE ItemID='$ItemID'";
        
        if(mysqli_query($db, $sql2)){
            $_SESSION['ud_success'] = 'Cập nhật thành công';
            
            // Get category for redirect
            $sql_cat = "SELECT CategoryID FROM item WHERE ItemID='$ItemID'";
            $result_cat = mysqli_query($db, $sql_cat);
            $cat_info = mysqli_fetch_assoc($result_cat);
            
            mysqli_close($db);
            header('Location: userItems.php?CategoryID=' . $cat_info['CategoryID']);
            exit;
        } else {
            $_SESSION['ud_error'] = 'Cập nhật thất bại';
            mysqli_close($db);
        }
    }
}

// Get item info for display
$ItemID = $_GET["ItemID"];
$db = mysqli_connect('localhost','root','','shop');
if(!$db){
    die('Kết nối thất bại');
}
$sql = "SELECT * FROM item WHERE ItemID='$ItemID'";
$result = mysqli_query($db, $sql);
$info = mysqli_fetch_array($result);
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
        BidZoneVN
    </title>

    <meta name="keywords" content="">

    <link href='http://fonts.googleapis.com/css?family=Roboto:400,500,700,300,100' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css" integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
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
    
    <style>
        body {
            background: linear-gradient(135deg, #f5f1ed 0%, #e8ddd3 100%);
            font-size: 18px;
        }
        
        .update-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }
        
        .update-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #CD853F 100%);
            color: white;
            padding: 35px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.3);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .update-header i {
            font-size: 3rem;
        }
        
        .update-header h2 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .update-form-wrapper {
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(45,45,68,0.15);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 700;
            color: #8B4513;
            font-size: 1.15rem;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.1rem;
            font-family: inherit;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #CD853F;
            outline: none;
            box-shadow: 0 0 0 3px rgba(205, 133, 63, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .update-btn {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #CD853F 100%);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 700;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            width: 100%;
            box-shadow: 0 6px 20px rgba(139, 69, 19, 0.4);
            margin-top: 10px;
        }
        
        .update-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.5);
        }
        
        .price-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        
        @media (max-width: 768px) {
            .price-grid {
                grid-template-columns: 1fr;
            }
            
            .update-header {
                padding: 25px;
            }
            
            .update-header h2 {
                font-size: 1.8rem;
            }
            
            .update-form-wrapper {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
        <div id="top">
        <div class="container">
            <div class="col-md-6 offer" data-animate="fadeInDown">
                
            </div>
            <div class="col-md-6" data-animate="fadeInDown">
                <ul class="menu">
                    <?php

                    if(isset($_SESSION['username'])) {
                        if(isset($_SESSION['status'])&&($_SESSION['status']==2)){
                            echo '
                            <li class="admin__select">
                                <i style="color:white; margin-right:5px" class="fa fa-user" aria-hidden="true"></i>
                                <a href="#">'.$_SESSION["username"].'</a>

                                <div class="admin__select-option">
                                    <ul class="admin__select-option-list">
                                        <a href="userItems.php?CategoryID=admin"><li class="admin__select-option-item">Quản lý kho</li></a> 
                                        <a href="historyUser.php"><li class="admin__select-option-item">Quản lý người dùng</li></a>
                                        <a href="order_management.php"><li class="admin__select-option-item">Quản lý đơn hàng</li></a>
                                    </ul>
                                </div>
                            </li>
                            <li>
                                <a href="logout.php">Đăng xuất</a>
                            </li>
                            

                            ';
                        }else{
                            echo '
                            <li><i style="color:white; margin-right:5px" class="fa fa-user" aria-hidden="true"></i>
                                <a href="usershop.php">'.$_SESSION["username"].'</a></li>
                            <li><a href="logout.php">Đăng xuất</a></li>
                            ';
                        }
                    } else {
                        echo '
                        <li><a href="login.php">Đăng nhập</a></li>
                        <li><a href="register.php">Đăng ký</a></li>
                        ';
                    }
                    ?>
                </ul>
            </div>
        </div>

    </div>




    <div class="navbar navbar-default yamm" role="navigation" id="navbar">
        <div class="container">
            <div class="navbar-header">

                <a class="navbar-brand home" href="#" data-animate-hover="bounce">
                   <img height="50px" src="img/logo.png" alt="Obaju logo" class="hidden-xs">
                    <img src="img/logoTLU1.png" alt="Trang chủ" class="visible-xs"><span class="sr-only">Obaju - go to homepage</span>
                </a>
                <div class="navbar-buttons">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navigation">
                        <span class="sr-only">Toggle navigation</span>
                        <i class="fa fa-align-justify"></i>
                    </button>
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#search">
                        <span class="sr-only">Toggle search</span>
                        <i class="fa fa-search"></i>
                    </button>
                   
                </div>
            </div>
        </div>
    </div>
    <div class="update-container">
        <div class="update-header">
            <i class="fas fa-edit"></i>
            <h2>Chỉnh sửa thông tin sản phẩm</h2>
        </div>
        
        <div class="update-form-wrapper">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="ItemName">
                        <i class="fas fa-tag"></i> Tên sản phẩm
                    </label>
                    <input type="text" id="ItemName" value="<?php echo htmlspecialchars($info['ItemName']); ?>" name="ItemName" required>
                </div>
                
                <div class="price-grid">
                    <div class="form-group">
                        <label for="StartingPrice">
                            <i class="fas fa-dollar-sign"></i> Giá khởi điểm
                        </label>
                        <input type="number" id="StartingPrice" value="<?php echo $info['StartingPrice']; ?>" name="StartingPrice" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="CurrentPrice">
                            <i class="fas fa-gavel"></i> Giá đấu giá hiện tại
                        </label>
                        <input type="number" id="CurrentPrice" value="<?php echo $info['CurrentPrice']; ?>" readonly style="background: #f5f5f5; cursor: not-allowed;" title="Giá này do người dùng đấu giá, không thể chỉnh sửa">
                        <small style="color: #666; font-size: 0.9rem; display: block; margin-top: 5px;">
                            <i class="fas fa-info-circle"></i> Giá này được cập nhật tự động khi có người đấu giá
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label for="ExpectedPrice">
                            <i class="fas fa-money-bill-wave"></i> Giá mua đứt
                        </label>
                        <input type="number" id="ExpectedPrice" value="<?php echo $info['ExpectedPrice']; ?>" name="ExpectedPrice" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="Description">
                        <i class="fas fa-align-left"></i> Mô tả sản phẩm
                    </label>
                    <textarea id="Description" name="Description" required><?php echo htmlspecialchars($info['Description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="EndTime">
                        <i class="fas fa-clock"></i> Thời gian kết thúc
                    </label>
                    <input type="datetime-local" id="EndTime" value="<?php echo $info['EndTime']; ?>" name="EndTime" required>
                </div>
                
                <?php if(isset($_SESSION['update_error'])): ?>
                    <div class="alert alert-danger" style="margin-top: 20px; padding: 15px; border-radius: 8px; background: #f8d7da; color: #721c24; font-size: 1.05rem;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['update_error']; unset($_SESSION['update_error']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_SESSION['ud_error'])): ?>
                    <div class="alert alert-danger" style="margin-top: 20px; padding: 15px; border-radius: 8px; background: #f8d7da; color: #721c24; font-size: 1.05rem;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['ud_error']; unset($_SESSION['ud_error']); ?>
                    </div>
                <?php endif; ?>
                
                <button type="submit" name="update-btn" class="update-btn">
                    <i class="fas fa-save"></i> Lưu thay đổi
                </button>
            </form>
        </div>
    </div>
    
    <?php include 'footer.php';?>
    


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></>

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
                