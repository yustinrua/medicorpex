-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: medicorpex
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `medicorpex`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `medicorpex` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `medicorpex`;

--
-- Table structure for table `consulta`
--

DROP TABLE IF EXISTS `consulta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `consulta` (
  `Nro_consulta` varchar(11) NOT NULL,
  `PERSONA_PACIENTE` varchar(11) DEFAULT NULL,
  `MEDICO` varchar(11) DEFAULT NULL,
  `HORA` time DEFAULT NULL,
  `COD_DIAGNOSTICO` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`Nro_consulta`),
  KEY `PERSONA_PACIENTE` (`PERSONA_PACIENTE`),
  KEY `COD_DIAGNOSTICO` (`COD_DIAGNOSTICO`),
  CONSTRAINT `consulta_ibfk_1` FOREIGN KEY (`PERSONA_PACIENTE`) REFERENCES `usuario` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consulta`
--

LOCK TABLES `consulta` WRITE;
/*!40000 ALTER TABLE `consulta` DISABLE KEYS */;
INSERT INTO `consulta` VALUES ('123','1234','Davison','09:00:00','13'),('145','1976','Alex','12:32:00','14'),('156','2006','Pedro','10:45:00','123'),('534','2007','Alexa','12:00:00','432'),('541','2008','Sofia','01:00:00','321');
/*!40000 ALTER TABLE `consulta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `consulta_diagnostico`
--

DROP TABLE IF EXISTS `consulta_diagnostico`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `consulta_diagnostico` (
  `cod_diagnostico` varchar(5) NOT NULL,
  `cod_consulta` varchar(11) NOT NULL,
  `Observaciones` text NOT NULL,
  PRIMARY KEY (`cod_diagnostico`,`cod_consulta`),
  KEY `cod_consulta` (`cod_consulta`),
  CONSTRAINT `consulta_diagnostico_ibfk_1` FOREIGN KEY (`cod_consulta`) REFERENCES `consulta` (`Nro_consulta`),
  CONSTRAINT `consulta_diagnostico_ibfk_2` FOREIGN KEY (`cod_diagnostico`) REFERENCES `diagnostico` (`COD_DIAGNOSTICO`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consulta_diagnostico`
--

LOCK TABLES `consulta_diagnostico` WRITE;
/*!40000 ALTER TABLE `consulta_diagnostico` DISABLE KEYS */;
INSERT INTO `consulta_diagnostico` VALUES ('0001','156','Pastillas, anticonceptivos '),('0002','156','Yususuua'),('0002','534','Rayos X, Electrocardiograma'),('0003','541','Encefalograma'),('1000','123','reposo'),('1000','156','Yususuua'),('12333','145','saddas');
/*!40000 ALTER TABLE `consulta_diagnostico` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `consulta_producto`
--

DROP TABLE IF EXISTS `consulta_producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `consulta_producto` (
  `cod_consulta` varchar(11) NOT NULL,
  `cod_producto` varchar(11) NOT NULL,
  PRIMARY KEY (`cod_consulta`,`cod_producto`),
  KEY `cod_producto` (`cod_producto`),
  CONSTRAINT `consulta_producto_ibfk_1` FOREIGN KEY (`cod_consulta`) REFERENCES `consulta` (`Nro_consulta`),
  CONSTRAINT `consulta_producto_ibfk_2` FOREIGN KEY (`cod_producto`) REFERENCES `producto` (`ID_PRODUCTO`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consulta_producto`
--

LOCK TABLES `consulta_producto` WRITE;
/*!40000 ALTER TABLE `consulta_producto` DISABLE KEYS */;
INSERT INTO `consulta_producto` VALUES ('123','1234'),('145','1543'),('156','0001'),('534','0002'),('541','0003');
/*!40000 ALTER TABLE `consulta_producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery`
--

DROP TABLE IF EXISTS `delivery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `delivery` (
  `COD_CLIENTE` varchar(11) DEFAULT NULL,
  `NRO_FACTURA` varchar(11) NOT NULL,
  `FECHA_RECOLECCION` date DEFAULT NULL,
  `FECHA_ENTREGA` date DEFAULT NULL,
  PRIMARY KEY (`NRO_FACTURA`),
  KEY `COD_CLIENTE` (`COD_CLIENTE`),
  CONSTRAINT `delivery_ibfk_1` FOREIGN KEY (`COD_CLIENTE`) REFERENCES `usuario` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery`
--

LOCK TABLES `delivery` WRITE;
/*!40000 ALTER TABLE `delivery` DISABLE KEYS */;
INSERT INTO `delivery` VALUES ('1234','123','2025-03-10','2025-03-13'),('1976','145','2025-03-05','2025-03-15'),('2006','146','2025-03-01','2025-03-09'),('2007','167','2025-03-03','2025-03-17'),('2008','198','2025-03-09','2025-03-13');
/*!40000 ALTER TABLE `delivery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalles_delivery`
--

DROP TABLE IF EXISTS `detalles_delivery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detalles_delivery` (
  `NRO_FACTURA` varchar(11) NOT NULL,
  `ID_PRODUCTO` varchar(11) NOT NULL,
  `CANTIDAD` int(11) DEFAULT NULL,
  `PRECIO` int(11) DEFAULT NULL,
  `OFERTA` float DEFAULT NULL,
  PRIMARY KEY (`NRO_FACTURA`,`ID_PRODUCTO`),
  KEY `ID_PRODUCTO` (`ID_PRODUCTO`),
  CONSTRAINT `detalles_delivery_ibfk_1` FOREIGN KEY (`NRO_FACTURA`) REFERENCES `delivery` (`NRO_FACTURA`),
  CONSTRAINT `detalles_delivery_ibfk_2` FOREIGN KEY (`ID_PRODUCTO`) REFERENCES `producto` (`ID_PRODUCTO`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalles_delivery`
--

LOCK TABLES `detalles_delivery` WRITE;
/*!40000 ALTER TABLE `detalles_delivery` DISABLE KEYS */;
INSERT INTO `detalles_delivery` VALUES ('123','0001',10,10000,0.1),('123','1234',2,10000,0.1),('145','0002',6,7000,0.1),('145','1543',2,10000,0.1),('146','0003',12,24000,0.1);
/*!40000 ALTER TABLE `detalles_delivery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `diagnostico`
--

DROP TABLE IF EXISTS `diagnostico`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `diagnostico` (
  `COD_DIAGNOSTICO` varchar(5) NOT NULL,
  `DESCRIPCION` text DEFAULT NULL,
  PRIMARY KEY (`COD_DIAGNOSTICO`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diagnostico`
--

LOCK TABLES `diagnostico` WRITE;
/*!40000 ALTER TABLE `diagnostico` DISABLE KEYS */;
INSERT INTO `diagnostico` VALUES ('0001','Dolor de garganta'),('0002','Dolor de cabeza '),('0003','Fractura de muñeca '),('1000','Agmidalitis'),('12333','Conjuntivitis');
/*!40000 ALTER TABLE `diagnostico` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `empresa`
--

DROP TABLE IF EXISTS `empresa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `empresa` (
  `ID_EMPRESA` varchar(11) NOT NULL,
  `NOMBRE` varchar(11) NOT NULL,
  `CORREO` varchar(50) DEFAULT NULL,
  `PAGINA_WEB` varchar(50) DEFAULT NULL,
  `DIRECCION` varchar(50) DEFAULT NULL,
  `foto` text NOT NULL,
  PRIMARY KEY (`ID_EMPRESA`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `empresa`
--

LOCK TABLES `empresa` WRITE;
/*!40000 ALTER TABLE `empresa` DISABLE KEYS */;
INSERT INTO `empresa` VALUES ('1','Maxidrogas.','contacto@techsolutions.com','www.techsolutions.com','Av. Siempre Viva 123',''),('2','Global Corp','info@globalcorp.com','www.globalcorp.com','Calle 45 #10-20',''),('3','Innovatech','soporte@innovatech.com','www.innovatech.com','Carrera 7 #25-30',''),('4','Eco Friendl','contacto@ecofriendly.com','www.ecofriendly.com','Cll 50 #12-45',''),('5','Data System','ventas@datasystems.com','www.datasystems.com','Cra 15 #100-50',''),('56783923','Drogueria L','larebaja@gmail.com','larebaja.com','cll47 1 este','http://localhost/img/la rebaja.jpeg');
/*!40000 ALTER TABLE `empresa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `empresa_producto`
--

DROP TABLE IF EXISTS `empresa_producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `empresa_producto` (
  `ID_PRODUCTO` varchar(11) NOT NULL,
  `ID_EMPRESA` varchar(11) NOT NULL,
  `PRECIO` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID_PRODUCTO`,`ID_EMPRESA`),
  KEY `ID_EMPRESA` (`ID_EMPRESA`),
  CONSTRAINT `empresa_producto_ibfk_1` FOREIGN KEY (`ID_PRODUCTO`) REFERENCES `producto` (`ID_PRODUCTO`),
  CONSTRAINT `empresa_producto_ibfk_2` FOREIGN KEY (`ID_EMPRESA`) REFERENCES `empresa` (`ID_EMPRESA`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `empresa_producto`
--

LOCK TABLES `empresa_producto` WRITE;
/*!40000 ALTER TABLE `empresa_producto` DISABLE KEYS */;
INSERT INTO `empresa_producto` VALUES ('0001','3',100000),('0002','4',500000),('0003','5',100000),('1234','1',10000),('1543','2',32000);
/*!40000 ALTER TABLE `empresa_producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `factura`
--

DROP TABLE IF EXISTS `factura`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `factura` (
  `factura_id` int(11) NOT NULL,
  `usuario_id` varchar(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL,
  `metodo_pago_id` int(11) NOT NULL,
  `direccion_entrega` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`factura_id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `metodo_pago_id` (`metodo_pago_id`),
  CONSTRAINT `factura_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`),
  CONSTRAINT `factura_ibfk_2` FOREIGN KEY (`metodo_pago_id`) REFERENCES `metodo_pago` (`metodo_pago_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `factura`
--

LOCK TABLES `factura` WRITE;
/*!40000 ALTER TABLE `factura` DISABLE KEYS */;
INSERT INTO `factura` VALUES (1,'1234','2025-04-11 01:04:10',10000.00,1,'Calle 1 #01-01'),(2,'1976','2025-04-11 01:04:10',20000.00,2,'Calle 2 #01-02'),(3,'2006','2025-04-11 01:05:56',15000.00,3,'Calle 3 #01-03'),(4,'2007','2025-04-11 01:05:56',20000.00,4,'Calle 4 #01-04'),(5,'2008','2025-04-11 01:09:22',25000.00,5,'Calle 5 #01-05');
/*!40000 ALTER TABLE `factura` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `factura_detalle`
--

DROP TABLE IF EXISTS `factura_detalle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `factura_detalle` (
  `id` int(11) NOT NULL,
  `factura_id` int(11) NOT NULL,
  `ID_PRODUCTO` varchar(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `sub_total` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) NOT NULL,
  `impuesto` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha_factura` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `factura_id` (`factura_id`),
  KEY `ID_PRODUCTO` (`ID_PRODUCTO`),
  CONSTRAINT `factura_detalle_ibfk_1` FOREIGN KEY (`factura_id`) REFERENCES `factura` (`factura_id`),
  CONSTRAINT `factura_detalle_ibfk_2` FOREIGN KEY (`ID_PRODUCTO`) REFERENCES `producto` (`ID_PRODUCTO`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `factura_detalle`
--

LOCK TABLES `factura_detalle` WRITE;
/*!40000 ALTER TABLE `factura_detalle` DISABLE KEYS */;
INSERT INTO `factura_detalle` VALUES (1,1,'0001',5,5000.00,2000.00,0.00,1.00,25000.00,'2025-04-11 01:21:09'),(2,2,'0002',10,5000.00,1000.00,5.00,1.00,50000.00,'2025-04-11 01:23:52'),(3,3,'0003',5,1000.00,500.00,0.00,1.00,5000.00,'2025-04-11 01:23:52'),(4,4,'1234',6,3500.00,1500.00,0.00,19.00,21000.00,'2025-04-11 01:33:31'),(5,5,'1543',10,1000.00,10000.00,0.00,19.00,11900.00,'2025-04-11 01:33:31');
/*!40000 ALTER TABLE `factura_detalle` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `genero`
--

DROP TABLE IF EXISTS `genero`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `genero` (
  `COD_GENERO` varchar(2) NOT NULL,
  `DESCRIPCION` varchar(11) DEFAULT NULL,
  PRIMARY KEY (`COD_GENERO`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `genero`
--

LOCK TABLES `genero` WRITE;
/*!40000 ALTER TABLE `genero` DISABLE KEYS */;
INSERT INTO `genero` VALUES ('HM','Hombre'),('MU','Mujer'),('NO','Prefiero no');
/*!40000 ALTER TABLE `genero` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metodo_pago`
--

DROP TABLE IF EXISTS `metodo_pago`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `metodo_pago` (
  `metodo_pago_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  PRIMARY KEY (`metodo_pago_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metodo_pago`
--

LOCK TABLES `metodo_pago` WRITE;
/*!40000 ALTER TABLE `metodo_pago` DISABLE KEYS */;
INSERT INTO `metodo_pago` VALUES (1,'Efectivo','Pago en efectivo'),(2,'Transferencia','Pago con transferencia'),(3,'Debito','Pago con Tarjeta de debito'),(4,'Credito','Pago con tarjeta de credito'),(5,'Finanziado','Pago a cuotas');
/*!40000 ALTER TABLE `metodo_pago` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `producto`
--

DROP TABLE IF EXISTS `producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `producto` (
  `ID_PRODUCTO` varchar(11) NOT NULL,
  `NOMBRE` varchar(50) DEFAULT NULL,
  `PRECIO` int(11) DEFAULT NULL,
  `foto` text NOT NULL,
  PRIMARY KEY (`ID_PRODUCTO`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `producto`
--

LOCK TABLES `producto` WRITE;
/*!40000 ALTER TABLE `producto` DISABLE KEYS */;
INSERT INTO `producto` VALUES ('0001','Acetaminofén',1000,'http://localhost/img/acetaminofen.JPG'),('0002','Ibuprofeno',2500,'http://localhost/img/ibuprofeno.JPG'),('0003','MielTertos',16000,'http://localhost/img/mieltertos.JPG'),('102004','Amoxicilina',3500,'http://localhost/img/AMOXICILINA-500.jpg'),('1025','Aspirina',1200,'http://localhost/img/7501008491966.jpg'),('1234','h',10000,''),('1543','dolex',32000,'http://localhost/img/dolex.JPG');
/*!40000 ALTER TABLE `producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipo_de_documento`
--

DROP TABLE IF EXISTS `tipo_de_documento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tipo_de_documento` (
  `CODIGO` varchar(3) NOT NULL,
  `DESCRIPCION` text DEFAULT NULL,
  PRIMARY KEY (`CODIGO`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipo_de_documento`
--

LOCK TABLES `tipo_de_documento` WRITE;
/*!40000 ALTER TABLE `tipo_de_documento` DISABLE KEYS */;
INSERT INTO `tipo_de_documento` VALUES ('CED','Cedula'),('PAS','Pasaporte'),('PPT','Permiso de protección temporal '),('RES','Registro civil'),('TI','Tarjeta de identidad');
/*!40000 ALTER TABLE `tipo_de_documento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipo_de_usuario`
--

DROP TABLE IF EXISTS `tipo_de_usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tipo_de_usuario` (
  `CODIGO` varchar(4) NOT NULL,
  `DESCRIPCION` text DEFAULT NULL,
  `FUNCION` text DEFAULT NULL,
  PRIMARY KEY (`CODIGO`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipo_de_usuario`
--

LOCK TABLES `tipo_de_usuario` WRITE;
/*!40000 ALTER TABLE `tipo_de_usuario` DISABLE KEYS */;
INSERT INTO `tipo_de_usuario` VALUES ('ADM','Administrador','Administra'),('CLI','Cliente','comprar'),('DEL','Delivery','Domicilios'),('DIS','Distribuidor','Surtidor'),('MED','Medico','Atender');
/*!40000 ALTER TABLE `tipo_de_usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuario` (
  `usuario_id` varchar(11) NOT NULL,
  `TIPO_DOCUMENTO` varchar(3) DEFAULT NULL,
  `TIPO_USUARIO` varchar(4) DEFAULT NULL,
  `NOMBRE` varchar(50) DEFAULT NULL,
  `DIRECCION` varchar(50) DEFAULT NULL,
  `FECHA_CREACION` date DEFAULT NULL,
  `USUARIO_DE_CREACION` varchar(11) DEFAULT NULL,
  `GENERO` varchar(2) DEFAULT NULL,
  `Foto` varchar(200) NOT NULL,
  `Correo` varchar(100) NOT NULL,
  `contrasena` varchar(100) NOT NULL,
  PRIMARY KEY (`usuario_id`),
  KEY `TIPO_DOCUMENTO` (`TIPO_DOCUMENTO`),
  KEY `TIPO_USUARIO` (`TIPO_USUARIO`),
  KEY `GENERO` (`GENERO`),
  CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`TIPO_DOCUMENTO`) REFERENCES `tipo_de_documento` (`CODIGO`),
  CONSTRAINT `usuario_ibfk_2` FOREIGN KEY (`TIPO_USUARIO`) REFERENCES `tipo_de_usuario` (`CODIGO`),
  CONSTRAINT `usuario_ibfk_3` FOREIGN KEY (`GENERO`) REFERENCES `genero` (`COD_GENERO`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES ('1234','CED','ADM','David','Call 52','2025-03-17',NULL,'HM','david.jpg','david@gmail.com','david123'),('1976','TI','CLI','Pepe','Call 56','2025-03-04',NULL,'HM','default.jpeg','pepe@gmail.com','pepe123'),('2006','CED','ADM','Raul','Call 50','2025-03-11',NULL,'HM','raul.jpg','Raul@gmail.com','raul123'),('2007','CED','ADM','Jero','Call 59','2025-03-09',NULL,'HM','jero.jpg','jero@gmail.com','jero123'),('2008','CED','ADM','Yustin','CAll 12','2025-03-16',NULL,'HM','Yustin.jpg','yustin@gmail.com','yustin123');
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-05-12 19:27:00
