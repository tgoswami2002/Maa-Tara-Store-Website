-- Database: `maatara_store`
--
CREATE DATABASE IF NOT EXISTS `maatara_store` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `maatara_store`;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admins`
--
-- NOTE: Do NOT include real credentials or default passwords in this SQL file.
-- Create admin accounts manually after deployment, or insert a hashed password placeholder like below and replace it during setup.
-- Example (commented out):
-- INSERT INTO `admins` (`id`, `username`, `password`, `email`, `role`) VALUES
-- (1, 'admin', '<hashed_password_here>', 'your-admin-email@example.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price_range` varchar(100) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--
INSERT INTO `products` (`id`, `name`, `description`, `price_range`, `image`, `category`, `created_at`) VALUES
(1, 'Clear Window Glass', 'High-quality transparent glass for residential and commercial windows. Provides excellent clarity and durability.', '₹150 - ₹500 / sq.ft.', 'uploads/products/window_glass.jpg', 'Window Glass', '2025-12-12 14:37:37'),
(2, 'Decorative Mirror Glass', 'Beautifully crafted mirror glass with elegant designs and patterns. Perfect for interior decoration.', '₹300 - ₹1000 / sq.ft.', 'uploads/products/mirror_glass.jpg', 'Mirror Glass', '2025-12-12 14:37:37'),
(3, 'Frosted Designer Glass', 'Privacy glass with a frosted finish. Ideal for bathrooms, offices, and partitions.', '₹250 - ₹700 / sq.ft.', 'uploads/products/designer_glass.jpg', 'Designer Glass', '2025-12-12 14:37:37'),
(4, 'Laminated Safety Door', 'Reinforced glass door with a laminated layer for enhanced safety and security.', '₹5000 - ₹25000 / piece', 'uploads/products/glass_door.jpg', 'Doors', '2025-12-12 14:37:37'),
(5, 'UPVC Window Frame', 'Durable and weather-resistant UPVC frames for windows. Available in various colors and designs.', '₹400 - ₹1200 / r.ft.', 'uploads/products/upvc_frame.jpg', 'Frames', '2025-12-12 14:37:37'),
(6, '12mm Toughened Glass', 'Heat-strengthened toughened glass for use in tables, shelves, and facades. Highly resistant to impact.', '₹450 - ₹900 / sq.ft.', 'uploads/products/toughened_glass.jpg', 'Toughened Glass', '2025-12-12 14:37:37'),
(7, 'Frameless Shower Enclosure', 'Modern and stylish frameless shower glass partition. Creates a spacious and luxurious feel.', '₹8000 - ₹30000 / set', 'uploads/products/shower_glass.jpg', 'Shower Glass', '2025-12-12 14:37:37'),
(8, 'Stainless Steel Handles', 'A wide range of stainless steel handles, knobs, and hinges for doors and cabinets.', '₹200 - ₹2000 / piece', 'uploads/products/hardware.jpg', 'Hardware', '2025-12-12 14:37:37');


-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT 'general',
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gallery`
--
INSERT INTO `gallery` (`id`, `image_path`, `caption`, `category`) VALUES
(1, 'uploads/gallery/shop_front.jpg', 'Our Storefront', 'Shop Photos'),
(2, 'uploads/gallery/work_sample1.jpg', 'Custom Glass Installation', 'Work Samples'),
(3, 'uploads/gallery/work_sample2.jpg', 'Designer Mirror Project', 'Work Samples'),
(4, 'uploads/gallery/before_after1.jpg', 'Window Replacement - Before', 'Before & After'),
(5, 'uploads/gallery/before_after2.jpg', 'Window Replacement - After', 'Before & After');

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `inquiry_items`
--

CREATE TABLE `inquiry_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inquiry_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `inquiry_id` (`inquiry_id`),
  KEY `product_id` (`product_id`),
  FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('site_title', 'Maa Tara Store - Glass & Hardware'),
('site_description', 'Your trusted partner for all kinds of glass and hardware solutions. We provide high-quality products and professional services.'),
('contact_email', 'bhattacharyaankush4@gmail.com'),
('contact_phone', '918617868274'),
('contact_whatsapp', '918617868274'),
('address', 'Jirat Post Office Para, Jirat, Hooghly, 712501'),
('google_map_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3684.14853046278!2d88.36389591546946!3d22.57264598518349!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a027608f4c4f3b3%3A0x44d3587b32a76f2c!2sKolkata%2C%20West%20Bengal!5e0!3m2!1sen!2sin!4v1671089909241!5m2!1sen!2sin'),
('payment_gateway_enabled', '0'),
('razorpay_key_id', ''),
('stripe_publishable_key', '');

ALTER TABLE `admins` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `gallery` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
ALTER TABLE `inquiries` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `inquiry_items` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `products` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
ALTER TABLE `site_settings` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
ALTER TABLE `users` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

COMMIT;
