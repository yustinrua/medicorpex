<?php
session_start();

// Inicializar carrito si no existe
if (!isset($_SESSION['productos'])) {
    $_SESSION['productos'] = [];
}

// ---------------------------
// 1️⃣ Agregar producto al carrito
// ---------------------------
if (isset($_GET['action']) && $_GET['action'] === 'adcarrito' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $sku  = $_POST['sku'];

    if ($sku) {
        try {
            $conn = new PDO("mysql:host=localhost;dbname=medicorpex", 'root', '');
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Buscar producto en BD
            $stmt = $conn->prepare("SELECT ID_PRODUCTO, NOMBRE, COALESCE(foto, '') AS foto, PRECIO FROM producto WHERE ID_PRODUCTO = ?");
            $stmt->execute([$sku]);
            $p = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($p) {
                // Si ya existe en el carrito, aumentar cantidad
                if (isset($_SESSION['productos'][$sku])) {
                    $_SESSION['productos'][$sku]['qty'] += 1;
                } else {
                    $_SESSION['productos'][$sku] = [
                    'ID_PRODUCTO' => $p['ID_PRODUCTO'], // <-- Agregado
                    'name'  => $p['NOMBRE'],
                    'price' => $p['PRECIO'],
                    'foto'  => $p['foto'],
                    'qty'   => 1
                ];

                }
            }
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    // Redirigir para evitar reenvío de formulario
    header("Location: ver_carrito.php");
    exit;
}

// ---------------------------
// 2️⃣ Vaciar o eliminar producto
// ---------------------------
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'vaciarcarrito') {
        $_SESSION['productos'] = [];
        header("Location: ver_carrito.php");
        exit;
    }
    if ($_GET['action'] === 'empty' && isset($_GET['sku'])) {
        unset($_SESSION['productos'][$_GET['sku']]);
        header("Location: ver_carrito.php");
        exit;
    }
}

$productos = $_SESSION['productos'];
// Actualizar cantidad de un producto
if (isset($_GET['action']) && $_GET['action'] === 'update_qty' && isset($_GET['sku']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $sku = $_GET['sku'];
    $qty = (int) ($_POST['qty'] ?? 1);

    if ($qty > 0 && isset($_SESSION['productos'][$sku])) {
        $_SESSION['productos'][$sku]['qty'] = $qty;
    }

    header("Location: ver_carrito.php");
    exit;
}

?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>MediCorpEx - Carrito</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root{
      --green-1:#0B6E4F;
      --green-2:#2E8B57;
      --accent:#50C878;
      --pink:#FFC0CB;
    }

    *{box-sizing:border-box;margin:0;padding:0}
    html,body{height:100%;}

    body{
      font-family:'Poppins',sans-serif;
      background: linear-gradient(135deg, var(--green-1), var(--green-2) 40%, var(--accent) 70%, var(--pink) 100%);
      color:#222;
      display: flex;
      flex-direction: column;
    }

    .carrito-wrapper {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 120px 20px 40px 20px; /* margen superior para que no lo tape el nav */
    }

    .carrito-container {
        max-width: 700px;
        width: 100%;
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #ddd;
        padding: 10px 0;
    }

    .item img { width: 70px; border-radius: 8px; }
    .total { font-size: 1.3rem; font-weight: bold; margin-top: 20px; }

    .btn-pago, .btn-vaciar {
        display: inline-block;
        padding: 10px 15px;
        border-radius: 8px;
        text-decoration: none;
        margin-top: 15px;
    }
    .btn-pago { background: #0B6E4F; color: white; }
    .btn-pago:hover { background: #095c40; }
    .btn-vaciar { background: #d33; color: white; }
    .btn-vaciar:hover { background: #b02a2a; }
  </style>
</head>
<body>
  <header><?php include("../nav.php");?></header>

  <div class="carrito-wrapper">
      <div class="carrito-container">
          <h2>🛒 Mi Carrito</h2>
          <?php if (!empty($_SESSION['mensaje_error'])): ?>
              <div style="background:#ffefef;color:#b00020;padding:10px;border-radius:8px;margin-bottom:10px;">
                  <?= htmlspecialchars($_SESSION['mensaje_error']) ?>
              </div>
              <?php unset($_SESSION['mensaje_error']); endif; ?>
          <?php if (empty($productos)) : ?>
              <p>No hay productos en el carrito.</p>
              <a href="carrito_cata.php">⬅ Volver al catálogo</a>
          <?php else : ?>
              <?php 
              $total = 0;
              foreach ($productos as $sku => $item): 
                  $subtotal = $item['price'] * $item['qty'];
                  $total += $subtotal;
              ?>
                  <div class="item">
                      <img src="<?= htmlspecialchars($item['foto']) ?>" alt="producto">
                      <div>
                          <strong><?= htmlspecialchars($item['name']) ?></strong><br>
                          Precio: $<?= number_format($item['price'], 0, ',', '.') ?><br>
                          <form method="post" action="ver_carrito.php?action=update_qty&sku=<?= $sku ?>">
    <input type="number" name="qty" value="<?= $item['qty'] ?>" min="1" style="width:60px;">
    <button type="submit">Actualizar</button>
</form>

                      </div>
                      <a href="ver_carrito.php?action=empty&sku=<?= $sku ?>">🗑 Eliminar</a>
                  </div>
              <?php endforeach; ?>

              <p class="total">Total: $<?= number_format($total, 0, ',', '.') ?></p>
              
              <a class="btn-pago" href="carrito_cata2.php">Proceder al pago</a>
              <a class="btn-vaciar" href="ver_carrito.php?action=vaciarcarrito">Vaciar carrito</a>
          <?php endif; ?>
      </div>
  </div>

  <footer>
      <?php include("../footer.php") ?>
  </footer>
</body>
</html>
