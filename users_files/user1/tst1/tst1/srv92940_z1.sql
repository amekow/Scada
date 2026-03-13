-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sty 19, 2026 at 01:33 PM
-- Wersja serwera: 10.11.14-MariaDB
-- Wersja PHP: 8.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Baza danych: `srv92940_z1`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `domeny`
--

CREATE TABLE `domeny` (
  `id` int(11) NOT NULL,
  `host` varchar(30) NOT NULL,
  `port` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Zrzut danych tabeli `domeny`
--

INSERT INTO `domeny` (`id`, `host`, `port`, `user_id`) VALUES
(1, 'wp.pl', 80, 2),
(2, 'pbs.edu.pl', 80, 11),
(4, 'pbs.edu.pl', 80, 3);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `lab3`
--

CREATE TABLE `lab3` (
  `id` int(11) NOT NULL,
  `ipaddress` varchar(15) NOT NULL,
  `datetime` datetime NOT NULL,
  `browser` varchar(100) NOT NULL,
  `scr_width` smallint(6) NOT NULL,
  `scr_height` smallint(6) NOT NULL,
  `win_width` smallint(6) NOT NULL,
  `win_height` smallint(6) NOT NULL,
  `colors` int(11) NOT NULL,
  `cookies_enabled` tinyint(1) NOT NULL,
  `java_enabled` tinyint(1) NOT NULL,
  `language` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_polish_ci;

--
-- Zrzut danych tabeli `lab3`
--

INSERT INTO `lab3` (`id`, `ipaddress`, `datetime`, `browser`, `scr_width`, `scr_height`, `win_width`, `win_height`, `colors`, `cookies_enabled`, `java_enabled`, `language`) VALUES
(1, '188.47.78.208', '2025-11-20 09:37:33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:145.0) Gecko/20100101 Firefox/145.0', 1440, 900, 1440, 739, 24, 1, 0, 'pl'),
(2, '188.47.78.208', '2025-11-20 09:38:33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:145.0) Gecko/20100101 Firefox/145.0', 1440, 900, 1440, 739, 24, 1, 0, 'pl'),
(3, '188.47.78.208', '2025-11-20 09:38:38', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:145.0) Gecko/20100101 Firefox/145.0', 1440, 900, 1440, 739, 24, 1, 0, 'pl'),
(4, '188.47.78.208', '2025-11-20 10:02:32', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:145.0) Gecko/20100101 Firefox/145.0', 1440, 900, 1440, 489, 24, 1, 0, 'pl'),
(5, '62.122.117.209', '2025-11-20 17:42:49', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:145.0) Gecko/20100101 Firefox/145.0', 1536, 864, 1536, 678, 24, 1, 0, 'pl'),
(6, '62.122.117.209', '2025-11-20 17:44:05', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Sa', 1536, 864, 759, 731, 24, 1, 0, 'pl'),
(7, '62.122.117.209', '2025-11-20 17:44:34', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Sa', 1536, 864, 759, 731, 24, 1, 0, 'pl'),
(8, '83.11.90.28', '2025-11-24 12:41:50', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:145.0) Gecko/20100101 Firefox/145.0', 1536, 864, 1536, 678, 24, 1, 0, 'pl'),
(9, '83.11.90.28', '2025-11-24 12:42:28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:145.0) Gecko/20100101 Firefox/145.0', 1536, 864, 1536, 678, 24, 1, 0, 'pl'),
(10, '83.11.90.28', '2025-11-24 13:04:08', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:145.0) Gecko/20100101 Firefox/145.0', 1536, 864, 1536, 678, 24, 1, 0, 'pl'),
(11, '46.239.136.53', '2025-11-24 13:32:34', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Sa', 1920, 1080, 1097, 540, 24, 1, 0, 'en-US'),
(12, '104.28.138.107', '2025-12-01 23:47:06', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_6_2 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Ve', 393, 852, 393, 659, 24, 1, 0, 'pl-PL'),
(13, '104.28.138.107', '2025-12-01 23:47:21', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_6_2 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Ve', 393, 852, 393, 659, 24, 1, 0, 'pl-PL');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(128) NOT NULL,
  `password` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_polish_ci;

--
-- Zrzut danych tabeli `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'user1', 'pass1'),
(2, 'user2', 'pass2'),
(3, 'a', 'a'),
(4, 'grad', 'grad'),
(5, 'f', 'f'),
(6, 'grad2', 'grad'),
(7, 'grad4', 'grad'),
(8, 'admin', 'admin'),
(9, 'grad3', 'grad'),
(10, 'grad5', 'grad'),
(11, 'grad6', 'grad'),
(12, 'H', 'H');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `domeny`
--
ALTER TABLE `domeny`
  ADD PRIMARY KEY (`id`),
  ADD KEY `domeny_ibfk_1` (`user_id`);

--
-- Indeksy dla tabeli `lab3`
--
ALTER TABLE `lab3`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT dla zrzuconych tabel
--

--
-- AUTO_INCREMENT dla tabeli `domeny`
--
ALTER TABLE `domeny`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT dla tabeli `lab3`
--
ALTER TABLE `lab3`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT dla tabeli `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ograniczenia dla zrzutów tabel
--

--
-- Ograniczenia dla tabeli `domeny`
--
ALTER TABLE `domeny`
  ADD CONSTRAINT `domeny_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
