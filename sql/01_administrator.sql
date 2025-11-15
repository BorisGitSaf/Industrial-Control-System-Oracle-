</select>-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Апр 30 2025 г., 09:14
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `pivco_database`
--

-- --------------------------------------------------------

--
-- Структура таблицы `clients`
--

CREATE TABLE `clients` (
  `cli_id` int(11) NOT NULL,
  `cli_name` varchar(50) NOT NULL,
  `cli_represent` varchar(50) DEFAULT NULL,
  `cli_email` varchar(50) DEFAULT NULL,
  `cli_phone` varchar(20) DEFAULT NULL,
  `cli_bank_number` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `clients`
--

INSERT INTO `clients` (`cli_id`, `cli_name`, `cli_represent`, `cli_email`, `cli_phone`, `cli_bank_number`) VALUES
(2, 'Красное и белое', 'Чапаев', 'kb@mail', '+7-999-131-24', '138A113-67');

-- --------------------------------------------------------

--
-- Структура таблицы `components`
--

CREATE TABLE `components` (
  `com_id` int(11) NOT NULL,
  `com_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `comp_in_prod`
--

CREATE TABLE `comp_in_prod` (
  `cip_id` int(11) NOT NULL,
  `cip_prod_id` int(11) NOT NULL,
  `cip_comp_id` int(11) NOT NULL,
  `cip_quatity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `departments`
--

CREATE TABLE `departments` (
  `dep_id` int(11) NOT NULL,
  `dep_name` varchar(50) NOT NULL,
  `dep_manager_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `departments`
--

INSERT INTO `departments` (`dep_id`, `dep_name`, `dep_manager_id`) VALUES
(1, 'Администрация', 3),
(2, 'Маркетинг', 8),
(3, 'Охрана', 19),
(4, 'Разработка', 16),
(5, 'Производство', 15),
(6, 'Склад', 5),
(7, 'it', 7);

-- --------------------------------------------------------

--
-- Структура таблицы `documentation`
--

CREATE TABLE `documentation` (
  `doc_id` int(11) NOT NULL,
  `doc_prd_id` int(11) NOT NULL,
  `doc_type_id` int(11) DEFAULT NULL,
  `doc_auth_id` int(11) DEFAULT NULL,
  `doc_checked_id` int(11) DEFAULT NULL,
  `doc_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `document_type`
--

CREATE TABLE `document_type` (
  `dtp_id` int(11) NOT NULL,
  `dtp_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `employees`
--

CREATE TABLE `employees` (
  `emp_id` int(11) NOT NULL,
  `emp_firstname` varchar(30) NOT NULL,
  `emp_surname` varchar(30) NOT NULL,
  `emp_dep_id` int(11) DEFAULT NULL,
  `emp_manager_id` int(11) DEFAULT NULL,
  `emp_salary` int(11) NOT NULL DEFAULT 0,
  `emp_phone` varchar(15) DEFAULT NULL,
  `emp_role_id` int(11) DEFAULT NULL,
  `emp_login` varchar(50) NOT NULL,
  `emp_pass` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `employees`
--

INSERT INTO `employees` (`emp_id`, `emp_firstname`, `emp_surname`, `emp_dep_id`, `emp_manager_id`, `emp_salary`, `emp_phone`, `emp_role_id`, `emp_login`, `emp_pass`) VALUES
(1, 'Артем', 'Абрамов', 4, 16, 0, NULL, 7, 'artema', 'dev123'),
(2, 'Тимур', 'Гайнуллин', 4, 16, 0, NULL, 7, 'timurg', 'code456'),
(3, 'Борис', 'Сафонов', 1, NULL, 200000, NULL, 3, 'boriss', 'root999'),
(4, 'dba', 'dba', NULL, NULL, 111, NULL, 1, 'admin', 'admin'),
(5, 'Владислав', 'Денисов', 6, 3, 0, NULL, 8, 'vladislavd', 'skl789'),
(6, 'Светлана', 'Дмитриева', 2, 8, 0, NULL, 5, 'svetlanad', 'mkt321'),
(7, 'Никита', 'Донских', 6, 5, 0, NULL, 8, 'nikitad', 'skl654'),
(8, 'Анна', 'Евсеева', 2, 3, 0, NULL, 5, 'annae', 'mkt987'),
(9, 'Сергей', 'Журавлев', 5, 15, 0, NULL, 8, 'sergeyz', 'prod147'),
(10, 'Александр', 'Залозных', 4, 16, 0, NULL, 7, 'alexz', 'dev852'),
(11, 'Федор', 'Ипатов', 2, 8, 0, NULL, 5, 'fedori', 'mkt159'),
(12, 'Евгений', 'Коновалов', 7, 3, 0, NULL, 9, 'evgeniik', 'it753'),
(13, 'Валентин', 'Круглов', 6, 5, 0, NULL, 8, 'valentink', 'misc000'),
(14, 'Анастасия', 'Крюкова', 2, 8, 0, NULL, 5, 'anastasiak', 'mkt963'),
(15, 'Василий', 'Кузнецов', 5, 3, 0, NULL, 6, 'vasiliyk', 'prod258'),
(16, 'Константин', 'Рукавишников', 4, 3, -3, NULL, 7, 'konstantinr', 'dev741'),
(17, 'Александр', 'Свирко', 4, 16, 0, NULL, 7, 'alexs', 'dev369'),
(18, 'Михаил', 'Сорокин', 6, 5, 0, NULL, 8, 'mikhails', 'skl147'),
(19, 'Павел', 'Якимов', 3, 3, 0, NULL, 9, 'pavely', 'pavely');

-- --------------------------------------------------------

--
-- Структура таблицы `freelancers`
--

CREATE TABLE `freelancers` (
  `frl_id` int(11) NOT NULL,
  `frl_name` varchar(100) NOT NULL,
  `frl_profession` varchar(100) DEFAULT NULL,
  `frl_task_id` int(11) DEFAULT NULL,
  `frl_salary` int(11) DEFAULT NULL,
  `frl_email` varchar(50) DEFAULT NULL,
  `frl_phone` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `freelancers`
--

INSERT INTO `freelancers` (`frl_id`, `frl_name`, `frl_profession`, `frl_task_id`, `frl_salary`, `frl_email`, `frl_phone`) VALUES
(1, 'Мел Гибсон', 'Оператор', 12, 100, 'mel@mail', '+1-142-323-34-1');

-- --------------------------------------------------------

--
-- Структура таблицы `items`
--

CREATE TABLE `items` (
  `itm_id` int(11) NOT NULL,
  `itm_name` varchar(50) NOT NULL,
  `itm_price` int(11) NOT NULL,
  `itm_quantity` int(11) NOT NULL,
  `itm_supplier_id` int(11) DEFAULT NULL,
  `itm_status_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `items`
--

INSERT INTO `items` (`itm_id`, `itm_name`, `itm_price`, `itm_quantity`, `itm_supplier_id`, `itm_status_id`) VALUES
(1, 'Процессор', 50, 5, 3, 2),
(2, 'Наклейки с российским флагом', 25, 5, 1, 1),
(5, 'a', 1, 1, 1, 5);

-- --------------------------------------------------------

--
-- Структура таблицы `item_status`
--

CREATE TABLE `item_status` (
  `ist_id` int(11) NOT NULL,
  `ist_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `item_status`
--

INSERT INTO `item_status` (`ist_id`, `ist_name`) VALUES
(1, 'need to order'),
(2, 'ordering'),
(3, 'waiting for delivery'),
(4, 'present'),
(5, 'wasted');

-- --------------------------------------------------------

--
-- Структура таблицы `letters`
--

CREATE TABLE `letters` (
  `ltr_id` int(11) NOT NULL,
  `ltr_from_id` int(11) NOT NULL,
  `ltr_to_id` int(11) NOT NULL,
  `ltr_content` varchar(500) NOT NULL,
  `ltr_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `ord_id` int(11) NOT NULL,
  `ord_cli_id` int(11) NOT NULL,
  `ord_prod_id` int(11) DEFAULT NULL,
  `ord_prod_num` int(11) NOT NULL,
  `ord_price` int(11) NOT NULL,
  `ord_term` date NOT NULL,
  `ord_status_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`ord_id`, `ord_cli_id`, `ord_prod_id`, `ord_prod_num`, `ord_price`, `ord_term`, `ord_status_id`) VALUES
(1, 2, 1, 5, 14995, '2025-05-08', 3),
(2, 2, 1, 5, 14995, '2025-05-08', 1),
(3, 2, 1, 5, 14995, '2025-05-08', 3),
(4, 2, 1, 5, 14995, '2025-05-08', 3);

-- --------------------------------------------------------

--
-- Структура таблицы `order_status`
--

CREATE TABLE `order_status` (
  `ost_id` int(11) NOT NULL,
  `ost_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `order_status`
--

INSERT INTO `order_status` (`ost_id`, `ost_name`) VALUES
(3, 'done'),
(1, 'in process'),
(2, 'paused'),
(4, 'reclaimed');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `prod_id` int(11) NOT NULL,
  `prod_name` text NOT NULL,
  `prod_price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`prod_id`, `prod_name`, `prod_price`) VALUES
(1, 'Наливайка', 2999);

-- --------------------------------------------------------

--
-- Структура таблицы `roles`
--

CREATE TABLE `roles` (
  `rol_id` int(11) NOT NULL,
  `rol_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `roles`
--

INSERT INTO `roles` (`rol_id`, `rol_name`) VALUES
(3, 'boss'),
(9, 'connect'),
(1, 'dba'),
(7, 'development'),
(5, 'marketing'),
(6, 'production'),
(8, 'storage');

-- --------------------------------------------------------

--
-- Структура таблицы `suppliers`
--

CREATE TABLE `suppliers` (
  `spl_id` int(11) NOT NULL,
  `spl_name` varchar(50) NOT NULL,
  `spl_email` varchar(50) DEFAULT NULL,
  `spl_bank_num` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `suppliers`
--

INSERT INTO `suppliers` (`spl_id`, `spl_name`, `spl_email`, `spl_bank_num`) VALUES
(1, 'Чип и дип', 'chip@pik.ru', 'S132-883'),
(3, 'Китай', '', '');

-- --------------------------------------------------------

--
-- Структура таблицы `tasks`
--

CREATE TABLE `tasks` (
  `tsk_id` int(11) NOT NULL,
  `tsk_from_id` int(11) NOT NULL,
  `tsk_to_id` int(11) NOT NULL,
  `tsk_content` varchar(1000) NOT NULL,
  `tsk_deadline` date DEFAULT NULL,
  `tsk_status_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `tasks`
--

INSERT INTO `tasks` (`tsk_id`, `tsk_from_id`, `tsk_to_id`, `tsk_content`, `tsk_deadline`, `tsk_status_id`) VALUES
(4, 3, 3, ' Делай делай делай сайт', '2025-04-30', 2),
(5, 3, 8, 'Сделай презентацию', '2025-04-30', 5),
(6, 3, 8, 'Сделай презентацию', '2025-04-30', 5),
(7, 3, 8, 'Сделай презентацию', '2025-04-30', 5),
(8, 3, 8, 'Сделай презентацию', '2025-04-30', 5),
(9, 3, 8, 'Сделай презентацию', '2025-04-30', 5),
(10, 3, 8, 'Сделай презентацию', '2025-04-30', 5),
(11, 3, 8, 'Сделай презентацию', '2025-04-30', 2),
(12, 3, 8, 'Надо фильм сделать', '2025-04-30', 6),
(13, 3, 3, ' Делай делай делай сайт', '2025-04-12', 5),
(14, 3, 12, 'Сделай сайт', '2025-05-01', 5);

-- --------------------------------------------------------

--
-- Структура таблицы `task_status`
--

CREATE TABLE `task_status` (
  `tst_id` int(11) NOT NULL,
  `tst_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `task_status`
--

INSERT INTO `task_status` (`tst_id`, `tst_name`) VALUES
(5, 'done'),
(2, 'in process'),
(3, 'not started'),
(4, 'paused'),
(6, 'rejected');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`cli_id`);

--
-- Индексы таблицы `components`
--
ALTER TABLE `components`
  ADD PRIMARY KEY (`com_id`),
  ADD UNIQUE KEY `com_name` (`com_name`);

--
-- Индексы таблицы `comp_in_prod`
--
ALTER TABLE `comp_in_prod`
  ADD PRIMARY KEY (`cip_id`),
  ADD KEY `fk_cip_product` (`cip_prod_id`),
  ADD KEY `fk_cip_component` (`cip_comp_id`);

--
-- Индексы таблицы `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`dep_id`),
  ADD UNIQUE KEY `dep_name` (`dep_name`),
  ADD KEY `dep_manager_id` (`dep_manager_id`);

--
-- Индексы таблицы `documentation`
--
ALTER TABLE `documentation`
  ADD PRIMARY KEY (`doc_id`),
  ADD KEY `fk_doc_product` (`doc_prd_id`),
  ADD KEY `fk_doc_auth` (`doc_auth_id`),
  ADD KEY `fk_doc_check` (`doc_checked_id`),
  ADD KEY `fk_doc_type` (`doc_type_id`);

--
-- Индексы таблицы `document_type`
--
ALTER TABLE `document_type`
  ADD PRIMARY KEY (`dtp_id`);

--
-- Индексы таблицы `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`emp_id`),
  ADD UNIQUE KEY `emp_login` (`emp_login`),
  ADD KEY `fk_emp_managers` (`emp_manager_id`),
  ADD KEY `fk_emp_roles` (`emp_role_id`),
  ADD KEY `fk_emp_deps` (`emp_dep_id`);

--
-- Индексы таблицы `freelancers`
--
ALTER TABLE `freelancers`
  ADD PRIMARY KEY (`frl_id`),
  ADD KEY `fk_freelance_task` (`frl_task_id`);

--
-- Индексы таблицы `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`itm_id`),
  ADD UNIQUE KEY `itm_name` (`itm_name`),
  ADD KEY `fk_item_supplier` (`itm_supplier_id`),
  ADD KEY `fk_status_id` (`itm_status_id`);

--
-- Индексы таблицы `item_status`
--
ALTER TABLE `item_status`
  ADD PRIMARY KEY (`ist_id`);

--
-- Индексы таблицы `letters`
--
ALTER TABLE `letters`
  ADD PRIMARY KEY (`ltr_id`),
  ADD KEY `fk_letter_from` (`ltr_from_id`),
  ADD KEY `fk_letter_to` (`ltr_to_id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ord_id`),
  ADD KEY `fk_ord_client` (`ord_cli_id`),
  ADD KEY `fk_ord_status` (`ord_status_id`),
  ADD KEY `fk_ord_prod` (`ord_prod_id`);

--
-- Индексы таблицы `order_status`
--
ALTER TABLE `order_status`
  ADD PRIMARY KEY (`ost_id`),
  ADD UNIQUE KEY `ost_name` (`ost_name`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`prod_id`);

--
-- Индексы таблицы `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`rol_id`),
  ADD UNIQUE KEY `rol_name` (`rol_name`),
  ADD KEY `rol_id` (`rol_id`);

--
-- Индексы таблицы `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`spl_id`),
  ADD UNIQUE KEY `spl_name` (`spl_name`);

--
-- Индексы таблицы `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`tsk_id`),
  ADD KEY `fk_task_from` (`tsk_from_id`),
  ADD KEY `fk_task_to` (`tsk_to_id`),
  ADD KEY `fk_task_status` (`tsk_status_id`);

--
-- Индексы таблицы `task_status`
--
ALTER TABLE `task_status`
  ADD PRIMARY KEY (`tst_id`),
  ADD UNIQUE KEY `tst_name` (`tst_name`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `clients`
--
ALTER TABLE `clients`
  MODIFY `cli_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `components`
--
ALTER TABLE `components`
  MODIFY `com_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `comp_in_prod`
--
ALTER TABLE `comp_in_prod`
  MODIFY `cip_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `departments`
--
ALTER TABLE `departments`
  MODIFY `dep_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `documentation`
--
ALTER TABLE `documentation`
  MODIFY `doc_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `document_type`
--
ALTER TABLE `document_type`
  MODIFY `dtp_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `employees`
--
ALTER TABLE `employees`
  MODIFY `emp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT для таблицы `freelancers`
--
ALTER TABLE `freelancers`
  MODIFY `frl_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `items`
--
ALTER TABLE `items`
  MODIFY `itm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `item_status`
--
ALTER TABLE `item_status`
  MODIFY `ist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `letters`
--
ALTER TABLE `letters`
  MODIFY `ltr_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `ord_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `order_status`
--
ALTER TABLE `order_status`
  MODIFY `ost_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `prod_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `roles`
--
ALTER TABLE `roles`
  MODIFY `rol_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `spl_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `tasks`
--
ALTER TABLE `tasks`
  MODIFY `tsk_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `task_status`
--
ALTER TABLE `task_status`
  MODIFY `tst_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `comp_in_prod`
--
ALTER TABLE `comp_in_prod`
  ADD CONSTRAINT `fk_cip_component` FOREIGN KEY (`cip_comp_id`) REFERENCES `components` (`com_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cip_product` FOREIGN KEY (`cip_prod_id`) REFERENCES `products` (`prod_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_ibfk_1` FOREIGN KEY (`dep_manager_id`) REFERENCES `employees` (`emp_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `documentation`
--
ALTER TABLE `documentation`
  ADD CONSTRAINT `fk_doc_auth` FOREIGN KEY (`doc_auth_id`) REFERENCES `employees` (`emp_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_doc_check` FOREIGN KEY (`doc_checked_id`) REFERENCES `employees` (`emp_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_doc_product` FOREIGN KEY (`doc_prd_id`) REFERENCES `products` (`prod_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_doc_type` FOREIGN KEY (`doc_type_id`) REFERENCES `document_type` (`dtp_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `fk_emp_deps` FOREIGN KEY (`emp_dep_id`) REFERENCES `departments` (`dep_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_emp_managers` FOREIGN KEY (`emp_manager_id`) REFERENCES `employees` (`emp_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_emp_roles` FOREIGN KEY (`emp_role_id`) REFERENCES `roles` (`rol_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `freelancers`
--
ALTER TABLE `freelancers`
  ADD CONSTRAINT `fk_freelance_task` FOREIGN KEY (`frl_task_id`) REFERENCES `tasks` (`tsk_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `fk_item_supplier` FOREIGN KEY (`itm_supplier_id`) REFERENCES `suppliers` (`spl_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_status_id` FOREIGN KEY (`itm_status_id`) REFERENCES `item_status` (`ist_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `letters`
--
ALTER TABLE `letters`
  ADD CONSTRAINT `fk_letter_from` FOREIGN KEY (`ltr_from_id`) REFERENCES `employees` (`emp_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_letter_to` FOREIGN KEY (`ltr_to_id`) REFERENCES `employees` (`emp_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_ord_client` FOREIGN KEY (`ord_cli_id`) REFERENCES `clients` (`cli_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ord_prod` FOREIGN KEY (`ord_prod_id`) REFERENCES `products` (`prod_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ord_status` FOREIGN KEY (`ord_status_id`) REFERENCES `order_status` (`ost_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `fk_task_from` FOREIGN KEY (`tsk_from_id`) REFERENCES `employees` (`emp_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_task_status` FOREIGN KEY (`tsk_status_id`) REFERENCES `task_status` (`tst_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_task_to` FOREIGN KEY (`tsk_to_id`) REFERENCES `employees` (`emp_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
