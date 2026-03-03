<?php
    ob_start();
    session_start();
?>

<html>
<head>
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
            font-size: 28px;
        }

        .nav-buttons {
            position: absolute;
            left: 20px;
        }

        .nav-buttons a {
            text-decoration: none;
            background-color: #FFC0CB;
            color: black;
            padding: 10px 20px;
            font-size: 16px;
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
            padding: 120px 20px 60px 20px;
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

        .register-link {
            text-align: center;
            margin-top: 15px;
        }

        .register-link a {
            color: #FFC0CB;
            text-decoration: underline;
            font-weight: bold;
        }

        footer {
            background-color: rgba(0,0,0,0.8);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 100px;
        }

        .social {
            text-decoration: none;
            color: white;
            font-weight: bold;
            margin: 0 10px;
        }

        .social img {
            width: 24px;
            height: 24px;
            vertical-align: middle;
            margin-right: 5px;
        }
    </style>
</head>

<body>

<header>
    <div class="nav-buttons">
        <a href="pag_principal.php">Página Principal</a>
        <a href="cerrar.php">Cerrar Sesión</a>
    </div>
    <h1>Logín</h1>
</header>

<main>
<?php
    echo "<h2 style='text-align: center;'>Usuario y Password</h2>";
    
    echo "<form action='login.php'>";
    echo "<label for='usuario_id'>Username:</label>";
    echo "<input type='text' id='usuario_id' name='usuario_id'>";
    echo "<label for='contrasena'>Password:</label>";
    echo "<input type='password' id='contrasena' name='contrasena'>";
    echo "<input type='submit' value='Ingresar'>";
    echo "</form>";

    echo "<div class='register-link'>¿No tienes cuenta? <a href='Registrese.php'>Regístrate aquí</a></div><br><br>";

    $vusuario = !empty($_GET['usuario_id']) ? $_GET['usuario_id'] : '';
    $vclave = !empty($_GET['contrasena']) ? $_GET['contrasena'] : '';

    if (!empty($vusuario) || !empty($vclave)) {
        $mysql_host = 'localhost';
        $mysql_user = 'root';
        $password = '';
        $dbhandle = mysqli_connect($mysql_host, $mysql_user, $password) or die('Problemas de conexión con BD');
        $selected = mysqli_select_db($dbhandle, 'medicorpex') or die("No se encontró el esquema");

        // Usar prepared statements para prevenir SQL injection
        $stmt = mysqli_prepare($dbhandle, "SELECT u.usuario_id, u.NOMBRE, u.TIPO_USUARIO, u.TIPO_DOCUMENTO, u.Foto, u.contrasena, u.Correo, u.DIRECCION FROM usuario u WHERE u.usuario_id = ? AND u.contrasena = ?");
        mysqli_stmt_bind_param($stmt, "ss", $vusuario, $vclave);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt); 
        $vregistros = mysqli_num_rows($result);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);

        if ($vregistros > 0) {
            $_SESSION['id'] = $row['usuario_id'];
            $_SESSION['usuario'] = $row['NOMBRE'];
            $_SESSION['tipo_persona'] = $row['TIPO_USUARIO'];
            $_SESSION['Correo']=$row['Correo'];
            $_SESSION['DIRECCION']=$row['DIRECCION'];
            $_SESSION['Foto']=$row['Foto'];
            $_SESSION['bienvenida'] = true; // Activamos la alerta de bienvenida

            if ($row['TIPO_USUARIO'] == 'ADM') {
                header("location: medicorpex.php");
                exit;
            } 
             if($_SESSION['via_login']===true){
            header("location: carrito/carrito_cata.php");
            exit;
            }
            
            else {
                header("location: pag_principal.php");
                exit;
            }
        } else {
            echo "<script>alert('usuario ó password no encontrado')</script>";
        }
       
    }
?>
</main>

<footer>
    <a href="#" class="social"><img src="/img/facebook-icon.jpg" alt="facebook">Facebook</a>
    <a href="#" class="social"><img src="/img/twitter-icon.jpg" alt="Twitter">Twitter</a>
    <a href="#" class="social"><img src="/img/instagram-icon.jpg" alt="Instagram">Instagram</a>
    <a href="https://wa.me/3007764482" class="social"><img src="/img/whatsapp-icon.jpg" alt="WhatsApp">WhatsApp</a>
</footer>

</body>
</html>
