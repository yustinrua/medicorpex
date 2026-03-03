<?php
// Archivo de conexión a la base de datos usando PDO
try {
    $host = 'localhost';
    $port = '3306';
    $dbname = 'medicorpex';
    $username = 'root';
    $password = '';
    
    // DSN (Data Source Name)
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    
    // Crear la conexión PDO
    $conexion = new PDO($dsn, $username, $password);
    
    // Configurar atributos de PDO
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conexion->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
} catch (PDOException $e) {
    // En caso de error de conexión
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>