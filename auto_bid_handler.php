<?php
/**
 * Auto Bid Handler
 * Xử lý đấu giá tự động
 */

class AutoBidHandler {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Tạo auto bid mới
     */
    public function createAutoBid($itemId, $userId, $maxBid) {
        // Kiểm tra item tồn tại và chưa kết thúc
        $sql = "SELECT CurrentPrice, EndTime, ExpectedPrice FROM item WHERE ItemID = $itemId";
        $result = mysqli_query($this->db, $sql);
        
        if (!$result || mysqli_num_rows($result) == 0) {
            return ['success' => false, 'message' => 'Sản phẩm không tồn tại'];
        }
        
        $item = mysqli_fetch_assoc($result);
        
        // Kiểm tra đã hết hạn chưa
        if (strtotime($item['EndTime']) <= time()) {
            return ['success' => false, 'message' => 'Phiên đấu giá đã kết thúc'];
        }
        
        // Kiểm tra giá tối đa không được vượt quá giá mua đứt
        if ($maxBid >= $item['ExpectedPrice']) {
            return ['success' => false, 'message' => 'Giá tối đa không được vượt quá giá mua đứt (' . number_format($item['ExpectedPrice']) . 'đ). Vui lòng click "Mua ngay" nếu muốn trả giá này.'];
        }
        
        // Kiểm tra giá tối đa phải cao hơn giá hiện tại
        $minMaxBid = $item['CurrentPrice'] + 100000;
        if ($maxBid < $minMaxBid) {
            return ['success' => false, 'message' => 'Giá tối đa phải cao hơn ' . number_format($minMaxBid) . 'đ'];
        }
        
        // Kiểm tra user đã có auto bid cho item này chưa
        $sql = "SELECT AutoBidID FROM auto_bids WHERE ItemID = $itemId AND UserID = $userId AND IsActive = 1";
        $result = mysqli_query($this->db, $sql);
        
        if (mysqli_num_rows($result) > 0) {
            // Cập nhật auto bid cũ
            $autoBidId = mysqli_fetch_assoc($result)['AutoBidID'];
            $sql = "UPDATE auto_bids SET MaxBid = $maxBid, UpdatedAt = NOW() WHERE AutoBidID = $autoBidId";
            mysqli_query($this->db, $sql);
            
            $message = 'Đã cập nhật giá tối đa thành ' . number_format($maxBid) . 'đ';
        } else {
            // Tạo auto bid mới
            $sql = "INSERT INTO auto_bids (ItemID, UserID, MaxBid, CurrentBid) 
                    VALUES ($itemId, $userId, $maxBid, {$item['CurrentPrice']})";
            mysqli_query($this->db, $sql);
            $autoBidId = mysqli_insert_id($this->db);
            
            $message = 'Đã kích hoạt đấu giá tự động với giá tối đa ' . number_format($maxBid) . 'đ';
        }
        
        // Log history
        $this->logHistory($autoBidId, $itemId, $userId, $maxBid, 'created');
        
        // Thử đấu giá ngay nếu có người khác đang thắng
        $this->processAutoBid($itemId);
        
        return ['success' => true, 'message' => $message, 'autoBidId' => $autoBidId];
    }
    
    /**
     * Xử lý auto bid khi có bid mới
     */
    public function processAutoBid($itemId) {
        // Lấy giá hiện tại và giá khởi điểm
        $sql = "SELECT CurrentPrice, StartingPrice FROM item WHERE ItemID = $itemId";
        $result = mysqli_query($this->db, $sql);
        $item = mysqli_fetch_assoc($result);
        $currentPrice = $item['CurrentPrice'];
        $startingPrice = $item['StartingPrice'];
        
        // Nếu chưa có ai đấu giá, dùng StartingPrice
        $basePrice = ($currentPrice > 0 && $currentPrice > $startingPrice) ? $currentPrice : $startingPrice;
        
        // Lấy tất cả auto bids đang active, sắp xếp theo MaxBid giảm dần
        $sql = "SELECT * FROM auto_bids 
                WHERE ItemID = $itemId AND IsActive = 1 
                ORDER BY MaxBid DESC, CreatedAt ASC";
        $result = mysqli_query($this->db, $sql);
        
        if (mysqli_num_rows($result) == 0) {
            return; // Không có auto bid nào
        }
        
        $autoBids = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $autoBids[] = $row;
        }
        
        // Lấy auto bid cao nhất
        $highestAutoBid = $autoBids[0];
        
        // Kiểm tra xem có auto bid thứ 2 không
        if (count($autoBids) > 1) {
            $secondAutoBid = $autoBids[1];
            
            // Nếu auto bid cao nhất > auto bid thứ 2
            if ($highestAutoBid['MaxBid'] > $secondAutoBid['MaxBid']) {
                // Đặt giá = MaxBid của người thứ 2 + 100,000
                $newBid = $secondAutoBid['MaxBid'] + 100000;
                
                // Nhưng không vượt quá MaxBid của người cao nhất
                if ($newBid > $highestAutoBid['MaxBid']) {
                    $newBid = $highestAutoBid['MaxBid'];
                }
                
                // Chỉ đặt giá nếu cao hơn giá hiện tại
                if ($newBid > $currentPrice) {
                    $this->placeBid($itemId, $highestAutoBid['UserID'], $newBid, true, $highestAutoBid['AutoBidID']);
                    
                    // Thông báo cho người thua (người thứ 2)
                    $this->notifyOutbid($secondAutoBid['UserID'], $itemId, $newBid);
                }
            }
        } else {
            // Chỉ có 1 auto bid, đặt giá = BasePrice + 100,000
            $newBid = $basePrice + 100000;
            
            // Không vượt quá MaxBid
            if ($newBid > $highestAutoBid['MaxBid']) {
                $newBid = $highestAutoBid['MaxBid'];
            }
            
            // Chỉ đặt giá nếu cao hơn giá hiện tại
            if ($newBid > $currentPrice) {
                $this->placeBid($itemId, $highestAutoBid['UserID'], $newBid, true, $highestAutoBid['AutoBidID']);
            }
        }
        
        // Kiểm tra và thông báo cho những người bị outbid
        $this->checkAndNotifyOutbid($itemId, $currentPrice);
    }
    
    /**
     * Kiểm tra và thông báo cho users bị outbid
     */
    private function checkAndNotifyOutbid($itemId, $newPrice) {
        // Lấy tất cả auto bids bị outbid (MaxBid < giá hiện tại)
        $sql = "SELECT ab.*, u.email, u.Username 
                FROM auto_bids ab
                JOIN user u ON ab.UserID = u.UserID
                WHERE ab.ItemID = $itemId 
                AND ab.IsActive = 1 
                AND ab.MaxBid < $newPrice";
        $result = mysqli_query($this->db, $sql);
        
        while ($row = mysqli_fetch_assoc($result)) {
            $this->notifyOutbid($row['UserID'], $itemId, $newPrice);
        }
    }
    
    /**
     * Gửi thông báo khi bị outbid
     */
    private function notifyOutbid($userId, $itemId, $currentPrice) {
        // Lấy thông tin item
        $sql = "SELECT ItemName FROM item WHERE ItemID = $itemId";
        $result = mysqli_query($this->db, $sql);
        $item = mysqli_fetch_assoc($result);
        
        // Lấy thông tin user
        $sql = "SELECT email, Username FROM user WHERE UserID = $userId";
        $result = mysqli_query($this->db, $sql);
        $user = mysqli_fetch_assoc($result);
        
        // Lưu notification vào database (nếu có bảng notifications)
        $message = "Có người đấu giá cao hơn giá tối đa của bạn cho sản phẩm: {$item['ItemName']}. Giá hiện tại: " . number_format($currentPrice) . "đ";
        
        // TODO: Gửi email nếu cần
        // $this->sendEmail($user['email'], "Thông báo đấu giá", $message);
        
        // Log vào history
        $sql = "INSERT INTO auto_bid_history (AutoBidID, ItemID, UserID, BidAmount, Action) 
                SELECT AutoBidID, ItemID, UserID, $currentPrice, 'outbid'
                FROM auto_bids 
                WHERE ItemID = $itemId AND UserID = $userId AND IsActive = 1
                LIMIT 1";
        mysqli_query($this->db, $sql);
    }
    
    /**
     * Đặt giá (tự động hoặc thủ công)
     */
    private function placeBid($itemId, $userId, $bidAmount, $isAuto = false, $autoBidId = null) {
        // Cập nhật CurrentPrice của item
        $sql = "UPDATE item SET CurrentPrice = $bidAmount WHERE ItemID = $itemId";
        mysqli_query($this->db, $sql);
        
        // Thêm vào bảng bids
        $isAutoInt = $isAuto ? 1 : 0;
        $sql = "INSERT INTO bids (ItemID, BidderID, BidAmount, IsAutoBid) 
                VALUES ($itemId, $userId, $bidAmount, $isAutoInt)";
        mysqli_query($this->db, $sql);
        
        // Cập nhật CurrentBid trong auto_bids
        if ($autoBidId) {
            $sql = "UPDATE auto_bids SET CurrentBid = $bidAmount WHERE AutoBidID = $autoBidId";
            mysqli_query($this->db, $sql);
            
            // Log history
            $this->logHistory($autoBidId, $itemId, $userId, $bidAmount, 'auto_bid');
        }
        
        return true;
    }
    
    /**
     * Hủy auto bid
     */
    public function cancelAutoBid($autoBidId, $userId) {
        // Kiểm tra quyền sở hữu
        $sql = "SELECT * FROM auto_bids WHERE AutoBidID = $autoBidId AND UserID = $userId";
        $result = mysqli_query($this->db, $sql);
        
        if (mysqli_num_rows($result) == 0) {
            return ['success' => false, 'message' => 'Không tìm thấy auto bid'];
        }
        
        // Hủy auto bid
        $sql = "UPDATE auto_bids SET IsActive = 0 WHERE AutoBidID = $autoBidId";
        mysqli_query($this->db, $sql);
        
        $autoBid = mysqli_fetch_assoc($result);
        $this->logHistory($autoBidId, $autoBid['ItemID'], $userId, 0, 'cancelled');
        
        return ['success' => true, 'message' => 'Đã hủy đấu giá tự động'];
    }
    
    /**
     * Lấy danh sách auto bids của user
     */
    public function getUserAutoBids($userId) {
        $sql = "SELECT ab.*, i.ItemName, i.CurrentPrice, i.EndTime, i.PhotosID
                FROM auto_bids ab
                JOIN item i ON ab.ItemID = i.ItemID
                WHERE ab.UserID = $userId AND ab.IsActive = 1
                ORDER BY ab.CreatedAt DESC";
        
        $result = mysqli_query($this->db, $sql);
        $autoBids = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            // Kiểm tra xem user có đang thắng không
            $sql2 = "SELECT BidderID FROM bids WHERE ItemID = {$row['ItemID']} 
                     ORDER BY BidAmount DESC LIMIT 1";
            $result2 = mysqli_query($this->db, $sql2);
            $lastBid = mysqli_fetch_assoc($result2);
            
            $row['IsWinning'] = ($lastBid && $lastBid['BidderID'] == $userId);
            $row['IsEnded'] = (strtotime($row['EndTime']) <= time());
            
            $autoBids[] = $row;
        }
        
        return $autoBids;
    }
    
    /**
     * Log history
     */
    private function logHistory($autoBidId, $itemId, $userId, $bidAmount, $action) {
        $sql = "INSERT INTO auto_bid_history (AutoBidID, ItemID, UserID, BidAmount, Action) 
                VALUES ($autoBidId, $itemId, $userId, $bidAmount, '$action')";
        mysqli_query($this->db, $sql);
    }
    
    /**
     * Kiểm tra và xử lý khi có bid thủ công mới
     */
    public function handleManualBid($itemId, $userId, $bidAmount) {
        // Lưu bid thủ công
        $this->placeBid($itemId, $userId, $bidAmount, false);
        
        // Trigger auto bids
        $this->processAutoBid($itemId);
        
        return true;
    }
}
?>
