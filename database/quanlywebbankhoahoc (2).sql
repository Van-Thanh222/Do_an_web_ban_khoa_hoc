-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th9 05, 2025 lúc 05:12 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `quanlywebbankhoahoc`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `blog`
--

CREATE TABLE `blog` (
  `id` int(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `summary` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `self_titled` varchar(255) NOT NULL,
  `author_id` int(255) NOT NULL,
  `image1` varchar(255) NOT NULL,
  `image2` varchar(255) NOT NULL,
  `image3` varchar(255) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `blog`
--

INSERT INTO `blog` (`id`, `title`, `summary`, `content`, `self_titled`, `author_id`, `image1`, `image2`, `image3`, `created_at`) VALUES
(1, 'thành dẹp xaiiii', 'thành áhfasf háhfashfsa hầhaskfasfkaksfas', 'fdsfsdfsdfsdfsdfdsdvvfdfdsfdsffdsfdsvvvvvvv', 'noibat', 13, 'bang4.jpg', 'bang4.jpg', 'bang4.jpg', '0000-00-00'),
(2, 'thành dẹp xaiiii', 'thành áhfasf háhfashfsa hầhaskfasfkaksfas', 'fdsfsdfsdfsdfsdfdsdvvfdfdsfdsffdsfdsvvvvvvv', 'nguoidilam', 13, 'bang4.jpg', 'bang4.jpg', 'bang4.jpg', '0000-00-00'),
(3, 'thành dẹp xaiiii', 'thành áhfasf háhfashfsa hầhaskfasfkaksfas', 'fdsfsdfsdfsdfsdfdsdvvfdfdsfdsffdsfdsvvvvvvv', 'nguoidilam', 13, 'bang4.jpg', 'bang4.jpg', 'bang4.jpg', '0000-00-00'),
(4, 'thành dẹp xaiiii', 'thành áhfasf háhfashfsa hầhaskfasfkaksfas', 'fdsfsdfsdfsdfsdfdsdvvfdfdsfdsffdsfdsvvvvvvv', 'nguoidilam', 13, 'bang4.jpg', 'bang4.jpg', 'bang4.jpg', '0000-00-00'),
(5, 'thành dẹp xaiiii', 'thành áhfasf háhfashfsa hầhaskfasfkaksfas', 'fdsfsdfsdfsdfsdfdsdvvfdfdsfdsffdsfdsvvvvvvv', 'nguoidilam', 13, 'bang4.jpg', 'bang4.jpg', 'bang4.jpg', '0000-00-00'),
(7, 'Vai lon', '1242141343243543', '3454445krketkrkkskwejrwi4tejerewrewrewrwert', '', 13, '189.jpg', 'a.png', 'Ảnh chụp màn hình 2024-11-12 100340.png', '2025-02-28'),
(8, 'Vai lon', '1242141343243543', '3454445krketkrkkskwejrwi4tejerewrewrewrwert', '', 13, '189.jpg', 'a.png', 'Ảnh chụp màn hình 2024-11-12 100340.png', '2025-02-28');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `id` int(255) NOT NULL,
  `student_id` int(255) NOT NULL,
  `course_id` int(255) NOT NULL,
  `added_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `comments`
--

CREATE TABLE `comments` (
  `id` int(255) NOT NULL,
  `student_id` int(255) NOT NULL,
  `course_id` int(255) NOT NULL,
  `comment` text NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `comments`
--

INSERT INTO `comments` (`id`, `student_id`, `course_id`, `comment`, `created_at`) VALUES
(2, 13, 19, 'thandhaasfasfakkkahsfhashkfashshhfhahhfaaaaaaaaaaaa', '2025-02-28'),
(3, 13, 19, 'thandhaasfasfakkkahsfhashkfashshhfhahhfaaaaaaaaaaaa', '2025-02-28'),
(4, 13, 19, 'thandhaasfasfakkkahsfhashkfashshhfhahhfaaaaaaaaaaaa', '2025-02-28'),
(5, 13, 19, '12131232141241341343154325235', '2025-02-28'),
(6, 13, 19, '12131232141241341343154325235', '2025-02-28'),
(7, 13, 22, 'ewerwrwerewrewrwerwerwerefsdfsdf', '2025-03-01'),
(8, 13, 22, 'ewerwrwerewrewrwerwerwerefsdfsdf', '2025-03-01'),
(9, 19, 23, 'sfsdfsdfdsf', '2025-08-22');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `courses`
--

CREATE TABLE `courses` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `course_type` varchar(255) NOT NULL,
  `max_students` int(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `certificate` varchar(255) NOT NULL,
  `teacher_id` int(255) NOT NULL,
  `created_at` date NOT NULL,
  `approval_status` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `courses`
--

INSERT INTO `courses` (`id`, `name`, `description`, `course_type`, `max_students`, `price`, `certificate`, `teacher_id`, `created_at`, `approval_status`) VALUES
(19, 'ee', 'fsadfdddddddddddddddddddddddfdagdgdfffffffffffffffffffffffffffffffffffffffffffffffffffggggggggggggggggggggggffffffffffffffffffrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrr', 'online', 11, '123214134', 'TOEFL', 12, '0000-00-00', 1),
(20, 'thanh', '1243534645756867909780', 'online', 12, '123124324', 'TOEIC', 14, '0000-00-00', 1),
(21, 'thanh', '1243534645756867909780', 'online', 12, '123124324', 'TOEIC', 14, '2025-02-25', 1),
(22, 'thanh11', '13333333333333333333333333333', 'online', 122, '12313123213213213132', 'TOEFL', 14, '2025-02-25', 1),
(23, 'thanh', '11111111111111', 'offline', 0, '111111111', 'TOEIC', 12, '2025-02-26', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `course_registrations`
--

CREATE TABLE `course_registrations` (
  `id` int(255) NOT NULL,
  `student_id` int(255) NOT NULL,
  `course_id` int(255) NOT NULL,
  `registration_date` date NOT NULL,
  `status` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `course_registrations`
--

INSERT INTO `course_registrations` (`id`, `student_id`, `course_id`, `registration_date`, `status`) VALUES
(1, 13, 19, '2025-02-26', 0),
(2, 13, 19, '2025-02-26', 0),
(3, 13, 19, '2025-02-26', 0),
(4, 13, 19, '2025-02-26', 0),
(5, 13, 19, '2025-02-26', 0),
(6, 13, 19, '2025-02-26', 0),
(7, 13, 19, '2025-02-26', 0),
(8, 13, 19, '2025-02-26', 0),
(9, 13, 19, '2025-02-26', 0),
(10, 13, 20, '2025-02-26', 0),
(11, 13, 20, '2025-02-26', 0),
(12, 13, 20, '2025-02-26', 0),
(13, 13, 19, '2025-02-26', 0),
(14, 13, 19, '2025-02-26', 0),
(15, 13, 19, '2025-02-26', 0),
(16, 13, 19, '2025-02-26', 0),
(17, 13, 22, '2025-02-26', 0),
(18, 13, 22, '2025-02-26', 0),
(19, 13, 22, '2025-02-26', 0),
(20, 13, 23, '2025-02-26', 0),
(21, 13, 23, '2025-02-26', 0),
(22, 13, 23, '2025-02-26', 0),
(23, 13, 23, '2025-02-26', 0),
(24, 13, 23, '2025-02-26', 0),
(25, 0, 20, '2025-02-27', 0),
(26, 0, 23, '2025-02-27', 0),
(27, 19, 23, '2025-08-22', 1),
(28, 19, 19, '2025-08-22', 0),
(29, 19, 20, '2025-08-22', 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `course_schedules`
--

CREATE TABLE `course_schedules` (
  `id` int(255) NOT NULL,
  `course_id` int(255) NOT NULL,
  `teacher_id` int(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `days_of_week` varchar(255) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `course_schedules`
--

INSERT INTO `course_schedules` (`id`, `course_id`, `teacher_id`, `start_date`, `end_date`, `days_of_week`, `start_time`, `end_time`, `created_at`) VALUES
(21, 19, 12, '0000-00-00', '0000-00-00', 'Monday', '01:01:00', '13:01:00', '0000-00-00'),
(22, 20, 14, '1111-01-01', '0000-00-00', '2', '01:01:00', '13:01:00', '0000-00-00'),
(23, 21, 14, '1111-01-01', '0000-00-00', '2', '01:01:00', '13:01:00', '0000-00-00'),
(24, 22, 14, '0001-01-01', '0002-01-01', '5', '01:01:00', '13:01:00', '0000-00-00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `favorites`
--

CREATE TABLE `favorites` (
  `id` int(255) NOT NULL,
  `student_id` int(255) NOT NULL,
  `course_id` int(255) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `favorites`
--

INSERT INTO `favorites` (`id`, `student_id`, `course_id`, `created_at`) VALUES
(62, 13, 19, '2025-02-27'),
(63, 13, 22, '2025-02-27'),
(64, 13, 21, '2025-02-28'),
(65, 13, 20, '2025-03-01'),
(66, 13, 23, '2025-03-01');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `sdt` varchar(10) NOT NULL,
  `role` varchar(255) NOT NULL,
  `bio` text NOT NULL,
  `education_level` varchar(255) NOT NULL,
  `experience` text NOT NULL,
  `certificate` varchar(255) NOT NULL,
  `origin` varchar(255) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `avatar`, `sdt`, `role`, `bio`, `education_level`, `experience`, `certificate`, `origin`, `created_at`) VALUES
(12, 'tgggggg', 'fewfasefsdfsdf@gmail.com', 'sdfsdffsdf', 'anh8.png', '0779581498', 'teacher', 'ádfasfasf', 'àa', 'sa', 'àasf', 'âfas', '0000-00-00'),
(13, 'thanh thanh', 'thanhle308334523305@gmail.com', '111111', 'anh8.png', '0779581498', 'admin', 'weretresgreg', 'égsergdgdgd', 'dsfgdsfgdfsgdfgssdf', 'dsfgdfgfdsgdfg', 'sdgfdgfdsgfsgd', '0000-00-00'),
(14, 'thanh11', 'thanhle3083345205@gmail.com', '121212', 'anhnen1.jpg', '0123456789', 'teacher', 'fsfgfdg', 'gfgfdg', 'fgdfgfdg', 'fgdfgfd', 'fdgfdg', '2025-02-23'),
(15, 'thanh122222222222', 'thanhle30833452011115@gmail.com', '212212212', 'bang4.jpg', '0123456789', 'teacher', '122222222222222222222222222', '3333123333333333', '12312', '12312', '12312', '2025-02-25'),
(16, 'thanh', 'thanhle30832222345205@gmail.com', '122121221', 'pngtree-woman-holding-yellow-book-student-graphy-higher-education-blue-people-university-png-image_12597375-Photoroom.png', '0123456789', 'teacher', '1wadfsadhfgjkl.jhgfddzfghgfdsdfgdhjhgfddfghg', '3333123333333333', 'sdfsfs', 'fsdfsdfsd', 'sdfsdfs', '2025-02-25'),
(17, 'thanh', 'thanhle30833452222223305@gmail.com', '121231312', 'chung-chi-tieng-anh-topica.jpeg', '123123123', 'teacher', '123123123', '1231231231', '2123123123', '123123123', '1231231', '2025-02-25'),
(18, 'thanh', 'cedwards32144444@aovgarenar.com', '2341234234', 'anhnen1.jpg', '1234124234', 'teacher', '23423423', '23423432', '4234124', '313242134', '234324', '2025-02-25'),
(19, 'thanh', 'thanhle308204444445@gmail.com', '1234566', 'bang3.jpg', '0123456789', 'student', '', '', '', '', '', '2025-02-25'),
(20, 'thanh', 'cedwards321234324532@aovgarenar.com', '23423523523', 'pngtree-woman-holding-yellow-book-student-graphy-higher-education-blue-people-university-png-image_12597375-Photoroom.png', '0123456789', 'student', '', '', '', '', '', '2025-02-25'),
(21, 'thanh', 'thanhle30833452qqqqqqqqqqqq05@gmail.com', '11111111', 'chung-chi-tieng-anh-topica.jpeg', '0123456789', 'teacher', '222', '2', '2', '2', '2', '2025-02-25'),
(22, 'thanh1111', 'cedwardseeee321@aovgarenar.com', '12313', 'Screenshot 2025-02-25 221351.png', '1111', 'teacher', '111', '111', '111', '111', '111', '2025-02-25');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `course_registrations`
--
ALTER TABLE `course_registrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `course_schedules`
--
ALTER TABLE `course_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT cho bảng `course_registrations`
--
ALTER TABLE `course_registrations`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `course_schedules`
--
ALTER TABLE `course_schedules`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT cho bảng `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
