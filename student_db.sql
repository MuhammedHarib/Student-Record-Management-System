-- ============================================================
-- Student Record Management System - Database
-- Web Engineering Lab Assignment (BSCS)
-- ============================================================
CREATE DATABASE IF NOT EXISTS `student_db`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `student_db`;
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) NOT NULL UNIQUE,
  `department` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `students` (`name`,`email`,`department`) VALUES
  ('Ali Hassan',   'ali.hassan@university.edu',   'Computer Science'),
  ('Sara Ahmed',   'sara.ahmed@university.edu',   'Software Engineering'),
  ('Usman Malik',  'usman.malik@university.edu',  'Information Technology'),
  ('Fatima Noor',  'fatima.noor@university.edu',  'Cybersecurity'),
  ('Bilal Tariq',  'bilal.tariq@university.edu',  'Computer Science'),
  ('Zainab Iqbal', 'zainab.iqbal@university.edu', 'Data Science'),
  ('Hamza Raza',   'hamza.raza@university.edu',   'Artificial Intelligence'),
  ('Ayesha Khan',  'ayesha.khan@university.edu',  'Software Engineering');