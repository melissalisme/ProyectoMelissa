-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-09-2025 a las 05:56:27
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
-- Base de datos: `db_vleb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `idCategoria` int(11) NOT NULL,
  `descripcion` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresa`
--

CREATE TABLE `empresa` (
  `nombreUsuario` varchar(40) NOT NULL,
  `password` varchar(250) NOT NULL,
  `email` varchar(500) NOT NULL,
  `nroTelefono` varchar(30) NOT NULL,
  `fotoPerfil` text NOT NULL,
  `idEmpresa` int(11) NOT NULL,
  `Preferencias` varchar(50) NOT NULL,
  `anos` int(11) NOT NULL,
  `meses` int(11) NOT NULL,
  `nombreEmpresa` varchar(35) NOT NULL,
  `nameTikTok` varchar(100) DEFAULT NULL,
  `linkTikTok` varchar(500) DEFAULT NULL,
  `nameInstagram` varchar(100) DEFAULT NULL,
  `linkInstagram` varchar(500) DEFAULT NULL,
  `nameFacebook` varchar(100) DEFAULT NULL,
  `linkFacebook` varchar(500) DEFAULT NULL,
  `namePlataformaExtra` varchar(100) DEFAULT NULL,
  `linkExtra` varchar(500) DEFAULT NULL,
  `linkPaginaWeb` varchar(500) DEFAULT NULL,
  `idPropietario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empresa`
--

INSERT INTO `empresa` (`nombreUsuario`, `password`, `email`, `nroTelefono`, `fotoPerfil`, `idEmpresa`, `Preferencias`, `anos`, `meses`, `nombreEmpresa`, `nameTikTok`, `linkTikTok`, `nameInstagram`, `linkInstagram`, `nameFacebook`, `linkFacebook`, `namePlataformaExtra`, `linkExtra`, `linkPaginaWeb`, `idPropietario`) VALUES
('Vinos_Kalvario', 'vinos123', 'vinos.kalvario@gmail.com', '73528909', 'LOGO FINAL.jpg', 2, '', 0, 0, 'Vinos Kalvario', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4),
('Comes', 'cosme123', 'comes@gmail.com', '62310029', 'portada diptico.jpg', 8, '', 0, 0, 'Cosmetico', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresa_metodopago`
--

CREATE TABLE `empresa_metodopago` (
  `idEmpresa` int(11) NOT NULL,
  `idMetodoPago` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empresa_metodopago`
--

INSERT INTO `empresa_metodopago` (`idEmpresa`, `idMetodoPago`) VALUES
(8, 1),
(8, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresa_rubro`
--

CREATE TABLE `empresa_rubro` (
  `idEmpresa` int(11) NOT NULL,
  `idRubro` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empresa_rubro`
--

INSERT INTO `empresa_rubro` (`idEmpresa`, `idRubro`) VALUES
(2, 4),
(8, 5),
(8, 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metodopago`
--

CREATE TABLE `metodopago` (
  `idMetodoPago` int(11) NOT NULL,
  `nombreMetodoPago` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `metodopago`
--

INSERT INTO `metodopago` (`idMetodoPago`, `nombreMetodoPago`) VALUES
(1, 'Qr'),
(2, 'Efectivo'),
(3, 'Transferencias Bancarias'),
(4, 'Tarjetas de Débito o Crédito'),
(5, 'Dépositos Bancarios');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `fotoProducto` varchar(500) DEFAULT NULL,
  `idProducto` int(11) NOT NULL,
  `nombreProducto` varchar(120) DEFAULT NULL,
  `descripcion` varchar(400) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `precio` int(11) DEFAULT NULL,
  `idEmpresa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`fotoProducto`, `idProducto`, `nombreProducto`, `descripcion`, `stock`, `precio`, `idEmpresa`) VALUES
('televisor32.png', 1, 'Televisor 32\"', 'Televisor LED de 32 pulgadas', 10, 2201, 8),
('televisor60.png', 3, 'Televisor 60\"', 'Televisor LED de 60 pulgadas', 15, 8000, 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_categoria`
--

CREATE TABLE `producto_categoria` (
  `idProducto` int(11) NOT NULL,
  `idCategoria` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_usuarioplataforma`
--

CREATE TABLE `producto_usuarioplataforma` (
  `idProducto` int(11) NOT NULL,
  `idUsuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `propietario`
--

CREATE TABLE `propietario` (
  `idPropietario` int(11) NOT NULL,
  `email` varchar(254) NOT NULL,
  `apMaterno` varchar(25) NOT NULL,
  `apPaterno` varchar(25) NOT NULL,
  `ci` varchar(14) NOT NULL,
  `genero` varchar(3) NOT NULL,
  `fechaNac` date NOT NULL,
  `nombre` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `propietario`
--

INSERT INTO `propietario` (`idPropietario`, `email`, `apMaterno`, `apPaterno`, `ci`, `genero`, `fechaNac`, `nombre`) VALUES
(4, '', 'Condori', 'Garcia', '3436647', 'Fem', '2025-06-18', 'Eva Janette'),
(10, '', 'Garcia', 'Lisme', '13761817', 'Fem', '2004-12-06', 'Nicole');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resena`
--

CREATE TABLE `resena` (
  `idResena` int(11) NOT NULL,
  `idUsuario` int(11) NOT NULL,
  `idProducto` int(11) NOT NULL,
  `fechaResena` date NOT NULL,
  `calificacion` int(11) NOT NULL,
  `texto` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rubro`
--

CREATE TABLE `rubro` (
  `idRubro` int(11) NOT NULL,
  `nombreRubro` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rubro`
--

INSERT INTO `rubro` (`idRubro`, `nombreRubro`) VALUES
(1, 'Electrónica'),
(2, 'Ropa y Accesorios'),
(3, 'Hogar y Muebles'),
(4, 'Alimentos y Bebidas'),
(5, 'Salud y Belleza'),
(6, 'Deportes y Aire Libre'),
(7, 'Juguetes y Juegos'),
(8, 'Libros y Material de oficina'),
(9, 'Automotriz'),
(10, 'Viajes y Servicios');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `subcategoria`
--

CREATE TABLE `subcategoria` (
  `idSubCategoria` int(11) NOT NULL,
  `descripcion` varchar(500) DEFAULT NULL,
  `clave` int(11) DEFAULT NULL,
  `idCategoria` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sucursal`
--

CREATE TABLE `sucursal` (
  `numero` varchar(30) DEFAULT NULL,
  `calle` varchar(300) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `idSucursal` int(11) NOT NULL,
  `idEmpresa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarioplataforma`
--

CREATE TABLE `usuarioplataforma` (
  `fechaNac` date DEFAULT NULL,
  `idUsuario` int(11) NOT NULL,
  `nombreUsuario` varchar(50) NOT NULL,
  `email` varchar(80) NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `fechaRegistro` timestamp NOT NULL DEFAULT current_timestamp(),
  `password` varchar(250) NOT NULL,
  `nombres` varchar(80) DEFAULT NULL,
  `apPaterno` varchar(30) NOT NULL,
  `apMaterno` varchar(30) NOT NULL,
  `fotoPerfil` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarioplataforma`
--

INSERT INTO `usuarioplataforma` (`fechaNac`, `idUsuario`, `nombreUsuario`, `email`, `telefono`, `fechaRegistro`, `password`, `nombres`, `apPaterno`, `apMaterno`, `fotoPerfil`) VALUES
('2006-12-06', 1, 'nicole_lisme', 'nicolelisme@gmail.com', '62310029', '2025-09-20 04:38:33', 'nicole1234567890', 'Nicole Janette ', 'Lisme', 'Garcia', ''),
('2008-03-05', 3, 'luciana_cardenas', 'lucianacardenas@gmail.com', '62888882', '2025-09-20 05:26:01', 'lu2008', 'Luciana', 'Cardenas', 'Céspedes', 'UsuarioLuciana.jpg'),
('2004-10-04', 9, 'alejandro_lisme', 'alejandrolisme@gmail.com', '62888882', '2025-09-20 05:34:52', 'ale2004', 'Alejandro', 'Lisme', 'Garcia', '_Like a butterfly hyunjin_ Photographic Print for Sale by moshiso.png'),
('2008-04-21', 10, 'sibely', '1rof.portillo.chuquimia.bisely@gmail.com', '62339000', '2025-09-26 12:59:02', 'bisely123', 'Bisely Itziare', 'Portillo', 'Chuquimia', 'descarga (1).jpeg');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`idCategoria`);

--
-- Indices de la tabla `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`idEmpresa`),
  ADD KEY `fk_empresa_propietario` (`idPropietario`);

--
-- Indices de la tabla `empresa_metodopago`
--
ALTER TABLE `empresa_metodopago`
  ADD PRIMARY KEY (`idEmpresa`,`idMetodoPago`),
  ADD KEY `idMetodoPago` (`idMetodoPago`);

--
-- Indices de la tabla `empresa_rubro`
--
ALTER TABLE `empresa_rubro`
  ADD PRIMARY KEY (`idEmpresa`,`idRubro`),
  ADD KEY `idRubro` (`idRubro`);

--
-- Indices de la tabla `metodopago`
--
ALTER TABLE `metodopago`
  ADD PRIMARY KEY (`idMetodoPago`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`idProducto`),
  ADD KEY `idEmpresa` (`idEmpresa`);

--
-- Indices de la tabla `producto_categoria`
--
ALTER TABLE `producto_categoria`
  ADD PRIMARY KEY (`idProducto`,`idCategoria`),
  ADD KEY `idCategoria` (`idCategoria`);

--
-- Indices de la tabla `producto_usuarioplataforma`
--
ALTER TABLE `producto_usuarioplataforma`
  ADD PRIMARY KEY (`idProducto`,`idUsuario`),
  ADD KEY `idUsuario` (`idUsuario`);

--
-- Indices de la tabla `propietario`
--
ALTER TABLE `propietario`
  ADD PRIMARY KEY (`idPropietario`);

--
-- Indices de la tabla `resena`
--
ALTER TABLE `resena`
  ADD PRIMARY KEY (`idResena`),
  ADD KEY `idUsuario` (`idUsuario`),
  ADD KEY `idProducto` (`idProducto`);

--
-- Indices de la tabla `rubro`
--
ALTER TABLE `rubro`
  ADD PRIMARY KEY (`idRubro`);

--
-- Indices de la tabla `subcategoria`
--
ALTER TABLE `subcategoria`
  ADD PRIMARY KEY (`idSubCategoria`),
  ADD KEY `idCategoria` (`idCategoria`);

--
-- Indices de la tabla `sucursal`
--
ALTER TABLE `sucursal`
  ADD PRIMARY KEY (`idSucursal`),
  ADD KEY `idEmpresa` (`idEmpresa`);

--
-- Indices de la tabla `usuarioplataforma`
--
ALTER TABLE `usuarioplataforma`
  ADD PRIMARY KEY (`idUsuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `empresa`
--
ALTER TABLE `empresa`
  MODIFY `idEmpresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `metodopago`
--
ALTER TABLE `metodopago`
  MODIFY `idMetodoPago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `idProducto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `propietario`
--
ALTER TABLE `propietario`
  MODIFY `idPropietario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `resena`
--
ALTER TABLE `resena`
  MODIFY `idResena` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rubro`
--
ALTER TABLE `rubro`
  MODIFY `idRubro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `usuarioplataforma`
--
ALTER TABLE `usuarioplataforma`
  MODIFY `idUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `empresa`
--
ALTER TABLE `empresa`
  ADD CONSTRAINT `fk_empresa_propietario` FOREIGN KEY (`idPropietario`) REFERENCES `propietario` (`idPropietario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `empresa_metodopago`
--
ALTER TABLE `empresa_metodopago`
  ADD CONSTRAINT `empresa_metodopago_ibfk_1` FOREIGN KEY (`idEmpresa`) REFERENCES `empresa` (`idEmpresa`) ON DELETE CASCADE,
  ADD CONSTRAINT `empresa_metodopago_ibfk_2` FOREIGN KEY (`idMetodoPago`) REFERENCES `metodopago` (`idMetodoPago`) ON DELETE CASCADE;

--
-- Filtros para la tabla `empresa_rubro`
--
ALTER TABLE `empresa_rubro`
  ADD CONSTRAINT `empresa_rubro_ibfk_1` FOREIGN KEY (`idEmpresa`) REFERENCES `empresa` (`idEmpresa`) ON DELETE CASCADE,
  ADD CONSTRAINT `empresa_rubro_ibfk_2` FOREIGN KEY (`idRubro`) REFERENCES `rubro` (`idRubro`) ON DELETE CASCADE;

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `producto_ibfk_1` FOREIGN KEY (`idEmpresa`) REFERENCES `empresa` (`idEmpresa`);

--
-- Filtros para la tabla `producto_categoria`
--
ALTER TABLE `producto_categoria`
  ADD CONSTRAINT `producto_categoria_ibfk_1` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`) ON DELETE CASCADE,
  ADD CONSTRAINT `producto_categoria_ibfk_2` FOREIGN KEY (`idCategoria`) REFERENCES `categoria` (`idCategoria`) ON DELETE CASCADE;

--
-- Filtros para la tabla `producto_usuarioplataforma`
--
ALTER TABLE `producto_usuarioplataforma`
  ADD CONSTRAINT `producto_usuarioplataforma_ibfk_1` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`) ON DELETE CASCADE,
  ADD CONSTRAINT `producto_usuarioplataforma_ibfk_2` FOREIGN KEY (`idUsuario`) REFERENCES `usuarioplataforma` (`idUsuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `resena`
--
ALTER TABLE `resena`
  ADD CONSTRAINT `resena_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuarioplataforma` (`idUsuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `resena_ibfk_2` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `subcategoria`
--
ALTER TABLE `subcategoria`
  ADD CONSTRAINT `subcategoria_ibfk_1` FOREIGN KEY (`idCategoria`) REFERENCES `categoria` (`idCategoria`);

--
-- Filtros para la tabla `sucursal`
--
ALTER TABLE `sucursal`
  ADD CONSTRAINT `sucursal_ibfk_1` FOREIGN KEY (`idEmpresa`) REFERENCES `empresa` (`idEmpresa`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
