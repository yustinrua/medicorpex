<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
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
        
        select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #CCC;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .contenedor-img {
            width: fit-content; /* Ajusta al tamaño de la imagen */
            margin: 20px auto; /* Centra horizontalmente */
            padding: 10px;
            border: 1px solid #ccc; /* Gris claro */
            border-radius: 8px; /* Bordes redondeados (opcional) */
            background-color: #f9f9f9; /* Fondo sutil (opcional) */
            text-align: center;
        }

    </style>
</head>
<body>

<header>
    <div class="nav-buttons">
        <a href="javascript:history.back()">Regresar</a>
        <a href="../medicorpex.php">Inicio</a>
    </div>
    <h1>Editar Usuario</h1>
</header>

<main>
    <form action="actualizar_usuario.php" method="POST" enctype="multipart/form-data">
        <?php
        // Obtengo el ID del usuario a editar
        $vcodigo = filter_var($_GET['usuario_id']);
        
        // Conexión a la base de datos con PDO
        try {
            $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
        } catch (PDOException $e) {
            echo "Fallo la conexion ".$e->getMessage();
        }

        try {
            // Consulta para obtener los datos del usuario usando prepared statement
            $consulta = $conexion->prepare("SELECT 
                usuario_id,
                TIPO_DOCUMENTO,
                TIPO_USUARIO,
                NOMBRE,
                DIRECCION,
                FECHA_CREACION,
                GENERO,
                Foto,
                Correo,
                contrasena 
                FROM usuario 
                WHERE usuario_id = ?");
            $consulta->execute([$vcodigo]);
            
            while ($linea = $consulta->fetch(PDO::FETCH_ASSOC)) {  
                echo "<label for='usuario_id'>ID:</label>";
                echo "<input type='text' id='usuario_id' name='usuario_id' value='".$linea['usuario_id']."' readonly><br><br>";
                
                // Tipo de documento
                try {
                    $consulta_tipo_doc = $conexion->query("SELECT CODIGO, DESCRIPCION FROM tipo_de_documento");
                    echo "<label for='TIPO_DOCUMENTO'>Tipo de Documento:</label>";
                    echo "<select id='TIPO_DOCUMENTO' name='TIPO_DOCUMENTO'>";
                    
                    while ($tipo_doc = $consulta_tipo_doc->fetch(PDO::FETCH_ASSOC)) {
                        $selected = ($linea['TIPO_DOCUMENTO'] == $tipo_doc['CODIGO']) ? 'selected' : '';
                        echo "<option value='".htmlspecialchars($tipo_doc['CODIGO'])."' $selected>".htmlspecialchars($tipo_doc['DESCRIPCION'])."</option>";
                    }
                    echo "</select><br><br>";
                } catch (PDOException $e) {
                    echo $e->getMessage();
                }
                
                // Tipo de usuario
                try {
                    $consulta_tipo_user = $conexion->query("SELECT CODIGO, DESCRIPCION FROM tipo_de_usuario");
                    echo "<label for='TIPO_USUARIO'>Tipo de Usuario:</label>";
                    echo "<select id='TIPO_USUARIO' name='TIPO_USUARIO'>";
                    
                    while ($tipo_user = $consulta_tipo_user->fetch(PDO::FETCH_ASSOC)) {
                        $selected = ($linea['TIPO_USUARIO'] == $tipo_user['CODIGO']) ? 'selected' : '';
                        echo "<option value='".htmlspecialchars($tipo_user['CODIGO'])."' $selected>".htmlspecialchars($tipo_user['DESCRIPCION'])."</option>";
                    }
                    echo "</select><br><br>";
                } catch (PDOException $e) {
                    echo $e->getMessage();
                }
                
                echo "<label for='NOMBRE'>Nombre:</label>";
                echo "<input type='text' id='NOMBRE' name='NOMBRE' value='".htmlspecialchars($linea['NOMBRE'])."'><br><br>";
                
                echo "<label for='DIRECCION'>Dirección:</label>";
                echo "<input type='text' id='DIRECCION' name='DIRECCION' value='".htmlspecialchars($linea['DIRECCION'])."'><br><br>";
                
                echo "<label for='FECHA_CREACION'>Fecha de Creación:</label>";
                echo "<input type='date' id='FECHA_CREACION' name='FECHA_CREACION' value='".htmlspecialchars($linea['FECHA_CREACION'])."'><br><br>";
                
                // Género
                try {
                    $consulta_genero = $conexion->query("SELECT COD_GENERO, DESCRIPCION FROM genero");
                    echo "<label for='GENERO'>Género:</label>";
                    echo "<select id='GENERO' name='GENERO'>";
                    
                    while ($genero = $consulta_genero->fetch(PDO::FETCH_ASSOC)) {
                        $selected = ($linea['GENERO'] == $genero['COD_GENERO']) ? 'selected' : '';
                        echo "<option value='".htmlspecialchars($genero['COD_GENERO'])."' $selected>".htmlspecialchars($genero['DESCRIPCION'])."</option>";
                    }
                    echo "</select><br><br>";
                } catch (PDOException $e) {
                    echo $e->getMessage();
                }
                
                echo "<label for='Correo'>Correo Electrónico:</label>";
                echo "<input type='email' id='Correo' name='Correo' value='".htmlspecialchars($linea['Correo'])."'><br><br>";
                
                echo "<label for='contrasena'>Contraseña:</label>";
                echo "<input type='password' id='contrasena' name='contrasena' value='".htmlspecialchars($linea['contrasena'])."'><br><br>";
                
                echo "<label for='foto'>Foto:</label>";
                echo "<input type='file' id='foto' name='foto'><br><br>";
                echo "<div id='preview' class='contenedor-img' style='display: none;'>";
                echo "<img id='preview-img' src='' width='150'>";
                echo "</div>";

                
                if (!empty($linea['Foto'])) {
                    echo "<div class='contenedor-img'>";
                    echo "<img src='".htmlspecialchars($linea['Foto'])."' width='150' alt='Foto actual'>";
                    echo "</div>";
                }

            }



        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        ?>
        



        <input type="submit" value="Actualizar Usuario">
    </form>
</main>

<footer>
    <p>© 2025 Medicorpex - Todos los derechos reservados</p>
</footer>

<script>
    document.getElementById('foto').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const previewContainer = document.getElementById('preview');
        const imgElement = document.getElementById('preview-img');

        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imgElement.src = e.target.result;
                previewContainer.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            imgElement.src = '';
            previewContainer.style.display = 'none';
        }
    });
</script>

</body>
</html>