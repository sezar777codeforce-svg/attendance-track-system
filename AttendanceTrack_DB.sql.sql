-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2026 at 08:34 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `attendance_track_test`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lecture_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('present','absent','late','excused') NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `lecture_id`, `student_id`, `status`, `notes`, `recorded_at`) VALUES
(1, 1, 1, 'present', NULL, '2026-11-05 15:37:18'),
(2, 1, 2, 'absent', NULL, '2026-11-05 15:37:18'),
(3, 2, 1, 'present', NULL, '2026-11-05 15:37:18'),
(4, 2, 2, 'absent', NULL, '2026-11-05 15:37:18'),
(5, 3, 1, 'present', NULL, '2026-11-05 15:37:18'),
(6, 3, 2, 'absent', NULL, '2026-11-05 15:37:18'),
(7, 4, 1, 'present', NULL, '2026-11-05 15:37:18'),
(8, 4, 2, 'absent', NULL, '2026-11-05 15:37:18'),
(9, 5, 1, 'present', NULL, '2026-11-05 15:37:18'),
(10, 5, 2, 'absent', NULL, '2026-11-05 15:37:18'),
(11, 7, 3, 'late', NULL, '2026-11-05 16:02:14'),
(12, 7, 4, 'present', NULL, '2026-11-05 16:02:14');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_status`
--

CREATE TABLE `attendance_status` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `status_name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_status`
--

INSERT INTO `attendance_status` (`id`, `status_name`, `created_at`) VALUES
(1, 'حاضر', '2026-11-05 18:37:18'),
(2, 'غائب', '2026-11-05 18:37:18'),
(3, 'متأخر', '2026-11-05 18:37:18'),
(4, 'معذور', '2026-11-05 18:37:18');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `credit_hours` int(11) NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `instructor_id` bigint(20) UNSIGNED NOT NULL,
  `semester_id` bigint(20) UNSIGNED NOT NULL,
  `academic_year` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  `prerequisite_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_name`, `course_code`, `credit_hours`, `department_id`, `instructor_id`, `semester_id`, `academic_year`, `description`, `prerequisite_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Web Programming 2', 'WP201', 3, 1, 3, 1, '2026-2027', NULL, NULL, 'active', '2026-11-05 15:36:53', '2026-11-05 15:36:53'),
(2, 'Database Systems', 'DB101', 3, 1, 3, 1, '2026-2027', NULL, NULL, 'active', '2026-11-05 15:36:53', '2026-11-05 15:36:53'),
(3, 'Computer Networks', 'CN202', 4, 2, 3, 1, '2026-2027', NULL, NULL, 'active', '2026-11-05 15:36:53', '2026-11-05 15:36:53'),
(4, 'Software Engineering', 'SE301', 3, 1, 3, 2, '2026-2027', NULL, NULL, 'active', '2026-11-05 15:36:53', '2026-11-05 15:36:53'),
(5, 'Artificial Intelligence', 'AI401', 3, 3, 3, 2, '2026-2027', NULL, NULL, 'inactive', '2026-11-05 15:36:53', '2026-11-05 15:36:53'),
(6, 'Algorithms', 'ALG301', 3, 1, 9, 1, '2026-2027', NULL, NULL, 'active', '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(7, 'Advanced Web Engineering', 'WEB402', 4, 1, 10, 1, '2026-2027', NULL, NULL, 'active', '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(8, 'Operating Systems', 'OS201', 3, 2, 11, 1, '2026-2027', NULL, NULL, 'active', '2026-11-05 15:37:07', '2026-11-05 15:37:07');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `department_name`, `created_at`) VALUES
(1, 'Information Engineering', '2026-11-05 18:36:53'),
(2, 'Communication Engineering', '2026-11-05 18:36:53'),
(3, 'Artificial Intelligence Engineering', '2026-11-05 18:36:53'),
(4, 'Cybersecurity Engineering', '2026-11-05 18:36:53');

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exam_type_id` bigint(20) UNSIGNED NOT NULL,
  `exam_date` date NOT NULL,
  `exam_time` time NOT NULL,
  `duration` int(10) UNSIGNED NOT NULL,
  `max_grade` decimal(5,2) NOT NULL,
  `min_grade` decimal(5,2) NOT NULL,
  `section_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `room` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `exam_type_id`, `exam_date`, `exam_time`, `duration`, `max_grade`, `min_grade`, `section_id`, `course_id`, `room`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-10-07', '09:00:00', 90, 50.00, 25.00, 1, 1, 'A101', '2026-11-05 15:37:12', '2026-11-05 15:37:12'),
(2, 2, '2026-10-09', '11:00:00', 120, 100.00, 50.00, 2, 1, 'B202', '2026-11-05 15:37:12', '2026-11-05 15:37:12'),
(3, 3, '2026-10-12', '10:00:00', 60, 20.00, 10.00, 3, 1, 'LAB3', '2026-11-05 15:37:12', '2026-11-05 15:37:12'),
(4, 4, '2026-10-14', '13:00:00', 30, 20.00, 10.00, 4, 2, 'C104', '2026-11-05 15:37:12', '2026-11-05 15:37:12'),
(5, 1, '2026-10-19', '12:00:00', 90, 50.00, 25.00, 5, 3, 'A205', '2026-11-05 15:37:12', '2026-11-05 15:37:12');

-- --------------------------------------------------------

--
-- Table structure for table `exam_types`
--

CREATE TABLE `exam_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type_name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_types`
--

INSERT INTO `exam_types` (`id`, `type_name`, `created_at`) VALUES
(1, 'نصفي', '2026-11-05 18:37:12'),
(2, 'نهائي', '2026-11-05 18:37:12'),
(3, 'عملي', '2026-11-05 18:37:12'),
(4, 'شفهي', '2026-11-05 18:37:12');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exam_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `grade` decimal(5,2) NOT NULL,
  `recorded_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `exam_id`, `student_id`, `grade`, `recorded_date`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 41.00, '2026-10-29', '2026-11-05 15:37:12', '2026-11-05 15:37:12'),
(2, 2, 3, 82.00, '2026-10-29', '2026-11-05 15:37:12', '2026-11-05 15:37:12'),
(3, 3, 7, 18.00, '2026-10-29', '2026-11-05 15:37:12', '2026-11-05 15:37:12'),
(4, 4, 1, 15.00, '2026-10-29', '2026-11-05 15:37:12', '2026-11-05 15:37:12'),
(5, 5, 6, 35.00, '2026-10-29', '2026-11-05 15:37:12', '2026-11-05 15:37:12');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lectures`
--

CREATE TABLE `lectures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `lecture_date` date NOT NULL,
  `lecture_time` time NOT NULL,
  `duration` int(11) NOT NULL,
  `section_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `instructor_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lectures`
--

INSERT INTO `lectures` (`id`, `title`, `lecture_date`, `lecture_time`, `duration`, `section_id`, `course_id`, `instructor_id`, `created_at`, `updated_at`) VALUES
(1, 'Introduction to Web', '2026-10-01', '09:00:00', 90, 1, 1, 3, '2026-11-05 15:37:18', '2026-11-05 15:37:18'),
(2, 'HTML & CSS Basics', '2026-10-08', '09:00:00', 90, 1, 1, 3, '2026-11-05 15:37:18', '2026-11-05 15:37:18'),
(3, 'JavaScript Fundamentals', '2026-10-15', '10:00:00', 120, 1, 1, 3, '2026-11-05 15:37:18', '2026-11-05 15:37:18'),
(4, 'PHP & Laravel Intro', '2026-10-22', '09:00:00', 90, 1, 1, 3, '2026-11-05 15:37:18', '2026-11-05 15:37:18'),
(5, 'Database Design', '2026-10-29', '09:00:00', 90, 1, 1, 3, '2026-11-05 15:37:18', '2026-11-05 15:37:18'),
(7, 'quantum computer', '2026-11-05', '09:00:00', 90, 2, 1, 3, '2026-11-05 15:59:31', '2026-11-05 15:59:31');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_29_123116_create_departments_table', 1),
(5, '2026_10_29_123117_create_semesters_table', 1),
(6, '2026_10_29_123756_create_courses_table', 1),
(7, '2026_10_29_143749_create_students_table', 1),
(8, '2026_10_29_143750_create_sections_table', 1),
(9, '2026_10_29_143751_create_student_section_table', 1),
(10, '2026_11_04_000001_create_exam_types_table', 1),
(11, '2026_11_04_000002_create_exams_table', 1),
(12, '2026_11_04_000003_create_grades_table', 1),
(13, '2026_11_05_182422_create_attendance_status_table', 1),
(14, '2026_11_05_182426_create_lectures_table', 1),
(15, '2026_11_05_182434_create_attendance_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section_name` varchar(50) NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `instructor_id` bigint(20) UNSIGNED NOT NULL,
  `semester_id` bigint(20) UNSIGNED NOT NULL,
  `capacity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `section_name`, `course_id`, `instructor_id`, `semester_id`, `capacity`, `created_at`) VALUES
(1, 'Section A', 1, 3, 1, 30, '2026-11-05 18:37:00'),
(2, 'Section B', 1, 3, 1, 25, '2026-11-05 18:37:00'),
(3, 'Section C', 1, 3, 1, 3, '2026-11-05 18:37:00'),
(4, 'Section A', 2, 3, 1, 30, '2026-11-05 18:37:00'),
(5, 'Section A', 3, 3, 1, 40, '2026-11-05 18:37:00'),
(6, 'Section A', 4, 3, 2, 25, '2026-11-05 18:37:00'),
(7, 'Section A', 5, 3, 2, 20, '2026-11-05 18:37:00'),
(8, 'Section A', 6, 9, 1, 40, '2026-11-05 18:37:07'),
(9, 'Section A', 7, 10, 1, 30, '2026-11-05 18:37:07'),
(10, 'Section A', 8, 11, 1, 35, '2026-11-05 18:37:07');

-- --------------------------------------------------------

--
-- Table structure for table `semesters`
--

CREATE TABLE `semesters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `semester_name` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `semesters`
--

INSERT INTO `semesters` (`id`, `semester_name`, `start_date`, `end_date`, `created_at`) VALUES
(1, 'First Semester 2026', '2026-09-01', '2027-01-15', '2026-11-05 18:36:53'),
(2, 'Second Semester 2027', '2027-02-01', '2027-06-15', '2026-11-05 18:36:53');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `university_id` varchar(20) NOT NULL,
  `national_id` varchar(20) NOT NULL,
  `birth_date` date NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `academic_year` enum('1','2','3','4') NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('active','suspended','graduated') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `full_name`, `university_id`, `national_id`, `birth_date`, `phone`, `email`, `department_id`, `academic_year`, `photo`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Ali Hassan', 'U1001', '12345678901', '2003-05-15', '0911111111', 'ali@example.com', 1, '2', NULL, 'active', '2026-11-05 15:37:00', '2026-11-05 15:37:00'),
(2, 'Maryam Ahmed', 'U1002', '12345678902', '2004-08-20', '0922222222', 'maryam@example.com', 1, '1', NULL, 'active', '2026-11-05 15:37:00', '2026-11-05 15:37:00'),
(3, 'Khaled Youssef', 'U1003', '12345678903', '2002-01-10', '0933333333', 'khaled@example.com', 1, '3', NULL, 'suspended', '2026-11-05 15:37:00', '2026-11-05 15:37:00'),
(4, 'Nour Alhuda', 'U1004', '12345678904', '2003-11-25', '0944444444', 'nour@example.com', 1, '2', NULL, 'active', '2026-11-05 15:37:00', '2026-11-05 15:37:00'),
(5, 'Omar Farouk', 'U1005', '12345678905', '2001-03-05', '0955555555', 'omar@example.com', 1, '4', NULL, 'graduated', '2026-11-05 15:37:00', '2026-11-05 15:37:00'),
(6, 'Yousef Ibrahim', 'U1006', '12345678906', '2003-01-15', '0966666666', 'yousef@example.com', 2, '2', NULL, 'active', '2026-11-05 15:37:00', '2026-11-05 15:37:00'),
(7, 'Lina Samir', 'U1007', '12345678907', '2004-04-20', '0977777777', 'lina@example.com', 1, '1', NULL, 'suspended', '2026-11-05 15:37:00', '2026-11-05 15:37:00'),
(8, 'Karim Maher', 'U1008', '12345678908', '2002-07-10', '0988888888', 'karim@example.com', 2, '4', NULL, 'graduated', '2026-11-05 15:37:00', '2026-11-05 15:37:00'),
(9, 'Hala Tarek', 'U1009', '12345678909', '2003-09-12', '0999999999', 'hala@example.com', 1, '4', NULL, 'active', '2026-11-05 15:37:00', '2026-11-05 15:37:00'),
(10, 'Rami Nabil', 'U2001', '22345678901', '2003-01-15', '0981111111', 'rami@example.com', 1, '2', NULL, 'active', '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(11, 'Dima Saleh', 'U2002', '22345678902', '2004-04-20', '0982222222', 'dima@example.com', 1, '1', NULL, 'suspended', '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(12, 'Fadi Youssef', 'U2003', '22345678903', '2001-07-10', '0983333333', 'fadiy@example.com', 1, '4', NULL, 'graduated', '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(13, 'Maya Khalil', 'U2004', '22345678904', '2003-03-12', '0984444444', 'maya@example.com', 2, '2', NULL, 'active', '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(14, 'Ziad Hassan', 'U2005', '22345678905', '2002-09-08', '0985555555', 'ziad@example.com', 1, '3', NULL, 'active', '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(15, 'Sanaa Ali', 'U2006', '22345678906', '2000-11-22', '0986666666', 'sanaa@example.com', 2, '4', NULL, 'graduated', '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(16, 'Tarek Mahmoud', 'U2007', '22345678907', '2004-06-14', '0987777777', 'tarek@example.com', 1, '1', NULL, 'suspended', '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(17, 'Rasha Fares', 'U2008', '22345678908', '2003-02-28', '0988888888', 'rasha@example.com', 1, '2', NULL, 'active', '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(18, 'Hadi Sami', 'U2009', '22345678909', '2002-12-05', '0989999999', 'hadi@example.com', 2, '3', NULL, 'active', '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(19, 'tareq', '20233331', '46453213442', '2006-02-05', '786755342', NULL, 2, '3', NULL, 'active', '2026-11-05 16:09:01', '2026-11-05 16:09:01');

-- --------------------------------------------------------

--
-- Table structure for table `student_section`
--

CREATE TABLE `student_section` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `section_id` bigint(20) UNSIGNED NOT NULL,
  `registration_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_section`
--

INSERT INTO `student_section` (`id`, `student_id`, `section_id`, `registration_date`, `created_at`) VALUES
(1, 1, 1, '2026-11-05', '2026-11-05 15:37:00'),
(2, 2, 1, '2026-11-05', '2026-11-05 15:37:00'),
(3, 3, 2, '2026-11-05', '2026-11-05 15:37:00'),
(4, 4, 2, '2026-11-05', '2026-11-05 15:37:00'),
(5, 1, 4, '2026-11-05', '2026-11-05 15:37:00'),
(6, 5, 4, '2026-11-05', '2026-11-05 15:37:00'),
(7, 6, 5, '2026-11-05', '2026-11-05 15:37:00'),
(8, 9, 6, '2026-11-05', '2026-11-05 15:37:00'),
(9, 7, 3, '2026-11-05', '2026-11-05 15:37:00'),
(10, 8, 3, '2026-11-05', '2026-11-05 15:37:00'),
(11, 10, 8, '2026-11-05', '2026-11-05 15:37:07'),
(12, 13, 8, '2026-11-05', '2026-11-05 15:37:07'),
(13, 14, 8, '2026-11-05', '2026-11-05 15:37:07'),
(14, 11, 9, '2026-11-05', '2026-11-05 15:37:07'),
(15, 17, 9, '2026-11-05', '2026-11-05 15:37:07'),
(16, 18, 9, '2026-11-05', '2026-11-05 15:37:07'),
(17, 16, 10, '2026-11-05', '2026-11-05 15:37:07'),
(18, 12, 10, '2026-11-05', '2026-11-05 15:37:07'),
(19, 15, 10, '2026-11-05', '2026-11-05 15:37:07'),
(20, 19, 1, '2026-11-05', '2026-11-05 16:27:51'),
(21, 19, 5, '2026-11-05', '2026-11-05 16:27:55'),
(22, 19, 10, '2026-11-05', '2026-11-05 16:27:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `role` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'نشط',
  `image` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `role`, `status`, `image`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Ahmed Mohamed', 'ahmed@example.com', NULL, '$2y$12$BhHBkX58yVJyGQ.k2KbEiu/Ol31cIBFwrtpW1W24nVp.s3yfgcoHG', '0912345678', 'مدير النظام', 'نشط', NULL, NULL, '2026-11-05 15:36:46', '2026-11-05 15:36:46'),
(2, 'Sara Ali', 'sara@example.com', NULL, '$2y$12$ELcS3Q8a4TgY7oAfNu3mPupSRC2PJODqw9XviKhsucFxtvnf.4JHa', '0923456789', 'شؤون الطلاب', 'نشط', NULL, NULL, '2026-11-05 15:36:46', '2026-11-05 15:36:46'),
(3, 'Mohamed Khaled', 'mohamed@example.com', NULL, '$2y$12$0DnS1IMgph4pKbW8wXR/EOl02TnjaqmcKfHZJH1FNPNnOkTRkddAu', '0934567890', 'مدرس', 'معطل', NULL, NULL, '2026-11-05 15:36:47', '2026-11-05 15:36:47'),
(4, 'Laila Hassan', 'laila@example.com', NULL, '$2y$12$LkzekNw4l4T.3AFVBbwNvODALgr/NyVYgC9OB3eTsjr2O6A7mzuyK', '0945678901', 'شؤون الامتحانات', 'نشط', NULL, NULL, '2026-11-05 15:36:47', '2026-11-05 15:36:47'),
(5, 'Omar Youssef', 'omar@example.com', NULL, '$2y$12$xFnoEHZRo.js/Z.sbur5C.fTbZYn6Cy7A.3wd62yMqtPStBz6E3PW', '0956789012', 'طالب', 'نشط', NULL, NULL, '2026-11-05 15:36:47', '2026-11-05 15:36:47'),
(6, 'Nour Saleh', 'nour.s@example.com', NULL, '$2y$12$oXYvtoHAYEmrwSIX.n0JMe5NoDfaz0FAbn1POWd9j2AjUyB78SyKq', '0967890123', 'مدرس', 'نشط', NULL, NULL, '2026-11-05 15:36:47', '2026-11-05 15:36:47'),
(7, 'Hana Fares', 'hana@example.com', NULL, '$2y$12$8kyu4.Ekiy.P6A2oJURUrOE8ENO9nGikg9kZQKKUyIHfH4vq1tTFK', '0978901234', 'شؤون الطلاب', 'معطل', NULL, NULL, '2026-11-05 15:36:47', '2026-11-05 15:36:47'),
(8, 'Bassel Kamal', 'bassel@example.com', NULL, '$2y$12$pqQcQysO1x7GSjtEKLKvOuo0Ihnoqc1e3Uv3Fz2JuabcxLfXd6GkO', '0989012345', 'شؤون الامتحانات', 'نشط', NULL, NULL, '2026-11-05 15:36:48', '2026-11-05 15:36:48'),
(9, 'Dr. Samer Ali', 'samer@example.com', NULL, '$2y$12$BJhTqQ2SxVOo9hOxUBtu5uSUzQe3zyMSFqauHaKsFhlF4Iew66aTm', '0991111111', 'مدرس', 'نشط', NULL, NULL, '2026-11-05 15:37:06', '2026-11-05 15:37:06'),
(10, 'Prof. Rana Mahmoud', 'rana@example.com', NULL, '$2y$12$qJjF.qIPMEij5Pcz3/YxS.SS46D0nR6zLP.w0mGiXeC8XzajswoBy', '0992222222', 'مدرس', 'نشط', NULL, NULL, '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(11, 'Dr. Fadi George', 'fadi.geo@example.com', NULL, '$2y$12$qVQuq8qs8bZB2S3aQyyKReQ/bRMp0o4FWZvFmOxsMNlgUqoQIqjl2', '0993333333', 'مدرس', 'نشط', NULL, NULL, '2026-11-05 15:37:07', '2026-11-05 15:37:07'),
(12, 'sezarss', 'sezarskj@example.com', NULL, '$2y$12$nKKViZDrexZw66hBaecKu.B0uBEez46Ogm51Aa.c0Hv42w3CrtmEe', '12345676543', 'مدير النظام', 'نشط', NULL, NULL, '2026-11-05 15:48:41', '2026-11-05 15:48:41'),
(13, 'nour', 'nour@gmail.com', NULL, '$2y$12$qxpHpfEbDCYww2.t2UxR7uZ.aP0SncQ/iueZZD1NTcI1nj4QzhyDK', '2131544124', 'شؤون الامتحانات', 'نشط', NULL, NULL, '2026-11-05 15:54:48', '2026-11-05 15:54:48'),
(14, 'enaa', 'ena@gmail.com', NULL, '$2y$12$wbpRpRMizT3juMSrk8zguuddAhYUuzFLVY6xMRJtQ.32T5bnH.bDK', '31441421', 'شؤون الطلاب', 'نشط', NULL, NULL, '2026-11-05 15:55:51', '2026-11-05 15:55:51'),
(15, 'tareq', '20233331', NULL, '$2y$12$RX7IhFSQIfIttlSwilVGjuss4.3c9AZW9x1eQJHEhYhpRKKZzsEeG', '786755342', 'طالب', 'نشط', NULL, NULL, '2026-11-05 16:09:01', '2026-11-05 16:09:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attendance_lecture_id_student_id_unique` (`lecture_id`,`student_id`),
  ADD KEY `attendance_student_id_foreign` (`student_id`);

--
-- Indexes for table `attendance_status`
--
ALTER TABLE `attendance_status`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attendance_status_status_name_unique` (`status_name`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_course_code_unique` (`course_code`),
  ADD KEY `courses_department_id_foreign` (`department_id`),
  ADD KEY `courses_instructor_id_foreign` (`instructor_id`),
  ADD KEY `courses_semester_id_foreign` (`semester_id`),
  ADD KEY `courses_prerequisite_id_foreign` (`prerequisite_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_department_name_unique` (`department_name`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exams_exam_type_id_foreign` (`exam_type_id`),
  ADD KEY `exams_section_id_foreign` (`section_id`),
  ADD KEY `exams_course_id_foreign` (`course_id`);

--
-- Indexes for table `exam_types`
--
ALTER TABLE `exam_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `exam_types_type_name_unique` (`type_name`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `grades_exam_id_student_id_unique` (`exam_id`,`student_id`),
  ADD KEY `grades_student_id_foreign` (`student_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lectures`
--
ALTER TABLE `lectures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lectures_section_id_foreign` (`section_id`),
  ADD KEY `lectures_course_id_foreign` (`course_id`),
  ADD KEY `lectures_instructor_id_foreign` (`instructor_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sections_course_id_foreign` (`course_id`),
  ADD KEY `sections_instructor_id_foreign` (`instructor_id`),
  ADD KEY `sections_semester_id_foreign` (`semester_id`);

--
-- Indexes for table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_university_id_unique` (`university_id`),
  ADD UNIQUE KEY `students_national_id_unique` (`national_id`),
  ADD UNIQUE KEY `students_email_unique` (`email`),
  ADD KEY `students_department_id_foreign` (`department_id`);

--
-- Indexes for table `student_section`
--
ALTER TABLE `student_section`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_section_student_id_section_id_unique` (`student_id`,`section_id`),
  ADD KEY `student_section_section_id_foreign` (`section_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `attendance_status`
--
ALTER TABLE `attendance_status`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `exam_types`
--
ALTER TABLE `exam_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lectures`
--
ALTER TABLE `lectures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `student_section`
--
ALTER TABLE `student_section`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_lecture_id_foreign` FOREIGN KEY (`lecture_id`) REFERENCES `lectures` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `courses_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `courses_prerequisite_id_foreign` FOREIGN KEY (`prerequisite_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `courses_semester_id_foreign` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exams`
--
ALTER TABLE `exams`
  ADD CONSTRAINT `exams_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  ADD CONSTRAINT `exams_exam_type_id_foreign` FOREIGN KEY (`exam_type_id`) REFERENCES `exam_types` (`id`),
  ADD CONSTRAINT `exams_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`);

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`),
  ADD CONSTRAINT `grades_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `lectures`
--
ALTER TABLE `lectures`
  ADD CONSTRAINT `lectures_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lectures_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lectures_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `sections_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sections_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sections_semester_id_foreign` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_section`
--
ALTER TABLE `student_section`
  ADD CONSTRAINT `student_section_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_section_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
