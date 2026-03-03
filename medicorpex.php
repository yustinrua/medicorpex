<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>MEDICORPEX</title>
    
    <!-- Fuentes e íconos -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: linear-gradient(to right, #0B6E4F, #2E8B57, #50C878, #FFC0CB);
            color: #fff;
        }

        header {
            background-color: rgba(0,0,0,0.85);
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
        }

        header h1 {
            margin: 0;
            font-size: 32px;
            color: #FFC0CB;
        }

        .nav-buttons .btn {
            background-color: #FFC0CB;
            color: black;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.2s;
        }

        .nav-buttons .btn:hover {
            background-color: #50C878;
            color: white;
            transform: scale(1.05);
        }

        main {
            padding: 40px 20px;
            max-width: 1200px;
            margin: auto;
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            justify-items: center;
        }

        .option {
            background-color: rgba(255, 255, 255, 0.9);
            color: #0B6E4F;
            border: none;
            padding: 20px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 15px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            width: 100%;
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .option:hover {
            background-color: #FFC0CB;
            color: black;
            transform: translateY(-3px);
        }

        a {
            text-decoration: none;
            width: 100%;
        }

        footer {
            background-color: rgba(0,0,0,0.85);
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 50px;
        }

        footer a {
            color: #FFC0CB;
            margin: 0 12px;
            font-size: 22px;
            transition: color 0.3s;
        }

        footer a:hover {
            color: #50C878;
        }

        .logo-container {
    display: flex;
    align-items: center;
    gap: 15px;
}

.logo-container img {
    height: 60px;
    width: auto;
    border-radius: 10px;
}

    </style>
</head>
<body>

    <?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
    <header>
    <div class="logo-container">
    <!-- <img src="img/logon.jpg" alt="Logo Medicorpex">-->
        <h1>MEDICORPEX          ADMIN🖥️</h1>
    </div>
    <div class="nav-buttons">
        <?php if (!empty($_SESSION['tipo_persona']) && $_SESSION['tipo_persona'] === 'ADM'): ?>
            <a href="cerrar_sesion.php"><button class="btn">Cerrar sesión</button></a>
        <?php else: ?>
            <a href="login.php"><button class="btn">Login / Regístrate</button></a>
        <?php endif; ?>
    </div>
</header>


    <main>
        <div class="grid-container">
            <a href="Consulta/consulta.php"><button class="option">Consulta</button></a>
            <a href="consulta_producto/consulta_producto.php"><button class="option">Consulta Producto</button></a>
            <a href="detalles_delivery/detalles_delivery.php"><button class="option">Detalle Delivery</button></a>
            <a href="diagnostico/diagnostico.php"><button class="option">Diagnóstico</button></a>
            <a href="Empresa_producto/empresa_producto.php"><button class="option">Empresa Producto</button></a>
            <a href="factura/factura.php"><button class="option">Factura</button></a>
            <a href="Genero/genero.php"><button class="option">Género</button></a>
            <a href="Metodo_pago/Metodo_pago.php"><button class="option">Método de Pago</button></a>
            <a href="Producto/Producto.php"><button class="option">Producto</button></a>
            <a href="Tipo_documento/Tipo_documento.php"><button class="option">Tipo de Documento</button></a>
            <a href="Tipo_usuario/Tipo_usuario.php"><button class="option">Tipo de Usuario</button></a>
            <a href="Usuario/Usuario.php"><button class="option">Usuario</button></a>
            <a href="empresa/Empresa_Read.php"><button class="option">Empresa</button></a>
            <a href="consulta_diagnostico/consulta_diagnostico.php"><button class="option">Consulta Diagnóstico</button></a>
            <a href="factura/detalle_factura.php"><button class="option">Detalles Factura</button></a>
            <a href="Delivery/Delivery.php"><button class="option">Delivery</button></a>
        </div>
    </main>

    <footer>
        
  © 2025 MediCorpEx. Todos los derechos reservados.

        <a href="#"><i class="fab fa-facebook-square"></i></a>
        <a href="#"><i class="fab fa-twitter-square"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="https://wa.me/3007764482"><i class="fab fa-whatsapp-square"></i></a>
    </footer>

</body>
</html>
