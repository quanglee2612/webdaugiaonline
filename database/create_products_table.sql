-- Tạo bảng products để thay thế bảng item
CREATE TABLE `products` (
  `ProductID` int(10) NOT NULL AUTO_INCREMENT,
  `ProductName` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `UserID` int(10) NOT NULL,
  `StartPrice` decimal(15,2) NOT NULL,
  `ExpectedPrice` decimal(15,2) DEFAULT NULL,
  `CurrentPrice` decimal(15,2) DEFAULT NULL,
  `Image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CategoryID` int(10) NOT NULL,
  `StartDate` datetime NOT NULL,
  `EndDate` datetime NOT NULL,
  `CreateDate` datetime DEFAULT CURRENT_TIMESTAMP,
  `Status` enum('active','ended','pending') DEFAULT 'pending',
  PRIMARY KEY (`ProductID`),
  KEY `UserID` (`UserID`),
  KEY `CategoryID` (`CategoryID`),
  FOREIGN KEY (`CategoryID`) REFERENCES `category` (`CategoryID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tạo bảng bids với cấu trúc phù hợp
CREATE TABLE IF NOT EXISTS `bids` (
  `BidID` int(10) NOT NULL AUTO_INCREMENT,
  `ProductID` int(10) NOT NULL,
  `UserID` int(10) NOT NULL,
  `BidPrice` decimal(15,2) NOT NULL,
  `BidDate` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`BidID`),
  KEY `ProductID` (`ProductID`),
  KEY `UserID` (`UserID`),
  FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Chuyển dữ liệu từ bảng item sang products (nếu cần)
-- INSERT INTO products (ProductID, ProductName, UserID, StartPrice, ExpectedPrice, CurrentPrice, Image, Description, CategoryID, StartDate, EndDate)
-- SELECT ItemID, ItemName, SellerID, StartingPrice, ExpectedPrice, CurrentPrice, PhotosID, Description, CategoryID, 
--        NOW() as StartDate, EndTime as EndDate
-- FROM item;