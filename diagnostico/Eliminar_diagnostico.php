<?php
try {
    // Conexión a la base de datos
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', '');
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Fallo la conexión: " . $e->getMessage());
}

try {
    // Validar si el parámetro existe y es numérico
    if (!isset($_GET['COD_DIAGNOSTICO']) || !is_numeric($_GET['COD_DIAGNOSTICO'])) {
        die("ID de Diagnóstico inválido.");
    }

    // Obtener el ID desde la URL
    $id = intval($_GET['COD_DIAGNOSTICO']);

    // Preparar y ejecutar la eliminación
    $delete = $conexion->prepare("DELETE FROM diagnostico WHERE COD_DIAGNOSTICO = :id");
    $delete->bindParam(':id', $id, PDO::PARAM_INT);
    $delete->execute();

    // Redirigir después de eliminar
    header("Location: diagnostico.php");
    exit;
} catch (PDOException $e) {
    // Manejo de errores por clave foránea u otros
    $error = $e->getCode();
    if ($error == 23000) {
        echo '<script>
            confirmar = confirm("Este diagnóstico tiene relaciones y no puede borrarse.");
            if (confirmar) window.location.href="diagnostico.php";
        </script>';
        echo "<a href='diagnostico.php'>Volver</a>";
    } else {
        echo 'Error: ' . $e->getMessage();
        echo '<br>Código de error: ' . $e->getCode();
        echo "<br><a href='diagnostico.php'>Volver</a>";
    }
}
?>
