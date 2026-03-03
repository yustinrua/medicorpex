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
    if (!isset($_POST['cod_consulta']) || !isset($_POST['cod_producto'])) {
        throw new Exception("Faltan campos requeridos en el formulario");
    }
    
    // Obtener datos del formulario
    $cod_consulta = filter_var($_POST['cod_consulta'], FILTER_SANITIZE_STRING);
    $cod_producto = filter_var($_POST['cod_producto'], FILTER_SANITIZE_STRING);
    
    // Validar que no estén vacíos
    if (empty($cod_consulta) || empty($cod_producto)) {
        throw new Exception("Los campos no pueden estar vacíos");
    }
    
    // Preparar y ejecutar consulta CORREGIDA
    $insertar = $conexion->prepare("INSERT INTO consulta_producto (
        cod_consulta,
        cod_producto
    ) VALUES (
        :A, 
        :B
    )");
        
    $insertar->bindParam(':A', $cod_consulta);
    $insertar->bindParam(':B', $cod_producto);
   
    if ($insertar->execute()) {
        header("Location: consulta_producto.php");
        exit;
    } else {
        throw new PDOException("Error al ejecutar la consulta");
    }

} catch (PDOException $e) {
    $error = $e->getCode();
    
    if ($error == 23000) {
        echo '<script>
            confirmar = confirm("Ese código ya existe");
            if (confirmar) {
                window.location.href = "consulta_producto.php";
            }
        </script>';
        echo "<a href='consulta_producto.php'>Volver</a>";
    } else {
        echo 'Error: ' . $e->getMessage();
        echo '<br>Código de error: ' . $e->getCode();
        echo "<br><a href='consulta_producto.php'>Volver</a>";
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
    echo "<br><a href='consulta_producto.php'>Volver</a>";
}