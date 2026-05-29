SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin', 'user') DEFAULT 'user' COMMENT 'Phân quyền Middleware: admin quản trị, user đặt phòng',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Thêm dữ liệu mẫu tài khoản hệ thống
INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `email`, `role`) VALUES
(1, 'Quang', 'password123', 'Nguyễn Văn Quang', 'quang@gmail.com', 'admin'),
(2, 'Nhu', 'password123', 'Hoàng Nhu Lê', 'nhule@gmail.com', 'user'),
(3, 'Dien', 'password123', 'Trần Văn Điện', 'dien@gmail.com', 'user'),
(4, 'Minh', 'password123', 'Vũ Bình Minh', 'minh@gmail.com', 'user'),
(5, 'Thanh', 'password123', 'Nguyễn Chí Thanh', 'thanh@gmail.com', 'user');

CREATE TABLE `homestays` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL COMMENT 'Đường dẫn ảnh đại diện homestay',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `homestays` (`id`, `name`, `address`, `description`, `image_url`) VALUES
(1, 'HaLong Bay View Homestay', 'Bãi Cháy, Hạ Long', 'Homestay view biển siêu đẹp, thoáng mát, đầy đủ tiện nghi.', 'uploads/homestay1.png'),
(2, 'DaLat Valley Dream', 'Phường 3, Đà Lạt', 'Nằm giữa đồi thông mộng mơ, không khí trong lành, lãng mạn.', 'uploads/homestay2.png'),
(3, 'Hanoi Old Quarter House', 'Hoàn Kiếm, Hà Nội', 'Phong cách cổ kính mang đậm dấu ấn ngay trung tâm phố cổ.', 'uploads/homestay3.png');

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `homestay_id` int(11) NOT NULL,
  `room_number` varchar(50) NOT NULL COMMENT 'Tên phòng / Số phòng',
  `price_per_night` decimal(10,2) NOT NULL COMMENT 'Giá tiền một đêm',
  `max_guests` int(11) DEFAULT 2 COMMENT 'Số lượng khách tối đa',
  `status` enum('available', 'maintenance') DEFAULT 'available' COMMENT 'Trạng thái phòng',
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_rooms_homestays` FOREIGN KEY (`homestay_id`) REFERENCES `homestays` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `rooms` (`id`, `homestay_id`, `room_number`, `price_per_night`, `max_guests`, `status`) VALUES
(1, 1, 'Room 101 (Deluxe View)', 1200000.00, 2, 'available'),
(2, 1, 'Room 102 (Family Suite)', 2000000.00, 4, 'available'),
(3, 2, 'Villa Room Bungalow A', 1500000.00, 2, 'available'),
(4, 3, 'Phòng Gác Mái Cổ Điển', 800000.00, 2, 'available');

CREATE TABLE `amenities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT 'Tên tiện nghi (wifi, hồ bơi, điều hòa...)',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `amenities` (`id`, `name`) VALUES
(1, 'Wifi'),
(2, 'Hồ bơi'),
(3, 'Điều hòa'),
(4, 'Bếp nấu ăn'),
(5, 'Máy giặt');

CREATE TABLE `room_amenities` (
  `room_id` int(11) NOT NULL,
  `amenity_id` int(11) NOT NULL,
  PRIMARY KEY (`room_id`, `amenity_id`),
  CONSTRAINT `fk_ra_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ra_amenity` FOREIGN KEY (`amenity_id`) REFERENCES `amenities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `room_amenities` (`room_id`, `amenity_id`) VALUES
(1, 1), (1, 3),
(2, 1), (2, 2), (2, 3), (2, 4),
(3, 1), (3, 4), (3, 5);

CREATE TABLE `vouchers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Số tiền giảm giá thẳng vào đơn',
  `expiry_date` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `vouchers` (`id`, `code`, `discount_amount`, `expiry_date`) VALUES
(1, 'GIAM200K', 200000.00, '2026-12-31'),
(2, 'WELCOME', 50000.00, '2026-08-15');

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `voucher_id` int(11) DEFAULT NULL,
  `status` enum('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_bookings_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_bookings_rooms` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_bookings_vouchers` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `bookings` (`id`, `user_id`, `room_id`, `check_in`, `check_out`, `total_price`, `voucher_id`, `status`) VALUES
(1, 2, 1, '2026-06-01', '2026-06-03', 2400000.00, NULL, 'confirmed'),
(2, 3, 2, '2026-06-10', '2026-06-12', 3800000.00, 1, 'confirmed'),
(3, 4, 3, '2026-07-05', '2026-07-06', 1500000.00, NULL, 'pending');

CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `payment_method` enum('qrcode', 'vnpay', 'cash') DEFAULT 'qrcode',
  `transaction_id` varchar(100) DEFAULT NULL COMMENT 'Mã giao dịch trả về từ cổng thanh toán VNPay',
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending', 'success', 'failed') DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_payments_bookings` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `payments` (`id`, `booking_id`, `payment_method`, `transaction_id`, `amount`, `status`, `paid_at`) VALUES
(1, 1, 'vnpay', 'VNPAY12345678', 2400000.00, 'success', '2026-05-15 08:30:00'),
(2, 2, 'qrcode', 'QR987654321', 3800000.00, 'success', '2026-05-16 14:22:10');

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `homestay_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL COMMENT 'Điểm đánh giá từ 1 đến 5 sao',
  `comment` text,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_reviews_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_homestays` FOREIGN KEY (`homestay_id`) REFERENCES `homestays` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_rating_range` CHECK (`rating` BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `reviews` (`id`, `user_id`, `homestay_id`, `rating`, `comment`) VALUES
(1, 2, 1, 5, 'Phòng ốc cực kỳ sạch sẽ, view biển ngắm hoàng hôn rất chill!'),
(2, 3, 2, 4, 'Không khí Đà Lạt tuyệt vời, homestay phục vụ chu đáo mến khách.');

CREATE TABLE `wishlists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `homestay_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_homestay` (`user_id`, `homestay_id`),
  CONSTRAINT `fk_wishlist_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlist_homestays` FOREIGN KEY (`homestay_id`) REFERENCES `homestays` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `wishlists` (`user_id`, `homestay_id`) VALUES
(2, 2),
(3, 1);

DELIMITER $$

CREATE PROCEDURE `sp_check_room_availability`(
    IN p_room_id INT,
    IN p_check_in DATE,
    IN p_check_out DATE
)
BEGIN
    SELECT COUNT(*) AS booking_count
    FROM bookings
    WHERE room_id = p_room_id
      AND status = 'confirmed'
      AND (
          (p_check_in BETWEEN check_in AND check_out) OR
          (p_check_out BETWEEN check_in AND check_out) OR
          (check_in BETWEEN p_check_in AND p_check_out)
      );
END$$

CREATE TRIGGER `trg_after_payment_success`
AFTER UPDATE ON `payments`
FOR EACH ROW
BEGIN
    IF NEW.status = 'success' AND OLD.status <> 'success' THEN
        UPDATE `bookings` 
        SET `status` = 'confirmed' 
        WHERE `id` = NEW.booking_id;
    END IF;
END$$

DELIMITER ;

CREATE OR REPLACE VIEW `vw_homestay_revenue` AS
SELECT 
    h.id AS homestay_id,
    h.name AS homestay_name,
    COUNT(DISTINCT b.id) AS total_bookings,
    IFNULL(SUM(p.amount), 0) AS total_revenue
FROM `homestays` h
LEFT JOIN `rooms` r ON h.id = r.homestay_id
LEFT JOIN `bookings` b ON r.id = b.room_id AND b.status = 'confirmed'
LEFT JOIN `payments` p ON b.id = p.booking_id AND p.status = 'success'
GROUP BY h.id;

COMMIT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- 1. Cập nhật lại các trạng thái của đơn đặt phòng để quản lý vận hành thời gian thực
ALTER TABLE `bookings` 
MODIFY COLUMN `status` ENUM('pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled') DEFAULT 'pending';

-- 2. Đảm bảo bảng payments có trường created_at hoặc paid_at để thống kê theo thời gian
ALTER TABLE `payments` ADD COLUMN `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP();

-- 3. Tạo VIEW nâng cao: Thống kê doanh thu theo từng tháng trong năm hiện tại (Phục vụ biểu đồ Line Chart)
CREATE OR REPLACE VIEW `vw_monthly_revenue_analytics` AS
SELECT 
    m.month AS revenue_month,
    IFNULL(SUM(p.amount), 0) AS total_revenue
FROM (
    SELECT 1 AS month UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 
    UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 
    UNION SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12
) m
LEFT JOIN `bookings` b ON MONTH(b.check_in) = m.month AND YEAR(b.check_in) = YEAR(CURRENT_DATE()) AND b.status IN ('confirmed', 'checked_in', 'checked_out')
LEFT JOIN `payments` p ON b.id = p.booking_id AND p.status = 'success'
GROUP BY m.month
ORDER BY m.month ASC;