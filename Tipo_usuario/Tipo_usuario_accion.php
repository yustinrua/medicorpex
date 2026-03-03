<?php
// conexion base de datos con PDO
try {
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Fallo la conexion ".$e->getMessage();
    exit;
}

try {
    // Verificar que los campos existan
    if (!isset($_POST['CODIGO']) || !isset($_POST['DESCRIPCION']) || !isset($_POST['FUNCION'])) {
        throw new Exception("Faltan campos requeridos en el formulario");
    }
    
    // Obtener datos del formulario
    $CODIGO = filter_var($_POST['CODIGO'], FILTER_SANITIZE_STRING);
    $DESCRIPCION = filter_var($_POST['DESCRIPCION'], FILTER_SANITIZE_STRING);
    $FUNCION = filter_var($_POST['FUNCION'], FILTER_SANITIZE_STRING);
    
    // Validar que no estén vacíos
    if (empty($CODIGO) || empty($DESCRIPCION) || empty($FUNCION)) {
        throw new Exception("Los campos no pueden estar vacíos");
    }

    // Preparar y ejecutar consulta
    $insertar = $conexion->prepare("INSERT INTO tipo_de_usuario(
        CODIGO,
        DESCRIPCION,
        FUNCION
        ) VALUES (:A, :B, :C)");
        
    $insertar->bindParam(':A', $CODIGO);
    $insertar->bindParam(':B', $DESCRIPCION);
    $insertar->bindParam(':C', $FUNCION);
   
    if ($insertar->execute()) {
        header("Location: Tipo_usuario.php");
        exit;
    } else {
        throw new PDOException("Error al ejecutar la consulta");
    }

} catch (PDOException $e) {
    $error = $e->getCode();
    
    if ($error == 23000) {
        echo '<script>
            confirmar = confirm("Ese código de tipo de usuario ya existe");
            if (confirmar) {
                window.location.href = "Tipo_usuario.php";
            }
        </script>';
        echo "<a href='Tipo_usuario.php'>Volver</a>";
    } else {
        echo 'Error: ' . $e->getMessage();
        echo '<br>Código de error: ' . $e->getCode();
        echo "<br><a href='Tipo_usuario.php'>Volver</a>";
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
    echo "<br><a href='Tipo_usuario.php'>Volver</a>";
}
?>