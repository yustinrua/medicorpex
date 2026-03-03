<?php
// Parámetros de conexión a la base de datos
$servidor = "localhost";
$usuario = "root";  // Cambia esto por tu usuario de base de datos
$password = "";     // Cambia esto por tu contraseña de base de datos
$basedatos = "medicorpex";

// Crear conexión
$conexion = new mysqli($servidor, $usuario, $password, $basedatos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Establecer conjunto de caracteres
$conexion->set_charset("utf8");
?>
