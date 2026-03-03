<?php
// Conexión a base de datos con PDO
try {
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Verificar si se envió el formulario y el archivo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar si se subió un archivo y no hay errores
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        // Configurar rutas
        $target_dir = "../img/";
        $nombre_archivo = basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $nombre_archivo;
        $target_file_db = $nombre_archivo; // Solo guardar el nombre del archivo en la BD

        // Verificar que es una imagen válida
        $check = getimagesize($_FILES["foto"]["tmp_name"]);
        if ($check === false) {
            die("El archivo no es una imagen válida.");
        }

        // Verificar tamaño del archivo (ej. máximo 5MB)
        if ($_FILES["foto"]["size"] > 5000000) {
            die("El archivo es demasiado grande (máximo 5MB permitido).");
        }

        // Mover el archivo a la ubicación permanente
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            try {
                // Obtener datos del formulario
                $usuario_id = filter_var($_POST['usuario_id'], FILTER_SANITIZE_STRING);
                $nombre = filter_var($_POST['NOMBRE'], FILTER_SANITIZE_STRING);
                $tipo_usuario = filter_var($_POST['TIPO_USUARIO'], FILTER_SANITIZE_STRING);
                $tipo_documento = filter_var($_POST['TIPO_DOCUMENTO'], FILTER_SANITIZE_STRING);
                $genero = filter_var($_POST['GENERO'], FILTER_SANITIZE_STRING);
                $correo = filter_var($_POST['Correo'], FILTER_SANITIZE_EMAIL);
                $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT); // Se recomienda hashear contraseñas
                $foto = $target_file_db;

                // Preparar e ejecutar la inserción
                $insertar = $conexion->prepare("INSERT INTO usuario(
                    usuario_id,
                    NOMBRE,
                    TIPO_USUARIO,
                    TIPO_DOCUMENTO,
                    GENERO,
                    Correo,
                    contrasena,
                    Foto) 
                    VALUES (:id, :nombre, :tipo_usuario, :tipo_doc, :genero, :correo, :contrasena, :foto)");

                $insertar->execute(array(
                    ':id' => $usuario_id,
                    ':nombre' => $nombre,
                    ':tipo_usuario' => $tipo_usuario,
                    ':tipo_doc' => $tipo_documento,
                    ':genero' => $genero,
                    ':correo' => $correo,
                    ':contrasena' => $contrasena,
                    ':foto' => $foto
                ));

                header("Location: Usuario.php");
                exit();
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    echo '<script>
                            if(confirm("El código del usuario ya existe. ¿Desea editarlo?")) {
                                window.location.href="Usuario.php";
                            }
                          </script>';
                } else {
                    die("Error al insertar: " . $e->getMessage());
                }
            }
        } else {
            die("Error al mover el archivo subido.");
        }
    } else {
        die("Error: Debe seleccionar una imagen válida.");
    }
} else {
    die("Acceso no permitido.");
}
?>