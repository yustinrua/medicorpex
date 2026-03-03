<?php
$host = 'localhost';
$dbname = 'medicorpex';
$user = 'root';
$password = '';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

$cod_consulta = $_GET['id'];

try {
    // Obtener los datos actuales del registro
    $stmt = $conexion->prepare("
        SELECT cp.cod_consulta, cp.cod_producto, p.NOMBRE AS nombre_producto
        FROM consulta_producto cp
        JOIN producto p ON cp.cod_producto = p.ID_PRODUCTO
        WHERE cp.cod_consulta = :cod_consulta
    ");
    $stmt->bindParam(':cod_consulta', $cod_consulta);
    $stmt->execute();
    
    $registro = $stmt->fetch();
    
    if (!$registro) {
        echo "<script>alert('Registro no encontrado'); window.location.href='consulta_producto.php';</script>";
        exit;
    }
    
    // Obtener lista de productos para el select
    $productos_stmt = $conexion->prepare("SELECT ID_PRODUCTO, NOMBRE FROM producto ORDER BY NOMBRE");
    $productos_stmt->execute();
    $productos = $productos_stmt->fetchAll();
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $nuevo_cod_producto = filter_var($_POST['cod_producto'], FILTER_SANITIZE_STRING);
        
        // Actualizar el registro
        $update_stmt = $conexion->prepare("
            UPDATE consulta_producto 
            SET cod_producto = :cod_producto 
            WHERE cod_consulta = :cod_consulta
        ");
        
        $update_stmt->bindParam(':cod_producto', $nuevo_cod_producto);
        $update_stmt->bindParam(':cod_consulta', $cod_consulta);
        
        if ($update_stmt->execute()) {
            echo "<script>
                alert('Registro actualizado exitosamente');
                window.location.href = 'consulta_producto.php';
            </script>";
            exit;
        } else {
            throw new PDOException("Error al actualizar el registro");
        }
        
    } catch (PDOException $e) {
        $error_mensaje = "Error al actualizar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Consulta Producto - MediCorpEx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #0B6E4F, #2E8B57, #50C878, #FFC0CB);
            color: white;
        }

        header {
            background: rgba(0, 0, 0, 0.8);
            padding: 15px 20px;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        header h1 {
            margin: 0 auto;
            color: #FFC0CB;
        }

        .nav-buttons a {
            text-decoration: none;
            background-color: #FFC0CB;
            color: black;
            padding: 6px 12px;
            border-radius: 25px;
            margin-right: 10px;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.2s;
        }

        .nav-buttons a:hover {
            background-color: #50C878;
            color: white;
            transform: scale(1.05);
        }

        main {
            padding: 100px 20px 60px 20px;
        }

        form {
            background-color: rgba(0,0,0,0.85);
            border: 1px solid #CCC;
            padding: 30px;
            max-width: 500px;
            margin: auto;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.4);
        }

        .form-title {
            text-align: center;
            color: #FFC0CB;
            margin-bottom: 25px;
            font-size: 1.5rem;
            font-weight: bold;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #FFC0CB;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border: none;
            border-radius: 10px;
            box-sizing: border-box;
            background-color: white;
            color: black;
        }

        input[readonly] {
            background-color: #f0f0f0;
            color: #666;
        }

        input[type="submit"], .btn-cancelar {
            margin-top: 25px;
            background-color: #FFC0CB;
            color: black;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            margin-right: 10px;
        }

        input[type="submit"]:hover, .btn-cancelar:hover {
            background-color: #50C878;
            color: white;
            transform: scale(1.05);
        }

        .btn-cancelar {
            background-color: #dc3545;
            color: white;
        }

        .btn-cancelar:hover {
            background-color: #c82333;
            color: white;
        }

        .error-message {
            background-color: rgba(220, 53, 69, 0.8);
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }

        .info-box {
            background-color: rgba(23, 162, 184, 0.8);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        footer {
            background-color: rgba(0,0,0,0.8);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 100px;
        }
    </style>
</head>

<body>
    <header>
        <div class="nav-buttons">
            <a href="consulta_producto.php">Regresar</a>
            <a href="../medicorpex.php">Inicio</a>
        </div>
        <h1>MediCorpEx</h1>
    </header>

    <main>
        <form method="POST">
            <div class="form-title">Editar Consulta-Producto</div>
            
            <?php if (isset($error_mensaje)): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error_mensaje); ?>
                </div>
            <?php endif; ?>

            <div class="info-box">
                <strong>Información actual:</strong><br>
                Consulta: <?php echo htmlspecialchars($registro['cod_consulta']); ?><br>
                Producto actual: <?php echo htmlspecialchars($registro['nombre_producto']); ?>
            </div>

            <label for="cod_consulta">Código de Consulta:</label>
            <input type="text" id="cod_consulta" name="cod_consulta" 
                   value="<?php echo htmlspecialchars($registro['cod_consulta']); ?>" 
                   readonly>

            <label for="cod_producto">Seleccionar Producto:</label>
            <select id="cod_producto" name="cod_producto" required>
                <option value="">-- Seleccione un producto --</option>
                <?php foreach ($productos as $producto): ?>
                    <option value="<?php echo htmlspecialchars($producto['ID_PRODUCTO']); ?>"
                            <?php echo ($producto['ID_PRODUCTO'] == $registro['cod_producto']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($producto['ID_PRODUCTO'] . ' - ' . $producto['NOMBRE']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div style="margin-top: 25px;">
                <input type="submit" value="Actualizar">
                <a href="consulta_producto.php" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </main>

    <footer>
        <p>© 2025 MediCorpEx - Todos los derechos reservados</p>
    </footer>
</body>
</html>