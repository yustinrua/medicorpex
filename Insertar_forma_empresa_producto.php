<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Insertar Empresa-Producto</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #0B6E4F, #2E8B57, #50C878, #FFC0CB);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        .form-container {
            background: rgba(0, 0, 0, 0.85);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 400px;
        }

        h1 {
            text-align: center;
            color: #FFC0CB;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #FFC0CB;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px 15px;
            margin-bottom: 20px;
            border: none;
            border-radius: 25px;
            background-color: #f2f2f2;
            color: #000;
            transition: box-shadow 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            box-shadow: 0 0 10px #FFC0CB;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #50C878;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #FFC0CB;
            color: black;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Insertar Relación Empresa - Producto</h1>
        <form method="post" action="Insertar_DB_2025.php">
            <label for="id_producto">ID Producto:</label>
            <input type="text" name="ID_PRODUCTO" id="id_producto" required>

            <label for="id_empresa">ID Empresa:</label>
            <input type="text" name="ID_EMPRESA" id="id_empresa" required>

            <label for="precio">Precio:</label>
            <input type="number" name="PRECIO" id="precio" required>

            <input type="submit" value="Insertar">
        </form>
    </div>
</body>
</html>


