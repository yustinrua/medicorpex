<?php
session_start();

// Proteger acceso: requerir usuario logueado para continuar al pago
if (!isset($_SESSION['id'])) {
    $_SESSION['via_login'] = true;
    header("Location: ../login.php");
    exit;
}


// Verificar si hay productos en el carrito
if (empty($_SESSION['productos'])) {
    header("Location: carrito_cata.php");
    exit;
}

$total = 0;
$subtotal = 0;

// Conexión a la base de datos
try {
    $conn = new PDO("mysql:host=localhost;dbname=medicorpex", 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Procesar el pago si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pagar'])) {
    // Calcular total desde el carrito
    $total = 0;
    foreach ($_SESSION['productos'] as $producto) {
        $total += ((float)$producto['price']) * ((int)$producto['qty']);
    }

    // Usar el usuario_id de la sesión (como en login.php)
    $usuario_id = $_SESSION['id'];

    try {
        // Validar que todos los productos existan en la BD para evitar error de FK
        $idsProducto = [];
        foreach ($_SESSION['productos'] as $sku => $producto) {
            if (isset($producto['ID_PRODUCTO'])) {
                $idsProducto[] = (int)$producto['ID_PRODUCTO'];
            } else {
                $idsProducto[] = (int)$sku;
            }
        }
        if (!empty($idsProducto)) {
            $placeholders = implode(',', array_fill(0, count($idsProducto), '?'));
            $stmtExist = $conn->prepare("SELECT ID_PRODUCTO FROM producto WHERE ID_PRODUCTO IN ($placeholders)");
            foreach ($idsProducto as $i => $idp) {
                $stmtExist->bindValue($i+1, $idp, PDO::PARAM_INT);
            }
            $stmtExist->execute();
            $existentes = $stmtExist->fetchAll(PDO::FETCH_COLUMN, 0);
            $existentes = array_map('intval', $existentes);
            $faltantes = array_diff($idsProducto, $existentes);
            if (!empty($faltantes)) {
                $_SESSION['mensaje_error'] = "Algunos productos ya no están disponibles. Por favor, revisa tu carrito.";
                header("Location: ver_carrito.php");
                exit;
            }
        }

        $conn->beginTransaction();

        // Generar un nuevo factura_id (la tabla no tiene AUTO_INCREMENT)
        $stmtId = $conn->query("SELECT IFNULL(MAX(factura_id), 0) + 1 AS next_id FROM factura");
        $nextIdRow = $stmtId->fetch(PDO::FETCH_ASSOC);
        $factura_id = (int)($nextIdRow['next_id'] ?? 1);

        // Insertar en tabla factura (alineado al esquema actual)
        $query = "INSERT INTO factura (factura_id, usuario_id, total, metodo_pago_id) 
                  VALUES (:factura_id, :usuario_id, :total, :metodo_pago_id)";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(':factura_id', $factura_id, PDO::PARAM_INT);
        $stmt->bindValue(':usuario_id', $usuario_id);
        $stmt->bindValue(':total', $total);
        $stmt->bindValue(':metodo_pago_id', $_POST['metodo_pago'], PDO::PARAM_INT);
        $stmt->execute();

        // Insertar detalles en factura_detalle
        $stmtDetNext = $conn->query("SELECT IFNULL(MAX(id), 0) + 1 AS next_det_id FROM factura_detalle");
        $nextDetRow = $stmtDetNext->fetch(PDO::FETCH_ASSOC);
        $nextDetalleId = (int)($nextDetRow['next_det_id'] ?? 1);

        $stmtDet = $conn->prepare("INSERT INTO factura_detalle 
            (id, factura_id, ID_PRODUCTO, cantidad, precio_unitario, sub_total, descuento, impuesto, total)
            VALUES (:id, :factura_id, :producto_id, :cantidad, :precio_unitario, :sub_total, :descuento, :impuesto, :total)");

        foreach ($_SESSION['productos'] as $sku => $producto) {
    if (!isset($producto['ID_PRODUCTO'])) {
        throw new Exception("Producto inválido: falta ID_PRODUCTO para el SKU $sku");
    }
            $precio = (float)$producto['price'];
            $cantidad = (int)$producto['qty'];
            $subTotal = $precio * $cantidad;
            $descuento = 0.00;
            $impuesto = 0.00;
            $totalDet = $subTotal; // sin impuestos/descuentos

            $stmtDet->bindValue(':id', $nextDetalleId, PDO::PARAM_INT);
            $stmtDet->bindValue(':factura_id', $factura_id, PDO::PARAM_INT);
            $stmtDet->bindValue(':producto_id', (int)$producto['ID_PRODUCTO'], PDO::PARAM_INT);
            $stmtDet->bindValue(':cantidad', $cantidad, PDO::PARAM_INT);
            $stmtDet->bindValue(':precio_unitario', $precio);
            $stmtDet->bindValue(':sub_total', $subTotal);
            $stmtDet->bindValue(':descuento', $descuento);
            $stmtDet->bindValue(':impuesto', $impuesto);
            $stmtDet->bindValue(':total', $totalDet);
            $stmtDet->execute();

            $nextDetalleId++;
        }

        $conn->commit();


       $_SESSION['productos'] = array();
$_SESSION['mensaje'] = "¡Compra realizada con éxito! Número de factura: $factura_id";

// Redirigir directamente al PDF
header("Location: factura_pdf.php?factura_id=" . urlencode($factura_id));
exit;


    } catch (PDOException $e) {
        $conn->rollBack();
        die("Error al procesar el pago: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen de Compra - MediCorpEx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #0B6E4F, #2E8B57, #50C878, #FFC0CB);
            margin: 0;
            padding: 0;
        }
        header {
            background: rgba(0, 0, 0, 0.8);
            color: #FFC0CB;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }
        main {
            margin-top: 100px;
            padding-bottom: 100px;
        }
        .table {
            background: rgba(0, 0, 0, 0.8);
            color: white;
            border-radius: 10px;
            border: none;
            overflow: hidden;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
        }
        .table thead {
            background: linear-gradient(to right, #00da91, #50C878);
            color: black;
        }
        .table tbody tr:hover {
            background: #FFC0CB;
            color: black;
            transform: scale(1.02);
            box-shadow: 0px 0px 10px #FFC0CB;
        }
        .checkout-form {
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-top: 30px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
        }
        .form-control, .form-select, .form-textarea {
            background-color: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
        }
        .form-control:focus, .form-select:focus, .form-textarea:focus {
            background-color: white;
            box-shadow: 0 0 0 0.25rem rgba(80, 200, 120, 0.25);
        }
        .btn-back {
            background-color: #6c757d;
            color: white;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            background-color: #5a6268;
            transform: scale(1.05);
        }
        .btn-confirm {
            background-color: #50C878;
            color: white;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-confirm:hover {
            background-color: #FFC0CB;
            color: #000;
            transform: scale(1.05);
        }
        .logo-link {
            color: #FFC0CB;
            text-decoration: none;
        }
        .logo-link:hover {
            color: #ffffff;
        }
        .header-btn {
            background-color: #FFC0CB;
            color: #000;
            border: none;
            border-radius: 25px;
            padding: 8px 16px;
            margin-left: 10px;
            font-weight: bold;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .header-btn:hover {
            background-color: #50C878;
            color: white;
            transform: scale(1.05);
        }
        .product-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 5px;
        }
       
    </style>
</head>
<body>
    

    <main>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="text-center mb-4" style="color: white;">Resumen de tu compra</h2>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Imagen</th>
                                    <th>Artículo</th>
                                    <th>Empresa</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($_SESSION['productos'] as $product): ?>
                                    <?php $subtotal = $product['price'] * $product['qty']; ?>
                                    <?php $total += $subtotal; ?>
                                    <tr>
                                        <td><img src="<?= htmlspecialchars($product['foto']) ?>" class="product-img" alt="<?= htmlspecialchars($product['name']) ?>"></td>
                                        <td><?= htmlspecialchars($product['name']) ?></td>
                                        <td><?= htmlspecialchars($product['empresa'] ?? '—') ?></td>
                                        <td>$<?= number_format($product['price'], 0, ',', '.') ?></td>
                                        <td><?= $product['qty'] ?></td>
                                        <td>$<?= number_format($subtotal, 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="total-row">
                                    <td colspan="4" align="right"><strong>Total a Pagar:</strong></td>
                                    <td colspan="2"><strong>$<?= number_format($total, 0, ',', '.') ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="checkout-form">
                        <h3 class="text-center mb-4">Datos para el pago</h3>
                        <form method="post">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="nombre" class="form-label">Nombre completo:</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required value="<?= htmlspecialchars($_SESSION['usuario']) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Correo electrónico:</label>
                                    <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($_SESSION['Correo']) ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="direccion" class="form-label">Dirección de envío:</label>
                                <input type="text" class="form-control" id="direccion" name="direccion" required value="<?= htmlspecialchars($_SESSION['DIRECCION']) ?>">
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="telefono" class="form-label">Teléfono:</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="metodo_pago" class="form-label">Método de pago:</label>
                                    <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                                        <option value="">Seleccione...</option>
                                        <option value="1">Efectivo</option>
                                        <option value="2">Tarjeta de crédito</option>
                                        <option value="3">Transferencia bancaria</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="carrito_cata.php" class="btn btn-back">Volver al carrito</a>
                                <button type="submit" name="pagar" class="btn btn-confirm">Confirmar y Pagar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

   <footer>
  <?php  include("../footer.php");
?>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>