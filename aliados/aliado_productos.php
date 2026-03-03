<?php
session_start();
include("../conexion.php");
 include("../nav.php"); 

// ID de la empresa (aliado)
$id_empresa = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Traer productos asociados a la empresa
$query = "
  SELECT p.ID_PRODUCTO, p.NOMBRE, COALESCE(p.foto, '') AS FOTO, p.PRECIO
  FROM empresa_producto ep
  INNER JOIN producto p ON ep.ID_PRODUCTO = p.ID_PRODUCTO
  WHERE ep.ID_EMPRESA = $id_empresa
";
$result = $conexion->query($query);

// Contador total de items en el carrito (suma de qty)
$totalItems = 0;
if (isset($_SESSION['productos']) && is_array($_SESSION['productos'])) {
    foreach ($_SESSION['productos'] as $it) {
        $totalItems += isset($it['qty']) ? (int)$it['qty'] : 0;
    }
}

// Nombre empresa (opcional, para título)
$empresaNombre = "Aliado";
if ($id_empresa > 0) {
    $q2 = $conexion->query("SELECT NOMBRE FROM empresa WHERE ID_EMPRESA = $id_empresa LIMIT 1");
    if ($q2 && $q2->num_rows) {
        $empresaNombre = $q2->fetch_assoc()['NOMBRE'];
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nuestros Aliados</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <style>
    :root{
      --green-1:#0B6E4F;
      --green-2:#2E8B57;
      --accent:#50C878;
      --pink:#FFC0CB;
      --glass: rgba(255,255,255,0.14);
      --white-opaque: rgba(255,255,255,0.95);
      --card-bg: #ffffff;
      --muted:#6b6b6b;
    }
   body{
      font-family:'Poppins',sans-serif;
      background: linear-gradient(135deg, var(--green-1), var(--green-2) 40%, var(--accent) 70%, var(--pink) 100%);
      color:#222;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      overflow-x:hidden;
    }

    *{box-sizing:border-box}
    

    /* NAV (centrada, no full-width, links a la izquierda, logo a la derecha) */
        /* Título página */
    h1.page-title {
      text-align:center;
      margin: 120px 0 18px; /* deja espacio por nav fijo */
      font-size: 2.2rem;
      font-weight:700;
      color: #fff;
    }

    /* Grid productos */
    .productos-container {
      max-width:1200px;
      margin: 0 auto 80px;
      padding: 0 20px 40px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }

    .producto-card {
      background: rgba(255,255,255,0.06);
      border-radius: 12px;
      overflow: hidden;
      display:flex;
      flex-direction:column;
      transition: transform .22s ease, box-shadow .22s ease;
      min-height: 360px;
    }
    .producto-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.35);
      background: rgba(255,255,255,0.09);
    }

    .producto-card img {
      width:100%;
      height: 200px;
      object-fit: contain; /* que se vea completa */
      background: #fff;
      padding: 12px;
      display:block;
    }

    .producto-content {
      padding: 16px;
      display:flex;
      flex-direction:column;
      gap:12px;
      flex:1;
    }

    .producto-content h3 {
      margin:0;
      font-size:1.15rem;
      color:#fff;
      text-align:center;
      line-height:1.2;
    }

    .precio {
      margin-top:4px;
      text-align:center;
      font-weight:700;
      color:#DFFFE6;
      font-size:1.05rem;
    }

    .producto-actions {
      margin-top:auto;
      display:flex;
      gap:10px;
      justify-content:center;
    }

    .btn {
      background: var(--green-1);
      color: #fff;
      border: none;
      padding: 10px 14px;
      border-radius: 10px;
      cursor:pointer;
      font-weight:600;
      text-decoration:none;
      transition: transform .15s ease, background .15s ease;
    }
    .btn:hover { transform: translateY(-3px); background: var(--green-2); }

    /* Carrito flotante */
    .carrito-flotante {
      position: fixed;
      top: 88px; /* debajo del nav */
      right: 20px;
      z-index: 1200;
    }
    .carrito-btn {
      background: #fff;
      color: var(--green-1);
      width:64px;
      height:64px;
      border-radius: 50%;
      display:flex;
      align-items:center;
      justify-content:center;
      box-shadow: 0 8px 24px rgba(0,0,0,0.25);
      border:none;
      cursor:pointer;
      position:relative;
    }
    .carrito-badge {
      position:absolute;
      top:-6px;
      right:-6px;
      background:#FF3B30;
      color:#fff;
      font-weight:700;
      width:22px;
      height:22px;
      border-radius:50%;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:12px;
      box-shadow:0 4px 10px rgba(0,0,0,0.2);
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

  <h1 class="page-title">Productos de <?php echo htmlspecialchars($empresaNombre); ?></h1>

  <main>
    <section class="productos-container" aria-live="polite">
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <article class="producto-card" role="article">
            <?php if (!empty($row['FOTO'])): ?>
              <img src="<?php echo htmlspecialchars($row['FOTO']); ?>" alt="<?php echo htmlspecialchars($row['NOMBRE']); ?>">
            <?php else: ?>
              <img src="rutas_fotos/default_producto.jpeg" alt="Sin imagen">
            <?php endif; ?>

            <div class="producto-content">
              <h3><?php echo htmlspecialchars($row['NOMBRE']); ?></h3>
              <div class="precio">$ <?php echo number_format($row['PRECIO'], 0, ',', '.'); ?></div>

              <div class="producto-actions">
                <!-- Form que hace POST vía fetch a ver_carrito.php.php?action=adcarrito -->
                <form method="post" action="../carrito/ver_carrito.php?action=adcarrito" onsubmit="return agregarCarritoAJAX(event, this);">
                  <input type="hidden" name="sku" value="<?php echo htmlspecialchars($row['ID_PRODUCTO']); ?>">
                  <button type="submit" class="btn">Añadir al carrito</button>
                </form>

                <!-- Ver detalle (opcional) -->
                <a class="btn" href="detalle_producto.php?id=<?php echo htmlspecialchars($row['ID_PRODUCTO']); ?>" style="background:transparent; color:var(--white); border:1px solid rgba(255,255,255,0.12);">Ver detalle</a>
              </div>
            </div>
          </article>
        <?php endwhile; ?>
      <?php else: ?>
        <div style="max-width:800px; margin: 20px auto; text-align:center; color:#FFD7E1;">
          <p>No hay productos para este aliado.</p>
          <p><a href="aliados.php" style="color:#fff; text-decoration:underline;">Volver a aliados</a></p>
        </div>
      <?php endif; ?>
    </section>
  </main>
  <footer>
  <?php  include("../footer.php");
?>
</footer>

  <!-- Toast -->
  <div id="toast" class="toast" role="status" aria-live="polite"></div>

  <script>
    // Envia el formulario por fetch y actualiza el badge + muestra toast
    async function agregarCarritoAJAX(event, form) {
      event.preventDefault();
      const url = form.action;
      const data = new FormData(form);

      try {
        const res = await fetch(url, { method: 'POST', body: data, credentials: 'same-origin' });
        if (!res.ok) throw new Error('Error al agregar');

        // actualizar contador (incremento local)
        const badge = document.getElementById('carrito-badge');
        let current = parseInt(badge.innerText) || 0;
        badge.innerText = current + 1;

        // animación rápida
        badge.style.transform = 'scale(1.25)';
        setTimeout(()=> badge.style.transform = 'scale(1)', 220);

        showToast('Producto agregado al carrito ✅');
      } catch (err) {
        console.error(err);
        showToast('No se pudo agregar. Intenta de nuevo.', true);
      }

      return false;
    }

    // Toast helper
    let toastTimer;
    function showToast(msg, isError = false) {
      const t = document.getElementById('toast');
      t.textContent = msg;
      t.style.background = isError ? 'rgba(255,60,60,0.95)' : 'rgba(0,0,0,0.85)';
      t.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(()=> t.classList.remove('show'), 3000);
    }
  </script>
</body>
</html>
