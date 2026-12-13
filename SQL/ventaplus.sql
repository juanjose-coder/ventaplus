-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-12-2026 a las 16:43:35
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ventaplus`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Bebidas', 'Gaseosas, aguas y jugos', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(2, 'Lácteos', 'Leche, yogurt y derivados', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(3, 'Abarrotes', 'Productos de despensa', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(4, 'Limpieza', 'Artículos de limpieza del hogar', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(5, 'Tecnología', 'Accesorios y periféricos', '2026-11-19 05:02:46', '2026-11-19 05:02:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `documento` varchar(11) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `nombre`, `documento`, `telefono`, `email`, `direccion`, `created_at`, `updated_at`) VALUES
(1, 'Cliente Varios', '00000000', NULL, NULL, NULL, '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(2, 'María Fernández Quispe', '45872136', '999111222', 'maria@mail.com', 'San Isidro, Lima', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(3, 'Carlos Ramírez Soto', '40128897', '988222333', 'carlos@mail.com', 'Miraflores, Lima', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(4, 'Bodega El Sol EIRL', '20456789123', '977333444', 'elsol@mail.com', 'Surquillo, Lima', '2026-11-19 05:02:46', '2026-11-19 05:02:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `unidad` varchar(5) NOT NULL DEFAULT 'NIU',
  `valor_unitario` decimal(12,4) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `importe` decimal(10,2) NOT NULL,
  `impuesto_nombre` varchar(50) NOT NULL,
  `impuesto_tasa` decimal(5,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `monto_impuesto` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id`, `venta_id`, `producto_id`, `cantidad`, `unidad`, `valor_unitario`, `precio`, `importe`, `impuesto_nombre`, `impuesto_tasa`, `subtotal`, `monto_impuesto`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 1, 'NIU', 38.1356, 45.00, 45.00, 'IGV', 18.00, 38.14, 6.86, '2026-11-19 05:06:55', '2026-11-19 05:06:55'),
(2, 2, 2, 1, 'NIU', 4.0678, 4.80, 4.80, 'IGV', 18.00, 4.07, 0.73, '2026-11-19 05:07:36', '2026-11-19 05:07:36'),
(3, 2, 7, 1, 'NIU', 38.1356, 45.00, 45.00, 'IGV', 18.00, 38.14, 6.86, '2026-11-19 05:07:36', '2026-11-19 05:07:36'),
(4, 3, 7, 1, 'NIU', 38.1356, 45.00, 45.00, 'IGV', 18.00, 38.14, 6.86, '2026-11-20 18:55:45', '2026-11-20 18:55:45'),
(5, 4, 8, 3, 'NIU', 50.7627, 59.90, 179.70, 'IGV', 18.00, 152.29, 27.41, '2026-11-20 18:57:31', '2026-11-20 18:57:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresas`
--

CREATE TABLE `empresas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ruc` varchar(11) NOT NULL,
  `razon_social` varchar(150) NOT NULL,
  `nombre_comercial` varchar(150) DEFAULT NULL,
  `direccion_fiscal` varchar(200) NOT NULL,
  `direccion_establecimiento` varchar(200) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `logo` varchar(200) DEFAULT NULL,
  `serie_boleta` varchar(4) NOT NULL DEFAULT 'B001',
  `serie_factura` varchar(4) NOT NULL DEFAULT 'F001',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `empresas`
--

INSERT INTO `empresas` (`id`, `ruc`, `razon_social`, `nombre_comercial`, `direccion_fiscal`, `direccion_establecimiento`, `telefono`, `email`, `logo`, `serie_boleta`, `serie_factura`, `created_at`, `updated_at`) VALUES
(1, '20123456789', 'VENTAPLUS COMERCIAL S.A.C.', 'VentaPlus', 'Av. Principal 123, Lima, Lima, Lima', 'Av. Principal 123, Lima, Lima, Lima', '(01) 555 1234', 'ventas@ventaplus.com', NULL, 'B001', 'F001', '2026-11-19 05:02:46', '2026-11-19 05:02:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `impuestos`
--

CREATE TABLE `impuestos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `porcentaje` decimal(5,2) NOT NULL,
  `es_defecto` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `impuestos`
--

INSERT INTO `impuestos` (`id`, `nombre`, `porcentaje`, `es_defecto`, `created_at`, `updated_at`) VALUES
(1, 'IGV', 18.00, 1, '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(2, 'Exonerado', 0.00, 0, '2026-11-19 05:02:46', '2026-11-19 05:02:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `marcas`
--

INSERT INTO `marcas` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Coca-Cola', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(2, 'Gloria', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(3, 'Alicorp', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(4, 'Ayudín', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(5, 'Logitech', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(6, 'Samsung', '2026-11-19 05:02:46', '2026-11-19 05:02:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_01_01_000000_create_impuestos_table', 1),
(6, '2024_01_01_000001_create_categorias_table', 1),
(7, '2024_01_01_000002_create_marcas_table', 1),
(8, '2024_01_01_000003_create_proveedores_table', 1),
(9, '2024_01_01_000004_create_clientes_table', 1),
(10, '2024_01_01_000005_create_productos_table', 1),
(11, '2024_01_01_000006_create_ventas_table', 1),
(12, '2024_01_01_000007_create_detalle_ventas_table', 1),
(13, '2024_01_01_000008_create_empresas_table', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` varchar(500) DEFAULT NULL,
  `categoria_id` bigint(20) UNSIGNED NOT NULL,
  `marca_id` bigint(20) UNSIGNED NOT NULL,
  `proveedor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `impuesto_id` bigint(20) UNSIGNED NOT NULL,
  `unidad_medida` varchar(5) NOT NULL DEFAULT 'NIU',
  `precio` decimal(10,2) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `stock_minimo` int(10) UNSIGNED NOT NULL DEFAULT 5,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `codigo`, `nombre`, `descripcion`, `categoria_id`, `marca_id`, `proveedor_id`, `impuesto_id`, `unidad_medida`, `precio`, `stock`, `stock_minimo`, `created_at`, `updated_at`) VALUES
(1, 'P001', 'Gaseosa Coca-Cola 1.5L', NULL, 1, 1, 1, 1, 'NIU', 6.50, 60, 10, '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(2, 'P002', 'Leche Gloria Entera 400g', NULL, 2, 2, 1, 1, 'NIU', 4.80, 79, 15, '2026-11-19 05:02:46', '2026-11-19 05:07:36'),
(3, 'P003', 'Yogurt Gloria Fresa 1L', NULL, 2, 2, 1, 1, 'NIU', 8.90, 40, 10, '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(4, 'P004', 'Aceite Primor 1L', NULL, 3, 3, 1, 1, 'NIU', 11.50, 35, 8, '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(5, 'P005', 'Fideos Don Vittorio 500g', NULL, 3, 3, 1, 1, 'NIU', 3.20, 100, 20, '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(6, 'P006', 'Detergente Ayudín 800g', NULL, 4, 4, 1, 1, 'NIU', 9.90, 25, 8, '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(7, 'P007', 'Mouse Inalámbrico M185', NULL, 5, 5, 2, 1, 'NIU', 45.00, 12, 5, '2026-11-19 05:02:46', '2026-11-20 18:55:45'),
(8, 'P008', 'Teclado K120 USB', NULL, 5, 5, 2, 1, 'NIU', 59.90, 9, 5, '2026-11-19 05:02:46', '2026-11-20 18:57:31'),
(9, 'P009', 'Cable USB-C Samsung 1m', NULL, 5, 6, 2, 1, 'NIU', 29.90, 30, 6, '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(10, 'P010', 'Agua Mineral Cielo 625ml', NULL, 1, 1, 1, 1, 'NIU', 1.80, 4, 12, '2026-11-19 05:02:46', '2026-11-19 05:02:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `razon_social` varchar(150) NOT NULL,
  `ruc` varchar(11) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `razon_social`, `ruc`, `telefono`, `email`, `direccion`, `created_at`, `updated_at`) VALUES
(1, 'Distribuidora Lima Norte SAC', '20512345678', '987654321', 'ventas@limanorte.pe', 'Av. Túpac Amaru 1200, Lima', '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(2, 'Tecno Import Perú SAC', '20698765432', '956123456', 'contacto@tecnoimport.pe', 'Jr. Quilca 450, Lima', '2026-11-19 05:02:46', '2026-11-19 05:02:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(20) NOT NULL DEFAULT 'vendedor',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `rol`, `activo`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'admin@ventaplus.com', NULL, '$2y$12$wjdzyqqeju7XeiXKTsieZusFxna.he/V.eA9VpUGwzAFx4.c8ZGK.', 'admin', 1, NULL, '2026-11-19 05:02:46', '2026-11-19 05:02:46'),
(2, 'Vendedor Demo', 'vendedor@ventaplus.com', NULL, '$2y$12$0ML7XIi3ouCxr7w4lNZ9geLZh6ZlrvxKBsn3EhJy/ZpGH1jS621Xq', 'vendedor', 1, NULL, '2026-11-19 05:02:46', '2026-11-19 05:02:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_comprobante` varchar(10) NOT NULL,
  `serie` varchar(4) NOT NULL,
  `correlativo` int(10) UNSIGNED NOT NULL,
  `numero` varchar(30) NOT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `cliente_nombre` varchar(150) NOT NULL,
  `cliente_tipo_doc` varchar(1) NOT NULL,
  `cliente_documento` varchar(11) DEFAULT NULL,
  `cliente_direccion` varchar(200) DEFAULT NULL,
  `emisor` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`emisor`)),
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `fecha` datetime NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `impuestos` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `tipo_comprobante`, `serie`, `correlativo`, `numero`, `cliente_id`, `cliente_nombre`, `cliente_tipo_doc`, `cliente_documento`, `cliente_direccion`, `emisor`, `user_id`, `fecha`, `subtotal`, `impuestos`, `total`, `created_at`, `updated_at`) VALUES
(1, 'boleta', 'B001', 1, 'B001-00000001', 4, 'Bodega El Sol EIRL', '6', '20456789123', 'Surquillo, Lima', '{\"ruc\":\"20123456789\",\"razon_social\":\"VENTAPLUS COMERCIAL S.A.C.\",\"nombre_comercial\":\"VentaPlus\",\"direccion_fiscal\":\"Av. Principal 123, Lima, Lima, Lima\",\"direccion_establecimiento\":\"Av. Principal 123, Lima, Lima, Lima\",\"telefono\":\"(01) 555 1234\",\"email\":\"ventas@ventaplus.com\"}', 1, '2026-11-19 00:06:55', 38.14, 6.86, 45.00, '2026-11-19 05:06:55', '2026-11-19 05:06:55'),
(2, 'boleta', 'B001', 2, 'B001-00000002', 3, 'Carlos Ramírez Soto', '1', '40128897', 'Miraflores, Lima', '{\"ruc\":\"20123456789\",\"razon_social\":\"VENTAPLUS COMERCIAL S.A.C.\",\"nombre_comercial\":\"VentaPlus\",\"direccion_fiscal\":\"Av. Principal 123, Lima, Lima, Lima\",\"direccion_establecimiento\":\"Av. Principal 123, Lima, Lima, Lima\",\"telefono\":\"(01) 555 1234\",\"email\":\"ventas@ventaplus.com\"}', 1, '2026-11-19 00:07:36', 42.21, 7.59, 49.80, '2026-11-19 05:07:36', '2026-11-19 05:07:36'),
(3, 'boleta', 'B001', 3, 'B001-00000003', 4, 'Bodega El Sol EIRL', '6', '20456789123', 'Surquillo, Lima', '{\"ruc\":\"20123456789\",\"razon_social\":\"VENTAPLUS COMERCIAL S.A.C.\",\"nombre_comercial\":\"VentaPlus\",\"direccion_fiscal\":\"Av. Principal 123, Lima, Lima, Lima\",\"direccion_establecimiento\":\"Av. Principal 123, Lima, Lima, Lima\",\"telefono\":\"(01) 555 1234\",\"email\":\"ventas@ventaplus.com\"}', 1, '2026-11-20 13:55:45', 38.14, 6.86, 45.00, '2026-11-20 18:55:45', '2026-11-20 18:55:45'),
(4, 'factura', 'F001', 1, 'F001-00000001', 4, 'Bodega El Sol EIRL', '6', '20456789123', 'Surquillo, Lima', '{\"ruc\":\"20123456789\",\"razon_social\":\"VENTAPLUS COMERCIAL S.A.C.\",\"nombre_comercial\":\"VentaPlus\",\"direccion_fiscal\":\"Av. Principal 123, Lima, Lima, Lima\",\"direccion_establecimiento\":\"Av. Principal 123, Lima, Lima, Lima\",\"telefono\":\"(01) 555 1234\",\"email\":\"ventas@ventaplus.com\"}', 1, '2026-11-20 13:57:31', 152.29, 27.41, 179.70, '2026-11-20 18:57:31', '2026-11-20 18:57:31');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categorias_nombre_unique` (`nombre`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clientes_documento_unique` (`documento`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalle_ventas_venta_id_foreign` (`venta_id`),
  ADD KEY `detalle_ventas_producto_id_foreign` (`producto_id`);

--
-- Indices de la tabla `empresas`
--
ALTER TABLE `empresas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `impuestos`
--
ALTER TABLE `impuestos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `impuestos_nombre_unique` (`nombre`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `marcas_nombre_unique` (`nombre`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `productos_codigo_unique` (`codigo`),
  ADD KEY `productos_categoria_id_foreign` (`categoria_id`),
  ADD KEY `productos_marca_id_foreign` (`marca_id`),
  ADD KEY `productos_proveedor_id_foreign` (`proveedor_id`),
  ADD KEY `productos_impuesto_id_foreign` (`impuesto_id`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `proveedores_ruc_unique` (`ruc`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ventas_serie_correlativo_unique` (`serie`,`correlativo`),
  ADD UNIQUE KEY `ventas_numero_unique` (`numero`),
  ADD KEY `ventas_cliente_id_foreign` (`cliente_id`),
  ADD KEY `ventas_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `empresas`
--
ALTER TABLE `empresas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `impuestos`
--
ALTER TABLE `impuestos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `detalle_ventas_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `productos_impuesto_id_foreign` FOREIGN KEY (`impuesto_id`) REFERENCES `impuestos` (`id`),
  ADD CONSTRAINT `productos_marca_id_foreign` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`),
  ADD CONSTRAINT `productos_proveedor_id_foreign` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `ventas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
