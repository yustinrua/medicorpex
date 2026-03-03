<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contáctenos - MediCorpEx</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #0B6E4F, #2E8B57, #50C878, #FFC0CB);
            color: #333;
            padding-top: 120px;
        }

        header {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        header h1 {
            font-size: 28px;
            color: #0B6E4F;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-btn {
            background-color: #00da91;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .menu-btn:hover {
            background-color: #0B6E4F;
        }

        .dropdown {
            position: absolute;
            right: 40px;
            top: 70px;
            background: white;
            color: #333;
            border-radius: 10px;
            display: none;
            flex-direction: column;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .dropdown a {
            padding: 12px 20px;
            text-decoration: none;
            color: #0B6E4F;
            font-weight: bold;
        }

        .dropdown a:hover {
            background-color: #f0f0f0;
        }

        h2 {
            text-align: center;
            color: white;
            margin-bottom: 20px;
        }

        form {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 8px;
            color: #0B6E4F;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        input[type="submit"] {
            background-color: #00da91;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #0B6E4F;
        }

        .mensaje {
            max-width: 500px;
            margin: 20px auto;
            padding: 15px;
            border-radius: 6px;
            font-weight: bold;
            text-align: center;
        }

        .mensaje.exito {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .mensaje.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .mensaje.info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        footer {
            background: rgba(0, 0, 0, 0.9);
            padding: 40px;
            text-align: center;
            font-size: 14px;
            color: #fff;
            margin-top: 60px;
        }
        .logo-link {
    color: #0B6E4F;
    text-decoration: none;
}
.logo-link:hover {
    color:  #FFC0CB;
}
    </style>
</head>
<body>

<header>
    <a href="pag_principal.php" class="logo-link">
    <h1 style="margin: 0;">MediCorpEx</h1>
    <div class="header-actions">
        <button class="menu-btn" onclick="toggleMenu()">Menú</button>
        <div class="dropdown" id="dropdownMenu">
            <a href="login.php">Iniciar Sesión</a>
            <a href="#">Servicios</a>
            <a href="#">Contacto</a>
            <a href="#">Cerrar Sesión</a>
        </div>
    </div>
</header>

<h2>Formulario de Contacto</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $correo = filter_var(trim($_POST['correo']), FILTER_SANITIZE_EMAIL);
    $descripcion = htmlspecialchars(trim($_POST['descripcion']));

    // Validación de campos
    if (empty($nombre) || empty($correo) || empty($descripcion)) {
        echo "<div class='mensaje error'>Por favor completa todos los campos.</div>";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='mensaje error'>El correo ingresado no es válido.</div>";
    } else {
        $para = "corpexmedi@gmail.com";
        $asunto = "Nuevo mensaje de contacto de MediCorpEx";
        $mensaje = "Se ha recibido un nuevo mensaje de contacto:\n\n";
        $mensaje .= "Nombre: " . $nombre . "\n";
        $mensaje .= "Correo: " . $correo . "\n";
        $mensaje .= "Fecha: " . date('Y-m-d H:i:s') . "\n\n";
        $mensaje .= "Descripción:\n" . $descripcion . "\n\n";
        $mensaje .= "---\nEste mensaje fue enviado desde el formulario de contacto de MediCorpEx.";
        
        // Configurar cabeceras mejoradas para XAMPP
        $cabeceras = "From: noreply@medicorpex.com\r\n";
        $cabeceras .= "Reply-To: " . $correo . "\r\n";
        $cabeceras .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        $cabeceras .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $cabeceras .= "MIME-Version: 1.0\r\n";

        // Guardar el mensaje en un archivo de log primero
        $log_entry = date('Y-m-d H:i:s') . " - Nombre: $nombre, Email: $correo, Mensaje: " . substr($descripcion, 0, 100) . "...\n";
        file_put_contents('contactos.log', $log_entry, FILE_APPEND | LOCK_EX);

        // Intentar enviar el email
        $enviado = mail($para, $asunto, $mensaje, $cabeceras);
        
        if ($enviado) {
            echo "<div class='mensaje exito'>¡Mensaje enviado correctamente! Nos pondremos en contacto contigo pronto.</div>";
        } else {
            // Si falla el envío por email, mostrar mensaje alternativo
            echo "<div class='mensaje info'>Tu mensaje ha sido guardado. Para una respuesta inmediata, contacta directamente a corpexmedi@gmail.com</div>";
            echo "<div class='mensaje info'>Detalles del mensaje guardado:<br>";
            echo "Nombre: $nombre<br>";
            echo "Email: $correo<br>";
            echo "Mensaje: " . substr($descripcion, 0, 200) . "...</div>";
        }
    }
}
?>

<form id="formulario" method="post">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" required>

    <label for="correo">Correo electrónico:</label>
    <input type="email" name="correo" id="correo" required>

    <label for="descripcion">Descripción:</label>
    <textarea name="descripcion" id="descripcion" rows="5" required placeholder="Describe tu consulta o mensaje aquí..."></textarea>

    <input type="submit" value="Enviar Mensaje">
</form>

<footer>
    © 2025 MediCorpEx. Todos los derechos reservados.
</footer>

<script>
    function toggleMenu() {
        const menu = document.getElementById("dropdownMenu");
        menu.style.display = menu.style.display === "flex" ? "none" : "flex";
    }

    window.onclick = function(event) {
        if (!event.target.matches('.menu-btn')) {
            const menu = document.getElementById("dropdownMenu");
            if (menu && menu.style.display === "flex") {
                menu.style.display = "none";
            }
        }
    }

    document.getElementById("formulario").addEventListener("submit", function(event) {
        const nombre = document.getElementById("nombre").value.trim();
        const correo = document.getElementById("correo").value.trim();
        const descripcion = document.getElementById("descripcion").value.trim();

        const correoRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (nombre === "" || correo === "" || descripcion === "") {
            alert("Por favor completa todos los campos.");
            event.preventDefault();
        } else if (!correoRegex.test(correo)) {
            alert("Por favor ingresa un correo válido.");
            event.preventDefault();
        } else if (descripcion.length < 10) {
            alert("Por favor ingresa una descripción más detallada (mínimo 10 caracteres).");
            event.preventDefault();
        }
    });
</script>

</body>
</html>
