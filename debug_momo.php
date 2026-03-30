<?php
/**
 * Debug MoMo Integration
 * Công cụ kiểm tra và debug MoMo
 */
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$db = mysqli_connect('localhost', 'root', '', 'shop');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Debug MoMo - BidZoneVN</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .section {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .section h2 {
            font-size: 20px;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        .status-item {
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .status-ok {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .code-block {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            overflow-x: auto;
            margin-top: 10px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }
        table th {
            background: #f8f9fa;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔍 Debug MoMo Integration</h1>
            <p>Công cụ kiểm tra và debug thanh toán MoMo</p>
        </div>

        <!-- 1. Kiểm tra cấu hình -->
        <div class="section">
            <h2>1. Kiểm tra cấu hình MoMo</h2>
            <?php
            $configOk = true;
            
            if (file_exists('momo_config.php')) {
                echo '<div class="status-item status-ok">✅ File momo_config.php tồn tại</div>';
                require_once 'momo_config.php';
                
                // Check constants
                if (defined('MOMO_PARTNER_CODE')) {
                    if (MOMO_PARTNER_CODE !== 'YOUR_PARTNER_CODE' && MOMO_PARTNER_CODE !== 'MOMO_PARTNER_CODE') {
                        echo '<div class="status-item status-ok">✅ MOMO_PARTNER_CODE: ' . substr(MOMO_PARTNER_CODE, 0, 15) . '...</div>';
                    } else {
                        echo '<div class="status-item status-error">❌ MOMO_PARTNER_CODE chưa được cấu hình</div>';
                        $configOk = false;
                    }
                } else {
                    echo '<div class="status-item status-error">❌ MOMO_PARTNER_CODE không được định nghĩa</div>';
                    $configOk = false;
                }
                
                if (defined('MOMO_ACCESS_KEY')) {
                    if (MOMO_ACCESS_KEY !== 'YOUR_ACCESS_KEY' && MOMO_ACCESS_KEY !== 'MOMO_ACCESS_KEY') {
                        echo '<div class="status-item status-ok">✅ MOMO_ACCESS_KEY: ' . substr(MOMO_ACCESS_KEY, 0, 15) . '...</div>';
                    } else {
                        echo '<div class="status-item status-error">❌ MOMO_ACCESS_KEY chưa được cấu hình</div>';
                        $configOk = false;
                    }
                }
                
                if (defined('MOMO_SECRET_KEY')) {
                    if (MOMO_SECRET_KEY !== 'YOUR_SECRET_KEY' && MOMO_SECRET_KEY !== 'MOMO_SECRET_KEY') {
                        echo '<div class="status-item status-ok">✅ MOMO_SECRET_KEY: ' . substr(MOMO_SECRET_KEY, 0, 15) . '...</div>';
                    } else {
                        echo '<div class="status-item status-error">❌ MOMO_SECRET_KEY chưa được cấu hình</div>';
                        $configOk = false;
                    }
                }
                
                if (defined('MOMO_ENVIRONMENT')) {
                    echo '<div class="status-item status-ok">✅ MOMO_ENVIRONMENT: ' . MOMO_ENVIRONMENT . '</div>';
                } else {
                    echo '<div class="status-item status-warning">⚠️ MOMO_ENVIRONMENT không được định nghĩa (mặc định: sandbox)</div>';
                }
            } else {
                echo '<div class="status-item status-error">❌ File momo_config.php không tồn tại</div>';
                $configOk = false;
            }
            ?>
        </div>

        <!-- 2. Kiểm tra kết nối -->
        <div class="section">
            <h2>2. Kiểm tra kết nối MoMo API</h2>
            <?php
            if ($configOk && file_exists('momo_payment.php')) {
                require_once 'momo_payment.php';
                
                try {
                    $momo = new MomoPayment();
                    $testOrderId = 'DEBUG_' . time();
                    $testAmount = 10000;
                    
                    echo '<div class="status-item status-ok">✅ Class MomoPayment khởi tạo thành công</div>';
                    echo '<div class="status-item status-ok">📝 Test Order ID: ' . $testOrderId . '</div>';
                    echo '<div class="status-item status-ok">💰 Test Amount: ' . number_format($testAmount) . ' VND</div>';
                    
                    $result = $momo->createPayment(
                        $testOrderId,
                        $testAmount,
                        'Debug test payment',
                        '',
                        'wallet'
                    );
                    
                    if ($result && isset($result['payUrl'])) {
                        echo '<div class="status-item status-ok">✅ Tạo payment request thành công!</div>';
                        echo '<div class="status-item status-ok">🔗 Pay URL: <a href="' . $result['payUrl'] . '" target="_blank">Mở trang thanh toán</a></div>';
                        
                        echo '<div class="code-block">';
                        echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                        echo '</div>';
                    } else {
                        echo '<div class="status-item status-error">❌ Lỗi tạo payment request</div>';
                        if (isset($result['message'])) {
                            echo '<div class="status-item status-error">📝 Message: ' . htmlspecialchars($result['message']) . '</div>';
                        }
                        if (isset($result['localMessage'])) {
                            echo '<div class="status-item status-error">📝 Local Message: ' . htmlspecialchars($result['localMessage']) . '</div>';
                        }
                        
                        echo '<div class="code-block">';
                        echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                        echo '</div>';
                    }
                } catch (Exception $e) {
                    echo '<div class="status-item status-error">❌ Exception: ' . htmlspecialchars($e->getMessage()) . '</div>';
                }
            } else {
                echo '<div class="status-item status-error">❌ Không thể test vì cấu hình chưa đúng hoặc thiếu file</div>';
            }
            ?>
        </div>

        <!-- 3. Kiểm tra database -->
        <div class="section">
            <h2>3. Kiểm tra database</h2>
            <?php
            if ($db) {
                echo '<div class="status-item status-ok">✅ Kết nối database thành công</div>';
                
                // Check solditems table
                $sql = "SHOW TABLES LIKE 'solditems'";
                $result = mysqli_query($db, $sql);
                if (mysqli_num_rows($result) > 0) {
                    echo '<div class="status-item status-ok">✅ Bảng solditems tồn tại</div>';
                    
                    // Check recent orders
                    $sql = "SELECT * FROM solditems ORDER BY InvoiceNumber DESC LIMIT 5";
                    $result = mysqli_query($db, $sql);
                    if (mysqli_num_rows($result) > 0) {
                        echo '<div class="status-item status-ok">📦 ' . mysqli_num_rows($result) . ' đơn hàng gần nhất:</div>';
                        echo '<table>';
                        echo '<tr><th>Invoice</th><th>ItemID</th><th>BuyerID</th><th>FinalValue</th><th>Status</th><th>PaymentMethod</th></tr>';
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>';
                            echo '<td>#' . $row['InvoiceNumber'] . '</td>';
                            echo '<td>' . $row['ItemID'] . '</td>';
                            echo '<td>' . $row['BuyerID'] . '</td>';
                            echo '<td>' . number_format($row['FinalValue']) . '</td>';
                            echo '<td>' . ($row['Status'] ?? 'N/A') . '</td>';
                            echo '<td>' . ($row['PaymentMethod'] ?? 'N/A') . '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                    } else {
                        echo '<div class="status-item status-warning">⚠️ Chưa có đơn hàng nào</div>';
                    }
                } else {
                    echo '<div class="status-item status-error">❌ Bảng solditems không tồn tại</div>';
                }
            } else {
                echo '<div class="status-item status-error">❌ Không thể kết nối database</div>';
            }
            ?>
        </div>

        <!-- 4. Kiểm tra session -->
        <div class="section">
            <h2>4. Kiểm tra session</h2>
            <?php
            if (isset($_SESSION['userid'])) {
                echo '<div class="status-item status-ok">✅ User đã đăng nhập: ID = ' . $_SESSION['userid'] . '</div>';
                if (isset($_SESSION['username'])) {
                    echo '<div class="status-item status-ok">👤 Username: ' . htmlspecialchars($_SESSION['username']) . '</div>';
                }
            } else {
                echo '<div class="status-item status-warning">⚠️ User chưa đăng nhập</div>';
            }
            
            if (isset($_SESSION['pending_order'])) {
                echo '<div class="status-item status-ok">📦 Có pending order:</div>';
                echo '<div class="code-block">';
                echo json_encode($_SESSION['pending_order'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                echo '</div>';
            }
            
            if (isset($_SESSION['payment_error'])) {
                echo '<div class="status-item status-error">❌ Payment error: ' . htmlspecialchars($_SESSION['payment_error']) . '</div>';
            }
            ?>
        </div>

        <!-- 5. Kiểm tra file -->
        <div class="section">
            <h2>5. Kiểm tra file cần thiết</h2>
            <?php
            $requiredFiles = [
                'momo_config.php' => 'Cấu hình API',
                'momo_payment.php' => 'Class xử lý API',
                'momo_gateway.php' => 'Gateway thanh toán',
                'momo_return.php' => 'Return handler',
                'momo_notify.php' => 'IPN handler',
                'process_payment.php' => 'Payment processor'
            ];
            
            foreach ($requiredFiles as $file => $desc) {
                if (file_exists($file)) {
                    echo '<div class="status-item status-ok">✅ ' . $file . ' - ' . $desc . '</div>';
                } else {
                    echo '<div class="status-item status-error">❌ ' . $file . ' - ' . $desc . ' (THIẾU)</div>';
                }
            }
            ?>
        </div>

        <!-- Actions -->
        <div class="section">
            <h2>6. Hành động</h2>
            <a href="index.php" class="btn">🏠 Về trang chủ</a>
            <a href="checkout.php" class="btn">💳 Trang thanh toán</a>
            <a href="debug_momo.php" class="btn">🔄 Refresh</a>
        </div>
    </div>
</body>
</html>
