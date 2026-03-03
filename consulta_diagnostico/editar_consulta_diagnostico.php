<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Datos</title>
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
        .contenedor-img {
            width: fit-content; /* Ajusta al tamaño de la imagen */
            margin: 20px auto; /* Centra horizontalmente */
            padding: 10px;
            border: 1px solid #ccc; /* Gris claro */
            border-radius: 8px; /* Bordes redondeados (opcional) */
            background-color: #f9f9f9; /* Fondo sutil (opcional) */
            text-align: center;
}
    </style>
</head>
<body>

<header>
    <div class="nav-buttons">
        <a href="javascript:history.back()">Regresar</a>
        <a href="..medicorpex.php">Inicio</a>
    </div>
    <h1>Editar Ciudad</h1>
</header>




<main>
    <form action="editar_cd_db.php" method="POST" enctype="multipart/form-data">


       
<?php
// traigo el código de la clave primaria
$vcodigo = filter_var($_GET['consulta']);
$id2=filter_var($_GET['diagnostico']);

// conexion base de datos con PDO
try {
    //Interfaz de conexion
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
    $stmt = $conexion->query("SELECT COD_DIAGNOSTICO, DESCRIPCION FROM diagnostico");
    $diagnosticos = $stmt->fetchAll(PDO::FETCH_ASSOC);
     
    
} catch (PDOException $e) {
    //Casa de que ocurra algun error
    echo "Fallo la conexion ".$e->getMessage();
}


try {
    // Ejecutando sql
      $consulta = $conexion->query("SELECT e.cod_diagnostico, e.cod_consulta, e.Observaciones, d.DESCRIPCION
    FROM consulta_diagnostico e 
    JOIN diagnostico d ON e.cod_diagnostico = d.COD_DIAGNOSTICO
    WHERE e.cod_consulta = '" . $vcodigo . "' 
    AND e.cod_diagnostico = '" . $id2 . "';");

      
      while ($linea = $consulta->fetch(mode: PDO::FETCH_ASSOC)) {  

        echo "<label for='cod_consulta '> Codigo consulta::</label>";

        echo "<input type='text' id='cod_consulta' name='cod_consulta' value=".$vcodigo." readonly><br><br>";

        echo '<label for="cod_diagnostico">Código de Diagnóstico:</label>
        <select name="cod_diagnostico" id="cod_diagnostico" required>
        <option value="">-- Selecciona un diagnóstico --</option>';
       foreach ($diagnosticos as $diag) {
    $selected = ($diag['COD_DIAGNOSTICO'] == $id2) ? 'selected' : '';
    echo '<option value="' . htmlspecialchars($diag['COD_DIAGNOSTICO']) . '" ' . $selected . '>'
         . htmlspecialchars($diag['COD_DIAGNOSTICO'] .  " - " . $diag['DESCRIPCION']).'</option>';
}

echo '</select><br><br>';

        
        echo "<label for='Observaciones'> Observaciones:</label>";
echo "<input type='text' id='Observaciones' name='Observaciones' value=\"".$linea['Observaciones']."\"><br><br>";

        
    
       
      }

  } catch (PDOException $e) {
    //throw $th;
    echo $e->getMessage();
  }







//PROCEDIMIENTO PARA CADA CLAVE FORÁNEA// LLAMAR SU CLAVE PRIMARIA

                


         
?>
       
       
     

        <input type="submit" value="Editar">
    </form>
</main>

<footer>
    <p>© 2025 Catálogo - Todos los derechos reservados</p>
</footer>

</body>
</html>
