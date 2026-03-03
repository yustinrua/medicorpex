<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Consulta</title>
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
        <a href="../medicorpex.php">Inicio</a>
    </div>
    <h1>Editar Consulta</h1>
</header>

<main>
    <form action="Insertar_DB_consulta.php" method="POST">
        <?php
        $nro_consulta = filter_var($_GET['Nro_consulta']);

        try {
            $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', '');
        } catch (PDOException $e) {
            echo "Fallo la conexión " . $e->getMessage();
        }

        try {
            $stmt = $conexion->prepare("SELECT Nro_consulta, PERSONA_PACIENTE, MEDICO, HORA, COD_DIAGNOSTICO FROM consulta WHERE Nro_consulta = ?");
            $stmt->execute([$nro_consulta]);
            $consulta = $stmt;

            while ($linea = $consulta->fetch(PDO::FETCH_ASSOC)) {
                echo "<label for='Nro_consulta'>Número de Consulta:</label>";
                echo "<input type='text' id='Nro_consulta' name='Nro_consulta' value='".htmlspecialchars($linea['Nro_consulta'])."' readonly><br><br>";

                echo "<label for='PERSONA_PACIENTE'>Paciente (ID):</label>";
                echo "<input type='text' id='PERSONA_PACIENTE' name='PERSONA_PACIENTE' value='".htmlspecialchars($linea['PERSONA_PACIENTE'])."'><br><br>";

                echo "<label for='MEDICO'>Médico (ID):</label>";
                echo "<input type='text' id='MEDICO' name='MEDICO' value='".htmlspecialchars($linea['MEDICO'])."'><br><br>";

                echo "<label for='HORA'>Hora:</label>";
                echo "<input type='time' id='HORA' name='HORA' value='".htmlspecialchars($linea['HORA'])."'><br><br>";

                // Desplegable para seleccionar diagnóstico
                try {
                    $consulta_diag = $conexion->query("SELECT COD_DIAGNOSTICO, DESCRIPCION FROM diagnostico");
                    echo "<label for='COD_DIAGNOSTICO'>Diagnóstico:</label>";
                    echo "<select id='COD_DIAGNOSTICO' name='COD_DIAGNOSTICO'>";
                    while ($diag = $consulta_diag->fetch(PDO::FETCH_ASSOC)) {
                        $selected = ($linea['COD_DIAGNOSTICO'] == $diag['COD_DIAGNOSTICO']) ? 'selected' : '';
                        echo "<option value='".htmlspecialchars($diag['COD_DIAGNOSTICO'])."' $selected>".htmlspecialchars($diag['DESCRIPCION'])."</option>";
                    }
                    echo "</select><br><br>";
                } catch (PDOException $e) {
                    echo $e->getMessage();
                }
            }

        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        ?>
        <input type="submit" value="Actualizar Consulta">
    </form>
</main>

<footer>
    <p>© 2025 Medicorpex - Todos los derechos reservados</p>
</footer>

</body>
</html>
