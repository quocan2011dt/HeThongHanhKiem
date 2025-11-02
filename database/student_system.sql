-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 02, 2025 lúc 05:08 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `student_system`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `account_requests`
--

CREATE TABLE `account_requests` (
  `id` int(11) NOT NULL,
  `fullname` varchar(150) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `handled_by` int(11) DEFAULT NULL,
  `handled_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `class_monitor_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `teacher_id`, `class_monitor_id`) VALUES
(1, '10A1', 2, 3),
(2, '10A2', NULL, NULL),
(3, '9A1', 6, 7);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','reviewed','resolved') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `complaints`
--

INSERT INTO `complaints` (`id`, `student_id`, `content`, `image_path`, `status`, `created_at`) VALUES
(1, 6, 'Em bị ghi nhầm lỗi đi học muộn.', NULL, 'pending', '2025-10-22 07:57:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `groups`
--

CREATE TABLE `groups` (
  `id` int(11) NOT NULL,
  `group_name` varchar(100) NOT NULL,
  `leader_id` int(11) NOT NULL COMMENT 'FK to users.id',
  `class_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `groups`
--

INSERT INTO `groups` (`id`, `group_name`, `leader_id`, `class_id`) VALUES
(1, 'Tổ 1 (Lớp 9A1)', 8, 3),
(2, 'Tổ 2 (Lớp 9A1)', 12, 3),
(3, 'Tổ 1 (Lớp 10A1)', 4, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `group_members`
--

CREATE TABLE `group_members` (
  `id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL COMMENT 'FK to students.id'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `group_members`
--

INSERT INTO `group_members` (`id`, `group_id`, `student_id`) VALUES
(1, 1, 6),
(3, 1, 4),
(4, 2, 5),
(5, 2, 2),
(6, 3, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `target_role` enum('all','student','teacher','class_monitor','group_leader') DEFAULT 'all',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sender_id` int(11) DEFAULT NULL,
  `target` enum('all','teacher','student','leader','monitor') DEFAULT 'all'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `notifications`
--

INSERT INTO `notifications` (`id`, `title`, `message`, `target_role`, `created_at`, `sender_id`, `target`) VALUES
(1, 'Chào mừng đến hệ thống', 'Đây là thông báo đầu tiên cho toàn trường.', 'all', '2025-10-10 11:25:14', NULL, 'all'),
(2, 'Nhắc nhở 9A1 tuần 2', 'Các em cần giữ hạnh kiểm tốt hơn trong tuần tới!', 'student', '2025-10-22 07:57:54', NULL, 'all');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `scores`
--

CREATE TABLE `scores` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL COMMENT 'FK to students.id',
  `month` varchar(10) DEFAULT NULL COMMENT 'VD: "Tháng 9", "Tháng 10"',
  `conduct_score` int(11) DEFAULT 100,
  `comment` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `scores`
--

INSERT INTO `scores` (`id`, `student_id`, `month`, `conduct_score`, `comment`) VALUES
(1, 1, 'Tháng 9', 85, 'Hạnh kiểm tốt'),
(2, 2, 'Tháng 9', 90, 'Hạnh kiểm tốt'),
(4, 4, 'Tháng 9', 90, 'Hạnh kiểm tốt'),
(5, 5, 'Tháng 9', 90, 'Hạnh kiểm tốt'),
(6, 6, 'Tháng 9', 90, 'Hạnh kiểm tốt'),
(7, 1, 'Tháng 10', 95, 'Có tiến bộ'),
(16, 9, 'Tháng 10', 100, 'OK TEST');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'FK to users.id',
  `class_id` int(11) DEFAULT NULL COMMENT 'FK to classes.id',
  `student_code` varchar(20) NOT NULL,
  `gender` enum('Nam','Nữ') NOT NULL,
  `birth_year` year(4) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `students`
--

INSERT INTO `students` (`id`, `user_id`, `class_id`, `student_code`, `gender`, `birth_year`, `status`) VALUES
(1, 5, 1, 'HS001', 'Nam', '2008', 'active'),
(2, 13, 3, 'HS9A1_005', 'Nam', '2008', 'active'),
(4, 11, 3, 'HS9A1_003', 'Nam', '2008', 'active'),
(5, 12, 3, 'HS9A1_004', 'Nam', '2008', 'active'),
(6, 9, 3, 'HS9A1_001', 'Nam', '2008', 'active'),
(7, 14, 3, 'HS0014', 'Nam', '2008', 'active'),
(8, 15, 3, 'HS0015', 'Nam', '2008', 'active'),
(9, 16, 3, 'HS0016', 'Nam', '2008', 'inactive');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'Ko Mã Hóa',
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','teacher','class_monitor','group_leader','student') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `locked` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `role`, `created_at`, `locked`) VALUES
(1, 'admin', '123456', 'An Trần', 'quocan2011dt@gmail.com', 'admin', '2025-10-10 11:25:14', 0),
(2, 'gvthanh', '123456', 'Thầy Thanh', 'thanh@school.vn', 'teacher', '2025-10-10 11:25:14', 0),
(3, 'ltduong', '123456', 'Lớp trưởng Dương (10A1)', 'duong@school.vn', 'class_monitor', '2025-10-10 11:25:14', 0),
(4, 'nlphuc', '123456', 'Nhóm trưởng Phúc (10A1)', 'phuc@school.vn', 'group_leader', '2025-10-10 11:25:14', 0),
(5, 'hsan', '123456', 'Nguyễn An (10A1)', 'an@school.vn', 'student', '2025-10-10 11:25:14', 0),
(6, 'gv_ngoc', '123456', 'Ngọc GV (CN 9A1)', 'ngoc@school.vn', 'teacher', '2025-10-22 07:36:04', 0),
(7, 'lt_hung', '123456', 'Hùng Lớp trưởng (9A1)', 'hung@school.vn', 'class_monitor', '2025-10-22 07:36:04', 0),
(8, 'tt_tuan', '123456', 'Tổ trưởng Tuấn (9A1-T1)', 'tuan@school.vn', 'group_leader', '2025-10-22 07:36:04', 0),
(9, 'hs_tom', '123456', 'Trần Tôm (9A1)', 'tom@school.vn', 'student', '2025-10-22 07:36:04', 0),
(11, 'hs_mai', '123456', 'Mai Hoa (9A1)', 'mai@school.vn', 'student', '2025-10-22 07:36:04', 0),
(12, 'hs_minh', '123456', 'Nguyễn Minh (9A1-T2)', 'minh9a1@school.vn', 'group_leader', '2025-10-22 07:50:27', 0),
(13, 'hs_lan', '123456', 'Trần Lan (9A1)', 'lan9a1@school.vn', 'student', '2025-10-22 07:50:27', 0),
(14, 'hs_hoang', '123456', 'Nguyễn Hoàng (9A1)', 'hoang@school.vn', 'student', '2025-10-24 09:58:58', 0),
(15, 'hs_hue', '123456', 'Trần Huệ (9A1)', 'hue@school.vn', 'student', '2025-10-24 09:58:58', 0),
(16, 'hs_bao', '123456', 'Phạm Bảo (9A1)', 'bao@school.vn', 'student', '2025-10-24 09:58:58', 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `violations`
--

CREATE TABLE `violations` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `week_id` int(11) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `points_delta` decimal(8,2) DEFAULT 0.00,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `violations`
--

INSERT INTO `violations` (`id`, `student_id`, `week_id`, `type`, `points_delta`, `note`, `created_at`) VALUES
(1, 2, 1, 'Đi học muộn', -2.00, 'Đi học muộn 5 phút', '2025-10-22 07:57:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `weeks`
--

CREATE TABLE `weeks` (
  `id` int(11) NOT NULL,
  `week_name` varchar(50) DEFAULT NULL,
  `week_no` int(11) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `weeks`
--

INSERT INTO `weeks` (`id`, `week_name`, `week_no`, `start_date`, `end_date`, `created_by`, `created_at`) VALUES
(1, 'Tuần 1', 1, '2025-09-01', '2025-09-07', 6, '2025-10-22 07:57:53'),
(2, 'Tuần 2', 2, '2025-09-08', '2025-09-14', 6, '2025-10-22 07:57:53'),
(3, 'Tuần 3', 3, '2025-09-15', '2025-09-21', 6, '2025-10-22 07:57:53');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `account_requests`
--
ALTER TABLE `account_requests`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_monitor_id` (`class_monitor_id`),
  ADD KEY `fk_class_teacher` (`teacher_id`);

--
-- Chỉ mục cho bảng `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Chỉ mục cho bảng `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leader_id` (`leader_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Chỉ mục cho bảng `group_members`
--
ALTER TABLE `group_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group_id` (`group_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Chỉ mục cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notifications_sender` (`sender_id`);

--
-- Chỉ mục cho bảng `scores`
--
ALTER TABLE `scores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_student_month` (`student_id`,`month`) COMMENT '(FIX 5) Thêm UNIQUE KEY';

--
-- Chỉ mục cho bảng `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_code` (`student_code`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Chỉ mục cho bảng `violations`
--
ALTER TABLE `violations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `week_id` (`week_id`);

--
-- Chỉ mục cho bảng `weeks`
--
ALTER TABLE `weeks`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `account_requests`
--
ALTER TABLE `account_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `groups`
--
ALTER TABLE `groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `group_members`
--
ALTER TABLE `group_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `scores`
--
ALTER TABLE `scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `violations`
--
ALTER TABLE `violations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `weeks`
--
ALTER TABLE `weeks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`class_monitor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_class_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `groups`
--
ALTER TABLE `groups`
  ADD CONSTRAINT `groups_ibfk_1` FOREIGN KEY (`leader_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `groups_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `group_members`
--
ALTER TABLE `group_members`
  ADD CONSTRAINT `group_members_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `group_members_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `scores`
--
ALTER TABLE `scores`
  ADD CONSTRAINT `scores_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `violations`
--
ALTER TABLE `violations`
  ADD CONSTRAINT `violations_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `violations_ibfk_2` FOREIGN KEY (`week_id`) REFERENCES `weeks` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
