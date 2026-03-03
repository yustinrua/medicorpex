<?php
session_start();
require_once 'C:\xampp\htdocs\conexion.php';


if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$paciente_id = $_SESSION['id'];
$medico_id = filter_var($_POST['medico'], FILTER_SANITIZE_STRING);
$fecha = filter_var($_POST['fecha'], FILTER_SANITIZE_STRING);
$hora = filter_var($_POST['hora'], FILTER_SANITIZE_STRING);
$motivo = filter_var($_POST['motivo'], FILTER_SANITIZE_STRING);
$fecha_limpia = str_replace("-", "", $fecha);
$nro_consulta = $paciente_id . "_" . $medico_id . "_" . $fecha_limpia;

// Usar prepared statements para prevenir SQL injection
$stmt = mysqli_prepare($conexion, "INSERT INTO consulta (Nro_consulta, MEDICO, PERSONA_PACIENTE, FECHA, HORA, MOTIVO) VALUES (?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssssss", $nro_consulta, $medico_id, $paciente_id, $fecha, $hora, $motivo);

if (mysqli_stmt_execute($stmt)) {
    // Obtener nombres usando prepared statements
    $stmt_medico = mysqli_prepare($conexion, "SELECT NOMBRE FROM usuario WHERE usuario_id = ?");
    mysqli_stmt_bind_param($stmt_medico, "s", $medico_id);
    mysqli_stmt_execute($stmt_medico);
    $result_medico = mysqli_stmt_get_result($stmt_medico);
    $nombre_medico = mysqli_fetch_assoc($result_medico)['NOMBRE'];

    $stmt_paciente = mysqli_prepare($conexion, "SELECT NOMBRE FROM usuario WHERE usuario_id = ?");
    mysqli_stmt_bind_param($stmt_paciente, "s", $paciente_id);
    mysqli_stmt_execute($stmt_paciente);
    $result_paciente = mysqli_stmt_get_result($stmt_paciente);
    $nombre_paciente = mysqli_fetch_assoc($result_paciente)['NOMBRE'];

    // Mostrar página con SweetAlert incluido
    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Cita Agendada</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
    <script>
        Swal.fire({
            title: '¡Cita agendada!',
            html: 'Hola <b>$nombre_paciente</b>, tu cita con <b>Dr. $nombre_medico</b> ha sido programada para el <b>$fecha</b> a las <b>$hora</b>.',
            icon: 'success',
            confirmButtonText: 'Listo',
            backdrop: true,
            allowOutsideClick: false
        }).then(() => {
            window.location.href = '../pag_principal.php';
        });
    </script>
    </body>
    </html>
    ";
} else {
    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Error</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
    <script>
        Swal.fire({
            title: 'Error al agendar la cita',
            text: '" . mysqli_error($conexion) . "',
            icon: 'error',
            confirmButtonText: 'Volver'
        }).then(() => {
            window.history.back();
        });
    </script>
    </body>
    </html>
    ";
}
?>
