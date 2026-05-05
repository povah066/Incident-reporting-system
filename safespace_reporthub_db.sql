-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 05, 2026 at 06:51 PM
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
-- Database: `safespace_reporthub_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `alerts`
--

CREATE TABLE `alerts` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `authorities`
--

CREATE TABLE `authorities` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('Police','Hospital') NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `authority_notifications`
--

CREATE TABLE `authority_notifications` (
  `id` int(11) NOT NULL,
  `incident_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `authority_responses`
--

CREATE TABLE `authority_responses` (
  `id` int(11) NOT NULL,
  `incident_id` int(11) DEFAULT NULL,
  `report_id` int(11) NOT NULL,
  `response` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `seen_by_user` tinyint(1) DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `authority_responses`
--

INSERT INTO `authority_responses` (`id`, `incident_id`, `report_id`, `response`, `created_at`, `seen_by_user`, `user_id`, `fullname`, `role`) VALUES
(9, NULL, 12, 'rtyuiopkljfu8irjkurihjf', '2026-04-11 12:13:42', 0, 16, NULL, NULL),
(10, NULL, 0, '', '2026-04-11 12:51:07', 0, 9, NULL, NULL),
(11, NULL, 0, '', '2026-04-11 12:51:11', 0, 9, NULL, NULL),
(12, NULL, 0, '', '2026-04-11 12:51:11', 0, 9, NULL, NULL),
(13, NULL, 0, '', '2026-04-11 12:51:33', 0, 9, NULL, NULL),
(14, NULL, 0, '', '2026-04-11 12:51:40', 0, 9, NULL, NULL),
(15, NULL, 0, '', '2026-04-11 12:52:08', 0, 9, NULL, NULL),
(16, NULL, 0, '', '2026-04-11 12:56:02', 0, 9, NULL, NULL),
(17, NULL, 8, 'gdhfkjnbbn ojnjakg', '2026-04-11 13:10:54', 0, NULL, NULL, NULL),
(18, NULL, 8, 'fghdbjkjshfwefh', '2026-04-11 13:13:15', 0, NULL, NULL, NULL),
(19, NULL, 13, 'yes on it', '2026-04-11 14:00:48', 0, NULL, NULL, NULL),
(20, NULL, 6, 'okey in progress', '2026-04-11 14:05:53', 0, NULL, NULL, NULL),
(21, NULL, 15, 'someone is send over you can contact 0712345678', '2026-04-14 13:07:51', 0, NULL, NULL, NULL),
(22, NULL, 19, 'hjhjkjkjh', '2026-04-14 14:41:00', 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `chat_id` int(11) NOT NULL,
  `incident_id` int(11) DEFAULT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `sender_role` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `response` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `emergency_contacts`
--

CREATE TABLE `emergency_contacts` (
  `id` int(11) NOT NULL,
  `organization_name` varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone_number` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `incidents`
--

CREATE TABLE `incidents` (
  `incident_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `incident_type` varchar(50) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `is_anonymous` tinyint(1) DEFAULT NULL,
  `urgency` varchar(20) DEFAULT NULL,
  `anonymous` tinyint(1) NOT NULL DEFAULT 0,
  `assigned_authority` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `response` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `category` varchar(100) DEFAULT 'General',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incidents`
--

INSERT INTO `incidents` (`incident_id`, `user_id`, `incident_type`, `location`, `description`, `video_path`, `is_anonymous`, `urgency`, `anonymous`, `assigned_authority`, `status`, `response`, `created_at`, `category`, `latitude`, `longitude`) VALUES
(1, 11, 'Theft', NULL, 'broken house', '', NULL, 'Low', 0, 0, 'Resolved', NULL, '2026-02-11 14:13:56', 'General', NULL, NULL),
(3, 11, 'Theft', NULL, 'broken house', '', NULL, 'Low', 0, 0, 'Urgent', NULL, '2026-02-11 14:13:56', 'General', NULL, NULL),
(4, 11, 'Harassment', NULL, 'gbv', '', NULL, 'High', 1, 0, 'Resolved', NULL, '2026-02-11 22:00:26', 'General', NULL, NULL),
(5, 11, 'Harassment', NULL, 'gbv', '', NULL, 'High', 1, 0, 'Resolved', NULL, '2026-02-11 22:14:02', 'General', NULL, NULL),
(6, 19, 'Accident', NULL, 'gas exploded   people are injured', '', NULL, 'High', 0, 0, 'pending', NULL, '2026-03-20 22:00:25', 'General', 0.13025287, 37.72229840),
(7, 20, 'Medical Emergency', NULL, 'a woman just gave birth and she is losing alot of blood ', '', NULL, 'High', 1, 0, 'Resolved', NULL, '2026-03-20 22:15:54', 'General', 0.13025287, 37.72229840),
(8, 11, 'Theft', NULL, ' cattles were stolen at night ', '', NULL, 'High', 1, 0, 'pending', NULL, '2026-04-05 16:52:07', 'General', 0.13028293, 37.72220854),
(9, 11, 'Medical Emergency', NULL, 'someone just broke her hand  after she fall from a tree', '', NULL, 'Medium', 1, 0, 'pending', NULL, '2026-04-05 16:54:00', 'General', 0.13028293, 37.72220854),
(10, 23, 'Medical Emergency', NULL, ' someone has been injured during cattle raiding', '', NULL, 'High', 0, 0, 'Resolved', NULL, '2026-04-09 09:43:03', 'General', 0.13028713, 37.72220020),
(11, 11, 'Medical Emergency', NULL, 'sdfghjkl;\\\'\\r\\n4\\r\\n\\\';lkbvcxvbnm,./?>,mnbvc vbnm,./', '', NULL, 'High', 1, 0, 'Resolved', NULL, '2026-04-09 12:51:04', 'General', 0.13412522, 37.71049207),
(12, 11, 'Theft', NULL, 'sdfghjk', '', NULL, 'Medium', 0, 0, 'Resolved', NULL, '2026-04-10 17:59:51', 'General', 0.13421552, 37.70954751),
(13, 24, 'Medical Emergency', NULL, 'sdfghjkl;\\\'lkjhgfcvbhjhgjhb', '', NULL, 'Low', 0, 0, 'pending', NULL, '2026-04-10 21:52:38', 'General', 0.13029313, 37.72219692),
(14, 33, 'Theft', NULL, 'cattle were stolen last night', '', NULL, 'High', 1, 0, 'pending', NULL, '2026-04-14 14:54:12', 'General', 0.13430916, 37.71100656),
(15, 33, 'Theft', NULL, 'thievies broke in and the the cattles were stolen', '1776168696_WhatsApp Image 2026-04-14 at 3.09.49 PM (1).jpeg', NULL, 'Medium', 0, 0, 'In Progress', NULL, '2026-04-14 15:11:36', 'General', 0.13419100, 37.71081700),
(16, 33, 'Harassment', NULL, 'rape  case', '1776172399_WhatsApp Video 2026-04-14 at 4.11.30 PM.mp4', NULL, 'High', 0, 0, 'pending', NULL, '2026-04-14 16:13:19', 'General', 0.13423100, 37.71085000),
(17, 33, 'Harassment', NULL, 'student  assulted', '', NULL, 'High', 0, 0, 'pending', NULL, '2026-04-14 17:32:45', 'General', 0.13426000, 37.71081300),
(18, 33, 'Medical Emergency', NULL, 'broken leg', '', NULL, 'Medium', 0, 0, 'pending', NULL, '2026-04-14 17:39:17', 'General', 0.13418965, 37.71087066),
(19, 33, 'Accident', NULL, 'car accident', '', NULL, 'High', 0, 0, 'pending', NULL, '2026-04-14 17:40:10', 'General', 0.13431800, 37.71098797);

-- --------------------------------------------------------

--
-- Table structure for table `incident_authorities`
--

CREATE TABLE `incident_authorities` (
  `id` int(11) NOT NULL,
  `incident_id` int(11) DEFAULT NULL,
  `authority_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `incident_responses`
--

CREATE TABLE `incident_responses` (
  `id` int(11) NOT NULL,
  `response` text DEFAULT NULL,
  `response_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `incident_roles`
--

CREATE TABLE `incident_roles` (
  `id` int(11) NOT NULL,
  `incident_id` int(11) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `live_chat`
--

CREATE TABLE `live_chat` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sender` enum('user','authority') NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `live_chat`
--

INSERT INTO `live_chat` (`id`, `user_id`, `sender`, `message`, `created_at`) VALUES
(1, 11, 'user', 'hello there help me', '2026-02-20 18:03:30'),
(2, 11, 'authority', 'how can i help', '2026-03-17 12:26:18'),
(3, 11, 'authority', ' hello', '2026-03-22 14:33:46'),
(4, 11, 'authority', 'hi how are you?', '2026-03-30 08:38:01');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `incident_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_status` tinyint(1) NOT NULL DEFAULT 0,
  `role` enum('police','fire','medic') NOT NULL,
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `incident_id`, `user_id`, `title`, `message`, `status`, `created_at`, `read_status`, `role`, `is_read`) VALUES
(1, NULL, NULL, NULL, 'New Theft incident reported', 'unread', '2026-04-05 13:52:07', 0, 'police', 1),
(2, NULL, NULL, NULL, 'New Medical Emergency incident reported', 'unread', '2026-04-05 13:54:00', 0, 'medic', 1),
(3, NULL, NULL, NULL, 'New Medical Emergency incident reported', 'unread', '2026-04-09 06:43:03', 0, 'medic', 1),
(4, NULL, NULL, NULL, 'New Medical Emergency incident reported', 'unread', '2026-04-09 09:51:04', 0, 'medic', 1),
(5, NULL, NULL, NULL, 'New Theft incident reported', 'unread', '2026-04-10 14:59:51', 0, 'police', 1),
(6, NULL, NULL, NULL, 'New Medical Emergency incident reported', 'unread', '2026-04-10 18:52:38', 0, 'medic', 1),
(7, NULL, NULL, NULL, 'New Theft incident reported', 'unread', '2026-04-14 11:54:12', 0, 'police', 1),
(8, NULL, NULL, NULL, 'New Theft incident reported', 'unread', '2026-04-14 12:11:37', 0, 'police', 1),
(9, NULL, NULL, NULL, 'New Harassment incident reported', 'unread', '2026-04-14 13:13:19', 0, '', 0),
(10, NULL, NULL, NULL, 'New Harassment incident reported', 'unread', '2026-04-14 14:32:45', 0, '', 0),
(11, NULL, NULL, NULL, 'New Medical Emergency incident reported', 'unread', '2026-04-14 14:39:17', 0, 'medic', 1),
(12, NULL, NULL, NULL, 'New Accident incident reported', 'unread', '2026-04-14 14:40:10', 0, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `panic_alerts`
--

CREATE TABLE `panic_alerts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `location_text` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Active',
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `incident_type` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `allow_anonymous` tinyint(1) DEFAULT 1,
  `default_status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `allow_anonymous`, `default_status`, `created_at`) VALUES
(1, 1, 'pending', '2026-03-17 07:00:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user','police','fire','medic') NOT NULL DEFAULT 'user',
  `location` varchar(100) DEFAULT NULL,
  `specialty` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fullname`, `email`, `password`, `role`, `location`, `specialty`, `created_at`) VALUES
(9, 'Admin User', 'admin@test.com', '$2y$10$2ScGOT8ux216yv4QgRQQY.x6PcVxi7oQ5UiDmsiJoOq/sUXzthdfa', 'admin', NULL, NULL, '2026-03-15 14:52:18'),
(10, 'Authority User', 'authority@test.com', '$2y$10$m58jJWze6RN4OrrwDa4sOeUXG/e.b85GFYWKVjkaFyo7JSGnxw/mS', '', 'Nairobi', 'Theft', '2026-03-15 14:52:18'),
(11, 'Normal User', 'user@test.com', '$2y$10$ooasCz25I7UKcNCcrvbEpeERPmspHy0MphQqKhTnMqRcfOz2L.nd.', 'user', NULL, NULL, '2026-03-15 14:52:18'),
(12, 'Admin User', 'admin@test.com', '$2y$10$2ScGOT8ux216yv4QgRQQY.x6PcVxi7oQ5UiDmsiJoOq/sUXzthdfa', 'admin', NULL, NULL, '2026-03-15 14:52:18'),
(13, 'Authority User', 'authority@test.com', '$2y$10$m58jJWze6RN4OrrwDa4sOeUXG/e.b85GFYWKVjkaFyo7JSGnxw/mS', '', 'Meru', 'Theft', '2026-03-15 14:52:18'),
(14, 'User', 'user@test.com', '$2y$10$ooasCz25I7UKcNCcrvbEpeERPmspHy0MphQqKhTnMqRcfOz2L.nd.', 'user', NULL, NULL, '2026-03-15 14:52:18'),
(15, 'marion chep', 'marion@gmail.com', '$2y$10$64RawN.DXIJt3dz/XLmFZuw48AGkD8KFCZxdEOKyj6DM.lO42nye6', 'user', 'Nchiru', 'medical emergency', '2026-03-15 14:52:18'),
(16, 'Police Officer', 'police@test.com', '$2y$10$a3ztbC59vKoxBfzsoRCpWeK.beMbX0yd.BQgt9fRNSoeE6BXs/vU2', 'police', '', NULL, '2026-03-19 19:41:41'),
(17, 'Fire Officer', 'fire@test.com', '$2y$10$WyjQswBZyb4757C4AgTj3elDCIE9Y7W5PKQz6iJjI1BpHsjGbilLa', 'fire', NULL, NULL, '2026-03-19 19:41:41'),
(18, 'Medic Officer', 'medic@test.com', '$2y$10$K93akgAEZhg/vot8Th7pCeN/GHpkrEatnfFCmfXOpet4s0lp1gjbO', 'medic', NULL, NULL, '2026-03-19 19:41:41'),
(19, 'marion chep', 'mari@gmail.com', '$2y$10$V34gONUAlsw0eiVttRnKH.ps1XRKlPvkVQ5Bw11oKDCoakOzc5/0G', 'user', '0.13025287015306056, 37.722298402206185', '', '2026-03-20 18:58:59'),
(20, 'lilian mari', 'lilian@gmail.com', '$2y$10$f7mEVfIVPKZ8DtC340pRH.gSFYYF6QOYUspNugbjAQAUjYddlkxge', 'user', '0.13025287015306056, 37.722298402206185', '', '2026-03-20 19:13:45'),
(21, 'Roy sane', 'roy123@gmail.com', '$2y$10$yIeyDhNW5a0ndRBAoJdbMOZD.5erDvSl6Z3PemMieG8F0X3p.eJpW', 'police', NULL, NULL, '2026-04-05 14:03:23'),
(22, 'shantel maya', 'shantel@gmail.com', '$2y$10$/oCy6IJj7nUfDn.viR1mj.2dXeiqRHRG7B8j95vx1OXB96/FwA87G', 'user', '0.13028713310329737, 37.72220019568562', '', '2026-04-09 06:36:06'),
(23, 'grace kinuthia', 'grace@gmail.com', '$2y$10$XFkR/Ec4z/MfJCSr1W8Mf.6hGQJ56GDirUAvU2sn797I5jQP9xAj.', 'user', '0.13028713310329737, 37.72220019568562', '', '2026-04-09 06:41:05'),
(24, 'lotti keem', 'lotti@gmail.com', '$2y$10$s1IGDcCNogPqU5/7bnf8V.PNvi.2QZRrPgcYAeHrmoAXFzWsToBaC', 'user', '0.13029313240125304, 37.72219692467863', '', '2026-04-10 18:50:59'),
(25, 'shantel maya', 'maya@gmail.com', '$2y$10$J545uueAoldhc812Y7VbrOz87t8nMneTvW.q.sW1Z3UU6QMKmLwhK', '', '0.13027818826781548, 37.72221525042491', 'medical emergency', '2026-04-11 10:23:47'),
(26, 'mao obiero', 'mao@gmail.com', '$2y$10$pegttSCXJvgyeVSz2jh3TOlDHDOacaqV6DfU4wQnxy8ezsP5/JADu', '', '0.13026757736356281, 37.72222826240315', 'medical emergency', '2026-04-11 10:31:04'),
(27, 'mercy rose', 'rose@gmail.com', '$2y$10$.5SAYnnod4xP9LcT8hUiaeC0Bx3O28ijxefpne8gavqX946DJV8wy', '', '0.13028366883657688, 37.72220567418245', '', '2026-04-11 10:33:26'),
(28, 'jose ngugi', 'jose@gmail.com', '$2y$10$LkfVtjBOlI2.YXg8Z9W4fOyk9RB/ala7iz5V9FUKCWTaannEFuYjS', 'police', NULL, NULL, '2026-04-11 11:12:12'),
(29, 'morgan kush', 'kush@gmail.com', '$2y$10$Su3VUDxOXSzCgMCpb.xU/ugH43uyCteO0MLgehrCh9bSW5pMaiuxm', 'police', '', '', '2026-04-11 11:14:06'),
(30, 'chep  riony', 'chep@gmail.com', '$2y$10$MuFL/MijJBe9Z.4o431nEeRlFoEdab45G4M2NrovdB11I3b1Ottuy', '', '0.13026060805811857, 37.722229149539984', '', '2026-04-11 11:15:27'),
(31, 'judy atieno', 'judy@gmail.com', '$2y$10$Uqr/Q4S3ED4.2hQaMJpXR.anf.FOYzzPDBsHsKw6aeWIj5zitogVK', 'police', '0.13026060805811857, 37.722229149539984', '', '2026-04-11 11:25:49'),
(32, 'essy ndungu', 'essy@gmail.com', '$2y$10$rbx6Sd5fA5jXL5ljC6JpEOvtKqi3exbpSB1lio9WFW0a2jQdbqEnG', 'user', '0.13027818826781548, 37.72221525042491', '', '2026-04-11 14:34:36'),
(33, 'joy mwende', 'joy@gmail.com', '$2y$10$/i0nH4UT49W5g1d5q7XXOO4boz31zn0OUULmdDA9WJEkWa8h5lOGG', 'user', '0.13026773951574427, 37.72222142129797', '', '2026-04-11 14:36:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alerts`
--
ALTER TABLE `alerts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `authorities`
--
ALTER TABLE `authorities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `authority_notifications`
--
ALTER TABLE `authority_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `authority_responses`
--
ALTER TABLE `authority_responses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`chat_id`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergency_contacts`
--
ALTER TABLE `emergency_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `incidents`
--
ALTER TABLE `incidents`
  ADD PRIMARY KEY (`incident_id`);

--
-- Indexes for table `incident_authorities`
--
ALTER TABLE `incident_authorities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `incident_responses`
--
ALTER TABLE `incident_responses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `incident_roles`
--
ALTER TABLE `incident_roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `live_chat`
--
ALTER TABLE `live_chat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `panic_alerts`
--
ALTER TABLE `panic_alerts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alerts`
--
ALTER TABLE `alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `authorities`
--
ALTER TABLE `authorities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `authority_notifications`
--
ALTER TABLE `authority_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `authority_responses`
--
ALTER TABLE `authority_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `chat_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `emergency_contacts`
--
ALTER TABLE `emergency_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `incidents`
--
ALTER TABLE `incidents`
  MODIFY `incident_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `incident_authorities`
--
ALTER TABLE `incident_authorities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `incident_responses`
--
ALTER TABLE `incident_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `incident_roles`
--
ALTER TABLE `incident_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `live_chat`
--
ALTER TABLE `live_chat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `panic_alerts`
--
ALTER TABLE `panic_alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
