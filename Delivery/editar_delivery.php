<?php
require_once 'conexion.php';

// Verificar si se recibió el ID
if (!isset($_GET['id'])) {
    header("Location: Delivery.php");
    exit;
}

$nro_factura = $_GET['id'];

try {
    // Obtener los datos actuales del registro usando MySQLi
    $sql = "
        SELECT d.NRO_FACTURA, 
               d.COD_CLIENTE, 
               d.FECHA_RECOLECCION, 
               d.FECHA_ENTREGA,
               u.NOMBRE AS nombre_cliente
        FROM delivery d
        JOIN usuario u ON d.COD_CLIENTE = u.usuario_id
        WHERE d.NRO_FACTURA = '" . mysqli_real_escape_string($conexion, $nro_factura) . "'
    ";
    
    $resultado = $conexion->query($sql);
    
    if (!$resultado || $resultado->num_rows == 0) {
        echo "<script>alert('Registro no encontrado'); window.location.href='Delivery.php';</script>";
        exit;
    }
    
    $registro = $resultado->fetch_assoc();
    
    // Obtener lista de usuarios para el select
    $usuarios_sql = "SELECT usuario_id, NOMBRE FROM usuario ORDER BY NOMBRE";
    $usuarios_resultado = $conexion->query($usuarios_sql);
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    exit;
}

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $nuevo_cod_cliente = mysqli_real_escape_string($conexion, $_POST['cod_cliente']);
        $nueva_fecha_recoleccion = mysqli_real_escape_string($conexion, $_POST['fecha_recoleccion']);
        $nueva_fecha_entrega = mysqli_real_escape_string($conexion, $_POST['fecha_entrega']);
        $nro_factura_escaped = mysqli_real_escape_string($conexion, $nro_factura);
        
        // Validar fechas
        if (strtotime($nueva_fecha_entrega) < strtotime($nueva_fecha_recoleccion)) {
            throw new Exception("La fecha de entrega no puede ser anterior a la fecha de recolección");
        }
        
        // Actualizar el registro
        $update_sql = "
            UPDATE delivery 
            SET COD_CLIENTE = '$nuevo_cod_cliente',
                FECHA_RECOLECCION = '$nueva_fecha_recoleccion',
                FECHA_ENTREGA = '$nueva_fecha_entrega'
            WHERE NRO_FACTURA = '$nro_factura_escaped'
        ";
        
        if ($conexion->query($update_sql)) {
            echo "<script>
                alert('Registro actualizado exitosamente');
                window.location.href = 'Delivery.php';
            </script>";
            exit;
        } else {
            throw new Exception("Error al actualizar el registro: " . $conexion->error);
        }
        
    } catch (Exception $e) {
        $error_mensaje = "Error al actualizar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Delivery - MediCorpEx</title>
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
            max-width: 600px;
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
            padding: 10px 20px;
            border-radius: 10px;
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

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-col {
            flex: 1;
        }

        footer {
            background-color: rgba(0,0,0,0.8);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 100px;
        }

        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="nav-buttons">
            <a href="Delivery.php">Regresar</a>
            <a href="../medicorpex.php">Inicio</a>
        </div>
        <h1>MediCorpEx</h1>
    </header>

    <main>
        <form method="POST">
            <div class="form-title">Editar Delivery</div>
            
            <?php if (isset($error_mensaje)): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error_mensaje); ?>
                </div>
            <?php endif; ?>

            <div class="info-box">
                <strong>Información actual:</strong><br>
                N° Factura: <?php echo htmlspecialchars($registro['NRO_FACTURA']); ?><br>
                Cliente actual: <?php echo htmlspecialchars($registro['nombre_cliente']); ?><br>
                Fecha recolección: <?php echo htmlspecialchars($registro['FECHA_RECOLECCION']); ?><br>
                Fecha entrega: <?php echo htmlspecialchars($registro['FECHA_ENTREGA']); ?>
            </div>

            <label for="nro_factura">N° Factura:</label>
            <input type="text" id="nro_factura" name="nro_factura" 
                   value="<?php echo htmlspecialchars($registro['NRO_FACTURA']); ?>" 
                   readonly>

            <label for="cod_cliente">Seleccionar Cliente:</label>
            <select id="cod_cliente" name="cod_cliente" required>
                <option value="">-- Seleccione un cliente --</option>
                <?php 
                if ($usuarios_resultado && $usuarios_resultado->num_rows > 0) {
                    while ($usuario = $usuarios_resultado->fetch_assoc()) {
                        $selected = ($usuario['usuario_id'] == $registro['COD_CLIENTE']) ? 'selected' : '';
                        echo "<option value='" . htmlspecialchars($usuario['usuario_id']) . "' $selected>";
                        echo htmlspecialchars($usuario['usuario_id'] . ' - ' . $usuario['NOMBRE']);
                        echo "</option>";
                    }
                }
                ?>
            </select>

            <div class="form-row">
                <div class="form-col">
                    <label for="fecha_recoleccion">Fecha de Recolección:</label>
                    <input type="date" id="fecha_recoleccion" name="fecha_recoleccion" 
                           value="<?php echo htmlspecialchars($registro['FECHA_RECOLECCION']); ?>" 
                           required>
                </div>
                <div class="form-col">
                    <label for="fecha_entrega">Fecha de Entrega:</label>
                    <input type="date" id="fecha_entrega" name="fecha_entrega" 
                           value="<?php echo htmlspecialchars($registro['FECHA_ENTREGA']); ?>" 
                           required>
                </div>
            </div>

            <div style="margin-top: 25px; text-align: center;">
                <input type="submit" value="Actualizar Delivery">
                <a href="Delivery.php" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </main>

    <footer>
        <p>© 2025 MediCorpEx - Todos los derechos reservados</p>
    </footer>

    <script>
        // Validación de fechas en el frontend
        document.getElementById('fecha_recoleccion').addEventListener('change', validarFechas);
        document.getElementById('fecha_entrega').addEventListener('change', validarFechas);
        
        function validarFechas() {
            const fechaRecoleccion = document.getElementById('fecha_recoleccion').value;
            const fechaEntrega = document.getElementById('fecha_entrega').value;
            
            if (fechaRecoleccion && fechaEntrega) {
                if (new Date(fechaEntrega) < new Date(fechaRecoleccion)) {
                    alert('La fecha de entrega no puede ser anterior a la fecha de recolección');
                    document.getElementById('fecha_entrega').value = '';
                }
            }
        }
    </script>
</body>
</html>