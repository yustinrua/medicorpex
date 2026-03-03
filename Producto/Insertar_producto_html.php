<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Producto - MediCorpEx</title>
    <!-- Importar Bootstrap y fuentes -->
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

        form {
            background-color: rgba(0,0,0,0.85);
            border: 1px solid #CCC;
            padding: 30px;
            max-width: 500px;
            margin: auto;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.4);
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

        input[type="file"] {
            background-color: #f8f8f8;
        }

        input[type="submit"] {
            margin-top: 25px;
            background-color: #FFC0CB;
            color: black;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        input[type="submit"]:hover {
            background-color: #50C878;
            color: white;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<header>
    <div class="nav-buttons">
        <a href="javascript:history.back()">Regresar</a>
        <a href="../medicorpex.php">Inicio</a>
    </div>
    <h1>MediCorpEx</h1>
</header>

<main>
    <form action="insertar_producto.php" method="POST" enctype="multipart/form-data">
        <label for="ID_PRODUCTO">Código producto:</label>
        <input type="text" id="ID_PRODUCTO" name="ID_PRODUCTO" placeholder="Ingrese el codigo de su producto" required>

        <label for="NOMBRE">Nombre del producto:</label>
        <input type="text" id="NOMBRE" name="NOMBRE" placeholder="¿Cuál es el nombre de su producto?" required>


        <label for="PRECIO">Precio:</label>
        <input type="number" step="0.01" id="PRECIO" name="PRECIO" placeholder="¿Cuánto cuesta este producto?" required>

        <label for="foto">Foto:</label>
        <input type="file" id="foto" name="foto">

        <input type="submit" value="Insertar">
    </form>
</main>

<footer>
    <p>© 2025 MediCorpEx - Todos los derechos reservados</p>
</footer>

</body>
</html>
