-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-04-2025 a las 21:42:42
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
-- Base de datos: `miconsul_uno`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cat_materiales`
--

CREATE TABLE `cat_materiales` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `categoria` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cat_tipo_usuarios`
--

CREATE TABLE `cat_tipo_usuarios` (
  `id` int(11) NOT NULL,
  `cat` int(11) DEFAULT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `tipo_usuario` text DEFAULT NULL,
  `accesos` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cat_zonas`
--

CREATE TABLE `cat_zonas` (
  `id` int(11) NOT NULL,
  `id_pra` int(11) DEFAULT 1,
  `practica_id` int(11) DEFAULT NULL,
  `categoria` text DEFAULT NULL,
  `nivel` int(3) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `colonias`
--

CREATE TABLE `colonias` (
  `id` int(8) NOT NULL,
  `cp` int(9) DEFAULT NULL,
  `colonia` varchar(120) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `municipio` varchar(120) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `estado` varchar(120) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `pais` varchar(120) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `doctores`
--

CREATE TABLE `doctores` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `eliminado` tinyint(1) DEFAULT 0,
  `id_doctor` int(11) DEFAULT NULL,
  `puesto` varchar(255) DEFAULT NULL,
  `comision` double DEFAULT NULL,
  `area_servicio` tinyint(1) DEFAULT NULL,
  `array_area_serv` text DEFAULT NULL,
  `materiales` tinyint(1) DEFAULT NULL,
  `tipo` int(11) DEFAULT NULL,
  `porcentaje` double DEFAULT NULL,
  `lista` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidades`
--

CREATE TABLE `especialidades` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `especialidad` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `events_tt`
--

CREATE TABLE `events_tt` (
  `event_id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `event_name` varchar(127) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `details` text DEFAULT NULL,
  `section_id` text DEFAULT NULL,
  `section2_id` text DEFAULT NULL,
  `section3_id` int(11) DEFAULT NULL,
  `color` varchar(7) DEFAULT NULL,
  `sucursal` int(11) DEFAULT NULL,
  `telefono` text DEFAULT NULL,
  `celular` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evolucion`
--

CREATE TABLE `evolucion` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `expediente_id` int(11) DEFAULT NULL,
  `especialidad` text DEFAULT NULL,
  `fecha` datetime DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `servicio_id` text DEFAULT NULL,
  `evolucion` text DEFAULT NULL,
  `autorizacion_id` int(11) DEFAULT NULL,
  `autorizado` int(11) DEFAULT NULL,
  `recibo_id` int(11) DEFAULT NULL,
  `proxima_cita` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `expedientes`
--

CREATE TABLE `expedientes` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `estatus` int(11) DEFAULT NULL,
  `prioridad` int(11) DEFAULT NULL,
  `tipo_usuario` int(11) DEFAULT NULL,
  `fecha` datetime DEFAULT NULL,
  `nombre` text DEFAULT NULL,
  `apellidop` text DEFAULT NULL,
  `apellidom` text DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `telefono` text DEFAULT NULL,
  `celular` text DEFAULT NULL,
  `telefono2` text DEFAULT NULL,
  `ocupacion` text DEFAULT NULL,
  `nacimiento` date DEFAULT NULL,
  `genero` text DEFAULT NULL,
  `marital` text DEFAULT NULL,
  `peso` float DEFAULT NULL,
  `estatura` float DEFAULT NULL,
  `ref_nombre` text DEFAULT NULL,
  `ref_telefono` text DEFAULT NULL,
  `familiar_nombre` text DEFAULT NULL,
  `familiar_telefono` text DEFAULT NULL,
  `familiar_parentezco` text DEFAULT NULL,
  `motivo_consulta` text DEFAULT NULL,
  `padecimiento_actual` text DEFAULT NULL,
  `antec_personales` text DEFAULT NULL,
  `antec_familiares` text DEFAULT NULL,
  `presion` text DEFAULT NULL,
  `frecuencia_c` text DEFAULT NULL,
  `frecuencia_r` text DEFAULT NULL,
  `temperatura` text DEFAULT NULL,
  `constitucion` text DEFAULT NULL,
  `piel` text DEFAULT NULL,
  `cabeza` text DEFAULT NULL,
  `ojos` text DEFAULT NULL,
  `auditivo` text DEFAULT NULL,
  `respiratorio` text DEFAULT NULL,
  `cardiovascular` text DEFAULT NULL,
  `linfatico` text DEFAULT NULL,
  `renal` text DEFAULT NULL,
  `gastrointestinal` text DEFAULT NULL,
  `genitourinario` text DEFAULT NULL,
  `musculoesqueletico` text DEFAULT NULL,
  `endocrino` text DEFAULT NULL,
  `nervioso` text DEFAULT NULL,
  `odontograma` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lista_opciones`
--

CREATE TABLE `lista_opciones` (
  `id` int(11) UNSIGNED NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `nombre_opcion` varchar(255) DEFAULT NULL,
  `valor_opcion` text DEFAULT NULL,
  `orden` int(10) UNSIGNED DEFAULT 0,
  `grupo` varchar(100) DEFAULT NULL,
  `tipo` int(1) DEFAULT 0,
  `activo` int(1) DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materiales`
--

CREATE TABLE `materiales` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `material` text DEFAULT NULL,
  `categoria` text DEFAULT NULL,
  `unidad_trabajo` text DEFAULT NULL,
  `unidad_trabajo_desc` text DEFAULT NULL,
  `unidad_compra` text DEFAULT NULL,
  `unidad_compra_desc` text DEFAULT NULL,
  `precio` text DEFAULT NULL,
  `eliminado` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materiales2`
--

CREATE TABLE `materiales2` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `material` text DEFAULT NULL,
  `categoria` text DEFAULT NULL,
  `unidad_trabajo` text DEFAULT NULL,
  `unidad_trabajo_desc` text DEFAULT NULL,
  `unidad_compra` text DEFAULT NULL,
  `unidad_compra_desc` text DEFAULT NULL,
  `precio` text DEFAULT NULL,
  `eliminado` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materiales_copy`
--

CREATE TABLE `materiales_copy` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `material` text DEFAULT NULL,
  `categoria` text DEFAULT NULL,
  `unidad_trabajo` text DEFAULT NULL,
  `unidad_trabajo_desc` text DEFAULT NULL,
  `unidad_compra` text DEFAULT NULL,
  `unidad_compra_desc` text DEFAULT NULL,
  `precio` text DEFAULT NULL,
  `eliminado` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `newsletter`
--

CREATE TABLE `newsletter` (
  `email` text DEFAULT NULL,
  `fecha` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_app_config`
--

CREATE TABLE `ospos_app_config` (
  `key` varchar(255) NOT NULL,
  `value` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_customers`
--

CREATE TABLE `ospos_customers` (
  `person_id` int(10) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `taxable` int(1) DEFAULT 1,
  `deleted` int(1) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_doctores`
--

CREATE TABLE `ospos_doctores` (
  `sobre_neto` int(11) DEFAULT NULL,
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `eliminado` tinyint(1) DEFAULT 0,
  `id_doctor` int(11) DEFAULT NULL,
  `puesto` varchar(255) DEFAULT NULL,
  `comision` double DEFAULT NULL,
  `area_servicio` tinyint(1) DEFAULT NULL,
  `array_area_serv` text DEFAULT NULL,
  `materiales` tinyint(1) DEFAULT NULL,
  `tipo` int(11) DEFAULT NULL,
  `porcentaje` double DEFAULT NULL,
  `lista` text DEFAULT NULL,
  `comision_tipo` int(1) DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_employees`
--

CREATE TABLE `ospos_employees` (
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `person_id` int(10) DEFAULT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `deleted` int(1) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_expedientes`
--

CREATE TABLE `ospos_expedientes` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `estatus` int(11) DEFAULT NULL,
  `prioridad` int(11) DEFAULT NULL,
  `tipo_usuario` int(11) DEFAULT NULL,
  `fecha` datetime DEFAULT NULL,
  `nombre` text DEFAULT NULL,
  `apellidop` text DEFAULT NULL,
  `apellidom` text DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `colonia` text DEFAULT NULL,
  `id_colonia` int(11) DEFAULT NULL,
  `municipio` text DEFAULT NULL,
  `estado` text DEFAULT NULL,
  `cp` int(11) DEFAULT NULL,
  `telefono` text DEFAULT NULL,
  `celular` text DEFAULT NULL,
  `telefono2` text DEFAULT NULL,
  `ocupacion` text DEFAULT NULL,
  `nacimiento` date DEFAULT NULL,
  `genero` text DEFAULT NULL,
  `marital` text DEFAULT NULL,
  `peso` float DEFAULT NULL,
  `estatura` float DEFAULT NULL,
  `ref_nombre` text DEFAULT NULL,
  `ref_telefono` text DEFAULT NULL,
  `familiar_nombre` text DEFAULT NULL,
  `familiar_telefono` text DEFAULT NULL,
  `familiar_parentezco` text DEFAULT NULL,
  `motivo_consulta` text DEFAULT NULL,
  `padecimiento_actual` text DEFAULT NULL,
  `antec_personales_pato` text DEFAULT NULL,
  `antec_personales_no_pato` text DEFAULT NULL,
  `antec_familiares` text DEFAULT NULL,
  `antec_gine` text DEFAULT NULL,
  `presion` text DEFAULT NULL,
  `frecuencia_c` text DEFAULT NULL,
  `frecuencia_r` text DEFAULT NULL,
  `temperatura` text DEFAULT NULL,
  `constitucion` text DEFAULT NULL,
  `piel` text DEFAULT NULL,
  `cabeza` text DEFAULT NULL,
  `ojos` text DEFAULT NULL,
  `auditivo` text DEFAULT NULL,
  `respiratorio` text DEFAULT NULL,
  `cardiovascular` text DEFAULT NULL,
  `linfatico` text DEFAULT NULL,
  `renal` text DEFAULT NULL,
  `gastrointestinal` text DEFAULT NULL,
  `genitourinario` text DEFAULT NULL,
  `musculoesqueletico` text DEFAULT NULL,
  `endocrino` text DEFAULT NULL,
  `nervioso` text DEFAULT NULL,
  `odontograma` text DEFAULT NULL,
  `diagnostico` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_giftcards`
--

CREATE TABLE `ospos_giftcards` (
  `giftcard_id` int(11) NOT NULL,
  `giftcard_number` varchar(25) DEFAULT NULL,
  `value` double(15,2) DEFAULT NULL,
  `deleted` int(1) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_inventory`
--

CREATE TABLE `ospos_inventory` (
  `trans_id` int(11) NOT NULL,
  `trans_items` int(11) DEFAULT 0,
  `trans_user` int(11) DEFAULT 0,
  `trans_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `trans_comment` text DEFAULT NULL,
  `trans_inventory` int(11) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_items`
--

CREATE TABLE `ospos_items` (
  `name` varchar(255) DEFAULT NULL,
  `category` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `item_number` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `cost_price` double(15,2) DEFAULT NULL,
  `unit_price` double(15,2) DEFAULT NULL,
  `quantity` double(15,2) DEFAULT 0.00,
  `reorder_level` double(15,2) DEFAULT 0.00,
  `location` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `item_id` int(10) NOT NULL,
  `allow_alt_description` tinyint(1) DEFAULT NULL,
  `is_serialized` tinyint(1) DEFAULT NULL,
  `deleted` int(1) DEFAULT 0,
  `practica_id` int(11) DEFAULT NULL,
  `especialidad` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `materiales` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `duracion` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `opciones_pago` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `eliminado` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `iva` int(1) DEFAULT 0,
  `descuento_efectivo` double(6,2) DEFAULT 0.00,
  `meses` int(2) DEFAULT 1,
  `costo` double(15,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_items_copy`
--

CREATE TABLE `ospos_items_copy` (
  `name` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `item_number` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `cost_price` double(15,2) DEFAULT NULL,
  `unit_price` double(15,2) DEFAULT NULL,
  `quantity` double(15,2) DEFAULT 0.00,
  `reorder_level` double(15,2) DEFAULT 0.00,
  `location` varchar(255) DEFAULT NULL,
  `item_id` int(10) NOT NULL,
  `allow_alt_description` tinyint(1) DEFAULT NULL,
  `is_serialized` tinyint(1) DEFAULT NULL,
  `deleted` int(1) DEFAULT 0,
  `practica_id` int(11) DEFAULT NULL,
  `especialidad` text DEFAULT NULL,
  `materiales` text DEFAULT NULL,
  `duracion` text DEFAULT NULL,
  `opciones_pago` text DEFAULT NULL,
  `eliminado` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_items_taxes`
--

CREATE TABLE `ospos_items_taxes` (
  `item_id` int(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `percent` double(15,3) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_item_kits`
--

CREATE TABLE `ospos_item_kits` (
  `item_kit_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_item_kit_items`
--

CREATE TABLE `ospos_item_kit_items` (
  `item_kit_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` double(15,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_modules`
--

CREATE TABLE `ospos_modules` (
  `name_lang_key` varchar(255) DEFAULT NULL,
  `desc_lang_key` varchar(255) DEFAULT NULL,
  `sort` int(10) DEFAULT NULL,
  `module_id` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_people`
--

CREATE TABLE `ospos_people` (
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `last_name2` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address_1` varchar(255) DEFAULT NULL,
  `address_2` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `zip` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `person_id` int(10) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `genero` varchar(255) DEFAULT NULL,
  `celular` varchar(255) DEFAULT NULL,
  `nacimiento` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_permissions`
--

CREATE TABLE `ospos_permissions` (
  `module_id` varchar(255) NOT NULL,
  `person_id` int(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_receivings`
--

CREATE TABLE `ospos_receivings` (
  `receiving_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `supplier_id` int(10) DEFAULT NULL,
  `employee_id` int(10) NOT NULL DEFAULT 0,
  `comment` text NOT NULL,
  `receiving_id` int(10) NOT NULL,
  `practica_id` int(11) NOT NULL,
  `payment_type` varchar(20) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_receivings_items`
--

CREATE TABLE `ospos_receivings_items` (
  `receiving_id` int(10) NOT NULL DEFAULT 0,
  `item_id` int(10) NOT NULL DEFAULT 0,
  `description` varchar(30) DEFAULT NULL,
  `serialnumber` varchar(30) DEFAULT NULL,
  `line` int(3) NOT NULL,
  `quantity_purchased` int(10) NOT NULL DEFAULT 0,
  `item_cost_price` decimal(15,2) NOT NULL,
  `item_unit_price` double(15,2) NOT NULL,
  `discount_percent` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_referido_comisiones`
--

CREATE TABLE `ospos_referido_comisiones` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `id_referido` int(11) DEFAULT NULL,
  `puesto` varchar(255) DEFAULT NULL,
  `comision` double DEFAULT NULL,
  `comision_tipo` int(1) DEFAULT 1,
  `area_servicio` tinyint(1) DEFAULT NULL,
  `array_area_serv` text DEFAULT NULL,
  `materiales` tinyint(1) DEFAULT NULL,
  `tipo` int(11) DEFAULT NULL,
  `porcentaje` double DEFAULT NULL,
  `lista` text DEFAULT NULL,
  `sobre_neto` int(11) DEFAULT NULL,
  `eliminado` tinyint(1) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_sales`
--

CREATE TABLE `ospos_sales` (
  `sale_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `customer_id` int(10) DEFAULT NULL,
  `employee_id` int(10) DEFAULT 0,
  `dr_id` int(10) DEFAULT NULL,
  `sucursal_id` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `sale_id` int(10) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `payment_type` varchar(512) DEFAULT NULL,
  `status` int(1) DEFAULT 1,
  `cancela_usuario` int(10) DEFAULT NULL,
  `cancela_comentario` tinytext DEFAULT NULL,
  `cancela_fecha` datetime DEFAULT NULL,
  `referido_id` int(11) DEFAULT NULL,
  `id_anticipo` int(11) DEFAULT NULL,
  `seguridad` varchar(45) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_sales_comisiones`
--

CREATE TABLE `ospos_sales_comisiones` (
  `id` int(11) NOT NULL,
  `sale_id` int(10) DEFAULT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `sucursal_id` int(11) DEFAULT NULL,
  `tipo_comision` varchar(40) DEFAULT NULL,
  `comision` decimal(15,2) DEFAULT NULL,
  `restamaterial` decimal(15,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_sales_items`
--

CREATE TABLE `ospos_sales_items` (
  `sale_id` int(10) NOT NULL DEFAULT 0,
  `practica_id` int(11) DEFAULT NULL,
  `sucursal_id` int(11) DEFAULT NULL,
  `dr_id` int(11) DEFAULT NULL,
  `item_id` int(10) NOT NULL DEFAULT 0,
  `description` varchar(150) DEFAULT NULL,
  `serialnumber` varchar(30) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `line` int(3) NOT NULL DEFAULT 0,
  `quantity_purchased` double(15,2) DEFAULT 0.00,
  `item_cost_price` double(15,2) DEFAULT NULL,
  `item_unit_price` double(15,2) DEFAULT NULL,
  `discount_percent` int(11) DEFAULT 0,
  `comision_servicio` double(15,2) DEFAULT 0.00,
  `iva` double(15,2) DEFAULT NULL,
  `comision_materiales` double(15,2) DEFAULT 0.00,
  `referido_servicio` double(15,2) DEFAULT NULL,
  `referido_materiales` double(15,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_sales_items_taxes`
--

CREATE TABLE `ospos_sales_items_taxes` (
  `sale_id` int(10) NOT NULL,
  `item_id` int(10) NOT NULL,
  `line` int(3) NOT NULL DEFAULT 0,
  `name` varchar(255) NOT NULL,
  `percent` double(15,3) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_sales_payments`
--

CREATE TABLE `ospos_sales_payments` (
  `sale_id` int(10) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `sucursal_id` int(11) DEFAULT NULL,
  `payment_type` varchar(40) NOT NULL,
  `payment_amount` decimal(15,2) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `pago` decimal(15,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_sales_suspended`
--

CREATE TABLE `ospos_sales_suspended` (
  `sale_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `customer_id` int(10) DEFAULT NULL,
  `employee_id` int(10) DEFAULT 0,
  `dr_id` int(10) DEFAULT NULL,
  `sucursal_id` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `sale_id` int(10) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `payment_type` varchar(512) DEFAULT NULL,
  `seguridad` varchar(45) DEFAULT NULL,
  `pos_cierre` int(10) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_sales_suspended_items`
--

CREATE TABLE `ospos_sales_suspended_items` (
  `sale_id` int(10) NOT NULL DEFAULT 0,
  `practica_id` int(11) DEFAULT NULL,
  `item_id` int(10) NOT NULL DEFAULT 0,
  `description` varchar(30) DEFAULT NULL,
  `serialnumber` varchar(30) DEFAULT NULL,
  `line` int(3) NOT NULL DEFAULT 0,
  `quantity_purchased` double(15,2) DEFAULT 0.00,
  `item_cost_price` decimal(15,2) DEFAULT NULL,
  `item_unit_price` double(15,2) DEFAULT NULL,
  `discount_percent` int(11) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_sales_suspended_items_taxes`
--

CREATE TABLE `ospos_sales_suspended_items_taxes` (
  `sale_id` int(10) NOT NULL,
  `practica_id` int(11) NOT NULL,
  `item_id` int(10) NOT NULL,
  `line` int(3) NOT NULL DEFAULT 0,
  `name` varchar(255) NOT NULL,
  `percent` double(15,3) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_sales_suspended_payments`
--

CREATE TABLE `ospos_sales_suspended_payments` (
  `id` int(9) NOT NULL,
  `sale_id` int(10) DEFAULT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `payment_type` varchar(40) DEFAULT NULL,
  `payment_amount` decimal(15,2) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `pago` decimal(15,2) DEFAULT NULL,
  `sucursal_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_sessions`
--

CREATE TABLE `ospos_sessions` (
  `session_id` varchar(40) NOT NULL DEFAULT '0',
  `ip_address` varchar(16) DEFAULT '0',
  `user_agent` varchar(120) DEFAULT NULL,
  `last_activity` int(10) UNSIGNED DEFAULT 0,
  `user_data` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_sucursales`
--

CREATE TABLE `ospos_sucursales` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `personal_ids` text DEFAULT NULL,
  `nombre` text DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `telefono` text DEFAULT NULL,
  `iva` int(2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ospos_suppliers`
--

CREATE TABLE `ospos_suppliers` (
  `person_id` int(10) DEFAULT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `deleted` int(1) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plandetx`
--

CREATE TABLE `plandetx` (
  `id` int(11) NOT NULL,
  `expediente_id` int(11) DEFAULT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `plan_nombre` text DEFAULT NULL,
  `plan_general` text DEFAULT NULL,
  `plan_especifico` text DEFAULT NULL,
  `fecha` datetime DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `especialidades_id` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `practica`
--

CREATE TABLE `practica` (
  `id` int(11) NOT NULL,
  `plan` text DEFAULT NULL,
  `ticket` text DEFAULT NULL,
  `nombre` text DEFAULT NULL,
  `rfc` varchar(20) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `telefono` text DEFAULT NULL,
  `logo` text DEFAULT NULL,
  `admin` text DEFAULT NULL,
  `userlimit` int(11) DEFAULT 3,
  `registerdate` datetime DEFAULT NULL,
  `permisos` tinytext DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

INSERT INTO `practica` (`id`) VALUES
(1);


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recoveryemails_enc`
--

CREATE TABLE `recoveryemails_enc` (
  `ID` bigint(20) UNSIGNED ZEROFILL NOT NULL,
  `UserID` bigint(20) DEFAULT NULL,
  `Key` varchar(32) DEFAULT NULL,
  `expDate` datetime DEFAULT NULL,
  `invalid` int(11) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `referidos`
--

CREATE TABLE `referidos` (
  `id` int(8) NOT NULL,
  `practica_id` int(4) DEFAULT NULL,
  `tipo` int(1) DEFAULT 1,
  `doctor` int(11) DEFAULT NULL,
  `nombre` varchar(140) DEFAULT NULL,
  `tel` varchar(150) DEFAULT NULL,
  `ubicacion` varchar(140) DEFAULT NULL,
  `cedula` varchar(15) DEFAULT NULL,
  `escuela` varchar(120) DEFAULT NULL,
  `activo` int(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `servicio` text DEFAULT NULL,
  `especialidad` text DEFAULT NULL,
  `materiales` text DEFAULT NULL,
  `duracion` text DEFAULT NULL,
  `precio` text DEFAULT NULL,
  `opciones_pago` text DEFAULT NULL,
  `eliminado` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios2`
--

CREATE TABLE `servicios2` (
  `item_id` int(10) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `especialidad` text DEFAULT NULL,
  `materiales` text DEFAULT NULL,
  `duracion` text DEFAULT NULL,
  `unit_price` double(15,2) DEFAULT NULL,
  `opciones_pago` text DEFAULT NULL,
  `eliminado` text DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `item_number` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `cost_price` double(15,2) DEFAULT NULL,
  `quantity` double(15,2) DEFAULT 0.00,
  `reorder_level` double(15,2) DEFAULT 0.00,
  `location` varchar(255) DEFAULT NULL,
  `allow_alt_description` tinyint(1) DEFAULT NULL,
  `is_serialized` tinyint(1) DEFAULT NULL,
  `deleted` int(1) DEFAULT 0,
  `category` int(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tevents`
--

CREATE TABLE `tevents` (
  `event_id` int(11) NOT NULL,
  `event_name` varchar(127) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `type` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `trazabilidad`
--

CREATE TABLE `trazabilidad` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `person_id` int(10) DEFAULT NULL,
  `expediente_id` int(11) DEFAULT NULL,
  `cambio` text DEFAULT NULL,
  `fecha` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) DEFAULT NULL,
  `cargo` text DEFAULT NULL,
  `nombre` text DEFAULT NULL,
  `apellidop` text DEFAULT NULL,
  `apellidom` text DEFAULT NULL,
  `email` text DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `telefono` text DEFAULT NULL,
  `celular` text DEFAULT NULL,
  `telefonoalt` text DEFAULT NULL,
  `nacimiento` varchar(255) DEFAULT NULL,
  `genero` varchar(255) DEFAULT NULL,
  `horario` text DEFAULT NULL,
  `foto` text DEFAULT NULL,
  `color` varchar(7) DEFAULT NULL,
  `eliminado` text DEFAULT NULL,
  `registerdate` datetime DEFAULT NULL,
  `group` text DEFAULT NULL,
  `permisos` tinytext DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `practica_id`, `cargo`, `nombre`, `apellidop`, `apellidom`, `email`, `username`, `password`, `direccion`, `telefono`, `celular`, `telefonoalt`, `nacimiento`, `genero`, `horario`, `foto`, `color`, `eliminado`, `registerdate`, `group`, `permisos`) VALUES
(352714, 1, 'Administrador', 'Juan', 'Pérez', 'Gómez', 'juan.perez@example.com', 'admin', '62442ade64d9ea95f5bb3b2d044b3a43', 'Calle Ficticia 123', '5551234567', '5512345678', '5552345678', '1990-05-12', 'M', '9:00-18:00', 'foto.jpg', 'azul', '1', '2024-01-05 00:00:00', 'admin', 'full');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cat_materiales`
--
ALTER TABLE `cat_materiales`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cat_tipo_usuarios`
--
ALTER TABLE `cat_tipo_usuarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cat_zonas`
--
ALTER TABLE `cat_zonas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `colonias`
--
ALTER TABLE `colonias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `doctores`
--
ALTER TABLE `doctores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `events_tt`
--
ALTER TABLE `events_tt`
  ADD PRIMARY KEY (`event_id`);

--
-- Indices de la tabla `evolucion`
--
ALTER TABLE `evolucion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `expedientes`
--
ALTER TABLE `expedientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indices de la tabla `lista_opciones`
--
ALTER TABLE `lista_opciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `materiales`
--
ALTER TABLE `materiales`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `materiales2`
--
ALTER TABLE `materiales2`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `materiales_copy`
--
ALTER TABLE `materiales_copy`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ospos_app_config`
--
ALTER TABLE `ospos_app_config`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `ospos_customers`
--
ALTER TABLE `ospos_customers`
  ADD PRIMARY KEY (`person_id`),
  ADD UNIQUE KEY `account_number` (`account_number`),
  ADD KEY `person_id` (`person_id`);

--
-- Indices de la tabla `ospos_doctores`
--
ALTER TABLE `ospos_doctores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ospos_employees`
--
ALTER TABLE `ospos_employees`
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `person_id` (`person_id`);

--
-- Indices de la tabla `ospos_expedientes`
--
ALTER TABLE `ospos_expedientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`),
  ADD KEY `id_practica` (`id`,`practica_id`);
ALTER TABLE `ospos_expedientes` ADD FULLTEXT KEY `nombre` (`nombre`,`apellidop`,`apellidom`);
ALTER TABLE `ospos_expedientes` ADD FULLTEXT KEY `nombre_2` (`nombre`,`apellidop`,`apellidom`);

--
-- Indices de la tabla `ospos_giftcards`
--
ALTER TABLE `ospos_giftcards`
  ADD PRIMARY KEY (`giftcard_id`),
  ADD UNIQUE KEY `giftcard_number` (`giftcard_number`);

--
-- Indices de la tabla `ospos_inventory`
--
ALTER TABLE `ospos_inventory`
  ADD PRIMARY KEY (`trans_id`),
  ADD KEY `ospos_inventory_ibfk_1` (`trans_items`),
  ADD KEY `ospos_inventory_ibfk_2` (`trans_user`);

--
-- Indices de la tabla `ospos_items`
--
ALTER TABLE `ospos_items`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `item_number` (`item_number`),
  ADD KEY `ospos_items_ibfk_1` (`supplier_id`);
ALTER TABLE `ospos_items` ADD FULLTEXT KEY `description` (`description`);
ALTER TABLE `ospos_items` ADD FULLTEXT KEY `name` (`name`);

--
-- Indices de la tabla `ospos_items_copy`
--
ALTER TABLE `ospos_items_copy`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `item_number` (`item_number`),
  ADD KEY `ospos_items_ibfk_1` (`supplier_id`);

--
-- Indices de la tabla `ospos_items_taxes`
--
ALTER TABLE `ospos_items_taxes`
  ADD PRIMARY KEY (`item_id`,`name`,`percent`);

--
-- Indices de la tabla `ospos_item_kits`
--
ALTER TABLE `ospos_item_kits`
  ADD PRIMARY KEY (`item_kit_id`);

--
-- Indices de la tabla `ospos_item_kit_items`
--
ALTER TABLE `ospos_item_kit_items`
  ADD PRIMARY KEY (`item_kit_id`,`item_id`,`quantity`),
  ADD KEY `ospos_item_kit_items_ibfk_2` (`item_id`);

--
-- Indices de la tabla `ospos_modules`
--
ALTER TABLE `ospos_modules`
  ADD PRIMARY KEY (`module_id`),
  ADD UNIQUE KEY `desc_lang_key` (`desc_lang_key`),
  ADD UNIQUE KEY `name_lang_key` (`name_lang_key`);

--
-- Indices de la tabla `ospos_people`
--
ALTER TABLE `ospos_people`
  ADD PRIMARY KEY (`person_id`);
ALTER TABLE `ospos_people` ADD FULLTEXT KEY `first_name` (`first_name`,`last_name`,`last_name2`);

--
-- Indices de la tabla `ospos_permissions`
--
ALTER TABLE `ospos_permissions`
  ADD PRIMARY KEY (`module_id`,`person_id`),
  ADD KEY `person_id` (`person_id`);

--
-- Indices de la tabla `ospos_receivings`
--
ALTER TABLE `ospos_receivings`
  ADD PRIMARY KEY (`receiving_id`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indices de la tabla `ospos_receivings_items`
--
ALTER TABLE `ospos_receivings_items`
  ADD PRIMARY KEY (`receiving_id`,`item_id`,`line`),
  ADD KEY `item_id` (`item_id`);

--
-- Indices de la tabla `ospos_referido_comisiones`
--
ALTER TABLE `ospos_referido_comisiones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ospos_sales`
--
ALTER TABLE `ospos_sales`
  ADD PRIMARY KEY (`sale_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `dr_id` (`dr_id`),
  ADD KEY `sales_customer` (`sale_id`,`customer_id`),
  ADD KEY `sales_practica_sucursal` (`sale_id`,`practica_id`,`sucursal_id`);

--
-- Indices de la tabla `ospos_sales_comisiones`
--
ALTER TABLE `ospos_sales_comisiones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `comision` (`comision`);

--
-- Indices de la tabla `ospos_sales_items`
--
ALTER TABLE `ospos_sales_items`
  ADD PRIMARY KEY (`sale_id`,`item_id`,`line`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `sale_item` (`sale_id`,`item_id`);

--
-- Indices de la tabla `ospos_sales_items_taxes`
--
ALTER TABLE `ospos_sales_items_taxes`
  ADD PRIMARY KEY (`sale_id`,`item_id`,`line`,`name`,`percent`),
  ADD KEY `item_id` (`item_id`);

--
-- Indices de la tabla `ospos_sales_payments`
--
ALTER TABLE `ospos_sales_payments`
  ADD PRIMARY KEY (`sale_id`,`payment_type`),
  ADD KEY `payment_type` (`payment_type`);

--
-- Indices de la tabla `ospos_sales_suspended`
--
ALTER TABLE `ospos_sales_suspended`
  ADD PRIMARY KEY (`sale_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `dr_id` (`dr_id`);

--
-- Indices de la tabla `ospos_sales_suspended_items`
--
ALTER TABLE `ospos_sales_suspended_items`
  ADD PRIMARY KEY (`sale_id`,`item_id`,`line`),
  ADD KEY `item_id` (`item_id`);

--
-- Indices de la tabla `ospos_sales_suspended_items_taxes`
--
ALTER TABLE `ospos_sales_suspended_items_taxes`
  ADD PRIMARY KEY (`sale_id`,`item_id`,`line`,`name`,`percent`),
  ADD KEY `item_id` (`item_id`);

--
-- Indices de la tabla `ospos_sales_suspended_payments`
--
ALTER TABLE `ospos_sales_suspended_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ospos_sessions`
--
ALTER TABLE `ospos_sessions`
  ADD PRIMARY KEY (`session_id`);

--
-- Indices de la tabla `ospos_sucursales`
--
ALTER TABLE `ospos_sucursales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `practica_id` (`practica_id`);
ALTER TABLE `ospos_sucursales` ADD FULLTEXT KEY `nombre` (`nombre`);

--
-- Indices de la tabla `ospos_suppliers`
--
ALTER TABLE `ospos_suppliers`
  ADD UNIQUE KEY `account_number` (`account_number`),
  ADD KEY `person_id` (`person_id`);

--
-- Indices de la tabla `plandetx`
--
ALTER TABLE `plandetx`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `practica`
--
ALTER TABLE `practica`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `recoveryemails_enc`
--
ALTER TABLE `recoveryemails_enc`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `referidos`
--
ALTER TABLE `referidos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `servicios2`
--
ALTER TABLE `servicios2`
  ADD PRIMARY KEY (`item_id`);

--
-- Indices de la tabla `tevents`
--
ALTER TABLE `tevents`
  ADD PRIMARY KEY (`event_id`);

--
-- Indices de la tabla `trazabilidad`
--
ALTER TABLE `trazabilidad`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);
ALTER TABLE `users` ADD FULLTEXT KEY `nombre` (`nombre`,`apellidop`,`apellidom`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cat_materiales`
--
ALTER TABLE `cat_materiales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2575;

--
-- AUTO_INCREMENT de la tabla `cat_tipo_usuarios`
--
ALTER TABLE `cat_tipo_usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=745;

--
-- AUTO_INCREMENT de la tabla `cat_zonas`
--
ALTER TABLE `cat_zonas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT de la tabla `colonias`
--
ALTER TABLE `colonias`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5029;

--
-- AUTO_INCREMENT de la tabla `doctores`
--
ALTER TABLE `doctores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2043;

--
-- AUTO_INCREMENT de la tabla `events_tt`
--
ALTER TABLE `events_tt`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=878287;

--
-- AUTO_INCREMENT de la tabla `evolucion`
--
ALTER TABLE `evolucion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=253044;

--
-- AUTO_INCREMENT de la tabla `expedientes`
--
ALTER TABLE `expedientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `lista_opciones`
--
ALTER TABLE `lista_opciones`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `materiales`
--
ALTER TABLE `materiales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16226;

--
-- AUTO_INCREMENT de la tabla `materiales2`
--
ALTER TABLE `materiales2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=754;

--
-- AUTO_INCREMENT de la tabla `materiales_copy`
--
ALTER TABLE `materiales_copy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT de la tabla `ospos_doctores`
--
ALTER TABLE `ospos_doctores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3979;

--
-- AUTO_INCREMENT de la tabla `ospos_expedientes`
--
ALTER TABLE `ospos_expedientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=353072;

--
-- AUTO_INCREMENT de la tabla `ospos_giftcards`
--
ALTER TABLE `ospos_giftcards`
  MODIFY `giftcard_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ospos_inventory`
--
ALTER TABLE `ospos_inventory`
  MODIFY `trans_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=477392;

--
-- AUTO_INCREMENT de la tabla `ospos_items`
--
ALTER TABLE `ospos_items`
  MODIFY `item_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70211;

--
-- AUTO_INCREMENT de la tabla `ospos_items_copy`
--
ALTER TABLE `ospos_items_copy`
  MODIFY `item_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=566;

--
-- AUTO_INCREMENT de la tabla `ospos_item_kits`
--
ALTER TABLE `ospos_item_kits`
  MODIFY `item_kit_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ospos_people`
--
ALTER TABLE `ospos_people`
  MODIFY `person_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=353072;

--
-- AUTO_INCREMENT de la tabla `ospos_receivings`
--
ALTER TABLE `ospos_receivings`
  MODIFY `receiving_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ospos_referido_comisiones`
--
ALTER TABLE `ospos_referido_comisiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=611;

--
-- AUTO_INCREMENT de la tabla `ospos_sales`
--
ALTER TABLE `ospos_sales`
  MODIFY `sale_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1350158;

--
-- AUTO_INCREMENT de la tabla `ospos_sales_comisiones`
--
ALTER TABLE `ospos_sales_comisiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4220;

--
-- AUTO_INCREMENT de la tabla `ospos_sales_suspended`
--
ALTER TABLE `ospos_sales_suspended`
  MODIFY `sale_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=752;

--
-- AUTO_INCREMENT de la tabla `ospos_sales_suspended_payments`
--
ALTER TABLE `ospos_sales_suspended_payments`
  MODIFY `id` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=838;

--
-- AUTO_INCREMENT de la tabla `ospos_sucursales`
--
ALTER TABLE `ospos_sucursales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=193;

--
-- AUTO_INCREMENT de la tabla `plandetx`
--
ALTER TABLE `plandetx`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=247558;

--
-- AUTO_INCREMENT de la tabla `practica`
--
ALTER TABLE `practica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=211;

--
-- AUTO_INCREMENT de la tabla `recoveryemails_enc`
--
ALTER TABLE `recoveryemails_enc`
  MODIFY `ID` bigint(20) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=498;

--
-- AUTO_INCREMENT de la tabla `referidos`
--
ALTER TABLE `referidos`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=202;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=566;

--
-- AUTO_INCREMENT de la tabla `servicios2`
--
ALTER TABLE `servicios2`
  MODIFY `item_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=566;

--
-- AUTO_INCREMENT de la tabla `tevents`
--
ALTER TABLE `tevents`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `trazabilidad`
--
ALTER TABLE `trazabilidad`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=856940;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=352715;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
