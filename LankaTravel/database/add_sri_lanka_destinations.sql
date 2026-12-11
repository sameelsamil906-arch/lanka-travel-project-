SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `tourist_destinations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(80) NOT NULL,
  `district` VARCHAR(40) NOT NULL,
  `province` VARCHAR(40) NOT NULL,
  `attraction` VARCHAR(150) NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `image_file` VARCHAR(160) NOT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_tourist_destinations_slug` (`slug`),
  UNIQUE KEY `uk_tourist_destinations_district` (`district`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tourist_destinations`
  (`slug`, `district`, `province`, `attraction`, `description`, `image_file`, `is_featured`)
VALUES
  ('colombo-gangaramaya', 'Colombo', 'Western', 'Gangaramaya Temple', 'Visit a landmark Buddhist temple beside Beira Lake in the heart of Colombo.', 'colombo-gangaramaya-temple.jpg', 1),
  ('gampaha-negombo-lagoon', 'Gampaha', 'Western', 'Negombo Lagoon', 'Explore the lagoon, fishing villages and coastal wetlands near Negombo.', 'gampaha-negombo-lagoon.jpg', 0),
  ('kalutara-richmond-castle', 'Kalutara', 'Western', 'Richmond Castle', 'Discover an early twentieth-century mansion surrounded by gardens near Kalutara.', 'kalutara-richmond-castle.jpg', 0),
  ('kandy-temple-of-tooth', 'Kandy', 'Central', 'Temple of the Sacred Tooth Relic', 'Experience Kandy heritage at the lakeside temple and its historic precinct.', 'kandy-tooth-temple.jpg', 1),
  ('matale-dambulla-cave-temple', 'Matale', 'Central', 'Dambulla Cave Temple', 'See the historic cave shrines and painted interiors of the Dambulla complex.', 'matale-dambulla-cave-temple.jpg', 0),
  ('nuwara-eliya-horton-plains', 'Nuwara Eliya', 'Central', 'Horton Plains National Park', 'Walk through highland grasslands and cloud forest to the famous World''s End viewpoint.', 'nuwara-eliya-horton-plains.jpg', 1),
  ('galle-fort', 'Galle', 'Southern', 'Galle Fort', 'Walk the ramparts and streets of this historic coastal fort in southern Sri Lanka.', 'galle-galle-fort.jpg', 1),
  ('matara-dondra-lighthouse', 'Matara', 'Southern', 'Dondra Head Lighthouse', 'Visit the southernmost lighthouse and nearby coastal scenery at Dondra.', 'matara-dondra-lighthouse.jpg', 0),
  ('hambantota-bundala', 'Hambantota', 'Southern', 'Bundala National Park', 'Explore wetlands known for migratory birds and wildlife near Hambantota.', 'hambantota-bundala-national-park.jpg', 0),
  ('jaffna-fort', 'Jaffna', 'Northern', 'Jaffna Fort', 'Explore the historic fort beside Jaffna Lagoon and the northern peninsula.', 'jaffna-jaffna-fort.jpg', 1),
  ('kilinochchi-iranamadu', 'Kilinochchi', 'Northern', 'Iranamadu Tank', 'See one of the region''s major reservoirs and the surrounding dry-zone landscape.', 'kilinochchi-iranamadu-tank.jpg', 0),
  ('mannar-baobab', 'Mannar', 'Northern', 'Mannar Baobab Tree', 'Visit a notable old baobab tree on the island of Mannar.', 'mannar-baobab-tree.jpg', 0),
  ('mullaitivu-nanthi-kadal', 'Mullaitivu', 'Northern', 'Vadduvahal Bridge', 'Explore the northern coastal landscape around Vadduvahal Bridge and nearby Nanthi Kadal Lagoon.', 'mullaitivu-vadduvahal-bridge.jpg', 0),
  ('vavuniya-kandasamy-kovil', 'Vavuniya', 'Northern', 'Vavuniya Railway Station', 'See the northern rail gateway and its historic station at the centre of Vavuniya town.', 'vavuniya-railway-station.jpg', 0),
  ('trincomalee-koneswaram', 'Trincomalee', 'Eastern', 'Koneswaram Temple', 'Enjoy ocean views from the historic temple on Swami Rock in Trincomalee.', 'trincomalee-koneswaram-temple.jpg', 1),
  ('batticaloa-lighthouse', 'Batticaloa', 'Eastern', 'Batticaloa Lighthouse', 'See the coastal lighthouse and lagoon landscapes around Batticaloa.', 'batticaloa-lighthouse.jpg', 0),
  ('ampara-gal-oya', 'Ampara', 'Eastern', 'Gal Oya National Park', 'Explore the reservoirs, forests and wildlife of the Gal Oya region.', 'ampara-gal-oya-national-park.jpg', 0),
  ('kurunegala-yapahuwa', 'Kurunegala', 'North Western', 'Yapahuwa Rock Fortress', 'Climb to the ruins of a medieval capital set on a dramatic granite outcrop.', 'kurunegala-yapahuwa-rock-fortress.jpg', 0),
  ('puttalam-kalpitiya', 'Puttalam', 'North Western', 'Kalpitiya Lagoon', 'Enjoy the coast, lagoon and peninsula landscapes around Kalpitiya.', 'puttalam-kalpitiya-lagoon.jpg', 0),
  ('anuradhapura-ruwanwelisaya', 'Anuradhapura', 'North Central', 'Ruwanwelisaya', 'Visit the great white stupa in the sacred ancient city of Anuradhapura.', 'anuradhapura-ruwanwelisaya.jpg', 1),
  ('polonnaruwa-vatadage', 'Polonnaruwa', 'North Central', 'Polonnaruwa Vatadage', 'Explore the carved stone shrine at the heart of the ancient Polonnaruwa city.', 'polonnaruwa-vatadage.jpg', 0),
  ('badulla-nine-arch-bridge', 'Badulla', 'Uva', 'Nine Arch Bridge', 'See the famous railway viaduct surrounded by the green hills of Ella.', 'badulla-nine-arch-bridge.jpg', 1),
  ('monaragala-maligawila', 'Monaragala', 'Uva', 'Maligawila Buddha Statue', 'Visit the monumental standing Buddha statue in the Monaragala District.', 'monaragala-maligawila-buddha.jpg', 0),
  ('ratnapura-bopath-ella', 'Ratnapura', 'Sabaragamuwa', 'Bopath Ella Falls', 'Enjoy the waterfall and rainforest scenery near Kuruwita in Ratnapura District.', 'ratnapura-bopath-ella.jpg', 0),
  ('kegalle-pinnawala', 'Kegalle', 'Sabaragamuwa', 'Pinnawala Elephant Orphanage', 'Plan a visit to the well-known elephant care centre in Kegalle District.', 'kegalle-pinnawala-elephants.jpg', 0)
ON DUPLICATE KEY UPDATE
  `province` = VALUES(`province`),
  `attraction` = VALUES(`attraction`),
  `description` = VALUES(`description`),
  `image_file` = VALUES(`image_file`),
  `is_featured` = VALUES(`is_featured`),
  `is_active` = 1;
