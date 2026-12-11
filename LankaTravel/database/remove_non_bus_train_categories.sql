-- Back up the database before running this migration.
-- Permanently removes data outside the supported Bus/Train categories.

DROP TEMPORARY TABLE IF EXISTS `cleanup_category_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_vehicle_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_route_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_schedule_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_trip_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_booking_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_seat_ids`;

CREATE TEMPORARY TABLE `cleanup_category_ids` (
  `id` INT UNSIGNED NOT NULL PRIMARY KEY
) ENGINE=MEMORY;
INSERT INTO `cleanup_category_ids` (`id`)
SELECT `id` FROM `transport_categories`
WHERE `slug` NOT IN ('bus', 'train');

CREATE TEMPORARY TABLE `cleanup_vehicle_ids` (
  `id` BIGINT UNSIGNED NOT NULL PRIMARY KEY
) ENGINE=MEMORY;
INSERT INTO `cleanup_vehicle_ids` (`id`)
SELECT `id` FROM `vehicles`
WHERE `category_id` IN (SELECT `id` FROM `cleanup_category_ids`)
   OR `type` NOT IN (
     'government_bus', 'private_bus', 'luxury_bus', 'ac_bus', 'non_ac_bus',
     'passenger_train', 'intercity_train', 'express_train'
   );

CREATE TEMPORARY TABLE `cleanup_route_ids` (
  `id` BIGINT UNSIGNED NOT NULL PRIMARY KEY
) ENGINE=MEMORY;
INSERT INTO `cleanup_route_ids` (`id`)
SELECT `id` FROM `routes`
WHERE `category_id` IN (SELECT `id` FROM `cleanup_category_ids`);

CREATE TEMPORARY TABLE `cleanup_schedule_ids` (
  `id` BIGINT UNSIGNED NOT NULL PRIMARY KEY
) ENGINE=MEMORY;
INSERT INTO `cleanup_schedule_ids` (`id`)
SELECT `id` FROM `schedules`
WHERE `vehicle_id` IN (SELECT `id` FROM `cleanup_vehicle_ids`)
   OR `route_id` IN (SELECT `id` FROM `cleanup_route_ids`);

CREATE TEMPORARY TABLE `cleanup_trip_ids` (
  `id` BIGINT UNSIGNED NOT NULL PRIMARY KEY
) ENGINE=MEMORY;
INSERT INTO `cleanup_trip_ids` (`id`)
SELECT `id` FROM `trips`
WHERE `vehicle_id` IN (SELECT `id` FROM `cleanup_vehicle_ids`)
   OR `route_id` IN (SELECT `id` FROM `cleanup_route_ids`)
   OR `schedule_id` IN (SELECT `id` FROM `cleanup_schedule_ids`);

CREATE TEMPORARY TABLE `cleanup_booking_ids` (
  `id` BIGINT UNSIGNED NOT NULL PRIMARY KEY
) ENGINE=MEMORY;
INSERT INTO `cleanup_booking_ids` (`id`)
SELECT `id` FROM `bookings`
WHERE `vehicle_id` IN (SELECT `id` FROM `cleanup_vehicle_ids`)
   OR `route_id` IN (SELECT `id` FROM `cleanup_route_ids`)
   OR `trip_id` IN (SELECT `id` FROM `cleanup_trip_ids`);

CREATE TEMPORARY TABLE `cleanup_seat_ids` (
  `id` BIGINT UNSIGNED NOT NULL PRIMARY KEY
) ENGINE=MEMORY;
INSERT INTO `cleanup_seat_ids` (`id`)
SELECT `id` FROM `seats`
WHERE `vehicle_id` IN (SELECT `id` FROM `cleanup_vehicle_ids`);

START TRANSACTION;

DELETE FROM `seat_bookings`
WHERE `trip_id` IN (SELECT `id` FROM `cleanup_trip_ids`)
   OR `seat_id` IN (SELECT `id` FROM `cleanup_seat_ids`);

DELETE FROM `booking_passengers`
WHERE `booking_id` IN (SELECT `id` FROM `cleanup_booking_ids`)
   OR `seat_id` IN (SELECT `id` FROM `cleanup_seat_ids`);

DELETE FROM `tickets`
WHERE `booking_id` IN (SELECT `id` FROM `cleanup_booking_ids`);

DELETE FROM `reviews`
WHERE `booking_id` IN (SELECT `id` FROM `cleanup_booking_ids`)
   OR `vehicle_id` IN (SELECT `id` FROM `cleanup_vehicle_ids`);

DELETE FROM `bookings`
WHERE `id` IN (SELECT `id` FROM `cleanup_booking_ids`);

DELETE FROM `trips`
WHERE `id` IN (SELECT `id` FROM `cleanup_trip_ids`);

DELETE FROM `schedules`
WHERE `id` IN (SELECT `id` FROM `cleanup_schedule_ids`);

DELETE FROM `route_stops`
WHERE `route_id` IN (SELECT `id` FROM `cleanup_route_ids`);

DELETE FROM `coaches`
WHERE `vehicle_id` IN (SELECT `id` FROM `cleanup_vehicle_ids`);

DELETE FROM `driver_vehicle_assignments`
WHERE `vehicle_id` IN (SELECT `id` FROM `cleanup_vehicle_ids`);

DELETE FROM `vehicle_documents`
WHERE `vehicle_id` IN (SELECT `id` FROM `cleanup_vehicle_ids`);

DELETE FROM `vehicle_images`
WHERE `vehicle_id` IN (SELECT `id` FROM `cleanup_vehicle_ids`);

DELETE FROM `seats`
WHERE `id` IN (SELECT `id` FROM `cleanup_seat_ids`);

DELETE FROM `vehicles`
WHERE `id` IN (SELECT `id` FROM `cleanup_vehicle_ids`);

DELETE FROM `routes`
WHERE `id` IN (SELECT `id` FROM `cleanup_route_ids`);

UPDATE `offers`
SET `category_id` = NULL
WHERE `category_id` IS NOT NULL
  AND `category_id` NOT IN (
    SELECT `id` FROM `transport_categories` WHERE `slug` IN ('bus', 'train')
  );

DELETE FROM `transport_categories`
WHERE `id` IN (SELECT `id` FROM `cleanup_category_ids`);

DELETE FROM `transport_companies`
WHERE `type` = 'taxi';

COMMIT;

ALTER TABLE `vehicles`
  MODIFY COLUMN `type` ENUM(
    'government_bus','private_bus','luxury_bus','ac_bus','non_ac_bus',
    'passenger_train','intercity_train','express_train'
  ) NOT NULL;

ALTER TABLE `transport_companies`
  MODIFY COLUMN `type` ENUM('bus','train','mixed') NOT NULL DEFAULT 'bus';

DROP TEMPORARY TABLE IF EXISTS `cleanup_category_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_vehicle_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_route_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_schedule_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_trip_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_booking_ids`;
DROP TEMPORARY TABLE IF EXISTS `cleanup_seat_ids`;
