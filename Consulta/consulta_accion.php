<?php
// Conexión a la base de datos
try {
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
} catch (PDOException $e) {
    echo "Fallo la conexión: ".$e->getMessage();
    exit;
}

try {
    // Obtener datos del formulario
    $Nro_consulta = filter_var($_POST['Nro_consulta'], FILTER_SANITIZE_STRING);
    $PERSONA_PACIENTE = filter_var($_POST['PERSONA_PACIENTE'], FILTER_SANITIZE_STRING);
    $MEDICO = filter_var($_POST['MEDICO'], FILTER_SANITIZE_STRING);
    $HORA = filter_var($_POST['HORA'], FILTER_SANITIZE_STRING);
    $COD_DIAGNOSTICO = filter_var($_POST['COD_DIAGNOSTICO'], FILTER_SANITIZE_STRING);

    // Preparar y ejecutar consulta en la tabla CONSULTA (no USUARIO)
    $insertar = $conexion->prepare("INSERT INTO consulta(
        Nro_consulta,
        PERSONA_PACIENTE,
        MEDICO,
        HORA,
        COD_DIAGNOSTICO)
        VALUES (:A, :B, :C, :D, :E)");
        
    $insertar->bindParam(':A', $Nro_consulta);
    $insertar->bindParam(':B', $PERSONA_PACIENTE);
    $insertar->bindParam(':C', $MEDICO); // Corregí el typo de $MDEDICO a $MEDICO
    $insertar->bindParam(':D', $HORA);
    $insertar->bindParam(':E', $COD_DIAGNOSTICO);

    if ($insertar->execute()) {
        header("Location: consulta.php");
        exit;
    } else {
        throw new PDOException("Error al ejecutar la consulta");
    }

} catch (PDOException $e) {
    $error = $e->getCode();
    
    if ($error == 23000) {
        echo '<script>
            confirmar = confirm("Ese número de consulta ya existe");
            if (confirmar) {
                window.location.href = "consulta.php";
            }
        </script>';
        echo "<a href='consulta.php'>Volver</a>";
    } else {
        echo 'Error: ' . $e->getMessage();
        echo '<br>Código de error: ' . $e->getCode();
        echo "<br><a href='consulta.php'>Volver</a>";
    }
}