<?php
// Conexión a la base de datos con PDO
try {
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', '');
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Fallo la conexión: " . $e->getMessage();
    exit;
}

try {
    // Obtener datos del formulario
    $NRO_FACTURA = isset($_POST['NRO_FACTURA']) ? filter_var($_POST['NRO_FACTURA'], FILTER_SANITIZE_STRING) : null;
    $ID_PRODUCTO = isset($_POST['ID_PRODUCTO']) ? filter_var($_POST['ID_PRODUCTO'], FILTER_SANITIZE_STRING) : null;
    $CANTIDAD = isset($_POST['CANTIDAD']) ? filter_var($_POST['CANTIDAD'], FILTER_SANITIZE_STRING) : null;
    $PRECIO = isset($_POST['PRECIO']) ? filter_var($_POST['PRECIO'], FILTER_SANITIZE_STRING) : null;
    $OFERTA = isset($_POST['OFERTA']) ? filter_var($_POST['OFERTA'], FILTER_SANITIZE_STRING) : null;
    // Validar datos
    if (!$NRO_FACTURA || !$ID_PRODUCTO || !$CANTIDAD || !$PRECIO || !$OFERTA) {
        die("Error: Todos los campos son obligatorios.");
    }

    if (!is_numeric($PRECIO)) {
        die("Error: El precio debe ser un número.");
    }

    // Preparar y ejecutar consulta
    $insertar = $conexion->prepare("INSERT INTO detalles_delivery (
        NRO_FACTURA,
        ID_PRODUCTO,
        CANTIDAD,
        PRECIO,
        OFERTA

    ) VALUES (:A, :B, :C, :D, :E)");

    $insertar->bindParam(':A', $NRO_FACTURA);
    $insertar->bindParam(':B', $ID_PRODUCTO);
    $insertar->bindParam(':C', $CANTIDAD);
    $insertar->bindParam(':D', $PRECIO);
    $insertar->bindParam(':E', $OFERTA);
    if ($insertar->execute()) {
        header("Location: detalles_delivery.php");
        exit;
    } else {
        throw new PDOException("Error al ejecutar la consulta");
    }
} catch (PDOException $e) {
    $error = $e->getCode();

    if ($error == 23000) {
        echo '<script>
            confirmar = confirm("Ese código de detalles del delivery ya existe");
            if (confirmar) {
                window.location.href = "detalles_delivery.php";
            }
        </script>';
        echo "<a href='detalles_delivery.php'>Volver</a>";
    } else {
        echo 'Error: ' . $e->getMessage();
        echo '<br>Código de error: ' . $e->getCode();
        echo "<br><a href='detalles_delivery.php'>Volver</a>";
    }
}
?>