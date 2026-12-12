-- MODULE 5 SCHEMA REFERENCE ONLY. This is NOT an exported full-database dump.
-- Prefer `php artisan migrate` / `php artisan migrate:fresh --seed` so Laravel
-- also records migration history. Do not import this file *before* migrations.
-- The whole assignment's final SQL export must be made from the running MySQL
-- database with phpMyAdmin > Export > SQL (including other team modules).

CREATE TABLE IF NOT EXISTS `exam_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type_name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `exam_types_type_name_unique` (`type_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `exams` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `exam_type_id` bigint unsigned NOT NULL,
  `exam_date` date NOT NULL,
  `exam_time` time NOT NULL,
  `duration` int unsigned NOT NULL,
  `max_grade` decimal(5,2) NOT NULL,
  `min_grade` decimal(5,2) NOT NULL,
  `section_id` bigint unsigned NOT NULL,
  `course_id` bigint unsigned NOT NULL,
  `room` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `exams_exam_type_id_foreign` (`exam_type_id`),
  KEY `exams_section_id_foreign` (`section_id`),
  KEY `exams_course_id_foreign` (`course_id`),
  CONSTRAINT `exams_exam_type_id_foreign` FOREIGN KEY (`exam_type_id`) REFERENCES `exam_types` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `exams_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `exams_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `grades` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `exam_id` bigint unsigned NOT NULL,
  `student_id` bigint unsigned NOT NULL,
  `grade` decimal(5,2) NOT NULL,
  `recorded_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `grades_exam_id_student_id_unique` (`exam_id`, `student_id`),
  KEY `grades_student_id_foreign` (`student_id`),
  CONSTRAINT `grades_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `grades_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `exam_types` (`type_name`) VALUES ('نصفي'), ('نهائي'), ('عملي'), ('شفهي');
