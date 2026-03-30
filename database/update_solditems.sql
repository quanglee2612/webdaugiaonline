-- Add missing UpdatedAt timestamp column to solditems table for order management
ALTER TABLE `solditems` 
ADD COLUMN `UpdatedAt` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- Create indexes for faster queries
ALTER TABLE `solditems` ADD INDEX `idx_buyerid` (`BuyerID`);
ALTER TABLE `solditems` ADD INDEX `idx_date` (`Date`);
