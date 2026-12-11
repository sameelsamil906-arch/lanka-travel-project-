-- Back up the database before running this one-time migration.
-- Removes payment/refund and GPS storage while preserving existing bookings.

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `refunds`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `gps_locations`;
SET FOREIGN_KEY_CHECKS = 1;

UPDATE `bookings`
SET `booking_type` = 'seat'
WHERE `booking_type` <> 'seat';

ALTER TABLE `bookings`
  DROP INDEX `idx_bookings_payment`,
  DROP COLUMN `payment_status`,
  DROP COLUMN `pickup_address`,
  DROP COLUMN `drop_address`,
  MODIFY COLUMN `booking_type` ENUM('seat') NOT NULL DEFAULT 'seat';

UPDATE `complaints`
SET `category` = 'other'
WHERE `category` = 'payment';

ALTER TABLE `complaints`
  MODIFY COLUMN `category` ENUM('booking','vehicle','driver','service','other') NOT NULL DEFAULT 'other';

DELETE FROM `system_settings`
WHERE `setting_key` LIKE 'payhere_%';
