-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-10-2025 a las 00:23:37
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
-- Base de datos: `pendientes`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actividades_diarias`
--

CREATE TABLE `actividades_diarias` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_actividad` datetime NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `actividades_diarias`
--

INSERT INTO `actividades_diarias` (`id`, `titulo`, `descripcion`, `fecha_actividad`, `categoria`, `usuario_id`, `fecha_registro`) VALUES
(27, 'Mantenimiento y revisión de la red en Tu Concreto Barra', 'El día de hoy 29/09/2025 se realizó un viaje de emergencia a la sucursal debido a que las ultimas 6 mañanas del presente mes, el sistema de protección de equipos UPS ubicado en el gabinete tipo site se encontraba apagado, esto generaba que los equipos colocados en dicha sucursal no dieran acceso a la red.\r\nSe realizaron pruebas de apagado del equipo y todas las pruebas realizadas no fueron exitosas. Debido a esto se tuvo que retirar el equipo para realizar una inspección más detallada del equipo.\r\nNos comenta nuestra compañera Fabiola Miranda que el equipo comenzó a fallar un día el cual hubo una tormenta eléctrica y se presentó la caída de un relámpago en las inmediaciones de la sucursal.\r\nAsí mismo se realizó el mantenimiento de los equipos de cómputo y del gaviete tipo site.\r\nSe realizo la inspección de una cámara de videovigilancia ubicada en la entrada de la sucursal; dicha cámara se observa con un daño considerable en el conector plug RJ45, al analizarla se observa una sulfatación en el conector, se retiró la cámara y se trajo al corporativo para realizarle pruebas ya que en la sucursal en cuestión se realizó un lavado al conector con alcohol isopropílico y aun así no funciono.\r\nSe anexa evidencia fotográfica.', '2025-09-29 00:00:00', 'Infraestructura', 5, '2025-09-29 20:10:22'),
(28, 'Mantenimiento preventivo en equipos de computo en la sucursal de barra de navidad', '', '2025-09-29 00:00:00', 'Soporte Técnico', 6, '2025-09-29 20:11:20'),
(29, 'Soporte para Subir video A Stream de Microsoft', 'Se brinda el apoyo para Oscar de RH para subir archivos de video para sus capacitaciones de Rh para compartir en todas lassucursales', '2025-09-30 00:00:00', 'Soporte Técnico', 1, '2025-09-30 16:11:43'),
(30, 'Carpeta compartida', 'Se le realiza la carpeta compartida a CHabelin de pacific  ya quedo listo', '2025-09-30 00:00:00', 'Soporte Técnico', 1, '2025-09-30 16:24:16'),
(31, 'Instalación de IVMS al asesor.', 'Se instalo el programa IVMS 4200 al Asesor de Pasific Standar GDL', '2025-09-30 00:00:00', 'Soporte Técnico', 5, '2025-09-30 16:26:10'),
(32, 'Instalacion de impresora y escaner a la compañera Laura Marisela Jefe de rh', 'Se hizo instalacion del escaner y carpeta compartida para los escaneos', '2025-09-30 00:00:00', 'Soporte Técnico', 6, '2025-09-30 17:50:26'),
(33, 'Instalación de cableado a Laura RH', 'Se instaló cableado y un switch en el area de RH para poder acceder a la subnet 3, esto debido a que la compañera se encontraba en la subnet entregada por el mismo teléfono.\r\ntambién se coloco canaleta para ocultar los cables del teléfono y la red.', '2025-09-30 00:00:00', 'Infraestructura', 5, '2025-09-30 18:07:38'),
(34, 'Usuario a compañera miriam de la sucursal de la huerta', 'Se dio apoyo a la compañera para darle acceso a la pagina de reportes', '2025-09-30 00:00:00', 'Soporte Técnico', 6, '2025-09-30 23:16:03'),
(35, 'Cambio de segmento a Eurídice', 'Se modifico el segmento de IP de la computadora de Eurídice, debido al bloqueo general de la red. \r\nse cambio al segmento 1', '2025-10-01 00:00:00', 'Infraestructura', 5, '2025-10-01 00:01:44'),
(36, 'Video Streaming para capacitacion', 'Se le ayuda Oscar de rh para que se subieran los videos y presentaciones de capacitacion quedo listo para poder compartir sus videos para las capacitaciones', '2025-10-01 00:00:00', 'Soporte Técnico', 1, '2025-10-01 03:12:53'),
(37, 'Se atiende Ticket #009242', 'Se ayudo a la compañera Laura Gomez, Probablemente era un bloqueo por parte del proveedor, ya recibio los correos correctamente que tenia pendiente.', '2025-10-01 00:00:00', 'Soporte Técnico', 6, '2025-10-01 14:35:43'),
(38, 'Actualizacion de periodos del 01/10/25 al 31/10/25', 'Se actualizaron los periodos para el mes de octubre en cada una de las sucursales.', '2025-10-01 00:00:00', 'Soporte Técnico', 6, '2025-10-01 14:49:05'),
(39, 'Se reviso las lineas de CANTAMAR', 'Se verifico las lineas telefonicas en cantamar ya que contaban con mucho ruido al hacer o recibir llamadas, se verifico y se volvio a ponchar los cables telefonicas que estaban flojos ', '2025-09-30 00:00:00', 'Soporte Técnico', 1, '2025-10-01 14:51:41'),
(40, 'Reinicio de Servidor de CANTAMAR ', 'Se. dio reinicio al servidor de CANTAMAR por motivo que el sistema operativo microsip no respondia ', '2025-10-01 00:00:00', 'Soporte Técnico', 1, '2025-10-01 14:53:19'),
(44, 'No se puede imprmir factura global del mes anterior', 'Nos reportaron que no pueden imprimir factura global del mes anterior pero fue un tema con su usuario segun comentarios de Emmanuel', '2025-10-01 00:00:00', 'Soporte Técnico', 1, '2025-10-01 15:53:55'),
(45, 'Revisión de los equipos UPS corpo-fondeport', 'Se realizo una inspección de los equipos UPS debido a un apagón presentado el día de ayer a las 9:03 de la noche debido a la tormenta eléctrica.\r\nSe observaron los servidores de Marketing, Microsip y fondeport apagados.\r\nSe reporto la linea telefónica al CARE con numero de folio: imcare10399336', '2025-10-01 00:00:00', 'Infraestructura', 5, '2025-10-01 16:54:11'),
(46, 'Sincronizacion de Carpeta en la Nube', 'Se dio el apoyo a compañeras de nominas para sincronizar entre ellas una carpeta compartida en la nube de onedrive', '2025-10-01 00:00:00', 'Soporte Técnico', 6, '2025-10-01 18:09:53'),
(47, 'Configuracion del Escaner ', 'Se configuro el escaner al compañero Pablo Chavez del area de Calidad y Procesos.', '2025-10-01 00:00:00', 'Soporte Técnico', 6, '2025-10-01 18:10:59'),
(48, 'Retiro de trozo de papel atascado en la impresora', 'Se desatasco papel de la bandeja principal en la impresora de Logistica Fondeport', '2025-10-01 00:00:00', 'Soporte Técnico', 6, '2025-10-01 18:12:25'),
(49, 'Se atendio Ticket #009243', 'Se dio apoyo a la compañera para hacerle la instalacion del escaner y tambien actualizar sus datos en el usuario de la impresora', '2025-10-01 00:00:00', 'Soporte Técnico', 6, '2025-10-01 18:29:31'),
(50, 'instalación de cableado telefónico para Abraham. ', 'se instalo el cableado del compañero abraham en su nueva zona asignada.', '2025-10-01 00:00:00', 'Infraestructura', 5, '2025-10-01 21:11:45'),
(51, 'Se atiende Ticket #009246', 'se da apoyo a la compañera para poder ingresar al punto de venta, tenia el usuario incorrecto.', '2025-10-02 00:00:00', 'Soporte Técnico', 6, '2025-10-02 14:28:18'),
(52, 'Se atiende Ticket #009250', 'se ayudo a la compañera a sincronizar sus archivos de la nube.', '2025-10-02 00:00:00', 'Soporte Técnico', 6, '2025-10-02 14:48:27'),
(53, 'Se atendio Ticket #009247', 'Se reinstalo office al equipo', '2025-10-02 00:00:00', 'Soporte Técnico', 6, '2025-10-02 15:10:11'),
(54, 'Se atendio Ticket #009249', 'Se elimina una regla establecida que movia todos los correos del compañero hacia otra carpeta, por ello no se podian visualizar.', '2025-10-02 00:00:00', 'Soporte Técnico', 6, '2025-10-02 15:37:46'),
(55, 'Compras de urgencia Melaque', 'El dia de hoy se llevo documentos para su autorizacion sin embargo Emmanuel quiere que venga firmado por Gabriel lo cual no hace sentido pues el autoriza pero tenemos una reunion alas 12:30 para su autorizacion', '2025-10-02 00:00:00', 'Reunión', 1, '2025-10-02 18:08:38'),
(56, 'Facturas CTI y Coeficiente', 'Buen dia el dia de hoy se llevo las facturas mensaules de CTI y Coeficiente sin embargo Emmanuel duda de el porque pagamos Coeficiente en. tlaquepaque lo cual se le presento pruebas del meraki y se le comento que es un segundo enlace de respaldo ', '2025-10-02 00:00:00', 'Otro', 1, '2025-10-02 18:11:00'),
(57, 'Limpieza equipo de cámaras chandiablo', 'Se realizó la inspección y limpieza del equipo de cámaras de la sucursal de tu Concreto Chandiablo.\r\nSe recomienda el cambio del domo del dosificador debido a una coloración en el plástico del lente e instalar cajas protectoras de cables de intemperie para evitar futuros problemas con los equipos. ', '2025-10-02 00:00:00', 'Infraestructura', 5, '2025-10-02 20:08:46'),
(59, 'Instalación de memoria RAM', 'Se le instalo la memoria RAM de 16 gigas a la computadora de Carlos Águila. ', '2025-10-02 00:00:00', 'Soporte Técnico', 5, '2025-10-02 20:11:20'),
(60, 'Limpieza de basura electronica.', 'Vino el compañero Abraham a la inspección del equipo electrónico el cual se desecho. se adjunta evidencia fotografica.', '2025-10-03 00:00:00', 'Infraestructura', 5, '2025-10-03 18:59:56'),
(61, 'Operación fuera de horario por atención telmex.', 'Se espero a los ingenieros de telmex debido a que acudieron a atender su servicio fuera del horario de trabajo', '2025-10-02 00:00:00', 'Infraestructura', 5, '2025-10-03 19:01:58'),
(62, 'Cambio de conectores rj45', 'se atendió el Ticket #009253 de Hector, el cual era realizar el cambio del conector RJ45, mas sin embargo, al realizar el cambio se observo que el problema es el equipo de computo, ya no retiene el cable la entrada RJ45.\r\npor ende se analizara si se adquiere un adaptador usb - RJ45', '2025-10-03 00:00:00', 'Infraestructura', 5, '2025-10-03 20:53:31'),
(65, 'Se ingresaron Facturas de Toners de Kyocera', '', '2025-10-03 00:00:00', 'Otro', 6, '2025-10-03 20:55:39'),
(67, 'Configuracion de correo del compañero Julio Rangel ', 'Se genero nuevo archivo .pst ya que el que se usaba estaba dañado y se tuvo que empezar uno nuevo', '2025-10-03 00:00:00', 'Soporte Técnico', 6, '2025-10-03 20:56:59'),
(68, 'Cambio de conectores rj45', 'Se realizo el cambio del conector a la contadora Alida, el día 30 de septiembre nos notifico que ya presentaba un fallo. ', '2025-10-03 00:00:00', 'Infraestructura', 5, '2025-10-03 20:57:42'),
(69, 'Apoyo a la compañera Elizabeth Carrazco', 'Se apoyo a la compañera ya que comentaba que no le llegaban correos, al parecer solo fue una desconexion', '2025-10-03 00:00:00', 'Soporte Técnico', 6, '2025-10-03 20:58:42'),
(70, 'Desbloqueo de IP a Mercadotecnia', 'Se realizo el cambio de segmento a los compañeros de mercadotecnia para poder liberar sus ip de los bloqueos que se realizaron en la red.\r\nAsí mismo se configuro el teléfono de Maura al nuevo segmento y el AP.', '2025-10-03 00:00:00', 'Infraestructura', 5, '2025-10-03 21:10:28'),
(71, 'Revisión de teléfono RH', 'Se reviso la linea de teléfono ubicada en RH debido a que se apago, se analizo el cableado y el fallo era la galleta del site.', '2025-10-03 00:00:00', 'Infraestructura', 5, '2025-10-03 22:28:05'),
(72, 'Confirmacion de permisos de autorizacion', 'Nos llego un correo de CXC que un compañero relizo una autorizacion indebida sin embargo se analiso los permisos y privilegios del compañero sin embargo estan intactos tal y como se modificaron en un principio se adjuntan evidencias', '2025-10-03 00:00:00', 'Soporte Técnico', 1, '2025-10-04 03:39:00'),
(73, 'Mouse de Gabirel Gerente General', 'Se verifico el Mouse de Gabriel Gerente  general el cual se duplico la flecha del mouse y tenia pendiente actualizaciones pendientes por instalar', '2025-10-03 00:00:00', 'Soporte Técnico', 1, '2025-10-04 03:40:52'),
(74, 'Factura de instalacion de Villapurificaicon', 'Se envio el PDF. y XML a Alejandra Cabuto y Claudia de compras para su aplicacion y se llevo en fisico para su captura', '2025-10-04 00:00:00', 'Soporte Técnico', 1, '2025-10-04 03:42:00'),
(75, 'Ajuste de brillo de pantalla en RH', 'Se realizo el ajuste del brillo de la compañera Ana por motivo que les lastima el brillo ', '2025-10-04 00:00:00', 'Soporte Técnico', 1, '2025-10-04 03:54:16'),
(76, 'Revisión de equipo de contabilidad', 'se realizo la inspección física del equipo asignado a José Luis Limón debido a que se le reasignara al compañero Daniel.', '2025-10-06 00:00:00', 'Soporte Técnico', 5, '2025-10-06 15:01:00'),
(77, 'configuración de cámaras para fondeport', 'Se realizo la configuración de las cámaras nuevas de fondeport. así mismo ayer se configuro el NVR para la red.', '2025-10-07 00:00:00', 'Infraestructura', 5, '2025-10-06 22:47:07'),
(80, 'configuracion de correo', 'Se apoyo al compañero Prudencio del area de ingresos, se le configuro nuevamente el correo ya que se habia perdido la ubicacion del archivo pst de su correo', '2025-10-07 00:00:00', 'Soporte Técnico', 6, '2025-10-07 17:36:55'),
(81, 'Configuracion y asignacion de equipo para nuevo compañero de diseño en pacific standard', 'se configuro correo, office, firma, tambien se restringio el uso de paginas web, y se le hizo la instalacion del programita de apagado automatico.', '2025-10-07 00:00:00', 'Soporte Técnico', 6, '2025-10-07 19:20:54'),
(82, 'Poda del árbol para lineal de vista de cámaras y antena en melaque', 'Se solicito apoyo de un compañero de sucursal para la poda del árbol ubicado en el patio de Melaque, esto debido a que obstaculizaba la visión de las cámaras y la antena ubicadas en la esquina. ', '2025-10-07 00:00:00', 'Infraestructura', 5, '2025-10-08 14:42:56'),
(83, 'Energización de patio en Melaque', 'se reemplazo la partilla térmica y se reemplazaron los contactos del patio en Melaque, también se energizo esa zona para poder conectar el nuevo equipo.', '2025-10-07 00:00:00', 'Infraestructura', 5, '2025-10-08 14:49:34'),
(84, 'Activación de cámaras de patio de pisos en Melaque.', 'Se instalo un gabinete para uso exterior, así mismo se reemplazo el Poe de la antena y el switch debido a que se habían dañado anteriormente.\r\nse resguardo la llave del gabinete (se entrego a luis).\r\n', '2025-10-07 00:00:00', 'Infraestructura', 5, '2025-10-08 14:55:03'),
(85, 'Remplazo de cámaras en Melaque.', 'se reemplazaron las cámaras de entrada a departamento (presenta daño interno) y mostradores (baja calidad y mala ubicación). esto para preservar la calidad de video en la sucursal.', '2025-10-07 00:00:00', 'Infraestructura', 5, '2025-10-08 14:57:50'),
(86, 'Limpieza de Antena Ubiquiti M2 y adaptación del cable', 'Se limpio el conector de la antena debido a que tenia salitre en los pines, también se recorto el cable a la medida requerida para su uso en la antena y se vea mas estético.', '2025-10-07 00:00:00', 'Infraestructura', 5, '2025-10-08 15:03:17'),
(87, 'Reubicación de cámaras Melaque y de switch.', 'Se reubicaron dos equipos de videograbación para obtener una mejor visión y aprovechar el equipo.\r\ntambién reubico un Switch de zona para reducir el cable.', '2025-10-07 00:00:00', 'Infraestructura', 5, '2025-10-08 15:08:18'),
(88, 'Limpieza e instalación de disco en NVR.', 'Se realizo la limpieza del NVR debido a que internamente estaba con exceso de polvo.\r\nSe realizo la instalación de otro disco duro para poder tener mas tiempo de grabación del equipo.', '2025-10-07 00:00:00', 'Infraestructura', 5, '2025-10-08 15:10:16'),
(89, 'Protector para linea telefonica', 'Estamos al a espera del a confirmacion del dispositivo protector de linea telefonica analoga en cantamar YA NOS FACTURARON', '2025-10-13 00:00:00', 'Infraestructura', 1, '2025-10-08 17:13:48'),
(90, 'Se atiende Ticket #009265', 'SE AYUDA A CONFIGURAR IMPRESORA DE ETIQUETAS, SOLO ESTABA MAL CONECTADA.', '2025-10-09 00:00:00', 'Soporte Técnico', 6, '2025-10-09 17:25:03'),
(91, 'Se atiende Ticket #009264', 'SE LE DA INDICACIONES AL USUARIO DE REACOMODAR LAS HOJAS EN LA BANDEJA', '2025-10-08 00:00:00', 'Soporte Técnico', 6, '2025-10-09 17:40:11'),
(92, 'Conexión de equipo de computo en Tu Concreto chandiablo.', 'Se acudió de manera urgente a la sucursal de tu concreto chandiablo debido a que la compañera de administración no daba internet.\r\nse reemplazo el conector RJ45 Hembra ya que se encontraba roto.', '2025-10-09 00:00:00', 'Infraestructura', 5, '2025-10-09 18:26:08'),
(93, 'Instalación de driver en computadora de Ketzery', 'La computadora no podía proyectar en una segunda pantalla, se analizo y se visualizo que no tenia los drivers de la tarjeta grafica actualizados, se procedió con la actualización y después funciono correctamente.', '2025-10-09 00:00:00', 'Soporte Técnico', 5, '2025-10-09 18:28:07'),
(94, 'CONFIGURACION DE CAJA', 'SE CONFIGURO EL EQUIPO DE COMPUTO EN LA CAJA DE LA HUERTA', '2025-10-10 00:00:00', 'Soporte Técnico', 6, '2025-10-10 17:53:29'),
(95, 'CONFIGURACION DE EQUIPO DE TELEMARKETING EN LA SUCURSAL DE LA HUETA', 'SE REALIZO LA CONFIGURACION DEL EQUIPO PARA QUE PUDIERA HACER VENTAS', '2025-10-10 00:00:00', 'Soporte Técnico', 6, '2025-10-10 17:54:24'),
(96, 'Activación de Nodos en corporativo.', 'se activaron los nodos del área de importaciones y a su vez se dio un peinado de cables en el site', '2025-10-10 00:00:00', 'Infraestructura', 5, '2025-10-10 18:06:31'),
(97, 'SE ATENDIO Ticket #009267', 'SE APOYO A LA COMPAÑERA LAURA MAYTE A MOVER SU EQUIPO DE LUGAR', '2025-10-10 00:00:00', 'Soporte Técnico', 6, '2025-10-10 19:25:04'),
(98, 'SE ATENDIO Ticket #009266', 'SE CREO USUARIO EN MICROSIP,CAJA Y CAJERO EN PUNTO DE VENTA Y TAMBIEN QUEDO REGISTRADO NUEVO USUARIO DE ESCRITORIO REMOTO A CADA UNO DE LAS 3 PERSONAS SOLICITADAS TANTO SU NOMBRE, PUESTO Y SE LE DIO ACCESO A ELLOS.\r\n\r\nTAMBIEN SE LES CONFIGURO LA APLICACION DE LOGISTICA Y SE LES DIO ACCESO A ELLA\r\n\r\nSE SOLICITO PERMISO PARA PODER ACCESAR A SUS EQUIPOS Y QUEDARON INSTALADOS A TODOS LOS USUARIOS SUS REMOTOS CORRESPONDIENTES', '2025-10-11 00:00:00', 'Soporte Técnico', 6, '2025-10-11 17:12:05'),
(99, 'Camaras Melaque', 'La requisicion de camaras para almacen se la quedo Emmanuel para revisicion y validacion ', '2025-10-11 00:00:00', 'Infraestructura', 1, '2025-10-11 17:35:01'),
(100, 'Salida de emergencia a tu concreto barra.', 'se acudió de emergencia a la sucursal Tu concreto en barra para dar revisión a la computadora de dosificador, la cual solo se realizo la reconfiguración del boot menú. ', '2025-10-11 00:00:00', 'Soporte Técnico', 5, '2025-10-11 19:12:48'),
(101, 'Colocación de canaleta de suelo', 'Se realizo la instalación de una canaleta en el lugar del compañero Daniel debido a que su cable estaba expuesto y obstruía el paso.', '2025-10-11 00:00:00', 'Infraestructura', 5, '2025-10-11 19:14:26'),
(102, 'Licencia tu concreto Virtual Tech ', 'Se dio el visto bueno para la licencia de respaldos de virtualtech en tu concreto ya de ingreso\r\n', '2025-10-13 00:00:00', 'Otro', 1, '2025-10-13 21:33:23'),
(103, 'Licencia de Pacific Standard ', 'Se autorizo y se paso a compra la renovacion de Pacific Standard para sus respaldos economicos', '2025-10-14 00:00:00', 'Otro', 1, '2025-10-13 22:49:11'),
(104, 'Reubicación de segmento de red a RH', 'se realizo la búsqueda de los nodos de RH y Nominas para ubicarlos al segmento 1 y poder controlar su flujo de red. y separarlos de TI.', '2025-10-14 00:00:00', 'Infraestructura', 5, '2025-10-13 23:00:44'),
(105, 'Instalación de nodo de red en importaciones.', 'Se instalo un nodo de red extra en la zona de importaciones debido a que se necesita un 5to nodo de red por temas de espacio.', '2025-10-14 00:00:00', 'Infraestructura', 5, '2025-10-13 23:02:30'),
(106, 'Re instalación del domo', 'Se reinstalo el domo de patio.', '2025-10-14 00:00:00', 'Infraestructura', 5, '2025-10-14 16:06:35'),
(107, 'Inventario de Equipos en Bodega', 'Se realizo actualizacion del inventario de equipos de computo de la bodega de TI', '2025-10-14 00:00:00', 'Otro', 6, '2025-10-14 18:04:07'),
(108, 'Retiro de antenas en la villa', 'Se retiro el sistema de antenas de la villa debido a que se instalo un sistema de fibra óptica.\r\nal retirar una antena se observo que cuenta con una perforación en el panel principal y que no contaba con su sello frontal.', '2025-10-16 00:00:00', 'Infraestructura', 5, '2025-10-17 15:35:58'),
(109, 'configuración de sistema de fibra optica', 'se realizo la configuración e instalación del los cables requeridos para el uso de la fibra óptica, así mismo se cableo el equipo de la bodega.\r\nse realizaron pruebas de conexión y la configuración de las cámaras.', '2025-10-15 00:00:00', 'Infraestructura', 5, '2025-10-17 15:43:18'),
(110, 'configuración impresora tu concreto a Abraham', 'Se configuro la impresora de tu concreto chan diablo en la computadora de Abraham.', '2025-10-17 00:00:00', 'Soporte Técnico', 5, '2025-10-17 16:02:55'),
(111, 'instalación y preparación de cámaras', 'se instalo una cámara en la zona de exhibición y se dejaron los preparativos para otros tres equipos de videovigilancia en la zona de exhibición.', '2025-10-16 00:00:00', 'Infraestructura', 5, '2025-10-17 16:08:32'),
(112, 'Configuración del NVR y DRV.', 'Se configuro el NVR don la contraseña F3rr3*VLA y la red para que se pudiera conectar mediante la aplicación de Hik connect.\r\nse configuro el DVR para agregar una cámara de bodega y eliminar el sonido de alarma de movimiento.\r\nse reconfiguraron las cámaras que no se veían que ya estaban configuradas.', '2025-10-16 00:00:00', 'Infraestructura', 5, '2025-10-17 16:23:35'),
(113, 'Cable nuevo en tu concreto Barra.', 'Se reinstalo un cable para el dosificador debido a fallas que presentaban.', '2025-10-16 00:00:00', 'Infraestructura', 5, '2025-10-17 16:25:24'),
(114, 'Configuración impresora a Prudencio.', 'se atendió el ticket #009287 de rubí, el cual es para configurar la impresora de contabilidad.', '2025-10-18 00:00:00', 'Soporte Técnico', 5, '2025-10-17 23:27:25'),
(115, 'mantenimiento de equipo de computo cantamar.', 'Se realizo el mantenimiento preventivo en la sucursal Cantamar.\r\nSe observo que el contacto eléctrico en el que esta el UPS no cuenta con energía eléctrica.\r\nSe limpio el equipo con alcohol isopropilico y la sopladora.\r\nse reubico la cámara del site.', '2025-10-22 00:00:00', 'Soporte Técnico', 5, '2025-10-21 23:24:49'),
(116, 'Atención al ticket #009297', 'Se resolvió el ticket de la compañera Patricia.\r\nSe instalo el navegador Opera para solucionar el problema decimal del excel al obtener los datos del banco.', '2025-10-22 00:00:00', 'Soporte Técnico', 5, '2025-10-21 23:26:28'),
(117, 'se atendió el Ticket #009281 ', 'Se atendió el ticket de bancos con lentitud de patricia.', '2025-10-22 00:00:00', 'Soporte Técnico', 5, '2025-10-21 23:31:25'),
(118, 'Se atendió el Ticket #009298', 'Se instalo la extencion requerida por BBVA en la computadora de Mayte.', '2025-10-22 00:00:00', 'Soporte Técnico', 5, '2025-10-21 23:33:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actividad_fotos`
--

CREATE TABLE `actividad_fotos` (
  `id` int(11) NOT NULL,
  `actividad_id` int(11) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `actividad_fotos`
--

INSERT INTO `actividad_fotos` (`id`, `actividad_id`, `nombre_archivo`) VALUES
(20, 27, 'actividad-27-68dae7ae078a5.jpeg'),
(21, 27, 'actividad-27-68dae7ae087ba.jpeg'),
(22, 27, 'actividad-27-68dae7ae093cc.jpeg'),
(23, 27, 'actividad-27-68dae7ae0aa7f.jpeg'),
(24, 27, 'actividad-27-68dae7ae0b865.jpeg'),
(25, 27, 'actividad-27-68dae7ae0c63d.jpeg'),
(26, 27, 'actividad-27-68dae7ae0d497.jpeg'),
(27, 27, 'actividad-27-68dae7ae0e115.jpeg'),
(28, 28, 'actividad-28-68dae7e8ac977.jpeg'),
(29, 28, 'actividad-28-68dae7e8ad926.jpeg'),
(30, 28, 'actividad-28-68dae7e8ae827.jpeg'),
(31, 28, 'actividad-28-68dae7e8af386.jpeg'),
(32, 28, 'actividad-28-68dae7e8b00f6.jpeg'),
(33, 28, 'actividad-28-68dae7e8b0fee.jpeg'),
(34, 28, 'actividad-28-68dae7e8b1f21.jpeg'),
(35, 28, 'actividad-28-68dae7e8b2b4a.jpeg'),
(36, 30, 'actividad-30-68dc0430a321f.jpeg'),
(37, 31, 'actividad-31-68dc04a2400f5.jpeg'),
(38, 33, 'actividad-33-68dc1c6ab634b.jpeg'),
(39, 33, 'actividad-33-68dc1c6ab7146.jpeg'),
(40, 35, 'actividad-35-68dc6f688036f.jpeg'),
(41, 36, 'actividad-36-68dc9c350608f.png'),
(42, 37, 'actividad-37-68dd3c3f601bf.jpeg'),
(43, 38, 'actividad-38-68dd3f61a16c9.jpeg'),
(44, 38, 'actividad-38-68dd3f61a2522.jpeg'),
(45, 38, 'actividad-38-68dd3f61a3092.jpeg'),
(46, 38, 'actividad-38-68dd3f61a3a43.jpeg'),
(47, 38, 'actividad-38-68dd3f61a46ed.jpeg'),
(48, 38, 'actividad-38-68dd3f61a5368.jpeg'),
(49, 38, 'actividad-38-68dd3f61a6150.jpeg'),
(53, 44, 'actividad-44-68dd4e9385b5a.png'),
(54, 45, 'actividad-45-68dd5cb3d5f4e.jpeg'),
(55, 45, 'actividad-45-68dd5cb3d6c53.jpeg'),
(56, 45, 'actividad-45-68dd5cb3d79b4.jpeg'),
(57, 45, 'actividad-45-68dd5cb3d851a.jpeg'),
(58, 45, 'actividad-45-68dd5cb3d8ee9.jpeg'),
(59, 49, 'actividad-49-68dd730b9ddd2.jpeg'),
(60, 50, 'actividad-50-68dd991169064.jpeg'),
(61, 50, 'actividad-50-68dd991169b3f.jpeg'),
(62, 50, 'actividad-50-68dd99116a82f.jpeg'),
(63, 50, 'actividad-50-68dd99116b482.jpeg'),
(64, 50, 'actividad-50-68dd99116bf27.jpeg'),
(65, 51, 'actividad-51-68de8c0208835.jpeg'),
(66, 52, 'actividad-52-68de90bbe0974.jpeg'),
(67, 53, 'actividad-53-68de95d3945b4.jpeg'),
(68, 54, 'actividad-54-68de9c4a01bf0.jpeg'),
(69, 54, 'actividad-54-68de9c4a034cc.jpeg'),
(70, 54, 'actividad-54-68de9c4a04315.jpeg'),
(71, 56, 'actividad-56-68dec034c1e30.jpeg'),
(72, 57, 'actividad-57-68dedbce81ca0.jpeg'),
(73, 57, 'actividad-57-68dedbce82ca3.jpeg'),
(74, 57, 'actividad-57-68dedbce83afc.jpeg'),
(75, 57, 'actividad-57-68dedbce8478c.jpeg'),
(76, 57, 'actividad-57-68dedbce85766.jpeg'),
(77, 57, 'actividad-57-68dedbce86405.jpeg'),
(84, 59, 'actividad-59-68dedc6888863.jpeg'),
(85, 59, 'actividad-59-68dedc6889448.jpeg'),
(86, 60, 'actividad-60-68e01d2c04044.jpeg'),
(87, 60, 'actividad-60-68e01d2c04fc1.jpeg'),
(88, 60, 'actividad-60-68e01d2c05e5e.jpeg'),
(89, 61, 'actividad-61-68e01da682f81.jpeg'),
(90, 62, 'actividad-62-68e037cb799b3.jpeg'),
(93, 65, 'actividad-65-68e0384bea643.jpeg'),
(97, 68, 'actividad-68-68e038c65083b.jpeg'),
(98, 70, 'actividad-70-68e03bc4b3d96.jpeg'),
(99, 70, 'actividad-70-68e03bc4b4b0b.jpeg'),
(100, 70, 'actividad-70-68e03bc4b56d7.jpeg'),
(101, 70, 'actividad-70-68e03bc4b6257.jpeg'),
(102, 70, 'actividad-70-68e03bc4b6ae6.jpeg'),
(103, 72, 'actividad-72-68e096d44fa8d.jpeg'),
(104, 72, 'actividad-72-68e096d4509b3.jpeg'),
(105, 72, 'actividad-72-68e096d45150a.jpeg'),
(106, 76, 'actividad-76-68e3d9ac2c4c2.jpeg'),
(107, 76, 'actividad-76-68e3d9ac2d2df.jpeg'),
(108, 76, 'actividad-76-68e3d9ac2e3dd.jpeg'),
(109, 76, 'actividad-76-68e3d9ac2f6bd.jpeg'),
(110, 76, 'actividad-76-68e3d9ac30899.jpeg'),
(111, 76, 'actividad-76-68e3d9ac31815.jpeg'),
(112, 76, 'actividad-76-68e3d9ac32a39.jpeg'),
(113, 77, 'actividad-77-68e446ebe79f0.jpeg'),
(114, 80, 'actividad-80-68e54fb714b9e.jpeg'),
(115, 81, 'actividad-81-68e568161a4e1.jpeg'),
(116, 82, 'actividad-82-68e67870c6f5f.jpeg'),
(117, 83, 'actividad-83-68e679fef2afc.jpeg'),
(118, 84, 'actividad-84-68e67b47b2a0d.jpeg'),
(119, 84, 'actividad-84-68e67b47b39a2.jpeg'),
(120, 84, 'actividad-84-68e67b47b44eb.jpeg'),
(121, 84, 'actividad-84-68e67b47b5033.jpeg'),
(122, 85, 'actividad-85-68e67bee2d090.jpeg'),
(123, 85, 'actividad-85-68e67bee2df48.jpeg'),
(124, 85, 'actividad-85-68e67bee2ea12.jpeg'),
(125, 86, 'actividad-86-68e67d3563725.jpeg'),
(126, 87, 'actividad-87-68e67e623f652.jpeg'),
(127, 87, 'actividad-87-68e67e624081d.jpeg'),
(128, 88, 'actividad-88-68e67ed865d5c.jpeg'),
(129, 88, 'actividad-88-68e67ed868840.jpeg'),
(130, 89, 'actividad-89-68e69bcc2fdc7.webp'),
(131, 90, 'actividad-90-68e7efef4e31e.jpeg'),
(132, 92, 'actividad-92-68e7fe40a03e0.jpeg'),
(133, 92, 'actividad-92-68e7fe40a1049.jpeg'),
(134, 92, 'actividad-92-68e7fe40a1cf0.jpeg'),
(135, 93, 'actividad-93-68e7feb754047.jpeg'),
(136, 93, 'actividad-93-68e7feb754d2c.jpeg'),
(137, 96, 'actividad-96-68e94b275f1cd.jpeg'),
(138, 96, 'actividad-96-68e94b2760710.jpeg'),
(139, 96, 'actividad-96-68e94b2761bb9.jpeg'),
(140, 96, 'actividad-96-68e94b27633f2.jpeg'),
(141, 96, 'actividad-96-68e94b27645e4.jpeg'),
(142, 98, 'actividad-98-68ea8fe5c6edd.jpeg'),
(143, 100, 'actividad-100-68eaac30cc912.jpeg'),
(144, 100, 'actividad-100-68eaac30ce116.jpeg'),
(145, 100, 'actividad-100-68eaac30cf716.jpeg'),
(146, 100, 'actividad-100-68eaac30d077e.jpeg'),
(147, 101, 'actividad-101-68eaac92cff4a.jpeg'),
(148, 101, 'actividad-101-68eaac92d2e69.jpeg'),
(149, 101, 'actividad-101-68eaac92d4092.jpeg'),
(150, 104, 'actividad-104-68ed849c660a9.jpeg'),
(151, 104, 'actividad-104-68ed849c675af.jpeg'),
(152, 104, 'actividad-104-68ed849c68dbc.jpeg'),
(153, 105, 'actividad-105-68ed8506da47d.jpeg'),
(154, 105, 'actividad-105-68ed8506db9e2.jpeg'),
(155, 105, 'actividad-105-68ed8506dce24.jpeg'),
(156, 106, 'actividad-106-68ee750b47769.jpeg'),
(157, 108, 'actividad-108-68f2625eb7a5f.jpeg'),
(158, 108, 'actividad-108-68f2625eb94d7.jpeg'),
(159, 108, 'actividad-108-68f2625eba4c2.jpeg'),
(160, 109, 'actividad-109-68f264161f514.jpeg'),
(161, 109, 'actividad-109-68f264161ffb5.jpeg'),
(162, 109, 'actividad-109-68f2641620bc4.jpeg'),
(163, 109, 'actividad-109-68f264162162b.jpeg'),
(164, 111, 'actividad-111-68f26a00b339d.jpeg'),
(165, 111, 'actividad-111-68f26a00b4244.jpeg'),
(166, 111, 'actividad-111-68f26a00b4efe.jpeg'),
(167, 111, 'actividad-111-68f26a00b59f7.jpeg'),
(168, 111, 'actividad-111-68f26a00b65b1.jpeg'),
(169, 112, 'actividad-112-68f26d877230a.jpeg'),
(170, 112, 'actividad-112-68f26d8772e47.jpeg'),
(171, 112, 'actividad-112-68f26d877392c.jpeg'),
(172, 112, 'actividad-112-68f26d87747a0.jpeg'),
(173, 112, 'actividad-112-68f26d8775978.jpeg'),
(174, 112, 'actividad-112-68f26d8776ae2.jpeg'),
(175, 113, 'actividad-113-68f26df4dcd35.jpeg'),
(176, 114, 'actividad-114-68f2d0ddd2cda.jpeg'),
(177, 115, 'actividad-115-68f81641955e6.jpeg'),
(178, 115, 'actividad-115-68f81641969d9.jpeg'),
(179, 115, 'actividad-115-68f8164197611.jpeg'),
(180, 115, 'actividad-115-68f8164198585.jpeg'),
(181, 115, 'actividad-115-68f8164199165.jpeg'),
(182, 116, 'actividad-116-68f816a40f97c.jpeg'),
(183, 116, 'actividad-116-68f816a41050e.jpeg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario`
--

CREATE TABLE `inventario` (
  `id` int(11) NOT NULL,
  `tipo_equipo` enum('Laptop','Desktop','Impresora','Servidor','Switch','Router','Otro') NOT NULL,
  `marca` varchar(200) DEFAULT NULL,
  `modelo` varchar(200) DEFAULT NULL,
  `numero_serie` varchar(200) DEFAULT NULL,
  `departamento` varchar(200) DEFAULT NULL,
  `procesador` varchar(100) DEFAULT NULL,
  `memoria_ram` varchar(50) DEFAULT NULL,
  `disco_duro` varchar(50) DEFAULT NULL,
  `estado` enum('Activo','En Almacén','En Reparación','De Baja') NOT NULL DEFAULT 'En Almacén',
  `fecha_compra` date DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `sucursal_id` int(11) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inventario`
--

INSERT INTO `inventario` (`id`, `tipo_equipo`, `marca`, `modelo`, `numero_serie`, `departamento`, `procesador`, `memoria_ram`, `disco_duro`, `estado`, `fecha_compra`, `notas`, `sucursal_id`, `fecha_registro`) VALUES
(23, 'Laptop', 'Lenovo', 'ThinkPad L14', 'PF3E41K9', 'Sistemas', 'AMD Ryzen 3 4300U', '16 GB', '477 GB', 'Activo', '2025-09-29', 'Equipo en buen estado', 10, '2025-09-29 20:19:51'),
(24, 'Laptop', 'Dell', ' Inspiron 3505', '3M4NXF3', NULL, NULL, NULL, NULL, 'Activo', '2025-10-06', 'Equipo en Buen Estado', 10, '2025-10-06 20:17:20'),
(25, 'Laptop', 'HP', 'HP 250 G8 Notebook PC (5U0S1LT)', 'CND25124M2', NULL, NULL, NULL, NULL, 'Activo', '2025-10-06', 'Equipo en Buen Estado', 10, '2025-10-06 20:34:22'),
(26, 'Laptop', 'Asus', 'Vivo Book x1605va', 'R5N0CV01K61218A', NULL, NULL, NULL, NULL, 'Activo', '2025-10-06', 'Equipo en Buen Estado', 10, '2025-10-06 20:39:29'),
(29, 'Laptop', 'Lenovo', 'THINKBOOK', 'MP24LGDX', 'Auditoria - Ingresos', 'I5 1135G7', '8 GB', '234 GB', 'Activo', NULL, 'Se asigna equipo temporal al compañero Prudencio Flores', 10, '2025-10-09 17:55:55'),
(30, 'Laptop', 'Dell', 'Inspiron 15', 'H0MYLJ2', 'N/A', 'N/A', 'N/A', '', 'En Almacén', '2025-10-14', 'Equipo en analisis', 10, '2025-10-14 16:03:52'),
(31, 'Laptop', 'Mac', 'A1278', 'C1MN3CNLDTY3', 'N/A', 'N/A', 'N/A', 'N/A', 'En Almacén', '2025-10-14', 'Equipo en analisis', 10, '2025-10-14 16:10:30'),
(32, 'Laptop', 'Dell', 'Inspiron 15', '4DTZLJ2', 'N/A', 'N/A', 'N/A', 'N/A', 'En Almacén', '2025-10-14', 'Equipo en analisis', 10, '2025-10-14 16:12:09'),
(33, 'Laptop', 'Dell', 'N/A', '4R4CGH2', 'N/A', 'N/A', 'N/A', 'N/A', 'En Almacén', '2025-10-14', 'Equipo en analisis', 10, '2025-10-14 16:14:25'),
(34, 'Laptop', 'Dell', 'Inspiron 3505', '43NS983', 'Gerencia', 'N/A', '8 GB', 'N/A', 'En Almacén', '2025-10-14', 'Equipo que era antes de Valeria de TCB, equipo en buenas condiciones,\r\n\r\nÚltimo mantenimiento 12/09/25', 10, '2025-10-14 16:18:13'),
(36, 'Laptop', 'Dell', 'Inspiron 3593', '4SJ0C73', 'Ventas', 'N/A', 'N/A', 'N/A', 'En Almacén', '2025-10-14', 'Equipo no funciona la bateria\r\n\r\nVENTAS4', 10, '2025-10-14 16:22:19'),
(37, 'Laptop', 'Dell', 'Inspiron 3505', '3ZC3PH3', 'Recursos Humanos', 'N/A', '16 GB', 'N/A', 'En Almacén', '2025-10-14', 'Equipo anteriormente de Sofía ', 10, '2025-10-14 16:25:01'),
(38, 'Laptop', 'Dell', '15-BS015LA', 'CND7170802', 'Ventas', 'i5', 'N/A', 'N/A', 'En Almacén', '2025-10-14', 'EQUIPO DE LUIS IXTA DE PACIFIC STANDARD', 8, '2025-10-14 16:34:10'),
(39, 'Laptop', 'Lenovo', 'ThinkBook', 'MP25JPNB', 'N/A', 'N/A', 'N/A', 'N/A', 'En Almacén', '2025-10-14', 'EQUIPO DISPONIBLE PARA ASIGNACIÓN', 10, '2025-10-14 16:46:37'),
(40, 'Laptop', 'Dell', 'Inspiron 3493', 'J4TH983', 'Auditoría', 'N/A', 'N/A', 'N/A', 'En Almacén', '2025-10-14', 'EQUIPO ANTERIORMENTE DE AUDITORÍA 7', 10, '2025-10-14 16:50:40'),
(41, 'Laptop', 'Dell', 'Inspiron 15 3515', 'B6GG7K3', 'N/A', 'N/A', 'N/A', 'N/A', 'En Almacén', '2025-10-14', 'EQUIPO DE PACIFIC STANDARD ', 8, '2025-10-14 16:53:57'),
(42, 'Laptop', 'Dell', 'Inspiron 3505', 'BM9TLB3', 'Recursos Humanos', 'N/A', 'N/A', 'N/A', 'En Almacén', '2025-10-14', '', 10, '2025-10-14 16:56:11'),
(43, 'Laptop', 'Lenovo', 'E41-55', 'MP22X4WQ', 'N/A', 'N/A', 'N/A', 'N/A', 'En Almacén', '2025-10-14', '', 6, '2025-10-14 16:58:54'),
(44, 'Laptop', 'Dell', 'Inspiron ', 'C8KKX32', 'Ventas', 'N/A', 'N/A', 'N/A', 'En Almacén', '2025-10-14', 'Equipo en análisis ', 8, '2025-10-14 17:02:13'),
(45, 'Laptop', 'Lenovo', 'ThinkBook ', 'MP265KSR', 'N/A', 'N/A', 'N/A', 'N/A', 'En Almacén', '2025-10-14', 'EQUIPO REHABILITADO, NO SIRVE TOUCH PAD', 10, '2025-10-14 17:03:27'),
(46, 'Laptop', 'Lenovo', 'IdeaPad Gaming 3 16IAH7', 'MP2KBZQ1', 'Marketing', 'I7-12650H', '16 GB', '477 GB', 'En Almacén', '2025-10-14', '', 10, '2025-10-14 17:13:48'),
(47, 'Desktop', 'Acteck', 'Active Cool', 'N/A', 'Mostrador', 'Intel Core 2 DUO', '2 GB', '110 GB', 'Activo', '2025-10-15', 'MOSTRADOR 1 VLA', 5, '2025-10-15 17:15:33'),
(97, 'Laptop', '', '', '', '', '', '', '', 'En Almacén', NULL, '', 10, '2025-10-23 15:40:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario_asignaciones`
--

CREATE TABLE `inventario_asignaciones` (
  `id` int(11) NOT NULL,
  `equipo_id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `nombre_asignado_texto` varchar(255) DEFAULT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inventario_asignaciones`
--

INSERT INTO `inventario_asignaciones` (`id`, `equipo_id`, `usuario_id`, `nombre_asignado_texto`, `fecha_inicio`, `fecha_fin`) VALUES
(11, 23, NULL, 'Walther Novela', '2025-09-29', '2025-10-09'),
(12, 24, NULL, 'Laura Marisela Lopez Estrada', '2025-09-15', NULL),
(13, 25, NULL, 'Olin Malinali Ramos Campos', '2025-09-30', NULL),
(14, 26, NULL, 'Laura Evangelina Torres Sanchez', '2024-12-07', NULL),
(17, 29, NULL, 'Prudencio Antonio Flores Moreno', '2025-10-09', NULL),
(18, 23, 6, NULL, '2025-10-09', '2025-10-14'),
(19, 34, NULL, 'Valeria Cabrera', '2025-10-13', '2025-10-14'),
(20, 37, NULL, 'Silvana Sofia Ruano Cobian', '2025-10-14', '2025-10-14'),
(21, 37, NULL, 'Silvana Sofia Ruano Cobian', '2025-10-14', '2025-10-14'),
(22, 23, NULL, 'Walther Novela', '2025-10-14', NULL),
(23, 47, NULL, 'Ana Karen Serrano Solis', '2025-10-15', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `mensaje` varchar(255) NOT NULL,
  `enlace` varchar(255) DEFAULT NULL,
  `estado` enum('no_leida','leida') NOT NULL DEFAULT 'no_leida',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `notificaciones`
--

INSERT INTO `notificaciones` (`id`, `usuario_id`, `mensaje`, `enlace`, `estado`, `fecha_creacion`) VALUES
(26, 5, 'Luis Alberto te asignó una nueva tarea: \'Salida a tuconcretobarra...\'', 'index.php#tarea-41', 'leida', '2025-09-29 14:57:02'),
(27, 5, 'Luis Alberto te asignó una nueva tarea: \'INSTALACION DE DOMO EN PATIO DE MANIOBRAS...\'', 'index.php#tarea-56', 'leida', '2025-09-30 21:07:33'),
(28, 6, 'Luis Alberto te asignó una nueva tarea: \'dfsd...\'', 'index.php#tarea-57', 'leida', '2025-09-30 23:17:39'),
(29, 5, 'Luis Alberto te asignó una nueva tarea: \'fgf...\'', 'index.php#tarea-58', 'leida', '2025-09-30 23:17:57'),
(30, 5, 'Luis Alberto te asignó una nueva tarea: \'dsfdsf...\'', 'index.php#tarea-59', 'leida', '2025-09-30 23:19:45'),
(31, 5, 'Luis Alberto te asignó una nueva tarea: \'dfds...\'', 'index.php#tarea-60', 'no_leida', '2025-09-30 23:21:05'),
(32, 6, 'Luis Alberto te asignó una nueva tarea: \'dsfsd...\'', 'index.php#tarea-61', 'leida', '2025-09-30 23:21:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyectos`
--

CREATE TABLE `proyectos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `estado` enum('Pendiente','En Analisis','Autorizado','No Autorizado','En Progreso','Completado') NOT NULL DEFAULT 'Pendiente',
  `progreso` int(3) NOT NULL DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proyectos`
--

INSERT INTO `proyectos` (`id`, `nombre`, `descripcion`, `fecha_inicio`, `fecha_fin`, `estado`, `progreso`, `fecha_creacion`) VALUES
(10, 'Proyecto patio Melaque', 'El proyecto de patio Melaque plantea la activación del sistema de cámaras ubicadas en el patio, dichas cámaras se dañaron debido a que la instalación del equipo quedo expuesta a las lluvias. A la espera de los equipos', '2025-08-28', '2025-10-02', 'Completado', 100, '2025-09-29 20:13:21'),
(11, 'Proyecto cámaras de fondeport.', 'Cableado e instalación del equipo de cámaras de seguridad de la sucursal de fondeport, debido a la remodelación. Camaras y equipos en oficinas de TI ', '2025-09-24', '2025-10-30', 'En Progreso', 80, '2025-09-30 18:12:47'),
(12, 'Proyecto CCTV', 'creación del área de vigilancia total en el corporativo', '2025-09-30', '2025-12-30', 'Pendiente', 0, '2025-09-30 22:17:51'),
(13, 'Instalacion de Fibra Optica de Villapurificacion', 'Se realizo el pago del trabajo estamos pendientes a la llegada del equipo aproximadamente el martes ', '2025-07-11', '2025-10-07', 'En Progreso', 90, '2025-10-04 03:27:47'),
(14, 'Cambio de enlace de RH para ingresarlo al Meraki', 'Separacion de enlace(internet) de RH para ingresarlo al meraki y se pueda controlar con el Meraki en el segmento 1', '2025-09-03', '2025-10-04', 'Completado', 100, '2025-10-04 03:30:12'),
(15, 'Salida a Tlaquepaque para Mantenimiento y verificacion de camaras de videovigilancia', 'Salida a Tlaquepaque para mantenimiento de equipos de computo y camaras de video vigilancia SE REALIZO EL DIAGNOSTICO Y LA REPARACION POR PARTE DE EL PROVEEDOR', '2025-10-03', '2025-10-07', 'Completado', 100, '2025-10-04 03:31:51'),
(16, 'inventario de equipo de computo por sucursal', 'Se debe realizar el inventario de equipo de computo por sucursal y actualizar la plataforma', '2025-10-03', '2025-10-08', 'Pendiente', 20, '2025-10-04 03:34:21'),
(18, 'Asignacion de nombres de teléfonos fijos en meraki', 'Se requiere la colocación del nombre de la persona asignada a los teléfonos en meraki para poder saber quien es el usuario del dispositivo y fijar su ip.', '2025-10-14', '2025-10-31', 'En Analisis', 0, '2025-10-14 18:21:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sucursales`
--

CREATE TABLE `sucursales` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sucursales`
--

INSERT INTO `sucursales` (`id`, `nombre`) VALUES
(2, 'Cantamar'),
(10, 'Corporativo'),
(1, 'Fondeport'),
(4, 'La Huerta'),
(3, 'Melaque'),
(9, 'Pacific Standard Monterrey'),
(8, 'Pacific Standard Tlaquepaque'),
(6, 'Tuconcreto Barra de Navidad'),
(7, 'Tuconcreto Chandiablo'),
(5, 'Villapurificacion');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tareas`
--

CREATE TABLE `tareas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` enum('pendiente','en_curso','completada') NOT NULL DEFAULT 'pendiente',
  `prioridad` enum('Normal','Urgente') NOT NULL DEFAULT 'Normal',
  `fecha_completada` datetime DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `usuario_asignado_id` int(11) DEFAULT NULL,
  `sucursal_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tareas`
--

INSERT INTO `tareas` (`id`, `titulo`, `descripcion`, `estado`, `prioridad`, `fecha_completada`, `fecha_creacion`, `usuario_asignado_id`, `sucursal_id`) VALUES
(42, 'Mantenimiento y revisión de la red en Tu Concreto Barra', 'Mantenimiento del equipo de computo e inspección del site en la sucursal de tu concreto Barra.', 'completada', 'Normal', NULL, '2025-09-29 14:59:19', 5, NULL),
(43, 'Resolver el tema de la factura', 'factura de marco Gallo de 11 mil resolucion pendiente', 'completada', 'Normal', NULL, '2025-09-30 16:25:19', 1, NULL),
(44, 'Revisar Impresoras Resguardadas', 'Validar que las impresoras que estan en la bodega de ti esten funcionando', 'pendiente', 'Normal', NULL, '2025-09-30 16:46:00', 6, NULL),
(45, 'Tirar Basura Electronica', 'dar de baja basura electronica que se tiene resguardada en TI', 'completada', 'Normal', NULL, '2025-09-30 16:47:42', 6, NULL),
(46, 'Acomodar Bodega TI', 'Dar un reacomodo en la bodega de TI', 'pendiente', 'Normal', NULL, '2025-09-30 16:48:37', 6, NULL),
(47, 'Eliminar Usuarios de Impresora RicoH en Corporativo', 'Dar de baja a usuarios que ya no esten  activos en la empresa', 'completada', 'Normal', NULL, '2025-09-30 16:49:46', 6, NULL),
(48, 'Enviar responsiva de laptop a Luis Felipe', 'enviar responsiva para luis felipe en la sucursal de villa', 'pendiente', 'Normal', NULL, '2025-09-30 16:51:52', 6, NULL),
(49, 'Clonar o hacer reinstalacion al disco de dosificador en tu concreto chandiablo', 'Actualmente el equipo de dosificador tiene un disco mecanico el cual hace que el equipo trabaje con lentitud, se hizo la adquisicion de un disco de estado solido con mayor capacidad de almacenamiento y mayor velocidad, se clonara y se pasara toda la informacion a esta nueva unidad o se hara un respaldo de la informacion y se hara una reinstalacion de windows', 'completada', 'Normal', NULL, '2025-09-30 16:57:59', 6, NULL),
(50, 'Instalar 2 Nobreak en sucursal de chandiablo', 'Instalar 2 nobreak en sucursal de chandiablo, 1 a la compañera Linda y otro a el compañero de dosificacion.', 'completada', 'Normal', NULL, '2025-09-30 16:59:19', 6, NULL),
(51, 'Instalar memoria ram al compañero Carlos Aguila de sucursal de chandiablo', 'Se hizo adquisicion de una memoria ram de 16GB, Realizar instalacion de memoria ram 16GB al compañero', 'completada', 'Normal', NULL, '2025-09-30 17:00:36', 6, NULL),
(52, 'Revisar equipo de Julio Rangel gerente de tu concreto', 'Se realizo un reporte por parte del compañero que el equipo estaba muy lento y en ocasiones se congelaba, ademas de que no tendria que tener una estacion de trabajo ya que se mueve a todos lados en este caso tendria que solicitarse una laptop adecuada para sus actividades', 'completada', 'Normal', NULL, '2025-09-30 17:04:35', 6, NULL),
(53, 'Clonar Disco a Marisela', 'Se clonara disco mecanico a un disco de estado solido, por motivos de lentitud en el equipo tanto como arranque como en proceso', 'pendiente', 'Normal', NULL, '2025-09-30 17:05:38', 6, NULL),
(54, 'Peinado de cables del Site corporativo', 'Se realizara el análisis de todos los nodos de red, redes wifi y cableado que proceda del site ubicado en el la sucursal de corporativo', 'pendiente', 'Normal', NULL, '2025-09-30 18:10:57', 5, NULL),
(55, 'Reubicación de telemarketing', 'Se realizara el análisis de las funcionalidades de los nodos ubicados en el área de importaciones y calidad para la reubicación de los compañeros de coordinación de ingresos y tesorería', 'pendiente', 'Normal', NULL, '2025-09-30 18:14:49', 5, NULL),
(56, 'INSTALACION DE DOMO EN PATIO DE MANIOBRAS', 'Instalacion de como en patio de maniobras de la ferre ', 'completada', 'Normal', NULL, '2025-09-30 21:07:33', 5, NULL),
(63, 'REINSTALACION DE EQUIPO DE VICTOR', 'Hacer una reinstalacion al equipo de Victor del area de contabilidad, y instalarle un nuevo disco con mayor capacidad para que no vuelva a tener problemas de espacio en el disco', 'completada', 'Normal', NULL, '2025-10-03 21:27:28', 6, 10),
(64, 'Instalacion de fibraoptica en Villapurificaicon', 'Intalacion pendiente de fibra ya se realizo el pago pero estamos pendientes de la llegada del equipo y su instalacion', 'completada', 'Normal', NULL, '2025-10-04 03:26:17', 1, NULL),
(65, 'Pedir Responsiva a ROSY TLQ', 'RESPONSIVA DEL NUEVO COMPAÑERO AGENTE DE VENTA', 'en_curso', 'Normal', NULL, '2025-10-04 18:33:12', 6, NULL),
(66, 'PEDIR RESPONSIVA A GABRIEL TRELLES', 'PEDIR RESPONSIVA DEL COMPAÑERO', 'completada', 'Normal', NULL, '2025-10-04 18:33:44', 6, NULL),
(67, 'ATENDER TICKET #009257', 'APOYAR A LA COMPAÑERA RUBY CON SU EQUIPO', 'completada', 'Normal', NULL, '2025-10-04 18:34:40', 6, NULL),
(68, 'ATENDER TICKET #009254', 'SOLICITAR TONERS PARA MLQ', 'completada', 'Normal', NULL, '2025-10-04 18:35:18', 6, NULL),
(69, 'ATENDER TICKET #009255', 'SOLICITAR MOUSES PARA SUCURSAL HUERTA', 'pendiente', 'Normal', NULL, '2025-10-04 18:36:02', 6, NULL),
(70, 'COTIZAR NUEVAMENTE EQUIPO NUEVO PARA MIGUEL', '', 'pendiente', 'Normal', NULL, '2025-10-04 19:55:51', 6, NULL),
(76, 'Cotizaciones para el dispositivo protector de lineas telefonicas', 'Se solicito realizar la cotizacion de un dispositivo para las lineas analogas de cantamar para la proteccion de las mismas y con ello disminuir el ruido ', 'en_curso', 'Normal', NULL, '2025-10-08 17:55:59', 1, 2),
(77, 'ORGANIZAR USUARIOS EN EL TEAM VIEWER', 'ORGANIZAR Y REGISTRAR LOS EQUIPOS DE CADA UNA DE LAS SUCURSALES', 'pendiente', 'Normal', NULL, '2025-10-09 17:19:16', 6, 1),
(78, 'COMPRAR CARCASA PARA LAPTOP DEL COMPAÑERO PRUDENCIO', 'SOLICITAR UNA NUEVA CARCASA PARA EL COMPAÑERO PRUDENCIO', 'completada', 'Normal', NULL, '2025-10-09 17:21:58', 6, 10),
(79, 'COMPRAR DISCO M.2 PARA LA COMPAÑERA RUBY', 'DISCO M.2 500GB', 'pendiente', 'Normal', NULL, '2025-10-09 19:01:34', 6, 10),
(80, 'LIMPIEZA DE USUARIOS', 'HACER LIMPIEZA  DE USUARIOS, CAJAS Y CAJEROS EN MICROSIP, Y TAMBIEN LIMPIEZA DE USUARIOS EN ESCRITORIOS REMOTOS DE LAS SUCURSALES', 'pendiente', 'Normal', NULL, '2025-10-10 23:59:43', 6, 1),
(81, 'COMPRAR LAPTOP PARA JULIO RANGEL', 'COMPRAR LAPTOP PARA JULIO, YA AUTORIZO EL', 'pendiente', 'Normal', NULL, '2025-10-11 17:19:33', 6, 7),
(82, 'ENVIO DE LAPTOP REPARADA', 'ENVIAR LAPTOP REPARADA A PEPE', 'pendiente', 'Normal', NULL, '2025-10-14 18:01:28', 6, 4),
(83, 'CAMBIAR PANTALLA  DE LAPTOP DE PRUDENCIO', 'CAMBIAR PANTALLA  DE LAPTOP DE PRUDENCIO', 'pendiente', 'Normal', NULL, '2025-10-22 14:27:23', 6, 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_seen` timestamp NULL DEFAULT NULL,
  `rol` enum('admin','colaborador') NOT NULL DEFAULT 'colaborador'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre_completo`, `correo`, `contrasena`, `foto_perfil`, `fecha_registro`, `last_seen`, `rol`) VALUES
(1, 'Luis Alberto', 'admin@gmail.com', '$2y$10$xXpHMjVEeGbFflDTFlnW2u8UqYESooAYwrXEYmYFzycCD8zatQ08K', '68ba668a22816-3.jpeg', '2025-09-05 04:26:50', '2025-09-05 05:07:36', 'admin'),
(5, 'Ronaldo Gabriel García Cuevas', 'infraestructura@ferrepacifico.com.mx', '$2y$10$Kp5jarVDNp/FcPIZvtPUC.6zNZVTN1wdnu06b/hyf13gAUtrcETDe', NULL, '2025-09-11 20:03:06', '2025-10-22 15:29:36', 'admin'),
(6, 'Walther Novela', 'soporte1@ferrepacifico.com.mx', '$2y$10$DaI1jAwx7l1vI07.awgisOuPB3XGzczWmR1/utALSR33mg85eGp3q', '68c32b5b024c7-Screenshot_2025-09-08-01-42-10-808_com.supercell.clashroyale.jpg', '2025-09-11 20:04:43', '2025-10-22 15:30:19', 'admin');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actividades_diarias`
--
ALTER TABLE `actividades_diarias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `actividad_fotos`
--
ALTER TABLE `actividad_fotos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `actividad_id` (`actividad_id`);

--
-- Indices de la tabla `inventario`
--
ALTER TABLE `inventario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_serie` (`numero_serie`),
  ADD KEY `sucursal_id` (`sucursal_id`);

--
-- Indices de la tabla `inventario_asignaciones`
--
ALTER TABLE `inventario_asignaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `equipo_id` (`equipo_id`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `proyectos`
--
ALTER TABLE `proyectos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sucursales`
--
ALTER TABLE `sucursales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `tareas`
--
ALTER TABLE `tareas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_asignado_id` (`usuario_asignado_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `actividades_diarias`
--
ALTER TABLE `actividades_diarias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT de la tabla `actividad_fotos`
--
ALTER TABLE `actividad_fotos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT de la tabla `inventario`
--
ALTER TABLE `inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT de la tabla `inventario_asignaciones`
--
ALTER TABLE `inventario_asignaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `proyectos`
--
ALTER TABLE `proyectos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `sucursales`
--
ALTER TABLE `sucursales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tareas`
--
ALTER TABLE `tareas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `actividades_diarias`
--
ALTER TABLE `actividades_diarias`
  ADD CONSTRAINT `actividades_diarias_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `notificaciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tareas`
--
ALTER TABLE `tareas`
  ADD CONSTRAINT `tareas_ibfk_1` FOREIGN KEY (`usuario_asignado_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
