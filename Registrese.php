<?php
session_start();

// Configuración de la base de datos
$host = 'localhost';
$dbname = 'medicorpex'; // Cambia por el nombre de tu base de datos
$username = 'root'; // Cambia por tu usuario de base de datos
$password = ''; // Cambia por tu contraseña de base de datos

$mensaje = '';
$tipoMensaje = '';

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['usuario_logueado'])) {
    header("Location: medicorpex.php");
    exit();
}

// Crear conexión PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

try {
    // Cargar datos para los selects basados en la estructura de medicorpex
    $stmtTipoDoc = $pdo->query("SELECT CODIGO, DESCRIPCION FROM tipo_de_documento ORDER BY DESCRIPCION");
    $tiposDocumento = $stmtTipoDoc->fetchAll();
    
$stmtTipoUsuario = $pdo->query("SELECT CODIGO, DESCRIPCION FROM tipo_de_usuario WHERE CODIGO <> 'ADM' ORDER BY DESCRIPCION");
    $tiposUsuario = $stmtTipoUsuario->fetchAll();
    
    $stmtGeneros = $pdo->query("SELECT COD_GENERO, DESCRIPCION FROM genero ORDER BY DESCRIPCION");
    $generos = $stmtGeneros->fetchAll();
    
} catch(PDOException $e) {
    $mensaje = "Error al cargar los datos de la base de datos: " . $e->getMessage();
    $tipoMensaje = "error";
    
    // Inicializar arrays vacíos para evitar errores en el HTML
    $tiposDocumento = [];
    $tiposUsuario = [];
    $generos = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_POST['usuario_id'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $tipo_documento = $_POST['tipo_documento'] ?? '';
    $tipo_usuario = $_POST['tipo_usuario'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $genero = $_POST['genero'] ?? '';
    $fotoRuta = '';
    
    // Validaciones
    if (empty($usuario_id) || empty($nombre) || empty($correo) || empty($contrasena) || 
        empty($confirm_password) || empty($tipo_documento) || empty($tipo_usuario) || 
        empty($direccion) || empty($genero)) {
        $mensaje = "Por favor, complete todos los campos obligatorios.";
        $tipoMensaje = "error";
    } elseif ($contrasena !== $confirm_password) {
        $mensaje = "Las contraseñas no coinciden.";
        $tipoMensaje = "error";
    } elseif (strlen($contrasena) < 4) {
        $mensaje = "La contraseña debe tener al menos 4 caracteres.";
        $tipoMensaje = "error";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "Por favor, ingrese un correo electrónico válido.";
        $tipoMensaje = "error";
    } elseif ($tipo_usuario === 'ADM') {
        $mensaje = "No está permitido registrarse como administrador.";
        $tipoMensaje = "error";
    } elseif (!isset($_FILES['foto']) || ($_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $mensaje = "Debe subir una imagen de perfil.";
        $tipoMensaje = "error";
    } else {
        try {
            // Validar y mover la imagen subida
            $archivo = $_FILES['foto'] ?? null;
            if ($archivo) {
                $permitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                $tipoMime = mime_content_type($archivo['tmp_name']);
                if (!in_array($tipoMime, $permitidos, true)) {
                    throw new Exception('El archivo de imagen debe ser JPG, PNG, WEBP o GIF.');
                }
                // Limitar a 3MB
                if ($archivo['size'] > 3 * 1024 * 1024) {
                    throw new Exception('La imagen no debe superar los 3MB.');
                }
                // Asegurar nombre único
                $ext = pathinfo($archivo['name'], PATHINFO_EXTENSION);
                $nombreSeguro = preg_replace('/[^a-zA-Z0-9_-]/', '-', pathinfo($archivo['name'], PATHINFO_FILENAME));
                $nombreFinal = $nombreSeguro . '-' . uniqid('', true) . '.' . strtolower($ext);
                $destDir = __DIR__ . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR;
                if (!is_dir($destDir)) {
                    // Si no existe la carpeta img, intentar crearla
                    if (!mkdir($destDir, 0775, true)) {
                        throw new Exception('No fue posible crear el directorio de imágenes.');
                    }
                }
                $destino = $destDir . $nombreFinal;
                if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
                    throw new Exception('No se pudo guardar la imagen subida.');
                }
                // Ruta relativa para almacenar en BD y mostrar en el sitio
                $fotoRuta = 'img/' . $nombreFinal;
            }
            // Verificar si el ID ya existe
            $stmtVerificar = $pdo->prepare("SELECT usuario_id FROM usuario WHERE usuario_id = ?");
            $stmtVerificar->execute([$usuario_id]);
            
            if ($stmtVerificar->rowCount() > 0) {
                $mensaje = "El ID de usuario ya existe. Por favor, elija otro.";
                $tipoMensaje = "error";
            } else {
                // Verificar si el correo ya existe
                $stmtVerificarCorreo = $pdo->prepare("SELECT usuario_id FROM usuario WHERE Correo = ?");
                $stmtVerificarCorreo->execute([$correo]);
                
                if ($stmtVerificarCorreo->rowCount() > 0) {
                    $mensaje = "El correo electrónico ya está registrado. Por favor, use otro.";
                    $tipoMensaje = "error";
                } else {
                    // Insertar nuevo usuario
                    $sql = "INSERT INTO usuario (usuario_id, TIPO_DOCUMENTO, TIPO_USUARIO, NOMBRE, 
                            DIRECCION, FECHA_CREACION, GENERO, Foto, Correo, contrasena) 
                            VALUES (?, ?, ?, ?, ?, CURDATE(), ?, ?, ?, ?)";
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        $usuario_id, 
                        $tipo_documento,
                        $tipo_usuario, 
                        $nombre, 
                        $direccion,
                        $genero,
                        $fotoRuta ?: 'img/default.jpeg',
                        $correo,
                        $contrasena
                    ]);
                    
                    // Iniciar sesión automáticamente y redirigir a la página principal
                    $_SESSION['id'] = $usuario_id;
                    $_SESSION['usuario'] = $nombre;
                    $_SESSION['tipo_persona'] = $tipo_usuario;
                    $_SESSION['Correo'] = $correo;
                    $_SESSION['DIRECCION'] = $direccion;
                    $_SESSION['Foto'] = $fotoRuta ?: 'img/default.jpeg';
                    $_SESSION['bienvenida'] = true;

                    header("Location: pag_principal.php");
                    exit();
                }
            }
        } catch(PDOException $e) {
            $mensaje = "Error al registrar usuario: " . $e->getMessage();
            $tipoMensaje = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - MediCorpex</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #0B6E4F, #2E8B57, #50C878, #FFC0CB);
            margin: 0;
            padding: 0;
            text-align: center;
        }
        
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        
        .auth-card {
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 600px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .auth-header h1 {
            color: #FFC0CB;
            margin-bottom: 10px;
            font-size: 2.5rem;
        }
        
        .auth-header .logo {
            color: #50C878;
            font-size: 1.2rem;
            margin-bottom: 20px;
            font-weight: bold;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        
        .form-col {
            flex: 1;
            padding: 0 10px;
            min-width: 250px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #FFC0CB;
            font-weight: bold;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border: 2px solid #50C878;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #FFC0CB;
            box-shadow: 0 0 15px rgba(255, 192, 203, 0.5);
        }
        
        .form-group select option {
            background-color: #333;
            color: white;
        }
        
        .btn-auth {
            width: 100%;
            padding: 15px;
            background: linear-gradient(to right, #50C878, #FFC0CB);
            color: black;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
            margin: 20px 0;
        }
        
        .btn-auth:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 192, 203, 0.4);
        }
        
        .auth-links {
            text-align: center;
            margin-top: 20px;
        }
        
        .auth-links a {
            color: #50C878;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .auth-links a:hover {
            color: #FFC0CB;
        }
        
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }
        
        .success {
            background-color: rgba(76, 175, 80, 0.2);
            color: #4CAF50;
            border: 1px solid #4CAF50;
        }
        
        .error {
            background-color: rgba(244, 67, 54, 0.2);
            color: #F44336;
            border: 1px solid #F44336;
        }
        
        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            color: #FFC0CB;
            text-decoration: none;
            font-size: 18px;
            transition: color 0.3s ease;
        }
        
        .back-link:hover {
            color: #50C878;
        }
        
        .required {
            color: #F44336;
        }
        
        .medical-icon {
            color: #50C878;
        }
        
        ::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>
    <a href="pag_principal.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Volver a la Página Principal
    </a>
    
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo">
                    <i class="fas fa-user-md medical-icon"></i> MediCorpex
                </div>
                <h1>Registro de Usuario</h1>
                <p style="color: #fff; margin: 0;">Sistema de Gestión Médica y Farmacéutica</p>
            </div>
            
            <?php if (!empty($mensaje)): ?>
                <div class="message <?php echo $tipoMensaje; ?>">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="usuario_id">
                                <i class="fas fa-id-card"></i> ID de Usuario <span class="required">*</span>
                            </label>
                            <input type="text" name="usuario_id" id="usuario_id" required
                                   value="<?php echo isset($usuario_id) ? htmlspecialchars($usuario_id) : ''; ?>"
                                   placeholder="Ej: 1234567890">
                        </div>
                    </div>
                    
                    <div class="form-col">
                        <div class="form-group">
                            <label for="nombre">
                                <i class="fas fa-user"></i> Nombre Completo <span class="required">*</span>
                            </label>
                            <input type="text" name="nombre" id="nombre" required maxlength="50"
                                   value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>"
                                   placeholder="Ej: Juan Pérez García">
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="correo">
                                <i class="fas fa-envelope"></i> Correo Electrónico <span class="required">*</span>
                            </label>
                            <input type="email" name="correo" id="correo" required maxlength="100"
                                   value="<?php echo isset($correo) ? htmlspecialchars($correo) : ''; ?>"
                                   placeholder="usuario@ejemplo.com">
                        </div>
                    </div>
                    
                    <div class="form-col">
                        <div class="form-group">
                            <label for="direccion">
                                <i class="fas fa-map-marker-alt"></i> Dirección <span class="required">*</span>
                            </label>
                            <input type="text" name="direccion" id="direccion" required maxlength="50"
                                   value="<?php echo isset($direccion) ? htmlspecialchars($direccion) : ''; ?>"
                                   placeholder="Ej: Calle 123 #45-67">
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="contrasena">
                                <i class="fas fa-lock"></i> Contraseña <span class="required">*</span>
                            </label>
                            <input type="password" name="contrasena" id="contrasena" required
                                   placeholder="Mínimo 4 caracteres">
                        </div>
                    </div>
                    
                    <div class="form-col">
                        <div class="form-group">
                            <label for="confirm_password">
                                <i class="fas fa-lock"></i> Confirmar Contraseña <span class="required">*</span>
                            </label>
                            <input type="password" name="confirm_password" id="confirm_password" required
                                   placeholder="Repita la contraseña">
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="tipo_documento">
                                <i class="fas fa-id-badge"></i> Tipo de Documento <span class="required">*</span>
                            </label>
                            <select name="tipo_documento" id="tipo_documento" required>
                                <option value="">Seleccione tipo de documento</option>
                                <?php foreach ($tiposDocumento as $tipo): ?>
                                    <option value="<?php echo htmlspecialchars($tipo['CODIGO']); ?>"
                                        <?php echo (isset($tipo_documento) && $tipo_documento == $tipo['CODIGO']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($tipo['DESCRIPCION']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-col">
                        <div class="form-group">
                            <label for="tipo_usuario">
                                <i class="fas fa-user-tag"></i> Tipo de Usuario <span class="required">*</span>
                            </label>
                            <select name="tipo_usuario" id="tipo_usuario" required>
                                <option value="">Seleccione tipo de usuario</option>
                                <?php foreach ($tiposUsuario as $tipo): ?>
                                    <option value="<?php echo htmlspecialchars($tipo['CODIGO']); ?>"
                                        <?php echo (isset($tipo_usuario) && $tipo_usuario == $tipo['CODIGO']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($tipo['DESCRIPCION']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="genero">
                                <i class="fas fa-venus-mars"></i> Género <span class="required">*</span>
                            </label>
                            <select name="genero" id="genero" required>
                                <option value="">Seleccione un género</option>
                                <?php foreach ($generos as $gen): ?>
                                    <option value="<?php echo htmlspecialchars($gen['COD_GENERO']); ?>"
                                        <?php echo (isset($genero) && $genero == $gen['COD_GENERO']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($gen['DESCRIPCION']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-col">
                        <!-- Espacio para mantener el diseño balanceado -->
                        <div class="form-group">
                            <label>&nbsp;</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="foto">
                                <i class="fas fa-image"></i> Foto de perfil <span class="required">*</span>
                            </label>
                            <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp,image/gif" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-auth">
                    <i class="fas fa-user-plus"></i> Registrar Usuario
                </button>
            </form>
            
            <div class="auth-links">
                <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
            </div>
        </div>
    </div>
</body>
</html>