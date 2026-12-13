-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 13/12/2026 às 19:59
-- Versão do servidor: 10.11.19-MariaDB
-- Versão do PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `rt_foods`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1797181978),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1797181978;', 1797181978);

-- --------------------------------------------------------

--
-- Estrutura para tabela `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `cash_entries`
--

CREATE TABLE `cash_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(3) NOT NULL,
  `category` varchar(30) NOT NULL,
  `description` varchar(150) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `date` date NOT NULL,
  `payment_method` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `customers`
--

INSERT INTO `customers` (`id`, `name`, `phone`, `address`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'Patricia', '(34) 9888-8888', 'Rua Venezuela n98, bairro independencia', NULL, '2026-12-13 20:20:44', '2026-12-13 20:20:44'),
(2, 'Sobrinho', '(34) 9887-5665', 'Rua Estados Unidos, 805, Independencia', NULL, '2026-12-13 20:47:49', '2026-12-13 20:47:49'),
(3, 'teste', '(34) 2342-3523', 'rua teste, 7, teste', NULL, '2026-12-13 20:50:13', '2026-12-13 20:50:13'),
(4, 'Mesa 1', '(34) 98877-8787', NULL, NULL, '2026-12-13 21:04:28', '2026-12-13 21:04:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `failed_jobs`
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
-- Estrutura para tabela `jobs`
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
-- Estrutura para tabela `job_batches`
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
-- Estrutura para tabela `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_13_000001_create_suppliers_table', 2),
(5, '2026_12_13_000002_create_staff_members_table', 2),
(6, '2026_12_13_000003_create_staff_payments_table', 2),
(7, '2026_12_13_000004_create_staff_work_days_table', 2),
(8, '2026_12_13_000005_create_products_table', 3),
(9, '2026_12_13_000006_create_orders_table', 4),
(10, '2026_12_13_000007_create_order_items_table', 4),
(11, '2026_12_13_000008_create_stock_items_table', 5),
(12, '2026_12_13_000009_create_cash_entries_table', 6),
(13, '2026_12_13_000010_create_customers_table', 7),
(14, '2026_12_13_000011_create_salon_tables_table', 7),
(15, '2026_12_13_000012_add_customer_and_ready_to_orders_table', 7);

-- --------------------------------------------------------

--
-- Estrutura para tabela `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `type` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `table_number` varchar(10) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'recebido',
  `status_changed_at` timestamp NULL DEFAULT NULL,
  `ready_at` timestamp NULL DEFAULT NULL,
  `payment_method` varchar(20) NOT NULL,
  `change_for` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_id`, `customer_name`, `customer_phone`, `type`, `address`, `table_number`, `status`, `status_changed_at`, `ready_at`, `payment_method`, `change_for`, `subtotal`, `delivery_fee`, `discount`, `total`, `notes`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'Patricia', '(34) 9888-8888', 'delivery', 'Rua Venezuela n98, bairro independencia', NULL, 'concluido', '2026-12-13 20:21:23', NULL, 'credito', NULL, 77.00, 5.00, 0.00, 82.00, NULL, '2026-12-13 20:20:44', '2026-12-13 20:21:23'),
(2, 3, 1, 'Caio', '(34) 9888-8888', 'delivery', 'Rua Maria Moreira, 54, Bairro Vieno', NULL, 'recebido', '2026-12-13 20:47:05', NULL, 'pix', NULL, 73.00, 5.00, 0.00, 78.00, NULL, '2026-12-13 20:47:05', '2026-12-13 20:47:05'),
(3, 3, 2, 'Sobrinho', '(34) 9887-5665', 'delivery', 'Rua Estados Unidos, 805, Independencia', NULL, 'recebido', '2026-12-13 20:47:49', NULL, 'pix', NULL, 80.00, 5.00, 0.00, 85.00, NULL, '2026-12-13 20:47:49', '2026-12-13 20:47:49'),
(4, 3, 3, 'teste', '(34) 2342-3523', 'delivery', 'rua teste, 7, teste', NULL, 'recebido', '2026-12-13 20:50:13', NULL, 'dinheiro', 70.00, 55.00, 5.00, 0.00, 60.00, NULL, '2026-12-13 20:50:13', '2026-12-13 20:50:13'),
(5, 3, 4, 'Mesa 1', '(34) 98877-8787', 'salao', NULL, '1', 'recebido', '2026-12-13 21:04:28', NULL, 'credito', NULL, 73.00, 0.00, 0.00, 73.00, NULL, '2026-12-13 21:04:28', '2026-12-13 21:04:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `second_product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category` varchar(20) NOT NULL,
  `description` varchar(255) NOT NULL,
  `border` varchar(60) DEFAULT NULL,
  `border_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `base_price` decimal(10,2) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `notes` varchar(255) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `second_product_id`, `category`, `description`, `border`, `border_price`, `base_price`, `unit_price`, `quantity`, `notes`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 'pizza', 'Pizza ½ 4 Queijos + ½ Calabresa', 'Vulcão M', 12.00, 65.00, 65.00, 1, NULL, 77.00, '2026-12-13 20:20:44', '2026-12-13 20:20:44'),
(2, 2, 1, 2, 'pizza', 'Pizza ½ Calabresa + ½ 4 Queijos', 'Catupiry', 8.00, 65.00, 65.00, 1, NULL, 73.00, '2026-12-13 20:47:05', '2026-12-13 20:47:05'),
(3, 3, 2, NULL, 'pizza', 'Pizza 4 Queijos', 'Vulcão G', 15.00, 65.00, 65.00, 1, NULL, 80.00, '2026-12-13 20:47:49', '2026-12-13 20:47:49'),
(4, 4, 1, NULL, 'pizza', 'Pizza Calabresa', NULL, 0.00, 55.00, 55.00, 1, NULL, 55.00, '2026-12-13 20:50:13', '2026-12-13 20:50:13'),
(5, 5, 2, 1, 'pizza', 'Pizza ½ 4 Queijos + ½ Calabresa', 'Catupiry', 8.00, 65.00, 65.00, 1, NULL, 73.00, '2026-12-13 21:04:28', '2026-12-13 21:04:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `ingredients` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `products`
--

INSERT INTO `products` (`id`, `category`, `name`, `ingredients`, `price`, `cost`, `notes`, `active`, `created_at`, `updated_at`) VALUES
(1, 'pizza', 'Calabresa', '[\"Molho de tomate\",\"Calabresa\",\"Cebola\",\"Mussarela\",\"Oregano\",\"\\u00d3regano\"]', 55.00, 0.00, 'Calabresa acebolada', 1, '2026-12-13 19:56:37', '2026-12-13 20:00:06'),
(2, 'pizza', '4 Queijos', '[\"Molho de tomate\",\"Mussarela\",\"Cream Chese\",\"Catupiry\",\"Provolone\",\"\\u00d3regano\",\"Azeitona\"]', 65.00, 0.00, NULL, 1, '2026-12-13 19:59:45', '2026-12-13 19:59:56');

-- --------------------------------------------------------

--
-- Estrutura para tabela `salon_tables`
--

CREATE TABLE `salon_tables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `number` smallint(5) UNSIGNED NOT NULL,
  `seats` tinyint(3) UNSIGNED NOT NULL DEFAULT 4,
  `area` varchar(40) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `salon_tables`
--

INSERT INTO `salon_tables` (`id`, `number`, `seats`, `area`, `created_at`, `updated_at`) VALUES
(1, 1, 4, NULL, '2026-12-13 21:04:05', '2026-12-13 21:04:05');

-- --------------------------------------------------------

--
-- Estrutura para tabela `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('bPc68nPY0fFtWVYOBDVObpPQC6ePVSSrmY44cIPB', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI3elhXdVo1UmtpRDJUTlF1S0k1RDJaMlpnY0pyeTV1WDJsV2JqZ3RHIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3BlZGlkb3MifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2NhcmRhcGlvIiwicm91dGUiOiJjYXJkYXBpby5pbmRleCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MywicGFzc3dvcmRfaGFzaF93ZWIiOiIyYzgwZmU0YzZlMTY3MmNjYzRlZDY0YWE4MTc5ZWRkNGEwYjY0MDgzOTFiMDM3OGU3OTc4MjlmNmYyMDQ4YTcxIn0=', 1797187513),
('EBFuxcGqmEUZCCeUFQlzaRlsFR9PS7lG99hygPSr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJYSnNQT3dJT1JJYTE0bTg5Y3JMWWFtVlVzeDZsNlVnbE91SnUyS01zIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1797181865);

-- --------------------------------------------------------

--
-- Estrutura para tabela `staff_members`
--

CREATE TABLE `staff_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(20) NOT NULL,
  `role` varchar(60) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `document` varchar(20) DEFAULT NULL,
  `pix_key` varchar(255) DEFAULT NULL,
  `daily_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `started_at` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `staff_members`
--

INSERT INTO `staff_members` (`id`, `name`, `type`, `role`, `phone`, `document`, `pix_key`, `daily_rate`, `started_at`, `notes`, `active`, `created_at`, `updated_at`) VALUES
(1, 'teste', 'freelancer', 'Motoboy', '(34) 98888-8888', NULL, '12345678911', 100.00, '2026-12-14', 'pix cpf', 1, '2026-12-13 18:59:48', '2026-12-13 18:59:48');

-- --------------------------------------------------------

--
-- Estrutura para tabela `staff_payments`
--

CREATE TABLE `staff_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `staff_member_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `paid_at` date NOT NULL,
  `period_start` date NOT NULL,
  `period_end` date NOT NULL,
  `days_count` int(10) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(20) NOT NULL DEFAULT 'pix',
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `staff_payments`
--

INSERT INTO `staff_payments` (`id`, `staff_member_id`, `user_id`, `paid_at`, `period_start`, `period_end`, `days_count`, `amount`, `method`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2026-12-13', '2026-12-13', '2026-12-13', 1, 100.00, 'pix', NULL, '2026-12-13 19:00:40', '2026-12-13 19:00:40');

-- --------------------------------------------------------

--
-- Estrutura para tabela `staff_work_days`
--

CREATE TABLE `staff_work_days` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `staff_member_id` bigint(20) UNSIGNED NOT NULL,
  `staff_payment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `work_date` date NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `staff_work_days`
--

INSERT INTO `staff_work_days` (`id`, `staff_member_id`, `staff_payment_id`, `work_date`, `amount`, `notes`, `created_at`, `updated_at`) VALUES
(2, 1, 1, '2026-12-13', 100.00, 'diaria moto boy teste', '2026-12-13 19:00:34', '2026-12-13 19:00:40');

-- --------------------------------------------------------

--
-- Estrutura para tabela `stock_items`
--

CREATE TABLE `stock_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `unit` varchar(5) NOT NULL,
  `quantity` decimal(10,3) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `entry_date` date NOT NULL,
  `expiry_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `stock_items`
--

INSERT INTO `stock_items` (`id`, `name`, `unit`, `quantity`, `unit_price`, `entry_date`, `expiry_date`, `created_at`, `updated_at`) VALUES
(1, 'Mussarela', 'kg', 2.000, 35.00, '2026-12-13', '2027-12-13', '2026-12-13 20:31:39', '2026-12-13 20:31:39');

-- --------------------------------------------------------

--
-- Estrutura para tabela `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `trade_name` varchar(255) DEFAULT NULL,
  `document` varchar(20) DEFAULT NULL,
  `category` varchar(30) NOT NULL,
  `contact_name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `trade_name`, `document`, `category`, `contact_name`, `phone`, `email`, `address`, `city`, `notes`, `active`, `created_at`, `updated_at`) VALUES
(1, 'Free Lancer moto boy', 'teste', NULL, 'outros', 'teste', '(34) 98888-8888', 'teste@teste1.com', 'teste', 'teste', 'diario dia 13/12', 1, '2026-12-13 18:58:22', '2026-12-13 18:58:22');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'admin@rtfood.com', NULL, '$2y$12$wBqi.H8NRplvHvXyntMobegsEDQ1Ljq7ogJJLxcdl3lY4X1T95qZq', NULL, '2026-12-12 04:16:06', '2026-12-12 04:16:06'),
(2, 'marcos', 'teste@teste.com', NULL, '$2y$12$ccxdI34xhB3F7THB7cJa7.lS4qtHR2ga2KCJCfVVsjBZz8Y5oppGK', 'vL0nLdnPWMy5Xv3pAGRlaxVxiXMP1eOkev6iMGYOOOtgCHT2l3naa83wEBZu', '2026-12-12 04:23:57', '2026-12-12 04:23:57'),
(3, 'Djasmim Rosa Sobrinho Machado', 'djasmim2016@gmail.com', NULL, '$2y$12$CDvXl3.g2VAKELxjHKMQiOkhLFLMTOcK57WcnIvCjgiWFMnjpdJem', NULL, '2026-12-13 20:12:03', '2026-12-13 20:12:03');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Índices de tabela `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Índices de tabela `cash_entries`
--
ALTER TABLE `cash_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cash_entries_user_id_foreign` (`user_id`),
  ADD KEY `cash_entries_date_type_index` (`date`,`type`);

--
-- Índices de tabela `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_phone_unique` (`phone`),
  ADD KEY `customers_name_index` (`name`);

--
-- Índices de tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Índices de tabela `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Índices de tabela `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_created_at_index` (`created_at`),
  ADD KEY `orders_type_index` (`type`),
  ADD KEY `orders_status_index` (`status`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`);

--
-- Índices de tabela `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`),
  ADD KEY `order_items_second_product_id_foreign` (`second_product_id`);

--
-- Índices de tabela `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Índices de tabela `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_category_name_unique` (`category`,`name`),
  ADD KEY `products_category_index` (`category`),
  ADD KEY `products_active_index` (`active`);

--
-- Índices de tabela `salon_tables`
--
ALTER TABLE `salon_tables`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `salon_tables_number_unique` (`number`);

--
-- Índices de tabela `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Índices de tabela `staff_members`
--
ALTER TABLE `staff_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_members_type_index` (`type`),
  ADD KEY `staff_members_active_index` (`active`);

--
-- Índices de tabela `staff_payments`
--
ALTER TABLE `staff_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_payments_staff_member_id_foreign` (`staff_member_id`),
  ADD KEY `staff_payments_user_id_foreign` (`user_id`);

--
-- Índices de tabela `staff_work_days`
--
ALTER TABLE `staff_work_days`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_work_days_staff_member_id_work_date_unique` (`staff_member_id`,`work_date`),
  ADD KEY `staff_work_days_staff_payment_id_foreign` (`staff_payment_id`);

--
-- Índices de tabela `stock_items`
--
ALTER TABLE `stock_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_items_expiry_date_index` (`expiry_date`);

--
-- Índices de tabela `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `suppliers_category_index` (`category`),
  ADD KEY `suppliers_active_index` (`active`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `cash_entries`
--
ALTER TABLE `cash_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `salon_tables`
--
ALTER TABLE `salon_tables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `staff_members`
--
ALTER TABLE `staff_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `staff_payments`
--
ALTER TABLE `staff_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `staff_work_days`
--
ALTER TABLE `staff_work_days`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `stock_items`
--
ALTER TABLE `stock_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `cash_entries`
--
ALTER TABLE `cash_entries`
  ADD CONSTRAINT `cash_entries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_second_product_id_foreign` FOREIGN KEY (`second_product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `staff_payments`
--
ALTER TABLE `staff_payments`
  ADD CONSTRAINT `staff_payments_staff_member_id_foreign` FOREIGN KEY (`staff_member_id`) REFERENCES `staff_members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staff_payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `staff_work_days`
--
ALTER TABLE `staff_work_days`
  ADD CONSTRAINT `staff_work_days_staff_member_id_foreign` FOREIGN KEY (`staff_member_id`) REFERENCES `staff_members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staff_work_days_staff_payment_id_foreign` FOREIGN KEY (`staff_payment_id`) REFERENCES `staff_payments` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
