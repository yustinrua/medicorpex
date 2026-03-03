<?php
// Incluir archivo de conexión a la base de datos
require_once 'conexion.php';

// Inicializar la variable de búsqueda para filtrar los resultados
$busqueda = '';
if (isset($_GET['busqueda'])) {
    $busqueda = $_GET['busqueda'];
}

// Consulta SQL para obtener datos de la tabla genero
$sql = "SELECT COD_GENERO, DESCRIPCION FROM genero";

// Agregar condición de búsqueda si el usuario ingresó un término
if (!empty($busqueda)) {
    $busqueda_escaped = $conexion->real_escape_string($busqueda);
    $sql .= " WHERE COD_GENERO LIKE '%$busqueda_escaped%' OR DESCRIPCION LIKE '%$busqueda_escaped%'";
}

// Ejecutar la consulta y almacenar los resultados
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Géneros - MediCorpEx</title>
    <!-- Importar estilos de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #0B6E4F, #2E8B57, #50C878, #FFC0CB);
            margin: 0;
            padding: 0;
            text-align: center;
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
        }
        main {
            margin-top: 100px;
        }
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
        .table tbody tr:hover {
            background: #FFC0CB;
            color: black;
            transform: scale(1.02);
            box-shadow: 0px 0px 10px #FFC0CB;
        }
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
        footer {
            margin-top: 100px;
            padding: 80px;
            background: rgba(0, 0, 0, 0.8);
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
        .action-btn {
            background-color: #FFC0CB;
            color: #000;
            border: none;
            border-radius: 20px;
            padding: 5px 15px;
            transition: all 0.3s ease;
        }
        .action-btn:hover {
            background-color: #50C878;
            color: white;
            transform: scale(1.05);
        }
        .btn-add {
            background-color: #50C878;
            color: white;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            margin-bottom: 20px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-add:hover {
            background-color: #FFC0CB;
            color: #000;
            transform: scale(1.05);
        }
    .btn-agregar-consulta {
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

.btn-agregar-consulta:hover {
    background-color: #50C878;
    transform: scale(1.2);
    color: white;}

    </style>
</head>
<body>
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
            window.location.href = "Eliminar_genero.php?code=" + valor;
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
            <button class="btn">Configuración</button>
        </div>
    </header>
    <main>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header text-center">
                            <h4 class="mb-0">Gestión de Géneros</h4>
                        </div>

                        <!-- Botón flotante para agregar nuevo género -->
                        <a href="#" 
                        class="btn-agregar-consulta" 
                        title="Agregar un nuevo género" onclick="alert('Funcionalidad no implementada')">+</a>

                        <div class="card-body">

                            
                            <form method="GET" class="search-bar mb-4">
                                <input type="text" name="busqueda" class="form-control search-input" placeholder="Buscar género..." value="<?php echo htmlspecialchars($busqueda); ?>">
                                <button type="submit" class="btn search-button">Buscar</button>
                            </form>

                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>CÓDIGO</th>
                                        <th>DESCRIPCIÓN</th>
                                        <th>ACCIONES</th>
                                        <th>ELIMINAR</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if ($resultado && $resultado->num_rows > 0) {
                                        while ($fila = $resultado->fetch_assoc()) { 
                                            echo "<tr>";
                                                echo "<td>" . htmlspecialchars($fila['COD_GENERO']) . "</td>";
                                                echo "<td>" . htmlspecialchars($fila['DESCRIPCION']) . "</td>";
                                                echo "<td>
                                                    <button class='btn action-btn' onclick=\"alert('Funcionalidad no implementada')\">Editar</button>
                                                </td>";

                                                echo "<td> 
                                                    <button class='btn action-btn' onclick='preguntar(\"" . $fila['COD_GENERO']."\")'>Eliminar</button>
                                                </td>";

                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4' class='text-center'>No se encontraron registros</td></tr>";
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
        <p>Todos los derechos reservados &copy; 2025 MediCorpEx</p>
    </footer>

    <!-- Scripts de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
