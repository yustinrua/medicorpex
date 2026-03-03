<?php
require_once 'C:\xampp\htdocs\conexion.php';

$busqueda = '';
if (isset($_GET['busqueda'])) {
    $busqueda = $_GET['busqueda'];
}

$sql = "SELECT e.ID_PRODUCTO, e.NOMBRE, e.PRECIO, e.foto FROM Producto e";

if (!empty($busqueda)) {
    $sql .= " WHERE e.ID_PRODUCTO LIKE '%$busqueda%' OR e.foto LIKE '%$busqueda%' OR e.NOMBRE LIKE '%$busqueda%' OR e.PRECIO LIKE '%$busqueda%'";
}

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de productos - MediCorpEx</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap y fuente -->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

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
    color: white;
}

/* Estilos para los botones de acción */
./* Botones con iconos */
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

    </style>
</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function preguntar(valor) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡Esta acción no se puede deshacer!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
        window.location.href = "Eliminar_producto.php?id=" + valor;
        }
    });
}
</script>
    <header>
        <a href="../medicorpex.php" class="logo-link">
            <h1 style="margin: 0;">MediCorpEx</h1>
        </a>
    </header>

    <main>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card bg-transparent border-0">
                        <div class="card-header text-center text-white">
                            <h4 class="mb-0">Gestión de productos</h4>
                        </div>

                        <a href="insertar_producto_html.php" class="btn-agregar-producto" title="Agregar producto">+</a>

                        <div class="card-body">
                            <form method="GET" class="search-bar mb-4">
                                <input type="text" name="busqueda" class="form-control search-input" placeholder="Buscar producto..." value="<?php echo htmlspecialchars($busqueda); ?>">
                                <button type="submit" class="btn search-button">Buscar</button>
                            </form>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Foto</th>
                                        <th>Precio</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if ($resultado && $resultado->num_rows > 0) {
                                        while ($fila = $resultado->fetch_assoc()) { 
                                            echo "<tr>
                                                <td>" . htmlspecialchars($fila['ID_PRODUCTO']) . "</td>
                                                <td>" . htmlspecialchars($fila['NOMBRE']) . "</td>
                                                <td>";
                                                if (!empty($fila['foto'])) {
                                                    echo '<img src="'.htmlspecialchars($fila['foto']).'" alt="Foto del producto" style="max-width: 50px; max-height: 50px; border-radius: 5px;">';
                                                } else {
                                                    echo '<img src="rutas_fotos/default.jpeg" alt="Sin foto" style="max-width: 50px; max-height: 50px; border-radius: 5px;">';
                                                }
                                            echo "</td>
                                                <td>$" . number_format($fila['PRECIO'], 2) . "</td>";
                                                echo "<td>
                                                <a href='Editar_producto.php?id=" . $fila['ID_PRODUCTO'] . "' class='btn-icon editar-icon' title='Editar'>
                                                    <i class='bi bi-pencil-square'></i>
                                                </a>
                                                <a href='javascript:preguntar(\"" . $fila['ID_PRODUCTO'] . "\")' class='btn-icon eliminar-icon' title='Eliminar'>
                                                    <i class='bi bi-trash-fill'></i>
                                                </a>
                                              </td>";
                                        echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center'>No se encontraron registros</td></tr>";
                                    } 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>Todos los derechos reservados &copy; 2025</p>
    </footer>
</body>
</html>