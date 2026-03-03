<?php

// Conexión base de datos con PDO
try {
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', '');
} catch (PDOException $e) {
    echo "Fallo la conexión " . $e->getMessage();
    exit;
}

// Verifica que la solicitud sea por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Obtener variables del formulario
        $codigo = filter_var($_POST['CODIGO']);
        $descripcion = filter_var($_POST['DESCRIPCION']);

        // Consulta de actualización
        $actualizar = $conexion->prepare("UPDATE tipo_de_documento SET DESCRIPCION = :desc WHERE CODIGO = :cod");
        $actualizar->bindParam(':desc', $descripcion);
        $actualizar->bindParam(':cod', $codigo);

        // Ejecutar
        $actualizar->execute();

        // Redireccionar si todo va bien
        header("location: Tipo_documento.php");

    } catch (PDOException $e) {
        $error = $e->getCode();

        if ($error == 23000) {
            echo '<script>
                    confirmar = confirm("Ese código de documento ya existe");
                    if (confirmar)
                        window.location.href = "Tipo_documento.php";
                  </script>';
            echo "<a href='Tipo_documento.php'>Volver</a>";
        } else {
            echo "Error: " . $e->getMessage();
            echo "<br>Código: " . $e->getCode();
            echo "<br><a href='Tipo_documento.php'>Volver</a>";
        }
    }
} else {
    echo "Formulario no enviado correctamente.";
}
