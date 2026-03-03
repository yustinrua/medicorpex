<?php
// Conexión a la base de datos usando PDO
try {
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta para obtener los números de factura
    $stmt_factura = $pdo->query("SELECT NRO_FACTURA FROM detalles_delivery");
    $nro_facturas = $stmt_factura->fetchAll(PDO::FETCH_ASSOC);

    // Consulta para obtener los IDs de producto
    $stmt_producto = $pdo->query("SELECT ID_PRODUCTO FROM detalles_delivery");
    $id_productos = $stmt_producto->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Detalles Delivery - MediCorpEx</title>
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
        <a href="javascript:history.back()">Regresar</a>
        <a href="medicorpex.php">Inicio</a>
    </div>
    <h1>MediCorpEx</h1>
</header>

<main>
<form action="detalles_delivery_accion.php" method="POST" enctype="multipart/form-data">
    <label for="NRO_FACTURA">Número de la factura:</label>
    <select name="NRO_FACTURA" id="NRO_FACTURA">
        <option value="">Seleccione un número de factura:</option>
        <?php foreach ($nro_facturas as $factura): ?>
            <option value="<?= htmlspecialchars($factura['NRO_FACTURA']) ?>">
                <?= htmlspecialchars($factura['NRO_FACTURA']) ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label for="ID_PRODUCTO">ID del producto:</label>
    <select name="ID_PRODUCTO" id="ID_PRODUCTO">
        <option value="">Seleccione un ID de producto:</option>
        <?php foreach ($id_productos as $producto): ?>
            <option value="<?= htmlspecialchars($producto['ID_PRODUCTO']) ?>">
                <?= htmlspecialchars($producto['ID_PRODUCTO']) ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label for="CANTIDAD">Cantidad de producto:</label>
    <input type="number" id="CANTIDAD" name="CANTIDAD" placeholder="Ingrese la cantidad de producto" required>

    <label for="OFERTA">Ingrese la oferta:</label>
    <input type="number" id="OFERTA" name="OFERTA" placeholder="Ingrese la oferta" required>

    <label for="PRECIO">Ingrese el precio:</label>
    <input type="number" id="PRECIO" name="PRECIO" placeholder="Ingrese el precio" required>

    <input type="submit" value="Insertar">
</form>
</main>

<footer>
    <p>© 2025 MediCorpEx - Todos los derechos reservados</p>
</footer>
</body>
</html>
