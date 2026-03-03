<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../nav.php");
// Contador total de items en el carrito (suma de qty)
$totalItems = 0;
if (isset($_SESSION['productos']) && is_array($_SESSION['productos'])) {
    foreach ($_SESSION['productos'] as $it) {
        $totalItems += isset($it['qty']) ? (int)$it['qty'] : 0;
    }
}

// Inicializar carrito
if (!isset($_SESSION['productos'])) $_SESSION['productos'] = array();
$logueado = isset($_SESSION['id']);
$_SESSION['via_login'] = false;

// Conexión BD
try {
    $conn = new PDO("mysql:host=localhost;dbname=medicorpex", 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Parámetros de filtros
$minPrice = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (int)$_GET['min_price'] : null;
$maxPrice = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (int)$_GET['max_price'] : null;
$sort     = isset($_GET['sort']) && in_array($_GET['sort'], ['asc','desc']) ? $_GET['sort'] : '';

if ($minPrice !== null && $maxPrice !== null && $minPrice > $maxPrice) {
    [$minPrice, $maxPrice] = [$maxPrice, $minPrice];
}

// Consulta de productos
$query = "
SELECT 
    p.ID_PRODUCTO,
    p.NOMBRE,
    COALESCE(p.foto, '') AS foto,
    COALESCE(epb.PRECIO, p.PRECIO) AS mejor_precio,
    e.NOMBRE AS empresa_nombre
FROM producto p
LEFT JOIN (
    SELECT ep1.ID_PRODUCTO, ep1.ID_EMPRESA, ep1.PRECIO
    FROM empresa_producto ep1
    INNER JOIN (
        SELECT ID_PRODUCTO, MIN(PRECIO) AS PRECIO_MIN
        FROM empresa_producto
        GROUP BY ID_PRODUCTO
    ) mins
    ON mins.ID_PRODUCTO = ep1.ID_PRODUCTO AND mins.PRECIO_MIN = ep1.PRECIO
) epb ON epb.ID_PRODUCTO = p.ID_PRODUCTO
LEFT JOIN empresa e ON e.ID_EMPRESA = epb.ID_EMPRESA
";

$where = [];
$params = [];

if ($minPrice !== null) { $where[] = "COALESCE(epb.PRECIO, p.PRECIO) >= :min_price"; $params[':min_price'] = $minPrice; }
if ($maxPrice !== null) { $where[] = "COALESCE(epb.PRECIO, p.PRECIO) <= :max_price"; $params[':max_price'] = $maxPrice; }

if ($where) $query .= " WHERE " . implode(" AND ", $where);
if ($sort === 'asc') $query .= " ORDER BY mejor_precio ASC";
elseif ($sort === 'desc') $query .= " ORDER BY mejor_precio DESC";

$stmt = $conn->prepare($query);
foreach ($params as $k => $v) $stmt->bindValue($k, $v, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Catálogo de Productos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --green-1: #0B6E4F;
      --green-2: #2E8B57;
      --accent: #50C878;
      --pink: #FFC0CB;
    }

    
    body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, var(--green-1), var(--green-2) 40%, var(--accent) 70%, var(--pink) 100%);
  margin: 0;
  min-height: 100vh;
  position: relative; /* para que los elementos fixed sean relativos a la ventana */
}

main {
  margin-top: 100px;
  padding: 20px;
  /* quita flex:1 */
}


    /* Estilos de filtros */
    .filtros {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }

    .filtros form {
      display: flex;
      gap: 10px;
      background: white;
      padding: 10px 20px;
      border-radius: 12px;
      box-shadow: 0px 3px 10px rgba(0,0,0,0.15);
      align-items: center;
    }

    .filtros input, .filtros select {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 6px 10px;
      font-size: 0.9rem;
    }

    .btn-filtrar {
      background: var(--green-1);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 6px 12px;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn-filtrar:hover { background: var(--accent); transform: scale(1.05); }

    /* Catálogo tipo grid */
    .productos-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .producto-card {
      background: white;
      border-radius: 16px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
      padding: 15px;
      display: flex;
      flex-direction: column;
      align-items: center;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .producto-card:hover {
      transform: scale(1.03);
      box-shadow: 0px 6px 14px rgba(0,0,0,0.15);
    }

    .producto-img {
      width: 100%;
      height: 180px;
      object-fit: contain;
      margin-bottom: 10px;
    }

    .precio { color: var(--green-1); font-weight: bold; }
    .empresa { font-size: 0.85rem; color: gray; }

    .btn-add {
      background: var(--green-1);
      color: white;
      border: none;
      border-radius: 25px;
      padding: 8px 15px;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn-add:hover { background: var(--accent); transform: scale(1.05); }

    /* Carrito flotante */
    .carrito-flotante {
  position: fixed;
  top: 500px; /* ajusta según el nav */
  right: 20px;
  z-index: 1200;
}


.carrito-btn {
  background: #fff;
  color: var(--green-1);
  width: 64px;
  height: 64px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 8px 24px rgba(0,0,0,0.25);
  border: none;
  cursor: pointer;
  position: relative;
}

.carrito-badge {
  position: absolute;
  top: -6px;
  right: -6px;
  background: #FF3B30;
  color: #fff;
  font-weight: 700;
  width: 22px;
  height: 22px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}


    /* Toast bottom-right */
    .toast {
      position: fixed;
      right: 20px;
      bottom: 20px;
      background: rgba(0,0,0,0.85);
      color: #fff;
      padding: 12px 16px;
      border-radius: 10px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.35);
      transform: translateY(20px);
      opacity: 0;
      transition: all .28s ease;
      z-index: 1300;
    }
    .toast.show { transform: translateY(0); opacity: 1; }

    /* Responsive tweaks */
    @media (max-width:700px){
      nav { padding: 12px 16px; width:94%; }
      .logo { font-size:1.2rem; }
      .carrito-flotante { top: 110px; right: 14px; }
      h1.page-title { margin-top: 110px; font-size:1.6rem }
    }

    footer {
      background: var(--green-1);
      color: white;
      text-align: center;
      padding: 15px;
      margin-top: auto;
    }
  </style>
</head>
<body>

<!-- Carrito flotante -->
  <div class="carrito-flotante" role="region" aria-label="Carrito de compras">
    <button class="carrito-btn" onclick="window.location.href='../carrito/ver_carrito.php'">
      <!-- Inline SVG de carrito (no depende de archivos) -->
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
        <path d="M3 3h2l1.68 9.39A2 2 0 0 0 8.66 14h8.69a2 2 0 0 0 1.98-1.65L22 6H6" stroke="#0B6E4F" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="10" cy="20" r="1.6" fill="#0B6E4F"/>
        <circle cx="18" cy="20" r="1.6" fill="#0B6E4F"/>
      </svg>
      <div class="carrito-badge" id="carrito-badge"><?php echo $totalItems; ?></div>
    </button>
  </div>


<main>
  <div class="filtros">
    <form method="GET">
      <input type="number" name="min_price" placeholder="Precio mínimo" value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>">
      <input type="number" name="max_price" placeholder="Precio máximo" value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>">
      <select name="sort">
        <option value="">Ordenar por...</option>
        <option value="asc" <?= (($_GET['sort'] ?? '') === 'asc') ? 'selected' : '' ?>>Menor a mayor</option>
        <option value="desc" <?= (($_GET['sort'] ?? '') === 'desc') ? 'selected' : '' ?>>Mayor a menor</option>
      </select>
      <button type="submit" class="btn-filtrar">Filtrar</button>
    </form>
  </div>

  <section class="productos-grid">
    <?php if (!empty($products)) : ?>
      <?php foreach ($products as $p) : ?>
        <div class="producto-card">
          <img src="<?= htmlspecialchars($p['foto']); ?>" alt="<?= htmlspecialchars($p['NOMBRE']); ?>" class="producto-img">
          <h3><?= htmlspecialchars($p['NOMBRE']); ?></h3>
          <p class="precio">$<?= number_format($p['mejor_precio'], 0, ',', '.'); ?></p>
          <p class="empresa"><?= htmlspecialchars($p['empresa_nombre'] ?? ''); ?></p>
          <form class="form-agregar" onsubmit="return agregarCarrito(event, this)">
    <input type="hidden" name="sku" value="<?= $p['ID_PRODUCTO']; ?>">
    <?php if ($logueado) : ?>
      <button type="submit" class="btn-add"><i class="fa fa-cart-plus"></i> Agregar</button>
    <?php else : ?>
      <button type="button" class="btn-add" onclick="promptLogin()"><i class="fa fa-sign-in-alt"></i> Inicia sesión</button>
    <?php endif; ?>
</form>

        </div>
      <?php endforeach; ?>
    <?php else : ?>
      <p>No se encontraron productos.</p>
    <?php endif; ?>
  </section>

  
</main>

<footer>
  <?php include("../footer.php"); ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  function promptLogin(){
    Swal.fire({
      title: 'Inicia sesión',
      text: 'Debes iniciar sesión para agregar productos.',
      icon: 'warning',
      confirmButtonText: 'Iniciar sesión',
      confirmButtonColor: '#0B6E4F'
    }).then((result)=>{
      if(result.isConfirmed){
        window.location.href = '../login.php';
      }
    });
  }


  
function agregarCarrito(event, form) {
    event.preventDefault();

    const data = new FormData(form);
    const sku = data.get('sku');

    fetch('ver_carrito.php?action=adcarrito', {
        method: 'POST',
        body: data,
        credentials: 'same-origin'
    })
    .then(res => res.text())
    .then(() => {
        // Actualizar badge del carrito
        let badge = document.getElementById('carrito-badge');
        if (badge) {
            let count = parseInt(badge.innerText) || 0;
            badge.innerText = count + 1;
        }

        // Mostrar toast
        mostrarToast('Producto agregado al carrito ✅');
    })
    .catch(err => {
        console.error(err);
        mostrarToast('Error al agregar producto ❌', true);
    });

    return false;
}

// Toast
function mostrarToast(msg, error=false) {
    let t = document.createElement('div');
    t.className = 'toast';
    t.innerText = msg;
    t.style.background = error ? 'rgba(255,60,60,0.95)' : 'rgba(0,0,0,0.85)';
    document.body.appendChild(t);
    setTimeout(()=> t.classList.add('show'), 50);
    setTimeout(()=> t.remove(), 3000);
}
</script>
</body>
</html>
