-- ============================================================
-- PawsHome - Pet Adoption Management System
-- Database: pawshome
-- ============================================================

CREATE DATABASE IF NOT EXISTS `pawshome` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pawshome`;

-- ============================================================
-- Table: admins
-- ============================================================
CREATE TABLE `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: users
-- ============================================================
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: pets
-- ============================================================
CREATE TABLE `pets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `breed` VARCHAR(100) NOT NULL,
  `age` DECIMAL(4,1) NOT NULL COMMENT 'Age in years',
  `gender` ENUM('Male','Female') NOT NULL,
  `category` ENUM('Dog','Cat','Bird','Rabbit','Fish','Hamster','Other') NOT NULL,
  `description` TEXT DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT 'default.jpg',
  `vaccination_status` ENUM('Vaccinated','Not Vaccinated','Partially Vaccinated') DEFAULT 'Not Vaccinated',
  `adoption_status` ENUM('Available','Pending','Adopted') DEFAULT 'Available',
  `is_featured` TINYINT(1) DEFAULT 0,
  `views` INT UNSIGNED DEFAULT 0,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`created_by`) REFERENCES `admins`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: adoption_requests
-- ============================================================
CREATE TABLE `adoption_requests` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `pet_id` INT UNSIGNED NOT NULL,
  `message` TEXT DEFAULT NULL,
  `living_situation` VARCHAR(100) DEFAULT NULL,
  `has_other_pets` TINYINT(1) DEFAULT 0,
  `has_children` TINYINT(1) DEFAULT 0,
  `status` ENUM('Pending','Approved','Rejected','Completed') DEFAULT 'Pending',
  `admin_notes` TEXT DEFAULT NULL,
  `reviewed_by` INT UNSIGNED DEFAULT NULL,
  `reviewed_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`pet_id`) REFERENCES `pets`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`reviewed_by`) REFERENCES `admins`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: favorites
-- ============================================================
CREATE TABLE `favorites` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `pet_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_favorite` (`user_id`, `pet_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`pet_id`) REFERENCES `pets`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: contacts
-- ============================================================
CREATE TABLE `contacts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `subject` VARCHAR(200) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Default Admin Account
-- Password: admin123
-- ============================================================
INSERT INTO `admins` (`name`, `email`, `password`) VALUES
('Super Admin', 'admin@pawshome.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================================
-- Sample Pets Data
-- ============================================================
INSERT INTO `pets` (`name`, `breed`, `age`, `gender`, `category`, `description`, `vaccination_status`, `adoption_status`, `is_featured`) VALUES
('Buddy', 'Golden Retriever', 2.0, 'Male', 'Dog', 'Buddy is a playful and friendly Golden Retriever who loves outdoor activities and cuddles. He gets along well with children and other dogs.', 'Vaccinated', 'Available', 1),
('Luna', 'Siamese', 1.5, 'Female', 'Cat', 'Luna is an elegant Siamese cat with striking blue eyes. She is affectionate, vocal, and loves to be the center of attention.', 'Vaccinated', 'Available', 1),
('Max', 'Labrador', 3.0, 'Male', 'Dog', 'Max is a gentle giant who loves everyone he meets. He is great with families and has basic training.', 'Vaccinated', 'Pending', 0),
('Bella', 'Persian', 2.5, 'Female', 'Cat', 'Bella is a fluffy Persian cat who enjoys a quiet indoor lifestyle. She loves being pampered and groomed.', 'Partially Vaccinated', 'Available', 1),
('Charlie', 'Cockatiel', 1.0, 'Male', 'Bird', 'Charlie is a charming Cockatiel who can whistle tunes and loves social interaction. Great for first-time bird owners.', 'Not Vaccinated', 'Available', 0),
('Daisy', 'Holland Lop', 1.0, 'Female', 'Rabbit', 'Daisy is an adorable Holland Lop rabbit who is very gentle and loves to be held. Perfect apartment pet.', 'Not Vaccinated', 'Available', 0),
('Rocky', 'German Shepherd', 4.0, 'Male', 'Dog', 'Rocky is a loyal and intelligent German Shepherd with advanced training. He needs an experienced dog owner.', 'Vaccinated', 'Available', 1),
('Mochi', 'Scottish Fold', 2.0, 'Female', 'Cat', 'Mochi is a curious Scottish Fold with round eyes and folded ears. She is playful yet calm and adapts well.', 'Vaccinated', 'Adopted', 0);

-- ============================================================
-- Sample Users
-- Password: user123
-- ============================================================
INSERT INTO `users` (`name`, `email`, `password`, `phone`) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09123456789'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09987654321');
