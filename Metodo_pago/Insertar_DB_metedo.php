<?php

// Conexión base de datos con PDO
try {
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', '');
} catch (PDOException $e) {
    echo "Fallo la conexión " . $e->getMessage();
}

// Verifica que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        // Variables
        $metodo_pago_id = filter_var($_POST['metodo_pago_id']);
        $nombre = filter_var($_POST['nombre']);
        $descripcion = filter_var($_POST['descripcion']);

        // Preparar y ejecutar la consulta
        $insertar = $conexion->prepare("INSERT INTO metodo_pago (
            metodo_pago_id,
            nombre,
            descripcion
        ) VALUES (:A, :B, :C)");

        $insertar->bindParam(':A', $metodo_pago_id);
        $insertar->bindParam(':B', $nombre);
        $insertar->bindParam(':C', $descripcion);

        $insertar->execute();

        // Redirección
        header("location: medicorpex.php");
    }

    catch (PDOException $e) {
        // Error
        $error = $e->getCode();

        if ($error == 23000) {
            echo '<script>
                    confirmar = confirm("Ese código de método de pago ya existe");
                    if (confirmar)
                        window.location.href="medicorpex.php";
                  </script>';
            echo "<a href='medicorpex.php'>Volver</a>";
        } else {
            echo 'Error ' . $e->getMessage();
            echo 'Error ' . $e->getCode();
            echo "<a href='medicorpex.php'>Volver</a>";
        }
    }

} else {
    echo "Formulario no enviado correctamente.";
}
