<?php
session_start();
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

    <!-- styles -->
    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/owl.carousel.css" rel="stylesheet">
    <link href="css/owl.theme.css" rel="stylesheet">
    <link href="css/bootstrap.css" rel="stylesheet">

    
    <link href="css/style.default.css" rel="stylesheet" id="theme-stylesheet">

    <!-- your stylesheet with modifications -->
    <link href="css/custom.css" rel="stylesheet">

    <script src="js/respond.min.js"></script>

    <link rel="shortcut icon" href="favicon.png">


    <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">

</head>

<body>

    <?php $db = mysqli_connect('localhost', 'root', '', 'shop')
        or die('Error connecting to MySQL server.');

    $query1 = "SELECT * FROM category ";
    $result1 = mysqli_query($db, $query1);
    $categories = mysqli_fetch_array($result1);

    ?>
    <?php include 'header.php'; ?>

    <div id="all">

        <div id="content">
            <div class="container">

                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li><a href="#">Trang chủ</a>
                        </li>
                        <li>Tạo đấu giá</li>
                    </ul>

                </div>

                <div class="col-md-3">
                    <!-- *** PAGES MENU ***
 _________________________________________________________ -->
                    <div class="panel panel-default sidebar-menu">

                        <div class="panel-heading">
                            <h3 class="panel-title">Liên kết</h3>
                        </div>

                        <div class="panel-body">
                            <ul class="nav nav-pills nav-stacked">
                                <li>
                                    <a href="index.php">Trang chủ</a>
                                </li>
                                <li>
                                    <a href="contact.php">Liên hệ chúng tôi</a>
                                </li>
                                <li>
                                    <a href="faq.php">FAQ</a>
                                </li>

                            </ul>

                        </div>
                    </div>

                    <!-- *** PAGES MENU END *** -->


                    
                </div>

                <div class="col-md-9">
                    <?php
                    $query1 = "SELECT * FROM category ";
                    $result1 = mysqli_query($db, $query1);
                    $categories = mysqli_fetch_array($result1);

                    ?>

                    <div class="box" id="contact">
                        <h1>Tạo đấu giá</h1>

                        <p class="lead">Bạn có muốn bán một cái gì đó không? Nhận giá tốt nhất cho nó thông qua hệ thống đấu giá của chúng tôi ! </p>


                        <hr>

                        <?php
                            if (isset($_GET['err'])) {
                               echo '
                                     <div class="alert alert-info">
                                         <strong>Xin lỗi!</strong> Bạn cần phải <a href="login.php">đăng nhập</a> để thêm sản phẩm.
                                     </div>
                                     ';
                            }
                        ?>
                        <div class="panel-group" id="accordion">


                            <form class="form-horizontal" action="success.php" method="POST" enctype="multipart/form-data">

                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">

                                            <a data-toggle="collapse" data-parent="#accordion" href="#faq1">

                                                1. Bạn muốn bán gì?

                                            </a>

                                        </h4>
                                    </div>
                                    <div id="faq1" class="panel-collapse collapse">
                                        <div class="panel-body">
                                            <div class="form-group">

                                                <label class="control-label col-sm-2" for="pwd"><i class="fa fa-list" style="margin-right: 8px; color: #fd7e14;"></i>Loại :</label>
                                                <div class="col-sm-10">

                                                    <select class="form-control" name="CategoryID">
                                                        <?php
                                                        $value = 1;
                                                        while ($categories) {

                                                        ?>
                                                            <option value="<?php echo $value ?>"> <?php echo $categories["Category"]; ?></option>
                                                        <?php $categories = $result1->fetch_assoc();
                                                            $value = $value + 1;
                                                        } ?>
                                                    </select>
                                                    <br>
                                                </div>
                                                <br>

                                                <label class="control-label col-sm-2"><i class="fa fa-tag" style="margin-right: 8px; color: #ff6b35;"></i>Tên sản phẩm :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" name="ItemName" placeholder="Nhập tên sản phẩm">
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>

                                <!-- /.panel -->

                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">

                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">

                                                2. Giới thiệu thêm về sản phẩm của bạn.

                                            </a>

                                        </h4>
                                    </div>

                                    <div id="collapseTwo" class="panel-collapse collapse">
                                        <div class="panel-body">
                                            <label class="control-label col-sm-2"><i class="fa fa-info-circle" style="margin-right: 8px; color: #6f42c1;"></i>Miêu tả :</label>
                                            <div class="col-sm-10">
                                                <textarea class="form-control" rows="5" name="Description"></textarea>
                                                <br>
                                            </div>

                                            <label class="control-label col-sm-2"><i class="fa fa-image" style="margin-right: 8px; color: #17a2b8;"></i>Ảnh :</label>
                                            <div class="col-sm-10">
                                                <input type="file" class="form-control" name="image">
                                                <br>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                                <!-- /.panel -->


                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">

                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">

                                                3. Giá cả và khoảng thời gian

                                            </a>

                                        </h4>
                                    </div>
                                    <div id="collapseThree" class="panel-collapse collapse">
                                        <div class="panel-body">
                                            <label class="control-label col-sm-2"><i class="fa fa-money" style="margin-right: 8px; color: #28a745;"></i>Giá khởi điểm :</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="StartingPrice" placeholder="Nhập giá trị bắt đầu">
                                                <br>
                                            </div>

                                            <label class="control-label col-sm-2" for="comment"><i class="fa fa-diamond" style="margin-right: 8px; color: #dc3545;"></i>Giá dự kiến :</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="ExpectedPrice" placeholder="Nhập giá trị mong đợi">
                                                <small class="price-rule" style="color: #666; font-style: italic;">Nhập giá khởi điểm để xem quy định</small>
                                                <br>
                                            </div>

                                            <label class="control-label col-sm-2" for="comment"><i class="fa fa-clock-o" style="margin-right: 8px; color: #20c997;"></i>Thời gian kết thúc :</label>
                                            <div class="col-sm-10">
                                                <div class="container">

                                                    <div class="container">
                                                        <input required value="<?php echo date('Y-m-d'); ?>" class="date-picker" type="datetime-local" id="datepicker" name="EndTime">

                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <!-- /.panel -->

                                </div>
                                <br>

                                <input type="submit" align="left" class="btn btn-primary center-block" type="submit" value="Thêm sản phẩm" name="add-product" style="background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%) !important; border: none !important; color: white !important; font-weight: 600; padding: 12px 30px; border-radius: 8px; font-size: 16px; box-shadow: 0 4px 12px rgba(74, 144, 226, 0.3);"">

                                <!-- /.panel-group -->
                            </form>

                        </div>


                    </div>
                    <!-- /.col-md-9 -->
                </div>
                <!-- /.container -->
            </div>
            <!-- *** FOOTER ***
 _________________________________________________________ -->

            <?php include 'footer.php'; ?>
            <!-- /#all -->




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
            <script src="js/bootstrap.js"></script>



            <script src="//code.jquery.com/jquery-1.10.2.js"></script>
            <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

            <script>
                $(function() {
                    $("#datepicker").datepicker({
                        dateFormat: "yy-mm-dd"
                    });
                });
                
                // Validation theo 2 chế độ: dưới/trên 50 triệu
                $(document).ready(function() {
                    $('input[name="StartingPrice"]').on('input', function() {
                        var startingPrice = parseFloat($(this).val()) || 0;
                        
                        // Nếu trên 50 triệu, tự động set giá dự kiến = 5x
                        if (startingPrice >= 50000000) {
                            $('input[name="ExpectedPrice"]').val(startingPrice * 5);
                            $('input[name="ExpectedPrice"]').prop('readonly', true);
                            $('input[name="ExpectedPrice"]').css('background-color', '#f5f5f5');
                            $('.price-rule').text('Sản phẩm trên 50 triệu: Giá dự kiến = 5 × Giá khởi điểm');
                        } else {
                            $('input[name="ExpectedPrice"]').prop('readonly', false);
                            $('input[name="ExpectedPrice"]').css('background-color', 'white');
                            $('.price-rule').text('Sản phẩm dưới 50 triệu: Tự do chọn giá dự kiến');
                        }
                    });
                    
                    $('input[name="ExpectedPrice"]').on('blur', function() {
                        var startingPrice = parseFloat($('input[name="StartingPrice"]').val()) || 0;
                        var expectedPrice = parseFloat($(this).val()) || 0;
                        
                        // Chỉ validation khi cả 2 giá đều đã nhập và sản phẩm dưới 50 triệu
                        if (startingPrice < 50000000 && startingPrice > 0 && expectedPrice > 0) {
                            if (startingPrice >= expectedPrice) {
                                alert('Giá khởi điểm phải nhỏ hơn giá dự kiến!');
                                $(this).focus();
                                return false;
                            }
                        }
                    });
                    
                    // Validation khi submit form
                    $('form').on('submit', function(e) {
                        var startingPrice = parseFloat($('input[name="StartingPrice"]').val()) || 0;
                        var expectedPrice = parseFloat($('input[name="ExpectedPrice"]').val()) || 0;
                        
                        // Kiểm tra giá khởi điểm
                        if (startingPrice <= 0) {
                            alert('Vui lòng nhập giá khởi điểm!');
                            $('input[name="StartingPrice"]').focus();
                            e.preventDefault();
                            return false;
                        }
                        
                        // Kiểm tra giá dự kiến cho sản phẩm dưới 50 triệu
                        if (startingPrice < 50000000) {
                            if (expectedPrice <= 0) {
                                alert('Vui lòng nhập giá dự kiến!');
                                $('input[name="ExpectedPrice"]').focus();
                                e.preventDefault();
                                return false;
                            }
                            if (startingPrice >= expectedPrice) {
                                alert('Giá khởi điểm phải nhỏ hơn giá dự kiến!');
                                $('input[name="ExpectedPrice"]').focus();
                                e.preventDefault();
                                return false;
                            }
                        }
                        
                        return true;
                    });
                });
            </script>


</body>

</html>