<?php
// Incluir archivo de conexión a la base de datos
require_once 'C:\xampp\htdocs\conexion.php';

// Inicializar la variable de búsqueda para filtrar los resultados
$busqueda = '';
if (isset($_GET['busqueda'])) {
    $busqueda = $_GET['busqueda'];
}

// Definir la consulta SQL base para obtener los datos de las empresas
$sql = "SELECT e.cod_consulta, e.cod_diagnostico, e.Observaciones, a.DESCRIPCION
 FROM consulta_diagnostico e, diagnostico a
 WHERE e.cod_diagnostico=a.COD_DIAGNOSTICO ORDER BY e.cod_consulta ASC
"
 ;
// Agregar condición de búsqueda si el usuario ingresó un término
if (!empty($busqueda)) {
    $sql .= "AND (e.cod_consulta LIKE '%$busqueda%' OR a.DESCRIPCION LIKE '%$busqueda%' OR e.observaciones LIKE '%$busqueda%')";
}
// Ejecutar la consulta y almacenar los resultados
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultas y diagnosticos - MediCorpEx</title>
    <!-- Importar estilos de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    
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

    .editar-icon {
    color: #FFC0CB;
    margin-right: 10px;
}
.editar-icon:hover {
    color: #ff7fa8;
    transform: scale(1.2);
}

    </style>
</head>
<body>
    <header>
    <a href="..\medicorpex.php" class="logo-link">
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
                            <h4 class="mb-0">Consultas y diagnosticos</h4>
                        </div>
                         <!-- Botón flotante para agregar nuevo producto -->
                         <a href="consulta_diagnostico_formulario.php" 
                        class="btn-agregar-producto" 
                        title="Agregar un nuevo producto">+</a>
                        <div class="card-body">
                        <div class="card-body">
                        <form method="GET" class="search-bar mb-4">
    <input type="text" name="busqueda" class="form-control search-input" placeholder="Buscar Consultas y diagnosticos..." value="<?php echo htmlspecialchars($busqueda); ?>">
    <button type="submit" class="btn search-button">Buscar</button>
</form>

                            <!-- Tabla de empresas -->
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                    <th>Numero de consulta </th>
                                    <th>codigo</th>
                                        <th>Diagnostico</th>
                                        <th>Observaciones</th>
                                        <th>Acciones </th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Verificar si hay resultados y mostrarlos en la tabla
                                    if ($resultado && $resultado->num_rows > 0) {
                                        while ($fila = $resultado->fetch_assoc()) { 
                                            echo "<tr>
                                               <td>" . htmlspecialchars($fila['cod_consulta']) . "</td>
                                               <td>" . htmlspecialchars($fila['cod_diagnostico']) . "</td>
                                                <td>" . htmlspecialchars($fila['DESCRIPCION']) . "</td>
                                                <td>" . htmlspecialchars($fila['Observaciones']) . "</td>
                                                <td><a href='editar_consulta_diagnostico.php?consulta=" . $fila['cod_consulta'] . "&diagnostico=" . $fila['cod_diagnostico'] . "' 
       class='btn-icon editar-icon' title='Editar'>
        <i class='bi bi-pencil-fill'></i></td>
                                            </tr>";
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
</body>
</html>
