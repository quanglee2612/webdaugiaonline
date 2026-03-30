<?php
session_start();

if (!isset($_SESSION['userid'])) {
    header('Location: index.php');
}
$db = mysqli_connect('localhost', 'root', '', 'shop');
                    if (!$db) {
                        die('Kết nối thất bại');
                    }

if (isset($_POST['create-btn'])) {
    $ItemName = $_POST['ItemName'];
    $StartingPrice = $_POST['StartingPrice'];
    $ExpectedPrice = $_POST['ExpectedPrice'];
    // $CurrentPrice = $_POST['CurrentPrice'];
    // $PhotosID = $_POST['PhotosID'];
    $Description = $_POST['Description'];
    $CategoryID = $_POST['CategoryID'];
    $EndTime = $_POST['EndTime'];
    $image = '';
    $destination = '';
    $SellerID = $_SESSION["userid"];
    if (isset($_FILES['image']) && $_FILES['image']['size'] != 0) {
        // declare variable used to save the image file to a temporary path
        $temp_name = $_FILES['image']['tmp_name'];
        // declare variable used to store the name of the image
        $img_name = $_FILES['image']['name'];
        // split image file name based on dot
        $parts = explode(".", $img_name);
        // get the image file extension (extension)
        $extension = end($parts);
        // set a new name for the image
        $ID = rand(1,100000);
        $image = "Item_" . $ID . "." . $extension;
        // set the address of the image file to move to
        $image_folder = "img/";
        $Photos = $image_folder . $image;
        // move the image file from the temporary path to the specified address
        move_uploaded_file($temp_name, $Photos);
        // The move_uploaded_file () function moves the uploaded file to the new location. 1. The file is moved. - 2. Where the file will be moved.
    }

    date_default_timezone_set('Asia/Ho_Chi_Minh');
    if($StartingPrice>$ExpectedPrice ){
        ?>
        <script>
            alert("Thêm sản phẩm thất bại! Giá không được vượt quá giá cao nhất.");
        </script>
        <?php
    }else if($StartingPrice >= 50000000 && $ExpectedPrice != ($StartingPrice * 5)){
        ?>
        <script>
            alert("Sản phẩm trên 50 triệu: Giá dự kiến phải bằng 5 lần giá khởi điểm!");
        </script>
        <?php
    }else if(time()>strtotime($EndTime)){
        ?>
        <script>
            alert("Thêm sản phẩm thất bại! Thời gian phải lớn hơn thời gian hiện tại.");
        </script>
        <?php
    }else{
        $sql2 = "INSERT INTO item ( ItemName, SellerID, StartingPrice, ExpectedPrice, CurrentPrice, PhotosID, Description, CategoryID, EndTime) VALUES
                    ('$ItemName', '$SellerID', '$StartingPrice', '$ExpectedPrice', '$StartingPrice', '$Photos', '$Description', '$CategoryID', '$EndTime')";

    if (mysqli_query($db, $sql2)) {
        $_SESSION['cr_success'] = 'thêm sản phẩm thành công';
    } else {
        $_SESSION['cr_error'] = 'thêm sản phẩm thất bại';
    }

    mysqli_close($db);

    header("location:userItems.php?CategoryID='$CategoryID'");
    }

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
        Đấu giá TLU
    </title>

    <meta name="keywords" content="">

    <link href='http://fonts.googleapis.com/css?family=Roboto:400,500,700,300,100' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css" integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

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

    <link rel="stylesheet" href="css/update.css">

    <script src="js/respond.min.js"></script>

    <link rel="shortcut icon" href="favicon.png">
</head>

<body>
    <?php
    ob_start();
    ?>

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

    <div class="container" style="max-width: 800px; margin: 40px auto; padding: 0 20px;">
        <!-- Header -->
        <div class="create-header" style="
            background: linear-gradient(135deg, #ff6b35 0%, #f7c548 100%);
            color: white;
            padding: 30px;
            border-radius: 16px 16px 0 0;
            text-align: center;
            box-shadow: 0 4px 20px rgba(255, 107, 53, 0.2);
        ">
            <i class="fas fa-plus-square" style="font-size: 2.5rem; margin-bottom: 15px; opacity: 0.9;"></i>
            <h2 style="margin: 0; font-size: 1.8rem; font-weight: 700;">Tạo mới sản phẩm đấu giá</h2>
            <p style="margin: 10px 0 0 0; opacity: 0.9; font-size: 1rem;">Điền thông tin chi tiết để tạo phiên đấu giá mới</p>
        </div>

        <!-- Form -->
        <form method="POST" action="process_create.php" enctype="multipart/form-data" style="
            background: white;
            padding: 40px;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 4px 20px rgba(45, 45, 68, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.8);
        ">
            <div class="form-grid" style="display: grid; gap: 25px;">
                
                <!-- Tên sản phẩm -->
                <div class="form-group">
                    <label style="
                        display: block;
                        font-weight: 600;
                        color: #2d2d44;
                        margin-bottom: 8px;
                        font-size: 14px;
                    ">
                        <i class="fa fa-tag" style="margin-right: 8px; color: #ff6b35;"></i>
                        Tên sản phẩm
                    </label>
                    <input type="text" name="ItemName" required style="
                        width: 100%;
                        padding: 12px 16px;
                        border: 2px solid #e9ecef;
                        border-radius: 8px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                        box-sizing: border-box;
                    " placeholder="Nhập tên sản phẩm..." 
                    onfocus="this.style.borderColor='#ff6b35'; this.style.boxShadow='0 0 0 3px rgba(255, 107, 53, 0.1)'"
                    onblur="this.style.borderColor='#e9ecef'; this.style.boxShadow='none'">
                </div>

                <!-- Giá cả -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label style="
                            display: block;
                            font-weight: 600;
                            color: #2d2d44;
                            margin-bottom: 8px;
                            font-size: 14px;
                        ">
                            <i class="fa fa-money" style="margin-right: 8px; color: #28a745;"></i>
                            Giá khởi điểm
                        </label>
                        <input type="number" name="StartingPrice" required min="1000" step="1000" style="
                            width: 100%;
                            padding: 12px 16px;
                            border: 2px solid #e9ecef;
                            border-radius: 8px;
                            font-size: 14px;
                            transition: all 0.3s ease;
                            box-sizing: border-box;
                        " placeholder="VD: 100000"
                        onfocus="this.style.borderColor='#28a745'; this.style.boxShadow='0 0 0 3px rgba(40, 167, 69, 0.1)'"
                        onblur="this.style.borderColor='#e9ecef'; this.style.boxShadow='none'"
                        oninput="updateExpectedPrice()">
                    </div>

                    <div class="form-group">
                        <label style="
                            display: block;
                            font-weight: 600;
                            color: #2d2d44;
                            margin-bottom: 8px;
                            font-size: 14px;
                        ">
                            <i class="fa fa-diamond" style="margin-right: 8px; color: #dc3545;"></i>
                            Giá mua đứt
                        </label>
                        <input type="number" name="ExpectedPrice" required min="1000" step="1000" style="
                            width: 100%;
                            padding: 12px 16px;
                            border: 2px solid #e9ecef;
                            border-radius: 8px;
                            font-size: 14px;
                            transition: all 0.3s ease;
                            box-sizing: border-box;
                        " placeholder="VD: 500000"
                        onfocus="this.style.borderColor='#dc3545'; this.style.boxShadow='0 0 0 3px rgba(220, 53, 69, 0.1)'"
                        onblur="this.style.borderColor='#e9ecef'; this.style.boxShadow='none'">
                        <small id="priceRule" style="color: #666; font-size: 12px; margin-top: 5px; display: block;"></small>
                    </div>
                </div>

                <!-- Ảnh sản phẩm -->
                <div class="form-group">
                    <label style="
                        display: block;
                        font-weight: 600;
                        color: #2d2d44;
                        margin-bottom: 8px;
                        font-size: 14px;
                    ">
                        <i class="fa fa-image" style="margin-right: 8px; color: #17a2b8;"></i>
                        Ảnh sản phẩm
                    </label>
                    <input type="file" name="image" accept="image/*" required style="
                        width: 100%;
                        padding: 12px 16px;
                        border: 2px dashed #e9ecef;
                        border-radius: 8px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                        box-sizing: border-box;
                        background: #f8f9fa;
                    " onfocus="this.style.borderColor='#17a2b8'"
                    onblur="this.style.borderColor='#e9ecef'">
                </div>

                <!-- Thông tin -->
                <div class="form-group">
                    <label style="
                        display: block;
                        font-weight: 600;
                        color: #2d2d44;
                        margin-bottom: 8px;
                        font-size: 14px;
                    ">
                        <i class="fa fa-info-circle" style="margin-right: 8px; color: #6f42c1;"></i>
                        Mô tả sản phẩm
                    </label>
                    <textarea name="Description" rows="4" required style="
                        width: 100%;
                        padding: 12px 16px;
                        border: 2px solid #e9ecef;
                        border-radius: 8px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                        box-sizing: border-box;
                        resize: vertical;
                        font-family: inherit;
                    " placeholder="Mô tả chi tiết về sản phẩm..."
                    onfocus="this.style.borderColor='#6f42c1'; this.style.boxShadow='0 0 0 3px rgba(111, 66, 193, 0.1)'"
                    onblur="this.style.borderColor='#e9ecef'; this.style.boxShadow='none'"></textarea>
                </div>

                <!-- Thể loại và thời gian -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label style="
                            display: block;
                            font-weight: 600;
                            color: #2d2d44;
                            margin-bottom: 8px;
                            font-size: 14px;
                        ">
                            <i class="fa fa-list" style="margin-right: 8px; color: #fd7e14;"></i>
                            Thể loại
                        </label>
                        <select name="CategoryID" required style="
                            width: 100%;
                            padding: 12px 16px;
                            border: 2px solid #e9ecef;
                            border-radius: 8px;
                            font-size: 14px;
                            transition: all 0.3s ease;
                            box-sizing: border-box;
                            background: white;
                        " onfocus="this.style.borderColor='#fd7e14'"
                        onblur="this.style.borderColor='#e9ecef'">
                            <option value="">Chọn thể loại...</option>
                            <?php
                            $sql = "SELECT * FROM category";
                            $result = mysqli_query($db, $sql);
                            while ($info = mysqli_fetch_array($result)) {
                                echo '<option value="' . $info['CategoryID'] . '">' . $info['Category'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label style="
                            display: block;
                            font-weight: 600;
                            color: #2d2d44;
                            margin-bottom: 8px;
                            font-size: 14px;
                        ">
                            <i class="fa fa-clock-o" style="margin-right: 8px; color: #20c997;"></i>
                            Thời gian kết thúc
                        </label>
                        <input type="datetime-local" name="EndTime" required style="
                            width: 100%;
                            padding: 12px 16px;
                            border: 2px solid #e9ecef;
                            border-radius: 8px;
                            font-size: 14px;
                            transition: all 0.3s ease;
                            box-sizing: border-box;
                        " onfocus="this.style.borderColor='#20c997'"
                        onblur="this.style.borderColor='#e9ecef'">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="create-btn" style="
                        width: 100%;
                        background: linear-gradient(135deg, #ff6b35 0%, #f7c548 100%);
                        color: white;
                        border: none;
                        padding: 16px 24px;
                        border-radius: 8px;
                        font-size: 16px;
                        font-weight: 700;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
                    " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(255, 107, 53, 0.4)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(255, 107, 53, 0.3)'">
                        <i class="fa fa-plus-circle" style="margin-right: 8px;"></i>
                        Tạo sản phẩm đấu giá
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        function updateExpectedPrice() {
            const startingPrice = parseFloat(document.querySelector('input[name="StartingPrice"]').value) || 0;
            const expectedPriceInput = document.querySelector('input[name="ExpectedPrice"]');
            const priceRule = document.getElementById('priceRule');
            
            if (startingPrice >= 50000000) {
                expectedPriceInput.value = startingPrice * 5;
                expectedPriceInput.readOnly = true;
                expectedPriceInput.style.backgroundColor = '#f8f9fa';
                priceRule.textContent = 'Sản phẩm trên 50 triệu: Giá mua đứt = 5 × Giá khởi điểm';
                priceRule.style.color = '#dc3545';
            } else {
                expectedPriceInput.readOnly = false;
                expectedPriceInput.style.backgroundColor = 'white';
                priceRule.textContent = 'Sản phẩm dưới 50 triệu: Tự do chọn giá mua đứt';
                priceRule.style.color = '#28a745';
            }
        }
    </script>

    <?php include 'footer.php'; ?>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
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