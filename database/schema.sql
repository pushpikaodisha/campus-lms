CREATE DATABASE IF NOT EXISTS `campus_lms`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `campus_lms`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `courses` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(20) NOT NULL UNIQUE,
    `title` VARCHAR(120) NOT NULL,
    `duration` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `students` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nic` VARCHAR(20) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `address` TEXT NOT NULL,
    `telephone` VARCHAR(20) NOT NULL,
    `course` VARCHAR(100) NOT NULL,
    `user_id` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_students_user`
      FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notices` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(160) NOT NULL,
    `body` TEXT NOT NULL,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_notices_user`
      FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `courses` (`code`, `title`, `duration`) VALUES
  ('CS-101', 'BSc Computer Science', '3 Years'),
  ('SE-102', 'Software Engineering', '3 Years'),
  ('BM-103', 'Business Management', '2 Years')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- Default admin user (username: admin, password: password)
INSERT INTO `users` (`username`, `password`, `role`)
SELECT 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `username` = 'admin');

-- Demo student accounts (password for all demo accounts: password)
INSERT IGNORE INTO `users` (`username`, `password`, `role`) VALUES
  ('kavindu.p', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
  ('amaya.s', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
  ('nimesh.r', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
  ('tharushi.k', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
  ('dinuka.m', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
  ('ishara.w', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student');

INSERT IGNORE INTO `students` (`nic`, `name`, `address`, `telephone`, `course`, `user_id`)
SELECT '200012345678', 'Kavindu Perera', '42 Lake Road, Colombo 02', '+1-555-0101', 'BSc Computer Science', id FROM `users` WHERE `username` = 'kavindu.p'
UNION ALL
SELECT '200123456789', 'Amaya Silva', '18 Park Avenue, Kandy', '+1-555-0102', 'Software Engineering', id FROM `users` WHERE `username` = 'amaya.s'
UNION ALL
SELECT '199934567890', 'Nimesh Rajapaksha', '75 Hill Street, Galle', '+1-555-0103', 'BSc Computer Science', id FROM `users` WHERE `username` = 'nimesh.r'
UNION ALL
SELECT '200245678901', 'Tharushi Karunarathna', '91 Main Street, Negombo', '+1-555-0104', 'Business Management', id FROM `users` WHERE `username` = 'tharushi.k'
UNION ALL
SELECT '200056789012', 'Dinuka Mendis', '12 Temple Road, Matara', '+1-555-0105', 'Software Engineering', id FROM `users` WHERE `username` = 'dinuka.m'
UNION ALL
SELECT '200167890123', 'Ishara Wijesinghe', '55 Station Road, Kurunegala', '+1-555-0106', 'Business Management', id FROM `users` WHERE `username` = 'ishara.w';

INSERT INTO `notices` (`title`, `body`, `created_by`)
SELECT 'Semester Registration Open', 'Course enrollment and timetable selection for the upcoming semester are now open through the student portal.', id
FROM `users` WHERE `username` = 'admin' AND NOT EXISTS (SELECT 1 FROM `notices` WHERE `title` = 'Semester Registration Open');

INSERT INTO `notices` (`title`, `body`, `created_by`)
SELECT 'Midterm Examination Timetable', 'Midterm assessments begin on the 15th of next month. Please verify your NIC and course details on your profile.', id
FROM `users` WHERE `username` = 'admin' AND NOT EXISTS (SELECT 1 FROM `notices` WHERE `title` = 'Midterm Examination Timetable');

INSERT INTO `notices` (`title`, `body`, `created_by`)
SELECT 'Campus Library Extended Hours', 'The main study hall and digital lab will remain open until 9:00 PM on weekdays during project submission week.', id
FROM `users` WHERE `username` = 'admin' AND NOT EXISTS (SELECT 1 FROM `notices` WHERE `title` = 'Campus Library Extended Hours');
