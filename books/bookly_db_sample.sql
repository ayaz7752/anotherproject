-- --------------------------------------------------------
-- Database: `bookly_db`
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `bookly_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `bookly_db`;

-- --------------------------------------------------------
-- Table: `users`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: `books`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `books` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `author` VARCHAR(150) NOT NULL,
  `filename` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `books_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: `memberships`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `memberships` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `plan_date` DATE NOT NULL,
  `bank` VARCHAR(150) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `memberships_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: `deliveries`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `deliveries` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `book_name` VARCHAR(200) NOT NULL,
  `format` ENUM('Hardcopy','Softcopy','CD') NOT NULL,
  `address` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `deliveries_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Demo user
-- --------------------------------------------------------
INSERT INTO `users` (`name`, `email`, `password`) VALUES
('Demo User', 'demo@example.com', '$2y$10$h1z6WfOBE1y7smM2JbXuxO9v8klc99m5.F4Hvu/2EDdZ9w3ksG98m'); 
-- Password: demo123

-- --------------------------------------------------------
-- Sample Books
-- --------------------------------------------------------
INSERT INTO `books` (`user_id`, `title`, `author`, `filename`) VALUES
(1, 'The Golden Journey', 'A. Rehman', 'golden_journey.pdf'),
(1, 'Mystery of the Stars', 'N. Khan', 'mystery_stars.pdf'),
(1, 'Ocean of Dreams', 'M. Ali', 'ocean_dreams.pdf'),
(1, 'Silent River', 'H. Fatima', 'silent_river.pdf'),
(1, 'Crimson Tales', 'Z. Ahmed', 'crimson_tales.pdf');
