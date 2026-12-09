-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 09 2026 г., 06:57
-- Версия сервера: 8.0.19
-- Версия PHP: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `rgr_gainullina_news`
--

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id` int NOT NULL,
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `level`, `created_at`) VALUES
(1, 'РГР по Web-программированию', 'Выполнила: Гайнуллина Алия Риантовна', 'Колледж', '2026-12-02'),
(2, 'Фестиваль', 'На главной площади состоится фестиваль цветов', 'Город', '2026-06-12'),
(3, 'хк Азамат Юлайкин выйграли дома', 'хк АЮ выйграли матч со счетом 3:2', 'Город', '2026-11-29'),
(4, 'Рамштайн выступят в ауле', 'Рамштайн едут с концертом в Агаповку, ww', 'Регион', '2026-05-03'),
(5, 'Джингл Беллс', 'В Уфу пришел снег а с ним и гололед на дорогах', 'Город', '2026-11-29'),
(6, 'Хогвартс на арт-квадрате', 'в арт квадрате открыли кофейню по тематике популярной франшизы', 'Город', '2026-12-01'),
(7, 'Дядя покинул фалконов', 'Кэрриган покидает команду после последнего мажора', 'Регион', '2026-10-27'),
(8, 'Дети сходят с ума', '\"Пока шел по улице раз 15 услышал \"я тебя могну\"\", тренд выходит из под контроля', 'Город', '2026-11-17'),
(9, 'Еще фестиваль', 'В уфе пройдет фестиваль учпучмаков', 'Город', '2026-11-05'),
(10, 'Всемирный больничный', '60% работников мира взяли больничный на 19 ноября - дату выхода ГТА6', 'Регион', '2026-11-22'),
(11, '%хтмыл%', 'ващета правильно аштимиэль', 'Колледж', '2026-10-19'),
(12, '  Заголовок  ', 'Прото заголовок с пробелами в начале и в конце', 'Колледж', '2026-09-21');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `email`, `password_hash`, `name`, `role`) VALUES
(1, 'aliya@example.test', '$2y$10$cthA1fHa6hDj6loyT0uCc.K4SP45Hgj5N4iXWqfBM.Nyo/Bj6aPgq', 'Алия', 'admin');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
