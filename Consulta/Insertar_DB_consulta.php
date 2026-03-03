<?php
// Conexión a la base de datos con PDO
try {
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', '');
} catch (PDOException $e) {
    echo "Fallo la conexión: " . $e->getMessage();
    exit;
}

// Verifica que el formulario haya sido enviado correctamente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Obtener datos del formulario
        $nro_consulta = filter_var($_POST['Nro_consulta']);
        $paciente = filter_var($_POST['PERSONA_PACIENTE']);
        $medico = filter_var($_POST['MEDICO']);
        $hora = filter_var($_POST['HORA']);
        $diagnostico = filter_var($_POST['COD_DIAGNOSTICO']);

        // Preparar consulta UPDATE
        $actualizar = $conexion->prepare("UPDATE consulta SET
            PERSONA_PACIENTE = :paciente,
            MEDICO = :medico,
            HORA = :hora,
            COD_DIAGNOSTICO = :diagnostico
            WHERE Nro_consulta = :nro");

        // Enlazar parámetros
        $actualizar->bindParam(':paciente', $paciente);
        $actualizar->bindParam(':medico', $medico);
        $actualizar->bindParam(':hora', $hora);
        $actualizar->bindParam(':diagnostico', $diagnostico);
        $actualizar->bindParam(':nro', $nro_consulta);

        // Ejecutar
        $actualizar->execute();

        // Redirección
        header("Location: consulta.php");

    } catch (PDOException $e) {
        $error = $e->getCode();
        if ($error == 23000) {
            echo '<script>
                    confirmar = confirm("Ese número de consulta ya está registrado.");
                    if (confirmar)
                        window.location.href = "consulta.php";
                  </script>';
            echo "<a href='consulta.php'>Volver</a>";
        } else {
            echo "Error: " . $e->getMessage();
            echo "<br>Código: " . $e->getCode();
            echo "<br><a href='consulta.php'>Volver</a>";
        }
    }

} else {
    echo "Formulario no enviado correctamente.";
}
?>
