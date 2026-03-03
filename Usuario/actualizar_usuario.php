<?php
// Conexión a base de datos con PDO
try {
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Verificar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Obtener datos del formulario
        $usuario_id = filter_var($_POST['usuario_id'], FILTER_SANITIZE_STRING);
        $nombre = filter_var($_POST['NOMBRE'], FILTER_SANITIZE_STRING);
        $tipo_usuario = filter_var($_POST['TIPO_USUARIO'], FILTER_SANITIZE_STRING);
        $tipo_documento = filter_var($_POST['TIPO_DOCUMENTO'], FILTER_SANITIZE_STRING);
        $genero = filter_var($_POST['GENERO'], FILTER_SANITIZE_STRING);
        $direccion = filter_var($_POST['DIRECCION'], FILTER_SANITIZE_STRING);
        $fecha_creacion = filter_var($_POST['FECHA_CREACION'], FILTER_SANITIZE_STRING);
        $correo = filter_var($_POST['Correo'], FILTER_SANITIZE_EMAIL);
        $contrasena = $_POST['contrasena']; // No hashear si no se cambió
        
        // Verificar si se subió una nueva foto
        $foto_actualizada = false;
        $target_file_db = null;
        
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            // Configurar rutas
            $target_dir = "../img/";
            $nombre_archivo = basename($_FILES["foto"]["name"]);
            $target_file = $target_dir . $nombre_archivo;
            $target_file_db = $nombre_archivo;

            // Verificar que es una imagen válida
            $check = getimagesize($_FILES["foto"]["tmp_name"]);
            if ($check === false) {
                die("El archivo no es una imagen válida.");
            }

            // Verificar tamaño del archivo (máximo 5MB)
            if ($_FILES["foto"]["size"] > 5000000) {
                die("El archivo es demasiado grande (máximo 5MB permitido).");
            }

            // Mover el archivo a la ubicación permanente
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                $foto_actualizada = true;
            } else {
                die("Error al mover el archivo subido.");
            }
        }

        // Preparar la consulta de actualización
        if ($foto_actualizada) {
            $sql = "UPDATE usuario SET 
                    NOMBRE = :nombre,
                    TIPO_USUARIO = :tipo_usuario,
                    TIPO_DOCUMENTO = :tipo_documento,
                    GENERO = :genero,
                    DIRECCION = :direccion,
                    FECHA_CREACION = :fecha_creacion,
                    Correo = :correo,
                    contrasena = :contrasena,
                    Foto = :foto
                    WHERE usuario_id = :usuario_id";
        } else {
            $sql = "UPDATE usuario SET 
                    NOMBRE = :nombre,
                    TIPO_USUARIO = :tipo_usuario,
                    TIPO_DOCUMENTO = :tipo_documento,
                    GENERO = :genero,
                    DIRECCION = :direccion,
                    FECHA_CREACION = :fecha_creacion,
                    Correo = :correo,
                    contrasena = :contrasena
                    WHERE usuario_id = :usuario_id";
        }

        $stmt = $conexion->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':tipo_usuario', $tipo_usuario);
        $stmt->bindParam(':tipo_documento', $tipo_documento);
        $stmt->bindParam(':genero', $genero);
        $stmt->bindParam(':direccion', $direccion);
        $stmt->bindParam(':fecha_creacion', $fecha_creacion);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':contrasena', $contrasena);
        
        if ($foto_actualizada) {
            $stmt->bindParam(':foto', $target_file_db);
        }

        $stmt->execute();

        header("Location: Usuario.php");
        exit();

    } catch (PDOException $e) {
        echo "Error al actualizar: " . $e->getMessage();
        echo "<br><a href='Usuario.php'>Volver</a>";
    }
} else {
    die("Acceso no permitido.");
}
?>
