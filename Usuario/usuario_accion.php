<?php
// Configuración de conexión más robusta
try {
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;charset=utf8', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_PERSISTENT => true,
        PDO::ATTR_TIMEOUT => 60
    ]);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Verificar método POST y campos requeridos
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Acceso no permitido.");
}

// Lista de campos obligatorios
$camposRequeridos = ['usuario_id', 'NOMBRE', 'TIPO_USUARIO', 'TIPO_DOCUMENTO', 'GENERO', 'Foto'];
$camposFaltantes = array_diff($camposRequeridos, array_keys($_POST));

// Verificar campos faltantes (excepto Foto que viene en $_FILES)
unset($camposFaltantes[array_search('Foto', $camposFaltantes)]);
if (!empty($camposFaltantes)) {
    die("Faltan los siguientes campos requeridos: " . implode(', ', $camposFaltantes));
}

// Verificar archivo subido
if (!isset($_FILES['Foto']) || $_FILES['Foto']['error'] !== UPLOAD_ERR_OK) {
    die("Debe seleccionar una imagen válida.");
}

// Procesamiento de la imagen
$target_dir = "../img/";
$nombreArchivo = basename($_FILES["Foto"]["name"]);
$target_file = $target_dir . $nombreArchivo;
$target_file_db = $nombreArchivo; // Solo guardar el nombre del archivo en la BD

// Validar que es una imagen
$check = getimagesize($_FILES["Foto"]["tmp_name"]);
if ($check === false) {
    die("El archivo no es una imagen válida.");
}

// Validar tamaño (5MB máximo)
if ($_FILES["Foto"]["size"] > 5000000) {
    die("El archivo es demasiado grande (máximo 5MB permitido).");
}

// Mover el archivo
if (!move_uploaded_file($_FILES["Foto"]["tmp_name"], $target_file)) {
    die("Error al mover el archivo subido.");
}

try {
    // Obtener y sanitizar datos
    $datos = [
        ':usuario_id' => filter_var($_POST['usuario_id'], FILTER_SANITIZE_STRING),
        ':nombre' => filter_var($_POST['NOMBRE'], FILTER_SANITIZE_STRING),
        ':tipo_usuario' => filter_var($_POST['TIPO_USUARIO'], FILTER_SANITIZE_STRING),
        ':tipo_documento' => filter_var($_POST['TIPO_DOCUMENTO'], FILTER_SANITIZE_STRING),
        ':genero' => filter_var($_POST['GENERO'], FILTER_SANITIZE_STRING),
        ':foto' => $target_file_db
    ];

    // Insertar en base de datos
    $sql = "INSERT INTO usuario(
                usuario_id,
                NOMBRE,
                TIPO_USUARIO,
                TIPO_DOCUMENTO,
                GENERO,
                Foto) 
            VALUES (
                :usuario_id,
                :nombre,
                :tipo_usuario,
                :tipo_documento,
                :genero,
                :foto)";
    
    $stmt = $conexion->prepare($sql);
    $stmt->execute($datos);
    
    header("Location: Usuario.php");
    exit;

} catch (PDOException $e) {
    // Manejo específico de error de duplicado
    if ($e->getCode() == '23000') {
        echo '<script>
                if(confirm("El código de usuario ya existe. ¿Desea volver al formulario?")) {
                    window.location.href = "Usuario.php";
                }
              </script>';
    } else {
        // Mostrar error técnico (solo en desarrollo)
        die("Error de base de datos: " . $e->getMessage());
    }
}
?>