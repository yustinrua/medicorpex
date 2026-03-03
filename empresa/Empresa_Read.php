<?php
// Incluir archivo de conexión a la base de datos
require_once 'C:\xampp\htdocs\conexion.php';

// Inicializar la variable de búsqueda para filtrar los resultados
$busqueda = '';
if (isset($_GET['busqueda'])) {
    $busqueda = $_GET['busqueda'];
}

// Definir la consulta SQL base para obtener los datos de las empresas
$sql = "SELECT e.ID_EMPRESA, e.NOMBRE, e.CORREO, e.DIRECCION, e.PAGINA_WEB, e.foto, e.Calificacion FROM EMPRESA e
ORDER BY e.Calificacion DESC, e.NOMBRE ASC";

// Agregar condición de búsqueda si el usuario ingresó un término
if (!empty($busqueda)) {
    $sql .= " WHERE e.ID_EMPRESA LIKE '%$busqueda%' OR e.NOMBRE LIKE '%$busqueda%' OR e.CORREO LIKE '%$busqueda%' OR e.DIRECCION LIKE '%$busqueda%' OR e.PAGINA_WEB LIKE '%$busqueda%'";
}

// Ejecutar la consulta y almacenar los resultados
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Empresas - MediCorpEx</title>
    <!-- Importar estilos de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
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
            window.location.href = "Eliminar_empresa.php?ID_EMPRESA=" + valor;
        }
    });
    }
    </script>

    <header>
        <a href="../medicorpex.php" class="logo-link">
            <h1 style="margin: 0;">MediCorpEx</h1>
        </a>
        <div class="nav-buttons">
            <button class="btn">Inicio</button>
            <button class="btn">Empresas</button>
        </div>
    </header>
    
    <!-- Contenedor principal -->
    <main>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header text-center">
                            <h4 class="mb-0">Gestión de Empresas</h4>
                        </div>
                         <!-- Botón flotante para agregar nuevo producto -->
                         <a href="empresa_formulario.php" 
                        class="btn-agregar-producto" 
                        title="Agregar un nuevo producto">+</a>
                    <div class="card-body">
                        <form method="GET" class="search-bar mb-4">
    <input type="text" name="busqueda" class="form-control search-input" placeholder="Buscar Empresa..." value="<?php echo htmlspecialchars($busqueda); ?>">
    <button type="submit" class="btn search-button">Buscar</button>
</form>

                            <!-- Tabla de empresas -->
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Foto</th>|
                                        <th>Correo</th>
                                        <th>Dirección</th>
                                        <th>Página Web</th>
                                        <th>Calificacion</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Verificar si hay resultados y mostrarlos en la tabla
                                    if ($resultado && $resultado->num_rows > 0) {
                                        while ($fila = $resultado->fetch_assoc()) { 
                                            echo "<tr>
                                            

                                                <td>" . htmlspecialchars($fila['ID_EMPRESA']) . "</td>
                                                <td>";
                                                if (!empty($fila['foto'])) {
                                                    echo '<img src="'.htmlspecialchars($fila['foto']).'" 
                                                          alt="Foto del producto"
                                                          style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">';
                                                } else {
                                                    echo '<img src="rutas_fotos/default.jpeg" 
                                                          alt="Sin foto"
                                                          style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">';
                                                }
                                            echo "</td>
                                                <td>" . htmlspecialchars($fila['NOMBRE']) . "</td>

                                                <td>" . htmlspecialchars($fila['CORREO']) . "</td>
                                                <td>" . htmlspecialchars($fila['DIRECCION']) . "</td>
                                                <td>" . htmlspecialchars($fila['PAGINA_WEB']) . "</td>
                                               <td>";

                                                // Mostrar estrellas según calificación
                                                $calificacion = (int)$fila['Calificacion'];
                                                for ($i = 1; $i <= 5; $i++) {
                                                    if ($i <= $calificacion) {
                                                        echo "<i class='bi bi-star-fill' style='color: gold;'></i> ";
                                                    } else {
                                                        echo "<i class='bi bi-star' style='color: gold;'></i> ";
                                                    }
                                                }

                                                echo "</td>";
                                                                                        
                                              echo "<td>
                                                <a href='editar_empresa.php?id=" . $fila['ID_EMPRESA'] . "' class='btn-icon editar-icon' title='Editar'>
                                                    <i class='bi bi-pencil-square'></i>
                                                </a>
                                                <a href='javascript:preguntar(\"" . $fila['ID_EMPRESA'] . "\")' class='btn-icon eliminar-icon' title='Eliminar'>
                                                    <i class='bi bi-trash-fill'></i>
                                                </a>
                                              </td>";
                                        }
                                    } else {
                                        // Mensaje si no se encuentran registros
                                        echo "<tr><td colspan='6' class='text-center'>No se encontraron registros</td></tr>";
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
    
    <!-- Pie de página -->
    <footer>
        <p>Todos los derechos reservados &copy; 2025</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>

<?php
if (isset($conexion)) {
    $conexion->close();
}
?>
