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
    $ID_PRODUCTO = isset($_POST['ID_PRODUCTO']) ? filter_var($_POST['ID_PRODUCTO'], FILTER_SANITIZE_STRING) : null;
    $ID_EMPRESA = isset($_POST['ID_EMPRESA']) ? filter_var($_POST['ID_EMPRESA'], FILTER_SANITIZE_STRING) : null;
    $PRECIO = isset($_POST['PRECIO']) ? filter_var($_POST['PRECIO'], FILTER_SANITIZE_STRING) : null;

    // Validar datos
    if (!$ID_PRODUCTO || !$ID_EMPRESA || !$PRECIO) {
        die("Error: Todos los campos son obligatorios.");
    }

    if (!is_numeric($PRECIO)) {
        die("Error: El precio debe ser un número.");
    }

    // Preparar y ejecutar consulta
    $insertar = $conexion->prepare("INSERT INTO empresa_producto (
        ID_PRODUCTO,
        ID_EMPRESA,
        PRECIO
    ) VALUES (:A, :B, :C)");

    $insertar->bindParam(':A', $ID_PRODUCTO);
    $insertar->bindParam(':B', $ID_EMPRESA);
    $insertar->bindParam(':C', $PRECIO);

    if ($insertar->execute()) {
        header("Location: empresa_producto.php");
        exit;
    } else {
        throw new PDOException("Error al ejecutar la consulta");
    }
} catch (PDOException $e) {
    $error = $e->getCode();

    if ($error == 23000) {
        echo '<script>
            confirmar = confirm("Ese código de empresa producto ya existe");
            if (confirmar) {
                window.location.href = "empresa_producto.php";
            }
        </script>';
        echo "<a href='empresa_producto.php'>Volver</a>";
    } else {
        echo 'Error: ' . $e->getMessage();
        echo '<br>Código de error: ' . $e->getCode();
        echo "<br><a href='empresa_producto.php'>Volver</a>";
    }
}
?>