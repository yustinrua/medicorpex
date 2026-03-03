<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Producto - MediCorpEx</title>
    <!-- Importar Bootstrap y fuentes -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    

<?php
// Conexión a la base de datos usando mysqli
require_once('../conexion.php');

try {
    // Consulta para obtener los usuarios
    $stmt = $conexion->query("SELECT usuario_id, NOMBRE FROM usuario");
    $usuarios = $stmt->fetch_all(MYSQLI_ASSOC);
    
    // Consulta para obtener métodos de pago
    $pago = $conexion->query("SELECT metodo_pago_id, nombre FROM metodo_pago");
    $metodos = $pago->fetch_all(MYSQLI_ASSOC);
    
    // Consulta para obtener productos
    $compra = $conexion->query("SELECT ID_PRODUCTO, NOMBRE, PRECIO FROM producto");
    $productos = $compra->fetch_all(MYSQLI_ASSOC);
    
} catch (Exception $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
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
    <form action="factura_accion.php" method="POST" enctype="multipart/form-data">
        <label for="factura_id">Codigo:</label>
        <input type="text" id="factura_id" name="factura_id" 
        placeholder="Ingrese el Codigo de la factura" required>


        <label for="usuario_id">Cliente:</label>
        <select name="usuario_id" id="usuario_id"><option value="">-- Selecciona un usuario --</option>
            <?php foreach ($usuarios as $usuario): ?>
                <option value="<?= htmlspecialchars($usuario['usuario_id']) ?>">
                    <?= htmlspecialchars($usuario['usuario_id'] . " - " . $usuario['NOMBRE']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        
        <label for="fecha">Fecha:</label>
        <input type="date" id="fecha" name="fecha"
         placeholder ="Ingresa la fecha"required>

        <LAbel for="ID_PRODUCTO">Product:</LAbel>
        <select name="ID_PRODUCTO" id="ID_PRODUCTO">
        <option value="">-- Selecciona un producto --</option>
            <?php foreach ($productos as $producto): ?>
                <option value="<?= htmlspecialchars($producto['ID_PRODUCTO']) ?>"
                data-precio="<?= htmlspecialchars($producto['PRECIO']) ?>">
            <?= htmlspecialchars($producto['ID_PRODUCTO'] . " - " . $producto['NOMBRE']) ?>
                </option>
    <       <?php endforeach; ?>
        </select><br></br>

        <label for="cantitad">¿Cuantas unidades deseas llevar?</label>
        <input type="number" id="cantidad" name="cantidad" placeholder="Ingrese el numero de unidades deseadas" required>

        <label for="precio">Precio unitario:</label>
        <input type="number" id="precio" name="precio" readonly placeholder="Precio del producto">
        
        <label for="subtotal">subtotal:</label>
        <input type="number" id="subtotal" name="subtotal" readonly placeholder="subtotal">

        <label for="impuesto">IVA:</label>
        <input type="number" id="impuesto" name="impuesto" readonly placeholder="19%">
        <label for="descuento">descuento:</label>
        <input type="number" id="descuento" name="descuento"  placeholder="descuento">
        <label for="total">total:</label>
        <input type="number" id="total" name="total"  placeholder="total">



        <label for="metodo de pago">Forma de pago:</label>
         <select name="metodo_pago_id" id="metodo_pago_id"><option value="">-- Selecciona una forma de pago --</option>
            <?php foreach ($metodos as $meto): ?>
                <option value="<?= htmlspecialchars($meto['metodo_pago_id']) ?>">
                    <?= htmlspecialchars($meto['metodo_pago_id'] . " - " . $meto['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>


        


        <input type="submit" value="Insertar">
    </form>
    <script>
    const productoSelect = document.getElementById('ID_PRODUCTO');
    const cantidadInput = document.getElementById('cantidad');
    const subtotalInput = document.getElementById('subtotal');
    const impuestoInput = document.getElementById('impuesto');
    const descuentoInput = document.getElementById('descuento');
    const totalInput = document.getElementById('total');
    const precioInput = document.getElementById('precio');

    function calcularTotales() {
        const selectedOption = productoSelect.options[productoSelect.selectedIndex];
        const precio = parseFloat(selectedOption.getAttribute('data-precio')) || 0;
        const cantidad = parseInt(cantidadInput.value) || 1;
        const descuento = parseFloat(descuentoInput.value) || 0;

        const subtotal = precio * cantidad;
        const iva = subtotal * 0.19;
        const descuentoCalculado = (descuento / 100) * subtotal;
        const total = subtotal + iva - descuentoCalculado;

        precioInput.value = precio.toFixed(2);
        subtotalInput.value = subtotal.toFixed(2);
        impuestoInput.value = iva.toFixed(2);
        totalInput.value = total.toFixed(2);
    }

    productoSelect.addEventListener('change', calcularTotales);
    cantidadInput.addEventListener('input', calcularTotales);
    descuentoInput.addEventListener('input', calcularTotales);
</script>
+

</main>

<footer>
    <p>© 2025 MediCorpEx - Todos los derechos reservados</p>
</footer>

</body>
</html>
