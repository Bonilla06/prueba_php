CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `cedula` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `contrasena`, `nombre`, `apellido`, `correo`, `telefono`, `direccion`, `cedula`) VALUES
(1, 'Clemont56', 'Andrea', 'Perez', 'andrea.perez@email.com', '555-0101', 'Calle 25 4-46', '1001'),
(2, 'hash2', 'Maria', 'Gomez', 'maria.gomez@email.com', '555-0102', 'Av. Siempre Viva 742', '1002'),
(3, 'hash3', 'Carlos', 'Rodriguez', 'carlos.r@email.com', '555-0103', 'Calle 10 # 5-20', '1003'),
(4, 'hash4', 'Ana', 'Martinez', 'ana.m@email.com', '555-0104', 'Carrera 8 # 12-30', '1004'),
(5, 'hash5', 'Luis', 'Sanchez', 'luis.s@email.com', '555-0105', 'Calle 50 # 20-10', '1005'),
(6, 'hash6', 'Laura', 'Diaz', 'laura.d@email.com', '555-0106', 'Av. 19 # 100-50', '1006'),
(7, 'hash7', 'Pedro', 'Gomez', 'pedro.g@email.com', '555-0107', 'Calle 70 # 15-40', '1007'),
(8, 'hash8', 'Sofia', 'Ruiz', 'sofia.r@email.com', '555-0108', 'Carrera 15 # 8-60', '1008'),
(9, 'hash9', 'Diego', 'Morales', 'diego.m@email.com', '555-0109', 'Calle 100 # 30-10', '1009'),
(10, 'hash10', 'Elena', 'Torres', 'elena.t@email.com', '555-0110', 'Av. Boyaca # 50-20', '1010'),
(11, 'hash11', 'Jorge', 'Hernandez', 'jorge.h@email.com', '555-0111', 'Calle 45 # 10-15', '1011'),
(12, 'hash12', 'Paola', 'Castro', 'paola.c@email.com', '555-0112', 'Carrera 100 # 20-30', '1012'),
(13, 'hash13', 'Ricardo', 'Jimenez', 'ricardo.j@email.com', '555-0113', 'Calle 80 # 5-10', '1013'),
(14, 'hash14', 'Lucia', 'Romero', 'lucia.r@email.com', '555-0114', 'Av. Ciudad de Cali # 12-40', '1014'),
(15, 'hash15', 'Fernando', 'Rios', 'fernando.r@email.com', '555-0115', 'Calle 26 # 60-10', '1015'),
(16, 'hash16', 'Camila', 'Ortiz', 'camila.o@email.com', '555-0116', 'Carrera 7 # 32-10', '1016'),
(17, 'hash17', 'Javier', 'Silva', 'javier.s@email.com', '555-0117', 'Calle 90 # 15-20', '1017'),
(18, 'hash18', 'Valeria', 'Nieto', 'valeria.n@email.com', '555-0118', 'Av. Suba # 100-30', '1018'),
(19, 'hash19', 'Marcos', 'Pena', 'marcos.p@email.com', '555-0119', 'Calle 116 # 20-50', '1019'),
(20, 'hash20', 'Natalia', 'Vega', 'natalia.v@email.com', '555-0120', 'Carrera 50 # 10-80', '1020'),
(21, 'hash21', 'Sergio', 'Castillo', 'sergio.c@email.com', '555-0121', 'Calle 63 # 12-40', '1021'),
(22, 'hash22', 'Angela', 'Mendoza', 'angela.m@email.com', '555-0122', 'Av. Esperanza # 20-10', '1022'),
(23, 'hash23', 'Roberto', 'Cruz', 'roberto.c@email.com', '555-0123', 'Calle 72 # 5-60', '1023'),
(24, 'hash24', 'Monica', 'Reyes', 'monica.r@email.com', '555-0124', 'Carrera 15 # 90-10', '1024'),
(25, 'hash25', 'Andres', 'Garcia', 'andres.g@email.com', '555-0125', 'Calle 127 # 15-20', '1025'),
(26, 'hash26', 'Claudia', 'Vargas', 'claudia.v@email.com', '555-0126', 'Av. 68 # 10-30', '1026'),
(27, 'hash27', 'Hugo', 'Ramos', 'hugo.r@email.com', '555-0127', 'Calle 100 # 15-40', '1027'),
(28, 'hash28', 'Isabel', 'Mejia', 'isabel.m@email.com', '555-0128', 'Carrera 19 # 80-20', '1028'),
(29, 'hash29', 'Victor', 'Salazar', 'victor.s@email.com', '555-0129', 'Calle 53 # 10-10', '1029'),
(30, 'hash30', 'Patricia', 'Arias', 'patricia.a@email.com', '555-0130', 'Av. Carrera 68 # 20-50', '1030'),
(31, 'hash31', 'Eduardo', 'Marin', 'eduardo.m@email.com', '555-0131', 'Calle 134 # 15-20', '1031'),
(32, 'hash32', 'Silvia', 'Guerrero', 'silvia.g@email.com', '555-0132', 'Carrera 7 # 100-30', '1032'),
(33, 'hash33', 'Oscar', 'Figueroa', 'oscar.f@email.com', '555-0133', 'Calle 153 # 20-10', '1033'),
(34, 'hash34', 'Beatriz', 'Cortes', 'beatriz.c@email.com', '555-0134', 'Av. Calle 26 # 80-10', '1034'),
(35, 'hash35', 'Gabriel', 'Villalobos', 'gabriel.v@email.com', '555-0135', 'Calle 85 # 12-40', '1035'),
(36, 'hash36', 'Daniela', 'Espinoza', 'daniela.e@email.com', '555-0136', 'Carrera 15 # 100-50', '1036'),
(37, 'hash37', 'Rafael', 'Aguilar', 'rafael.a@email.com', '555-0137', 'Calle 94 # 10-20', '1037'),
(38, 'hash38', 'Sandra', 'Paredes', 'sandra.p@email.com', '555-0138', 'Av. 19 # 100-80', '1038'),
(39, 'hash39', 'Alejandro', 'Fuentes', 'alejandro.f@email.com', '555-0139', 'Calle 100 # 50-10', '1039'),
(40, 'hash40', 'Veronica', 'Rivera', 'veronica.r@email.com', '555-0140', 'Carrera 11 # 90-20', '1040'),
(41, 'hash41', 'Humberto', 'Gutierrez', 'humberto.g@email.com', '555-0141', 'Calle 127 # 10-30', '1041'),
(42, 'hash42', 'Carolina', 'Suarez', 'carolina.s@email.com', '555-0142', 'Av. Ciudad de Cali # 10-50', '1042'),
(43, 'hash43', 'Felipe', 'Arango', 'felipe.a@email.com', '555-0143', 'Calle 50 # 10-10', '1043'),
(44, 'hash44', 'Marisol', 'Galeano', 'marisol.g@email.com', '555-0144', 'Carrera 50 # 100-20', '1044'),
(45, 'hash45', 'Nestor', 'Buitrago', 'nestor.b@email.com', '555-0145', 'Calle 72 # 15-10', '1045'),
(46, 'hash46', 'Leticia', 'Ospina', 'leticia.o@email.com', '555-0146', 'Av. 68 # 80-30', '1046'),
(47, 'hash47', 'Manuel', 'Botero', 'manuel.b@email.com', '555-0147', 'Calle 100 # 10-50', '1047'),
(48, 'hash48', 'Elizabeth', 'Londono', 'elizabeth.l@email.com', '555-0148', 'Carrera 19 # 50-10', '1048'),
(49, 'hash49', 'German', 'Valencia', 'german.v@email.com', '555-0149', 'Calle 53 # 15-20', '1049'),
(50, 'hash50', 'Adriana', 'Ospino', 'adriana.o@email.com', '555-0150', 'Av. Esperanza # 10-40', '1050'),
(51, '2007', 'Andres', 'Bonilla', 'andresfelipe25@gmail.com', '3208318102', 'transversal4oe26 c4-46', '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD UNIQUE KEY `cedula` (`cedula`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;
COMMIT;

