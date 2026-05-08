-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- 主機： 127.0.0.1
-- 產生時間： 2023-06-12 17:43:54
-- 伺服器版本： 10.4.27-MariaDB
-- PHP 版本： 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 資料庫： `taxi`
--

-- --------------------------------------------------------

--
-- 資料表結構 `driver`
--

CREATE TABLE `driver` (
  `account` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `pwd` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `driver`
--

INSERT INTO `driver` (`account`, `pwd`) VALUES
('Tian', '1203');

-- --------------------------------------------------------

--
-- 資料表結構 `reverse`
--

CREATE TABLE `reverse` (
  `form_id` int(100) NOT NULL,
  `name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `day` date NOT NULL,
  `time` time(6) NOT NULL,
  `start` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `end` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `number` int(50) NOT NULL,
  `phone` text NOT NULL,
  `memo` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `drive_reply` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `user_reply` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `reverse`
--

INSERT INTO `reverse` (`form_id`, `name`, `day`, `time`, `start`, `end`, `number`, `phone`, `memo`, `drive_reply`, `user_reply`) VALUES
(100, '林仙安', '2023-06-12', '13:10:00.000000', '虎尾', '斗六', 1, '0977396915', '                ', '同意訂單', '同意'),
(101, '楊苓', '2023-06-12', '15:30:00.000000', '麥寮', '斗六', 2, '0909398663', '         帶了一隻貓       ', '延後10-15分鐘', '同意'),
(102, '許搏翰', '2023-06-12', '15:25:00.000000', '斗南', '二崙', 1, '0985632147', ' ', '另外排車', '同意'),
(103, '陳宜琳', '2023-06-12', '15:30:00.000000', '斗南', '斗六', 1, '0926587432', ' ', '否決訂單', '同意'),
(105, '周鈺庭', '2023-06-12', '17:40:00.000000', '斗六', '二崙', 2, '0912365487', ' ', '同意訂單', '');

--
-- 已傾印資料表的索引
--

--
-- 資料表索引 `driver`
--
ALTER TABLE `driver`
  ADD PRIMARY KEY (`account`);

--
-- 資料表索引 `reverse`
--
ALTER TABLE `reverse`
  ADD PRIMARY KEY (`form_id`) USING BTREE;

--
-- 在傾印的資料表使用自動遞增(AUTO_INCREMENT)
--

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `reverse`
--
ALTER TABLE `reverse`
  MODIFY `form_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
