<?php
// Incluir archivo de conexión
require_once('../conexion.php');

// Verificar que se recibieron los datos del formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método no permitido");
}

try {
    // Obtener y validar los datos del formulario
    $factura_id = filter_var($_POST['factura_id'], FILTER_SANITIZE_STRING);
    $usuario_id = filter_var($_POST['usuario_id'], FILTER_SANITIZE_STRING);
    $metodo_pago_id = filter_var($_POST['metodo_pago_id'], FILTER_SANITIZE_NUMBER_INT);
    $total = filter_var($_POST['total'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $fecha = filter_var($_POST['fecha'], FILTER_SANITIZE_STRING);
    
    // Datos del detalle
    $ID_PRODUCTO = filter_var($_POST['ID_PRODUCTO'], FILTER_SANITIZE_STRING);
    $cantidad = filter_var($_POST['cantidad'], FILTER_SANITIZE_NUMBER_INT);
    $precio_unitario = filter_var($_POST['precio'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $sub_total = filter_var($_POST['subtotal'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $descuento = filter_var($_POST['descuento'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $impuesto = filter_var($_POST['impuesto'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    
    // Validar que los campos obligatorios no estén vacíos
    if (empty($factura_id) || empty($usuario_id) || empty($metodo_pago_id) || empty($total)) {
        throw new Exception("Todos los campos obligatorios deben estar completos");
    }
    
    // Convertir la fecha al formato correcto para MySQL
    $fecha_mysql = date('Y-m-d H:i:s', strtotime($fecha));
    
    // Iniciar transacción para asegurar consistencia
    $conexion->begin_transaction();
    
    try {
        // 1. Insertar en la tabla factura
        $sql_factura = "INSERT INTO factura (factura_id, usuario_id, fecha, total, metodo_pago_id) VALUES (?, ?, ?, ?, ?)";
        $stmt_factura = $conexion->prepare($sql_factura);
        
        if (!$stmt_factura) {
            throw new Exception("Error preparando consulta de factura: " . $conexion->error);
        }
        
        $stmt_factura->bind_param("sssdi", $factura_id, $usuario_id, $fecha_mysql, $total, $metodo_pago_id);
        
        if (!$stmt_factura->execute()) {
            throw new Exception("Error insertando factura: " . $stmt_factura->error);
        }
        
        // 2. Obtener el siguiente ID disponible para factura_detalle
        $result = $conexion->query("SELECT MAX(id) as max_id FROM factura_detalle");
        $row = $result->fetch_assoc();
        $next_id = ($row['max_id'] ?? 0) + 1;
        
        // 3. Insertar en la tabla factura_detalle
        $sql_detalle = "INSERT INTO factura_detalle (id, factura_id, ID_PRODUCTO, cantidad, precio_unitario, sub_total, descuento, impuesto, total, fecha_factura) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_detalle = $conexion->prepare($sql_detalle);
        
        if (!$stmt_detalle) {
            throw new Exception("Error preparando consulta de detalle: " . $conexion->error);
        }
        
        $stmt_detalle->bind_param("issiddddds", $next_id, $factura_id, $ID_PRODUCTO, $cantidad, $precio_unitario, $sub_total, $descuento, $impuesto, $total, $fecha_mysql);
        
        if (!$stmt_detalle->execute()) {
            throw new Exception("Error insertando detalle: " . $stmt_detalle->error);
        }
        
        // Confirmar transacción
        $conexion->commit();
        
        // Redirigir con mensaje de éxito
        header("Location: factura.php?success=1");
        exit();
        
    } catch (Exception $e) {
        // Revertir transacción en caso de error
        $conexion->rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    // Mostrar error y opción para volver
    echo '<div style="text-align: center; margin: 50px; font-family: Arial, sans-serif;">';
    echo '<h2 style="color: #d32f2f;">Error en la Facturación</h2>';
    echo '<p style="color: #666;">' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<a href="factura.php" style="background-color: #2196f3; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px;">Volver al Formulario</a>';
    echo '</div>';
}

// Cerrar conexión
$conexion->close();
?>

