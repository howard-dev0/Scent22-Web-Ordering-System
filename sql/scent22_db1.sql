-- --------------------------------------------------------
-- Scent 22 Master System Backup
-- Generated: 2026-03-22 20:17:13
-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS=0;



DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `audit_logs` VALUES("1","1","System Backup Downloaded",NULL,NULL,"2026-03-23 03:13:46");
INSERT INTO `audit_logs` VALUES("2","1","System Settings Updated","Modified global site configurations",NULL,"2026-03-23 03:16:17");
INSERT INTO `audit_logs` VALUES("3","1","System Settings Updated","Modified global site configurations",NULL,"2026-03-23 03:16:39");



DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_cart_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `customers` VALUES("1","Howard","edu.howardbrinio@gmail.com","$2y$10$BA7Ji7vstRqqGqWY8x9fD.9rdm7rWeAjb.Sn/Yt4whFpMmBBvgxE6",NULL,NULL,"2026-03-22 18:40:45");



DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price_at_purchase` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_item_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL DEFAULT 'Cash on Delivery',
  `status` enum('pending','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `fk_order_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




DROP TABLE IF EXISTS `payment_gateways`;
CREATE TABLE `payment_gateways` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `gateway_name` varchar(50) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `api_key` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `payment_gateways` VALUES("1","Cash on Delivery","1",NULL);
INSERT INTO `payment_gateways` VALUES("2","GCash (API)","0",NULL);
INSERT INTO `payment_gateways` VALUES("3","Maya (API)","0",NULL);
INSERT INTO `payment_gateways` VALUES("4","PayPal","0",NULL);



DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category` enum('men','women','unisex') NOT NULL,
  `scent_profile` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) NOT NULL DEFAULT 'default.jpg',
  `stock` int(11) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_recommended` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `products` VALUES("1","Eclat Pour Homme","men","Citus, Violet, Cedar, Musk","250.00","m001.png","8","0","1","2026-03-22 18:29:50");
INSERT INTO `products` VALUES("2","Cloud","women","Sweet, Latonic, Vanilla, Coconut","250.00","w001.png","30","0","1","2026-03-22 18:29:50");
INSERT INTO `products` VALUES("3","Dior Sauvage","men","Bergamot, Pepper, Lavander, Woody","250.00","m002.png","15","0","0","2026-03-22 18:29:50");
INSERT INTO `products` VALUES("4","Baccarat Rouge 540","unisex","Saffron, Jasmine, Amberwood, Cedar","300.00","u001.png","20","0","1","2026-03-22 18:29:50");
INSERT INTO `products` VALUES("5","Creed Aventus","men","Pineapple, Birtch, Oakmoss, Musk","200.00","m003.png","40","0","1","2026-03-22 18:29:50");
INSERT INTO `products` VALUES("6","Acqua Di Gio","men","Sea, Lime, Jasmine, Cedar, Musk","200.00","m004.png","40","0","0","2026-03-22 18:29:50");
INSERT INTO `products` VALUES("7","Ysl Libre","women","Lavender, Orange blossom, Vanilla","200.00","w004.png","40","0","0","2026-03-22 18:29:50");
INSERT INTO `products` VALUES("8","Bvlgari Aqva","men","Mandarin, Seaweed, Mineral Amber","200.00","m006f.svg","40","1","0","2026-03-22 18:29:50");
INSERT INTO `products` VALUES("9","Vs Bombshell","women","Passionfruit, Grapefruit, Peony Orchid","200.00","w005.png","40","1","0","2026-03-22 18:29:50");
INSERT INTO `products` VALUES("10","Ysl Black Opium","women","Coffee, Vanilla, Pear, Orange blossom","200.00","w008.png","40","1","0","2026-03-22 18:29:50");



DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text NOT NULL,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `site_settings` VALUES("contact_email","info.scent22@gmail.com");
INSERT INTO `site_settings` VALUES("maintenance_mode","0");
INSERT INTO `site_settings` VALUES("site_name","Scent 22");
INSERT INTO `site_settings` VALUES("tax_rate","0.12");



DROP TABLE IF EXISTS `staff`;
CREATE TABLE `staff` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','super_admin') NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `staff` VALUES("1","Howard","super.howardbrinio@gmail.com","admin123","super_admin","2026-03-22 20:39:19");
INSERT INTO `staff` VALUES("2","Howard","admin.howardbrinio@gmail.com","admin123","admin","2026-03-22 20:39:19");

SET FOREIGN_KEY_CHECKS=1;
