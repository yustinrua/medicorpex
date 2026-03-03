<?php
// Archivo de prueba para verificar la conexión y estructura de la base de datos
require_once 'conexion.php';

echo "<h2>Prueba de Conexión a la Base de Datos</h2>";

// Verificar conexión
if ($conexion->ping()) {
    echo "<p style='color: green;'>✓ Conexión exitosa a la base de datos</p>";
} else {
    echo "<p style='color: red;'>✗ Error en la conexión</p>";
    exit;
}

// Verificar que la base de datos existe
$result = $conexion->query("SELECT DATABASE() as db_name");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<p style='color: green;'>✓ Base de datos actual: " . $row['db_name'] . "</p>";
}

// Verificar estructura de la tabla factura
echo "<h3>Estructura de la tabla factura:</h3>";
$result = $conexion->query("DESCRIBE factura");
if ($result) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>✗ Error al obtener estructura de la tabla factura</p>";
}

// Verificar estructura de la tabla factura_detalle
echo "<h3>Estructura de la tabla factura_detalle:</h3>";
$result = $conexion->query("DESCRIBE factura_detalle");
if ($result) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>✗ Error al obtener estructura de la tabla factura_detalle</p>";
}

// Verificar datos existentes en factura
echo "<h3>Datos existentes en la tabla factura:</h3>";
$result = $conexion->query("SELECT * FROM factura LIMIT 5");
if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>factura_id</th><th>usuario_id</th><th>fecha</th><th>total</th><th>metodo_pago_id</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['factura_id'] . "</td>";
        echo "<td>" . $row['usuario_id'] . "</td>";
        echo "<td>" . $row['fecha'] . "</td>";
        echo "<td>" . $row['total'] . "</td>";
        echo "<td>" . $row['metodo_pago_id'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: orange;'>⚠ No hay datos en la tabla factura</p>";
}

// Verificar datos existentes en factura_detalle
echo "<h3>Datos existentes en la tabla factura_detalle:</h3>";
$result = $conexion->query("SELECT * FROM factura_detalle LIMIT 5");
if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>id</th><th>factura_id</th><th>ID_PRODUCTO</th><th>cantidad</th><th>precio_unitario</th><th>sub_total</th><th>descuento</th><th>impuesto</th><th>total</th><th>fecha_factura</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['factura_id'] . "</td>";
        echo "<td>" . $row['ID_PRODUCTO'] . "</td>";
        echo "<td>" . $row['cantidad'] . "</td>";
        echo "<td>" . $row['precio_unitario'] . "</td>";
        echo "<td>" . $row['sub_total'] . "</td>";
        echo "<td>" . $row['descuento'] . "</td>";
        echo "<td>" . $row['impuesto'] . "</td>";
        echo "<td>" . $row['total'] . "</td>";
        echo "<td>" . $row['fecha_factura'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: orange;'>⚠ No hay datos en la tabla factura_detalle</p>";
}

$conexion->close();
echo "<p><a href='factura/factura.php'>← Volver a Facturas</a></p>";
?>
