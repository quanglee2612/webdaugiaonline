<?php
/**
 * MoMo Payment Gateway Integration
 * Tích hợp thanh toán MoMo
 */

class MomoPayment {
    private $partnerCode;
    private $accessKey;
    private $secretKey;
    private $endpoint;
    private $returnUrl;
    private $notifyUrl;
    private $environment; // 'sandbox' or 'production'
    
    public function __construct() {
        // Cấu hình MoMo - Thay đổi các giá trị này khi có thông tin từ MoMo
        $this->partnerCode = defined('MOMO_PARTNER_CODE') ? MOMO_PARTNER_CODE : 'MOMO_PARTNER_CODE';
        $this->accessKey = defined('MOMO_ACCESS_KEY') ? MOMO_ACCESS_KEY : 'MOMO_ACCESS_KEY';
        $this->secretKey = defined('MOMO_SECRET_KEY') ? MOMO_SECRET_KEY : 'MOMO_SECRET_KEY';
        $this->environment = defined('MOMO_ENVIRONMENT') ? MOMO_ENVIRONMENT : 'sandbox';
        
        // URL endpoints
        if ($this->environment === 'production') {
            $this->endpoint = 'https://payment.momo.vn/gw_payment/transactionProcessor';
        } else {
            // Sandbox endpoint
            $this->endpoint = 'https://test-payment.momo.vn/gw_payment/transactionProcessor';
        }
        
        // Return và Notify URLs
        $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . 
                   '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        $this->returnUrl = $baseUrl . '/momo_return.php';
        $this->notifyUrl = $baseUrl . '/momo_notify.php';
    }
    
    /**
     * Tạo request thanh toán
     * @param string $orderId - Mã đơn hàng
     * @param int $amount - Số tiền
     * @param string $orderInfo - Thông tin đơn hàng
     * @param string $extraData - Dữ liệu thêm
     * @param string $paymentMethod - Phương thức: 'wallet' (QR) hoặc 'card' (Thẻ ATM/Credit)
     */
    public function createPayment($orderId, $amount, $orderInfo, $extraData = '', $paymentMethod = 'card') {
        $requestId = time() . '';
        $orderId = $orderId . '';
        $amount = (string)$amount;
        $orderInfo = $orderInfo;
        $returnUrl = $this->returnUrl;
        $notifyUrl = $this->notifyUrl;
        
        // Chọn request type dựa vào payment method
        // 'captureATM' = Thanh toán qua thẻ ATM/Credit Card (có form nhập thẻ)
        // 'captureMoMoWallet' = Thanh toán qua ví MoMo (quét QR)
        $requestType = ($paymentMethod === 'wallet') ? 'captureMoMoWallet' : 'captureATM';
        
        // Tạo raw hash
        $rawHash = "partnerCode=" . $this->partnerCode . 
                   "&accessKey=" . $this->accessKey . 
                   "&requestId=" . $requestId . 
                   "&amount=" . $amount . 
                   "&orderId=" . $orderId . 
                   "&orderInfo=" . $orderInfo . 
                   "&returnUrl=" . $returnUrl . 
                   "&notifyUrl=" . $notifyUrl . 
                   "&extraData=" . $extraData;
        
        // Tạo signature
        $signature = hash_hmac("sha256", $rawHash, $this->secretKey);
        
        // Tạo JSON request
        $data = array(
            'partnerCode' => $this->partnerCode,
            'accessKey' => $this->accessKey,
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'returnUrl' => $returnUrl,
            'notifyUrl' => $notifyUrl,
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => $signature
        );
        
        // Gửi request đến MoMo
        $result = $this->sendRequest($data);
        
        return $result;
    }
    
    /**
     * Gửi HTTP request đến MoMo
     */
    private function sendRequest($data) {
        $ch = curl_init($this->endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen(json_encode($data))
        ));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode == 200) {
            return json_decode($result, true);
        }
        
        return false;
    }
    
    /**
     * Xác thực signature từ MoMo callback
     */
    public function verifySignature($data) {
        $rawHash = "partnerCode=" . $data['partnerCode'] . 
                   "&accessKey=" . $data['accessKey'] . 
                   "&requestId=" . $data['requestId'] . 
                   "&amount=" . $data['amount'] . 
                   "&orderId=" . $data['orderId'] . 
                   "&orderInfo=" . $data['orderInfo'] . 
                   "&orderType=" . $data['orderType'] . 
                   "&transId=" . $data['transId'] . 
                   "&message=" . $data['message'] . 
                   "&localMessage=" . $data['localMessage'] . 
                   "&responseTime=" . $data['responseTime'] . 
                   "&errorCode=" . $data['errorCode'] . 
                   "&payType=" . $data['payType'] . 
                   "&extraData=" . $data['extraData'];
        
        $signature = hash_hmac("sha256", $rawHash, $this->secretKey);
        
        return $signature === $data['signature'];
    }
    
    /**
     * Kiểm tra trạng thái thanh toán
     */
    public function checkPaymentStatus($orderId) {
        $requestId = time() . '';
        $orderId = $orderId . '';
        $requestType = "transactionStatus";
        
        $rawHash = "partnerCode=" . $this->partnerCode . 
                   "&accessKey=" . $this->accessKey . 
                   "&requestId=" . $requestId . 
                   "&orderId=" . $orderId . 
                   "&requestType=" . $requestType;
        
        $signature = hash_hmac("sha256", $rawHash, $this->secretKey);
        
        $data = array(
            'partnerCode' => $this->partnerCode,
            'accessKey' => $this->accessKey,
            'requestId' => $requestId,
            'orderId' => $orderId,
            'requestType' => $requestType,
            'signature' => $signature
        );
        
        return $this->sendRequest($data);
    }
}

