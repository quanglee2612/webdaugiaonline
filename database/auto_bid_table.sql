-- Bảng lưu trữ đấu giá tự động
CREATE TABLE IF NOT EXISTS auto_bids (
    AutoBidID INT PRIMARY KEY AUTO_INCREMENT,
    ItemID INT NOT NULL,
    UserID INT NOT NULL,
    MaxBid DECIMAL(15,2) NOT NULL,
    CurrentBid DECIMAL(15,2) DEFAULT 0,
    IsActive BOOLEAN DEFAULT 1,
    CreatedAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    UpdatedAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ItemID) REFERENCES item(ItemID) ON DELETE CASCADE,
    FOREIGN KEY (UserID) REFERENCES user(UserID) ON DELETE CASCADE,
    INDEX idx_item_active (ItemID, IsActive),
    INDEX idx_user_active (UserID, IsActive)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng lịch sử auto bid (để tracking)
CREATE TABLE IF NOT EXISTS auto_bid_history (
    HistoryID INT PRIMARY KEY AUTO_INCREMENT,
    AutoBidID INT NOT NULL,
    ItemID INT NOT NULL,
    UserID INT NOT NULL,
    BidAmount DECIMAL(15,2) NOT NULL,
    Action VARCHAR(50) NOT NULL, -- 'auto_bid', 'outbid', 'won', 'lost'
    CreatedAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (AutoBidID) REFERENCES auto_bids(AutoBidID) ON DELETE CASCADE,
    INDEX idx_autobid (AutoBidID),
    INDEX idx_item (ItemID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Thêm cột để đánh dấu bid tự động trong bảng bids
ALTER TABLE bids ADD COLUMN IsAutoBid BOOLEAN DEFAULT 0 AFTER BidAmount;
