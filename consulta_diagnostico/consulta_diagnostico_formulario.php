<!DOCTYPE html>
<html lang="es">
<head>
<?php
// Conexión a la base de datos usando PDO
try {
    $pdo= new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta para obtener los diagnósticos
    $stmt = $pdo->query("SELECT COD_DIAGNOSTICO, DESCRIPCION FROM diagnostico");
    $diagnosticos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $num=$pdo->query("SELECT Nro_consulta FROM consulta");
    $consulta=$num->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
    <meta charset="UTF-8">
    <title>Insertar Producto - MediCorpEx</title>
    <!-- Importar Bootstrap y fuentes -->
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

        select[type="submit"]:hover {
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
    <form action="consulta_diagnostico_acciom.php" method="post">
        <label for="cod_consulta">Código de Consulta:</label>
        <select name="cod_consulta" id="cod_consulta" required>
            <option value="">-- Selecciona un diagnóstico --</option>
            <?php foreach ($consulta as $con): ?>
                <option value="<?= htmlspecialchars($con['Nro_consulta']) ?>">
                    <?= htmlspecialchars($con['Nro_consulta']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="cod_diagnostico">Código de Diagnóstico:</label>
        <select name="cod_diagnostico" id="cod_diagnostico" required>
            <option value="">-- Selecciona un diagnóstico --</option>
            <?php foreach ($diagnosticos as $diag): ?>
                <option value="<?= htmlspecialchars($diag['COD_DIAGNOSTICO']) ?>">
                    <?= htmlspecialchars($diag['COD_DIAGNOSTICO'] . " - " . $diag['DESCRIPCION']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="Observaciones">Observaciones</label>
        <input type="text" id="Observaciones" name="Observaciones" placeholder="¿Cuáles son las observaciones?">

        <input type="submit" value="Guardar">
    </form>
</main>


<footer>
    <p>© 2025 MediCorpEx - Todos los derechos reservados</p>
</footer>

</body>
</html>
