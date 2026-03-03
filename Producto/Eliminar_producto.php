<?php
require_once 'C:\xampp\htdocs\conexion.php';

$mensaje = '';
$tipo_mensaje = '';

// Verificar si se recibió un ID de producto para eliminar
if (isset($_GET['id'])) {
    $id_producto = $_GET['id'];
    
    // Obtener los datos del producto antes de eliminarlo
    $sql_producto = "SELECT ID_PRODUCTO, NOMBRE, PRECIO, foto FROM producto WHERE ID_PRODUCTO = ?";
    $stmt = $conexion->prepare($sql_producto);
    $stmt->bind_param("s", $id_producto);
    $stmt->execute();
    $resultado_producto = $stmt->get_result();
    
    if ($resultado_producto->num_rows > 0) {
        $producto = $resultado_producto->fetch_assoc();
    } else {
        $mensaje = "Producto no encontrado.";
        $tipo_mensaje = "error";
    }
}

// Procesar la eliminación cuando se confirme
if (isset($_POST['confirmar_eliminar'])) {
    $id_producto = $_POST['id_producto'];
    
    // Iniciar transacción
    $conexion->begin_transaction();
    
    try {
        // Eliminar registros relacionados primero
        
        // Eliminar de factura_detalle
        $sql_detalle = "DELETE FROM factura_detalle WHERE ID_PRODUCTO = ?";
        $stmt_detalle = $conexion->prepare($sql_detalle);
        $stmt_detalle->bind_param("s", $id_producto);
        $stmt_detalle->execute();
        
        // Eliminar de detalles_delivery
        $sql_delivery = "DELETE FROM detalles_delivery WHERE ID_PRODUCTO = ?";
        $stmt_delivery = $conexion->prepare($sql_delivery);
        $stmt_delivery->bind_param("s", $id_producto);
        $stmt_delivery->execute();
        
        // Eliminar de consulta_producto
        $sql_consulta = "DELETE FROM consulta_producto WHERE cod_producto = ?";
        $stmt_consulta = $conexion->prepare($sql_consulta);
        $stmt_consulta->bind_param("s", $id_producto);
        $stmt_consulta->execute();
        
        // Eliminar de empresa_producto
        $sql_empresa = "DELETE FROM empresa_producto WHERE ID_PRODUCTO = ?";
        $stmt_empresa = $conexion->prepare($sql_empresa);
        $stmt_empresa->bind_param("s", $id_producto);
        $stmt_empresa->execute();
        
        // Finalmente eliminar el producto
        $sql_producto = "DELETE FROM producto WHERE ID_PRODUCTO = ?";
        $stmt_producto = $conexion->prepare($sql_producto);
        $stmt_producto->bind_param("s", $id_producto);
        
        if ($stmt_producto->execute()) {
            $conexion->commit();
            $mensaje = "Producto eliminado exitosamente.";
            $tipo_mensaje = "success";
            
            // Limpiar la variable producto para que no se muestre el formulario
            unset($producto);
        } else {
            throw new Exception("Error al eliminar el producto.");
        }
        
    } catch (Exception $e) {
        $conexion->rollback();
        $mensaje = "Error al eliminar el producto: " . $e->getMessage();
        $tipo_mensaje = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Producto - MediCorpEx</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap y fuente -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        /* Estilos generales */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #0B6E4F, #2E8B57, #50C878, #FFC0CB);
            margin: 0;
            padding: 0;
            text-align: center;
        }
        
        /* Estilos del encabezado */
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
        }
        
        /* Estilos del contenedor principal para bajar la tabla */
        main {
            margin-top: 100px; /* Se aumentó la distancia para bajar la tabla */
        }
        
        /* Estilos de la tabla */
        .table {
            background: rgba(0, 0, 0, 0.8);
            color: white;
            border-radius: 10px;
            border: none;
            overflow: hidden;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
        }
        .table thead {
            background: linear-gradient(to right, #00da91, #50C878);
            color: black;
        }
        .table tbody tr {
            transition: background 0.3s ease, transform 0.2s;
        }
        .table tbody tr:hover {
            background: #FFC0CB; /* Rosado de MediCorpEx */
            color: white;
            transform: scale(1.02);
            box-shadow: 0px 0px 10px #FFC0CB;
        }
        
        /* Eliminar el fondo blanco del contenedor de la tabla */
        .card {
            background: transparent;
            border: none;
            box-shadow: none;
        }
        .card-header {
            background: none;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        /* Estilos del pie de página */
        footer {
            margin-top: 100px;
            padding: 80px;
            background: rgba(0, 0, 0, 0.8);
            color: white;
        }
        footer p {
            font-family: Arial, Helvetica, sans-serif;
            color: white;
        }
        .logo-link {
    color: #FFC0CB;
    text-decoration: none;
}
.logo-link:hover {
    color: #ffffff;
}
.search-bar {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.search-input {
    width: 50%;
    max-width: 400px;
    padding: 10px 15px;
    border: none;
    border-radius: 25px;
    box-shadow: 0px 0px 10px rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    box-shadow: 0px 0px 12px #FFC0CB;
    background-color: #fff;
    color: #000;
}

.search-button {
    background-color: #FFC0CB;
    color: #000;
    padding: 10px 20px;
    border: none;
    border-radius: 25px;
    font-weight: bold;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.search-button:hover {
    background-color: #50C878;
    color: white;
    transform: scale(1.05);
}

  /* Botón flotante de agregar producto */
  .btn-agregar-producto {
    position: absolute;
    bottom: 20px;
    right: 1px;
    background-color:rgb(10, 3, 0);
    color: white;
    font-size: 28px;
    font-weight: bold;
    width: 55px;
    height: 55px;
    border-radius: 50%;
    text-align: center;
    line-height: 52px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.4);
    transition: all 0.3s ease;
    text-decoration: none;
    z-index: 1000;
}

.btn-agregar-producto:hover {
    background-color: #50C878;
    transform: scale(1.2);
    color: white;}
    /* Botones con iconos */
        .btn-icon {
            font-size: 1.5rem;
            padding: 6px 10px;
            border-radius: 10px;
            display: inline-block;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .editar-icon {
            color: #FF69B4;
        }

        .editar-icon:hover {
            color: #ff94c2;
            transform: scale(1.2);
        }

        .eliminar-icon {
            color: #50C878;
        }

        .eliminar-icon:hover {
            color: #3fb86c;
            transform: scale(1.2);
        }

        /* Estilos para la información del producto */
        .producto-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .producto-info img {
            max-width: 150px;
            max-height: 150px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        /* Estilos de botones */
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            padding: 10px 30px;
            font-weight: bold;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            background-color: #bb2d3b;
            transform: scale(1.05);
        }
        
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            padding: 10px 30px;
            font-weight: bold;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background-color: #545b62;
            transform: scale(1.05);
        }
        
        /* Estilos de mensajes */
        .alert {
            border-radius: 10px;
            font-weight: bold;
        }
        
        .alert-success {
            background-color: rgba(25, 135, 84, 0.9);
            border-color: #198754;
            color: white;
        }
        
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.9);
            border-color: #dc3545;
            color: white;
        }

    </style>
</head>

<body>
    <header>
        <a href="../medicorpex.php" class="logo-link">
            <h1 style="margin: 0;">MediCorpEx</h1>
        </a>
        <div class="nav-buttons">
            <button class="btn">Inicio</button>
            <button class="btn">Productos</button>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header text-center">
                            <h4 class="mb-0">Eliminar Producto</h4>
                        </div>
                        <div class="card-body">
                            
                            <?php if (!empty($mensaje)): ?>
                                <div class="alert <?php echo $tipo_mensaje == 'success' ? 'alert-success' : 'alert-danger'; ?>" role="alert">
                                    <?php echo htmlspecialchars($mensaje); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (isset($producto)): ?>
                                <div class="text-center">
                                    <h5 class="mb-4">¿Está seguro de que desea eliminar este producto?</h5>
                                    
                                    <div class="producto-info">
                                        <div class="row align-items-center">
                                            <div class="col-md-4 text-center">
                                                <?php if (!empty($producto['foto'])): ?>
                                                    <img src="<?php echo htmlspecialchars($producto['foto']); ?>" alt="Foto del producto" class="img-fluid">
                                                <?php else: ?>
                                                    <img src="rutas_fotos/default.jpeg" alt="Sin foto" class="img-fluid">
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="text-start">
                                                    <p><strong>ID:</strong> <?php echo htmlspecialchars($producto['ID_PRODUCTO']); ?></p>
                                                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($producto['NOMBRE']); ?></p>
                                                    <p><strong>Precio:</strong> $<?php echo number_format($producto['PRECIO'], 2); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="alert alert-danger">
                                        <strong>¡Advertencia!</strong> Esta acción no se puede deshacer. Se eliminarán también todos los registros relacionados con este producto.
                                    </div>
                                    
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($producto['ID_PRODUCTO']); ?>">
                                        <button type="submit" name="confirmar_eliminar" class="btn btn-danger me-3">
                                            🗑️ Confirmar Eliminación
                                        </button>
                                        <a href="Producto.php" class="btn btn-secondary">
                                            ← Cancelar
                                        </a>
                                    </form>
                                </div>
                                
                            <?php else: ?>
                                <div class="text-center">
                                    <?php if (empty($mensaje)): ?>
                                        <div class="alert alert-danger">
                                            No se especificó un producto válido para eliminar.
                                        </div>
                                    <?php endif; ?>
                                    <a href="Producto.php" class="btn btn-secondary">
                                        ← Volver a Productos
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>Todos los derechos reservados &copy; 2025</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>

<?php
if (isset($conexion)) {
    $conexion->close();
}
?>