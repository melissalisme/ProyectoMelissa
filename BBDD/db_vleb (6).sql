-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 08-11-2025 a las 02:56:26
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
-- Estructura de tabla para la tabla `admin`
--

CREATE TABLE `admin` (
  `idAdmin` int(11) NOT NULL,
  `nombreUsuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `fotoPerfil` varchar(255) DEFAULT 'default.png',
  `descripcion` text DEFAULT NULL,
  `linkTikTok` varchar(255) DEFAULT NULL,
  `linkInstagram` varchar(255) DEFAULT NULL,
  `linkFacebook` varchar(255) DEFAULT NULL,
  `telefono` varchar(25) DEFAULT NULL,
  `tipoAdmin` varchar(50) DEFAULT 'empleado',
  `nombres` varchar(80) DEFAULT '',
  `apPaterno` varchar(30) DEFAULT '',
  `apMaterno` varchar(30) DEFAULT '',
  `fechaNac` date DEFAULT NULL,
  `ci` varchar(16) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `admin`
--

INSERT INTO `admin` (`idAdmin`, `nombreUsuario`, `password`, `email`, `fotoPerfil`, `descripcion`, `linkTikTok`, `linkInstagram`, `linkFacebook`, `telefono`, `tipoAdmin`, `nombres`, `apPaterno`, `apMaterno`, `fechaNac`, `ci`) VALUES
(1, 'melissa', '1234', 'melissa@ejemplo.com', 'default.png', NULL, NULL, NULL, NULL, '', 'master', '', '', '', NULL, ''),
(2, 'nicole_13761044', '1234', 'nicolelisme@gmail.com', 'UsuarioNicole.jpg', NULL, NULL, NULL, NULL, '62310029', 'empleado', 'Nicole Lisme', 'Lisme', 'Garcia', '2006-12-06', '13761044');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `idCategoria` int(11) NOT NULL,
  `descripcion` varchar(500) DEFAULT NULL,
  `nombreCategoria` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`idCategoria`, `descripcion`, `nombreCategoria`) VALUES
(1, NULL, 'Electrónica'),
(2, NULL, 'Ropa y Accesorios'),
(3, NULL, 'Hogar y Muebles'),
(4, NULL, 'Alimentos y Bebidas'),
(5, NULL, 'Salud y Belleza'),
(6, NULL, 'Deportes y Aire Libre'),
(7, NULL, 'Juguetes y Juegos'),
(8, NULL, 'Libros y Material de oficina'),
(9, NULL, 'Automotriz'),
(10, NULL, 'Viajes y Servicios');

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
  `linkTikTok` varchar(500) DEFAULT '',
  `linkInstagram` varchar(250) DEFAULT '',
  `linkFacebook` varchar(250) DEFAULT '',
  `namePlataformaExtra` varchar(100) DEFAULT NULL,
  `linkExtra` varchar(500) DEFAULT NULL,
  `linkPaginaWeb` varchar(500) DEFAULT NULL,
  `idPropietario` int(11) DEFAULT NULL,
  `tipoEmpresa` varchar(10) NOT NULL DEFAULT 'informal',
  `seprec` varchar(20) DEFAULT NULL,
  `nit` varchar(20) DEFAULT NULL,
  `descripcionEmpresa` varchar(250) DEFAULT '',
  `estado` varchar(50) NOT NULL DEFAULT 'pendiente',
  `fondo` varchar(250) DEFAULT '',
  `fotoNIT` varchar(250) DEFAULT '',
  `fotoSEPREC` varchar(250) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empresa`
--

INSERT INTO `empresa` (`nombreUsuario`, `password`, `email`, `nroTelefono`, `fotoPerfil`, `idEmpresa`, `Preferencias`, `anos`, `meses`, `nombreEmpresa`, `linkTikTok`, `linkInstagram`, `linkFacebook`, `namePlataformaExtra`, `linkExtra`, `linkPaginaWeb`, `idPropietario`, `tipoEmpresa`, `seprec`, `nit`, `descripcionEmpresa`, `estado`, `fondo`, `fotoNIT`, `fotoSEPREC`) VALUES
('Vinos_Kalvario', 'vinos123', 'vinos.kalvario@gmail.com', '73528909', 'LOGO FINAL.jpg', 2, '', 0, 0, 'Vinos Kalvario', 'https://oregoom.com/php/files/#%C2%BFQue_es_FILES_en_PHP', 'https://oregoom.com/php/files/#%C2%BFQue_es_FILES_en_PHP', 'https://oregoom.com/php/files/#%C2%BFQue_es_FILES_en_PHP', NULL, 'mm', 'mm', 4, 'informal', NULL, NULL, 'En Bodegas y Viñedos Kalvario Luribay nos apasiona el arte del vino. Desde nuestros viñedos cuidadosamente cultivados hasta la selección de cada botella, nos dedicamos a ofrecer experiencias únicas para los amantes del buen vino.', 'aceptada', 'portada diptico.jpg', '', ''),
('Cosmetico', 'cosme123', 'comes@gmail.com', '62310029', 'usuariocosmetico.jpg', 8, '', 0, 0, 'Cosmetico', '', 'https://www.instagram.com/melissa_lisme/?hl=es', 'https://www.facebook.com/VinosKalvarioLuribay?locale=es_LA', NULL, NULL, NULL, 10, 'formal', '366636773', '366636773', 'Belleza Natural” es una empresa dedicada a la elaboración y comercialización de productos cosméticos de alta calidad, enfocados en resaltar la belleza natural de cada persona. Nuestro compromiso es ofrecer fórmulas seguras, eficaces y respetuosas con', 'banneada', 'FondoCosmetico.png', 'NIT.jpg', 'seprec.jpg'),
('Energía_Sana_SRL', '1234', 'energiasana@gmail.com', '75840130', 'Energía Sana.jpg', 23, '', 0, 0, 'ENERGIA SANA S.R.L.', '', '', '', NULL, NULL, NULL, 24, 'formal', '531891020', '531891020', '', 'banneada', 'fondo_Energia.jpg', '', '');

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
(2, 2),
(2, 4),
(2, 7),
(8, 5),
(23, 4),
(23, 5);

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
  `idEmpresa` int(11) DEFAULT NULL,
  `promedioResenas` decimal(3,2) DEFAULT 0.00,
  `cantidadResenas` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`fotoProducto`, `idProducto`, `nombreProducto`, `descripcion`, `stock`, `precio`, `idEmpresa`, `promedioResenas`, `cantidadResenas`) VALUES
('1.vino tinto.png', 4, 'Vino Tinto', ' Vino tinto natural y 100 % orgánico,  elaborado en base a pura uva,   es añejo y multivarietal. ', 0, 55, 2, 3.67, 9),
('DulceTapa_2.png', 7, 'Vino Blanco', 'Vino  Blanco dulce con notas florales de 7 años de añejamiento', 0, 60, 2, 0.00, 5),
('5.vinorojo.png', 17, 'Vino Rojo', 'Vino  Rojo dulce con notas florales de 7 años de añejamiento', 30, 55, 2, 0.00, 0),
('rosadodulce.png', 18, 'Vino Rosado', 'Vino  Rosado dulce con notas florales de 7 años de añejamiento', 200, 50, 2, 0.00, 0),
('6.vinoazul.png', 19, 'Vino Azul', 'Vino Azul dulce con notas florales de 7 años de añejamiento', 200, 60, 2, 0.00, 0),
('Gorro Satinado.jpeg', 21, 'Gorro Satinado', 'Gorro sarinado ideal para evitar el frizz mientras duermes', 23, 35, 8, 0.00, 0),
('LabialMayene.jpeg', 22, 'Balsamo Labial Lipstick', 'Protege, repara y nutre tus labios con nuestro bálsamo a base de manteca de Karité', 20, 20, 8, 0.00, 0),
('SerumMayene.jpeg', 23, 'Sérum crecimiento de pestañas con biotina', 'Sérum de consistencia fluida con biotina colágeno y pantenol', 10, 30, 8, 0.00, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_categoria`
--

CREATE TABLE `producto_categoria` (
  `idProducto` int(11) NOT NULL,
  `idCategoria` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto_categoria`
--

INSERT INTO `producto_categoria` (`idProducto`, `idCategoria`) VALUES
(7, 4),
(19, 4),
(21, 5),
(22, 5),
(23, 5);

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
(10, '', 'Garcia', 'Lisme', '13761817', 'Fem', '2004-12-06', 'Nicole'),
(11, '', 'Fernández', ' Espejo', '3436647', 'Fem', '1976-07-11', 'Jennifer'),
(18, '', 'Uzquiano', 'Pamela', '3436647', 'Fem', '1986-07-08', 'Eva'),
(19, '', '', 'Uzquiano', '3436667', 'Fem', '1976-07-11', 'Eva Pamela'),
(21, '', 'sd', 'Uzquiano', '3436667', 'Fem', '1976-07-11', 'Eva Pamela'),
(22, '', 'sd', 'Uzquiano', '3436667', 'Fem', '1976-07-11', 'Eva Pamela'),
(23, '', 'sd', 'Uzquiano', '3436667', 'Fem', '2025-10-15', 'Eva Pamela'),
(24, '', 'sd', 'Uzquiano', '3436667', 'Fem', '2025-10-08', 'Eva Pamela'),
(25, '', 'Fernández', 'Espejo', '13761817', 'Fem', '2025-11-06', 'Jennifer'),
(26, '', 'Condori', 'Garcia', '3436647', 'Fem', '2025-11-14', 'Eva Janette'),
(27, '', 'Condori', 'Garcia', '3436647', 'Fem', '2022-02-25', 'Eva Janette'),
(28, '', 'Condori', 'Garcia', '3436647', 'Fem', '2022-02-25', 'Eva Janette');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resena`
--

CREATE TABLE `resena` (
  `idResena` int(11) NOT NULL,
  `idUsuario` int(11) NOT NULL,
  `idProducto` int(11) NOT NULL,
  `fechaResena` datetime NOT NULL,
  `calificacion` int(11) NOT NULL,
  `texto` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `resena`
--

INSERT INTO `resena` (`idResena`, `idUsuario`, `idProducto`, `fechaResena`, `calificacion`, `texto`) VALUES
(42, 3, 7, '2025-11-02 15:00:11', 0, '3'),
(60, 10, 4, '2025-11-02 21:32:03', 4, 'HOol'),
(62, 10, 4, '2025-11-02 21:32:56', 5, 'hh');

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
  `telefono` varchar(30) DEFAULT NULL,
  `idSucursal` int(11) NOT NULL,
  `idEmpresa` int(11) DEFAULT NULL,
  `direccion` varchar(300) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sucursal`
--

INSERT INTO `sucursal` (`telefono`, `idSucursal`, `idEmpresa`, `direccion`) VALUES
(NULL, 18, 23, 'Avenida LOS SARGENTOS #7'),
(NULL, 19, 8, 'Plaza Mariscal Santa Cruz Nro 96');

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
  `fotoPerfil` text NOT NULL,
  `linkFacebook` varchar(350) DEFAULT '',
  `linkTikTok` varchar(350) DEFAULT '',
  `linkInstagram` varchar(350) DEFAULT '',
  `fondo` varchar(250) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarioplataforma`
--

INSERT INTO `usuarioplataforma` (`fechaNac`, `idUsuario`, `nombreUsuario`, `email`, `telefono`, `fechaRegistro`, `password`, `nombres`, `apPaterno`, `apMaterno`, `fotoPerfil`, `linkFacebook`, `linkTikTok`, `linkInstagram`, `fondo`) VALUES
('2006-12-06', 1, 'nicole_lisme', 'nicolelisme@gmail.com', '62310029', '2025-09-20 04:38:33', 'nicole1234567890', 'Nicole Janette ', 'Lisme', 'Garcia', '', '', '', '', ''),
('2008-03-05', 3, 'luciana_cardenas', 'lucianacardenas@gmail.com', '62888882', '2025-09-20 05:26:01', 'lu2008', 'Luciana', 'Cardenas', 'Céspedes', 'UsuarioLuciana.jpeg', '', '', '', ''),
('2004-10-04', 9, 'alejandro_lisme', 'alejandrolisme@gmail.com', '62888882', '2025-09-20 05:34:52', 'ale2004', 'Alejandro', 'Lisme', 'Garcia', '_Like a butterfly hyunjin_ Photographic Print for Sale by moshiso.png', '', '', '', ''),
('2009-04-24', 10, 'dadaddany', 'erickarodriguez@gmail.com', '62339000', '2025-09-26 12:59:02', 'dani123', 'Ericka Daniela', 'Rodriguez', 'Choque', 'usuarioericka.jfif', '', 'h', '', 'FONDO1.jpg');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`idAdmin`),
  ADD UNIQUE KEY `usuario` (`nombreUsuario`);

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
-- AUTO_INCREMENT de la tabla `admin`
--
ALTER TABLE `admin`
  MODIFY `idAdmin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `empresa`
--
ALTER TABLE `empresa`
  MODIFY `idEmpresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `metodopago`
--
ALTER TABLE `metodopago`
  MODIFY `idMetodoPago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `idProducto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `propietario`
--
ALTER TABLE `propietario`
  MODIFY `idPropietario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `resena`
--
ALTER TABLE `resena`
  MODIFY `idResena` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT de la tabla `rubro`
--
ALTER TABLE `rubro`
  MODIFY `idRubro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `sucursal`
--
ALTER TABLE `sucursal`
  MODIFY `idSucursal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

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
