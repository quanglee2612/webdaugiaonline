<?php 
session_start(); 

// Check if user is admin
if(!isset($_SESSION['userid']) || !isset($_SESSION['status']) || $_SESSION['status'] != 2){
    header('Location: index.php');
    exit;
}

$db = mysqli_connect('localhost', 'root', '', 'shop') or die('Kết nối thất bại.');

// Handle status update
$status_message = '';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_order'])) {
    $invoice = (int)$_POST['invoice_number'];
    $new_status = mysqli_real_escape_string($db, $_POST['order_status']);
    $shipping_info = mysqli_real_escape_string($db, $_POST['shipping_info']);
    
    $update_sql = "UPDATE solditems SET Status='$new_status'";
    if(!empty($shipping_info)) {
        $update_sql .= ", ShippingInfo='$shipping_info'";
    }
    $update_sql .= " WHERE InvoiceNumber=$invoice";
    
    if(mysqli_query($db, $update_sql)) {
        $status_message = '<div class="alert alert-success"><i class="fa fa-check-circle"></i> Cập nhật trạng thái thành công!</div>';
    } else {
        $status_message = '<div class="alert alert-danger"><i class="fa fa-times-circle"></i> Lỗi cập nhật: ' . mysqli_error($db) . '</div>';
    }
}

// Get all orders
$orders_sql = "SELECT s.*, i.ItemName, u.Username as buyer_name, u.email as buyer_email FROM solditems s 
               LEFT JOIN item i ON s.ItemID = i.ItemID 
               LEFT JOIN user u ON s.BuyerID = u.UserID 
               ORDER BY s.InvoiceNumber DESC";
$orders_result = mysqli_query($db, $orders_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý đơn hàng - BidZoneVN Admin</title>
    <link href='http://fonts.googleapis.com/css?family=Roboto:400,500,700,300,100' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css" integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.default.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <style>
        body { 
            font-size: 18px !important; 
            background: linear-gradient(135deg, #f5f1ed 0%, #e8ddd3 100%);
        }
        #content { 
            font-size: 18px !important; 
            padding: 40px 0;
        }
        .container { font-size: 18px !important; }
        
        .order-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #CD853F 100%);
            color: white;
            padding: 35px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.3);
        }
        
        .order-header h1 {
            margin: 0 0 12px 0;
            font-size: 2.8rem !important;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 18px;
        }
        
        .order-header h1 i {
            font-size: 3rem;
        }
        
        .order-header p {
            margin: 0;
            opacity: 0.95;
            font-size: 1.3rem !important;
        }
        
        .order-table-wrapper {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(45,45,68,0.15);
        }
        
        .order-table {
            width: 100%;
            margin: 0;
            border-collapse: collapse;
        }
        .order-table thead {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #CD853F 100%);
            color: white;
        }
        .order-table th {
            padding: 20px 18px !important;
            text-align: left;
            font-weight: 700 !important;
            font-size: 1.15rem !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .order-table td {
            padding: 20px 18px !important;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
            font-size: 1.1rem !important;
            line-height: 1.6 !important;
        }
        .order-table tbody tr {
            transition: all 0.2s ease;
        }
        .order-table tbody tr:hover {
            background-color: #f8f9ff;
            transform: scale(1.01);
        }
        .order-table tbody tr:last-child td {
            border-bottom: none;
        }
        .order-table strong {
            font-size: 1.15rem !important;
            color: #8B4513;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 20px;
            font-weight: 700 !important;
            font-size: 1rem !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }
        .status-pending { 
            background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%);
            color: #856404;
        }
        .status-pending::before { background: #856404; }
        
        .status-shipping { 
            background: linear-gradient(135deg, #cce5ff 0%, #99ccff 100%);
            color: #004085;
        }
        .status-shipping::before { background: #004085; }
        
        .status-delivered { 
            background: linear-gradient(135deg, #d4edda 0%, #a8d5ba 100%);
            color: #155724;
        }
        .status-delivered::before { background: #155724; }
        
        .status-cancelled { 
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }
        .status-cancelled::before { background: #721c24; }
        
        .order-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }
        .order-modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: white;
            padding: 35px;
            border-radius: 16px;
            max-width: 550px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(139, 69, 19, 0.3);
            font-size: 18px !important;
        }
        .modal-content h3 {
            font-size: 1.8rem !important;
            margin-top: 0;
            color: #8B4513;
        }
        .modal-close {
            float: right;
            font-size: 28px;
            cursor: pointer;
            color: #999;
        }
        .modal-close:hover {
            color: #333;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 700 !important;
            color: #8B4513;
            font-size: 1.15rem !important;
        }
        .form-group select, .form-group input, .form-group textarea {
            width: 100%;
            padding: 14px !important;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.1rem !important;
            font-family: inherit !important;
        }
        .form-group select:focus, .form-group input:focus, .form-group textarea:focus {
            border-color: #CD853F;
            outline: none;
            box-shadow: 0 0 0 3px rgba(205, 133, 63, 0.1);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .btn-update {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #CD853F 100%);
            color: white;
            border: none;
            padding: 16px 32px !important;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 700 !important;
            font-size: 1.2rem !important;
            transition: all 0.3s ease;
            width: 100%;
            box-shadow: 0 6px 20px rgba(139, 69, 19, 0.4);
        }
        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.5);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #8B4513 0%, #CD853F 100%) !important;
            border: none !important;
            border-radius: 8px !important;
            transition: all 0.2s ease !important;
            font-size: 1rem !important;
            padding: 10px 16px !important;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(139, 69, 19, 0.4);
        }
        .order-container {
            max-width: 1300px;
            margin: 20px auto;
            padding: 20px;
            font-size: 18px !important;
        }
        .order-container h1 {
            font-size: 2.5rem !important;
            margin-bottom: 12px;
        }
        .order-container > p {
            font-size: 1.2rem !important;
        }
        .btn {
            font-size: 1rem !important;
            padding: 10px 16px !important;
        }
        
        .alert {
            font-size: 1.1rem !important;
            padding: 16px 20px !important;
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div id="all">
        <div id="content">
            <div class="container">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li><a href="index.php">Trang chủ</a></li>
                        <li><a href="historyUser.php">Admin Panel</a></li>
                        <li>Quản lý đơn hàng</li>
                    </ul>
                </div>

                <div class="order-container">
                    <div class="order-header">
                        <h1><i class="fa fa-shopping-bag"></i> Quản lý đơn hàng</h1>
                        <p>Duyệt và cập nhật trạng thái vận chuyển đơn hàng</p>
                    </div>

                    <?php echo $status_message; ?>

                    <div class="order-table-wrapper">
                        <table class="order-table">
                        <thead>
                            <tr>
                                <th style="width: 10%;">Mã đơn</th>
                                <th style="width: 20%;">Sản phẩm</th>
                                <th style="width: 15%;">Khách hàng</th>
                                <th style="width: 12%;">Giá</th>
                                <th style="width: 15%;">Trạng thái</th>
                                <th style="width: 10%;">Ngày</th>
                                <th style="width: 8%;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if(mysqli_num_rows($orders_result) > 0) {
                                while($order = mysqli_fetch_assoc($orders_result)) {
                                    $status = $order['Status'] ?? 'pending';
                                    $status_class = 'status-' . $status;
                                    $status_text = '';
                                    
                                    switch($status) {
                                        case 'pending': $status_text = 'Chờ duyệt'; break;
                                        case 'shipping': $status_text = 'Đang giao'; break;
                                        case 'delivered': $status_text = 'Đã giao'; break;
                                        case 'cancelled': $status_text = 'Hủy'; break;
                                        default: $status_text = 'Chưa rõ';
                                    }
                                    
                                    echo '<tr>
                                        <td><strong>#' . $order['InvoiceNumber'] . '</strong></td>
                                        <td>' . htmlspecialchars($order['ItemName'] ?? 'N/A') . '</td>
                                        <td>' . htmlspecialchars($order['buyer_name'] ?? 'Khách vãng lai') . '</td>
                                        <td>' . number_format($order['FinalValue']) . ' VND</td>
                                        <td><span class="status-badge ' . $status_class . '">' . $status_text . '</span></td>
                                        <td>' . date('d/m/Y', strtotime($order['Date'])) . '</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="editOrder(' . $order['InvoiceNumber'] . ', \'' . addslashes($order['ItemName'] ?? '') . '\', \'' . addslashes($order['buyer_name'] ?? '') . '\', \'' . $status . '\', \'' . addslashes($order['ShippingInfo'] ?? '') . '\')">
                                                <i class="fa fa-edit"></i> Sửa
                                            </button>
                                        </td>
                                    </tr>';
                                }
                            } else {
                                echo '<tr><td colspan="7" style="text-align: center; color: #999;">Không có đơn hàng nào</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Order Modal -->
    <div id="editModal" class="order-modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <h3 style="margin-top: 0; color: var(--primary);">Cập nhật đơn hàng</h3>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Mã đơn hàng:</label>
                    <input type="text" id="invoice_display" readonly style="background: #f5f5f5; cursor: not-allowed;">
                    <input type="hidden" name="invoice_number" id="invoice_number">
                </div>

                <div class="form-group">
                    <label>Sản phẩm:</label>
                    <input type="text" id="item_name" readonly style="background: #f5f5f5; cursor: not-allowed;">
                </div>

                <div class="form-group">
                    <label>Khách hàng:</label>
                    <input type="text" id="buyer_name" readonly style="background: #f5f5f5; cursor: not-allowed;">
                </div>

                <div class="form-group">
                    <label for="order_status">Trạng thái:</label>
                    <select name="order_status" id="order_status">
                        <option value="pending">Chờ duyệt</option>
                        <option value="shipping">Đang giao</option>
                        <option value="delivered">Đã giao</option>
                        <option value="cancelled">Hủy</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="shipping_info">Thông tin vận chuyển (tùy chọn):</label>
                    <textarea name="shipping_info" id="shipping_info" placeholder="VD: Giao qua ShipCod, số vận đơn: ABC123..."></textarea>
                </div>

                <button type="submit" name="update_order" class="btn-update">
                    <i class="fa fa-save"></i> Cập nhật đơn hàng
                </button>
            </form>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    
    <script>
        function editOrder(invoice, itemName, buyerName, status, shippingInfo) {
            document.getElementById('invoice_display').value = '#' + invoice;
            document.getElementById('invoice_number').value = invoice;
            document.getElementById('item_name').value = itemName;
            document.getElementById('buyer_name').value = buyerName;
            document.getElementById('order_status').value = status || 'pending';
            document.getElementById('shipping_info').value = shippingInfo || '';
            document.getElementById('editModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.classList.remove('active');
            }
        }
    </script>
</body>
</html>
