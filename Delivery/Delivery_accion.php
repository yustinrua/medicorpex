<?php
// conexion base de datos con PDO
try {
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
} catch (PDOException $e) {
    echo "Fallo la conexion ".$e->getMessage();
    exit;
}


    try {
        // Obtener datos del formulario
        $usuario_id = filter_var($_POST['usuario_id'], FILTER_SANITIZE_STRING);
        $NOMBRE = filter_var($_POST['NRO_FACTURA'], FILTER_SANITIZE_STRING);
        $TIPO_USUARIO = filter_var($_POST['FECHA_RECOLECCION'], FILTER_SANITIZE_STRING);
        $TIPO_DOCUMENTO = filter_var($_POST['TIPO_DOCUMENTO'], FILTER_SANITIZE_STRING);


        // Preparar y ejecutar consulta
        $insertar = $conexion->prepare("INSERT INTO Delivery(
            COD_CLIENTE,
           NRO_FACTURA,
           FECHA_RECOLECCION,
            FECHA_ENTREGA)
            
            VALUES (:A, :B, :C, :D)");
            
        $insertar->bindParam(':A', $COD_CLIENTE);
        $insertar->bindParam(':B', $NRO_FACTURA);
        $insertar->bindParam(':C', $FECHA_RECOLECCION);
        $insertar->bindParam(':D', $FECHA_ENTREGA);
       
        if ($insertar->execute()) {
            header("Location: Delivery.php");
            exit;
        } else {
            throw new PDOException("Error al ejecutar la consulta");
        }

    } catch (PDOException $e) {
        $error = $e->getCode();
        
        if ($error == 23000) {
            echo '<script>
                confirmar = confirm("Ese código de ciudad ya existe");
                if (confirmar) {
                    window.location.href = "Delivery.php";
                }
            </script>';
            echo "<a href='Delivery.php'>Volver</a>";
        } else {
            echo 'Error: ' . $e->getMessage();
            echo '<br>Código de error: ' . $e->getCode();
            echo "<br><a href='Delivery.php'>Volver</a>";
        }
    }

   