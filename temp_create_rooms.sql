CREATE TABLE `rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `block` varchar(50) NOT NULL,
  `floor` int(11) NOT NULL,
  `room_number` varchar(20) NOT NULL,
  `capacity` int(11) NOT NULL,
  `occupancy` int(11) DEFAULT 0,
  `type` enum('AC','Non-AC') DEFAULT 'Non-AC',
  `price_per_month` decimal(10,2) NOT NULL,
  `status` enum('available','full','maintenance') DEFAULT 'available',
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `room_identifier` (`block`,`room_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
