<?php
require_once 'C:\xampp\htdocs\conexion.php';

// Verificar si se recibió un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: Producto.php");
    exit();
}

$id_producto = $_GET['id'];

// Obtener los datos del producto
$sql = "SELECT * FROM Producto WHERE ID_PRODUCTO = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_producto);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    header("Location: Producto.php");
    exit();
}

$producto = $resultado->fetch_assoc();

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $foto_actual = $producto['foto'];
    $nueva_foto = $foto_actual;
    
    // Manejar la subida de archivo
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $directorio_destino = 'rutas_fotos/';
        $nombre_archivo = basename($_FILES['foto']['name']);
        $ruta_completa = $directorio_destino . $nombre_archivo;
        
        // Verificar si es una imagen
        $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        if (in_array($_FILES['foto']['type'], $tipos_permitidos)) {
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_completa)) {
                $nueva_foto = $ruta_completa;
            }
        }
    }
    
    // Actualizar el producto
    $sql_update = "UPDATE Producto SET NOMBRE = ?, PRECIO = ?, foto = ? WHERE ID_PRODUCTO = ?";
    $stmt_update = $conexion->prepare($sql_update);
    $stmt_update->bind_param("sdsi", $nombre, $precio, $nueva_foto, $id_producto);
    
    if ($stmt_update->execute()) {
        header("Location: Producto.php?mensaje=actualizado");
        exit();
    } else {
        $error = "Error al actualizar el producto.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto - MediCorpEx</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap y fuente -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #0B6E4F, #2E8B57, #50C878, #FFC0CB);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        
        header {
            background: rgba(0, 0, 0, 0.8);
            color: #FFC0CB;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }
        
        .logo-link {
            color: #FFC0CB;
            text-decoration: none;
        }
        
        .logo-link:hover {
            color: #ffffff;
        }
        
        main {
            margin-top: 100px;
            padding: 20px;
        }
        
        .form-container {
            background: rgba(0, 0, 0, 0.8);
            border-radius: 15px;
            padding: 30px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.5);
        }
        
        .form-title {
            color: #FFC0CB;
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }
        
        .form-label {
            color: white;
            font-weight: 500;
        }
        
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 10px;
        }
        
        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #FFC0CB;
            box-shadow: 0 0 10px rgba(255, 192, 203, 0.3);
            color: white;
        }
        
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .btn-primary {
            background: linear-gradient(to right, #50C878, #2E8B57);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(to right, #2E8B57, #0B6E4F);
            transform: scale(1.05);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: scale(1.05);
        }
        
        .current-image {
            max-width: 100px;
            max-height: 100px;
            border-radius: 10px;
            border: 2px solid #FFC0CB;
        }
        
        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid #dc3545;
            color: #dc3545;
            border-radius: 10px;
        }
        
        .text-center {
            text-align: center;
        }
        
        .mb-3 {
            margin-bottom: 1rem;
        }
        
        .mt-3 {
            margin-top: 1rem;
        }
        
        .d-flex {
            display: flex;
        }
        
        .justify-content-between {
            justify-content: space-between;
        }
        
        .gap-2 {
            gap: 0.5rem;
        }
    </style>
</head>

<body>
    <header>
        <a href="Producto.php" class="logo-link">
            <h1 style="margin: 0;">MediCorpEx</h1>
        </a>
        <div class="nav-buttons">
            <button class="btn">Inicio</button>
            <button class="btn">Productos</button>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="form-container">
                <h2 class="form-title">Editar Producto</h2>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Producto</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?php echo htmlspecialchars($producto['NOMBRE']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" id="precio" name="precio" 
                               value="<?php echo $producto['PRECIO']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto del Producto</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        
                        <?php if (!empty($producto['foto'])): ?>
                            <div class="mt-3">
                                <label class="form-label">Imagen actual:</label><br>
                                <img src="<?php echo htmlspecialchars($producto['foto']); ?>" 
                                     alt="Imagen actual" class="current-image">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="d-flex justify-content-between gap-2">
                        <a href="Producto.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>

<?php
if (isset($conexion)) {
    $conexion->close();
}
?>