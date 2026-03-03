<?php
session_start();
require_once 'C:\xampp\htdocs\conexion.php';

// Variables de sesión (igual que en tu código original)
$usuario_nombre = $_SESSION['usuario'] ?? '';
$mostrar_bienvenida = false;
if (isset($_SESSION['bienvenida']) && $_SESSION['bienvenida'] === true) {
    $mostrar_bienvenida = true;
    unset($_SESSION['bienvenida']);
}
$logueado = isset($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>MediCorpEx - Inicio</title>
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
      --glass: rgba(255,255,255,0.14);
      --white-opaque: rgba(255,255,255,0.95);
      --card-bg: #ffffff;
      --muted:#6b6b6b;
    }

    *{box-sizing:border-box;margin:0;padding:0}
    html,body{height:100%}
    body{
      font-family:'Poppins',sans-serif;
      background: linear-gradient(135deg, var(--green-1), var(--green-2) 40%, var(--accent) 70%, var(--pink) 100%);
      color:#222;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      overflow-x:hidden;
    }

   /* Hero (big, rich) */
    .hero-wrap{
      margin-top:92px;
      max-width:1200px;
      margin-left:auto;margin-right:auto;
      padding:36px;
      position:relative;
      overflow:visible;
    }

    .hero{
      display:grid;
     
      grid-template-columns: 1fr 1fr; /* Mantiene dos columnas */
  align-items: start;
      gap:30px;
      align-items:center;
      background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.03));
      padding:44px;
      border-radius:18px;
      box-shadow: 0 18px 50px rgba(4,10,8,0.18);
      border: 1px solid rgba(255,255,255,0.08);
      position:relative;
      overflow:visible;
    }

    /* decorative blobs */
    .blob{
      position:absolute;right:-80px;top:-80px;width:360px;height:360px;border-radius:50%;
      background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.14), rgba(255,255,255,0.03));
      filter: blur(30px);transform:rotate(12deg);z-index:0;pointer-events:none;
    }

    .hero-left{
      z-index:2;padding:20px 10px;
    }
    .kicker{
      display:inline-block;background:var(--white-opaque);color:var(--green-1);padding:6px 12px;border-radius:999px;font-weight:700;margin-bottom:18px;font-size:13px;
      box-shadow:0 6px 18px rgba(11,110,79,0.08)
    }
    h1{
      font-size:42px;line-height:1.02;color:#fff;font-weight:800;text-shadow:0 6px 24px rgba(2,8,8,0.35);
      margin-bottom:14px;
    }
    .lead{
      color:rgba(255,255,255,0.95);
      font-size:16px;max-width:560px;margin-bottom:22px;font-weight:500;
    }
.ctas {
  display: flex;
  justify-content: center;
  gap: 30px;
  margin-top: 60px; /* los baja para que no se peguen al ranking */
  flex-wrap: wrap;
}

.btn-secundario {
  background:  #01c090ff; /* verde esmeralda */
  color: white;
  padding: 14px 28px;
  border-radius: 50px; /* bordes totalmente redondeados */
  font-size: 17px;
  font-weight: 600;
  text-decoration: none;
  display: flex;
  align-items: center;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  transition: all 0.3s ease-in-out;
}

.btn-secundario:hover {
  background: #218838; /* tono más oscuro al hover */
  transform: translateY(-3px) scale(1.07); /* efecto flotante */
  box-shadow: 0 6px 14px rgba(0,0,0,0.25);
}



.btn-ghost {
  background: #fff;
  color: #0B6E4F;
  padding: 16px 36px;
  font-size: 20px;
  font-weight: 700;
  border-radius: 50px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  border: 2px solid #0B6E4F;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  transition: all 0.3s ease;
}

.btn-ghost:hover {
  background: #0B6E4F;
  color: #fff;
  transform: scale(1.08);
  box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}

    .hero-right{
      position:relative;display:flex;align-items:center;justify-content:center;min-height:320px;
      z-index:3;
      flex-direction: column;
    }
    .hero-carrusel {
  width: 100%;
  height: 380px; /* más compacto para que quepa todo sin scroll */
  border-radius: 14px;
  overflow: hidden;
}

    .hero-visual{
      width:100%;max-width:520px;border-radius:18px;overflow:hidden;position:relative;
      transform:translateY(0);transition:transform .6s cubic-bezier(.2,.9,.3,1);
      box-shadow: 0 20px 50px rgba(2,8,8,0.28);
      border: 1px solid rgba(255,255,255,0.06);
    }
    .hero-visual img{width:100%;display:block}

    /* floating stats card */
    .stats {
  background: var(--card-bg);
  padding:16px;
  border-radius:12px;
  box-shadow:0 10px 30px rgba(2,8,8,0.12);
  display:flex;
  gap:18px;
  align-items:center;
  border-left:4px solid var(--green-1);
  position:relative; /* en lugar de absolute */
  margin-top:20px;   /* separación con botones */
}

    .stat-ico{font-size:20px;color:var(--green-1);width:44px;height:44px;border-radius:9px;background:linear-gradient(90deg, rgba(11,110,79,0.06), rgba(46,139,87,0.04));display:flex;align-items:center;justify-content:center}
    .stat-txt{font-weight:700;color:#222}

    /* Sobre nosotros / beneficios area */
    .sobre-nosotros{
      margin-top:64px;background: #fff;padding:38px;border-radius:14px;box-shadow:0 12px 32px rgba(2,8,8,0.08);
      max-width:1200px;margin-left:auto;margin-right:auto;position:relative;overflow:visible;
    }
    .sobre-header{display:flex;justify-content:space-between;align-items:flex-start;gap:24px;margin-bottom:18px}
    .sobre-title{font-size:28px;color:var(--green-1);font-weight:800}
    .sobre-desc{color:var(--muted);max-width:780px;line-height:1.6}

    .beneficios-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-top:20px}
    .beneficio{
      background:linear-gradient(180deg,#fff,#fbfbfb);padding:22px;border-radius:12px;box-shadow:0 10px 26px rgba(2,8,8,0.06);cursor:default;
      transition:transform .28s ease, box-shadow .28s ease;
      display:flex;flex-direction:column;align-items:flex-start;gap:12px;min-height:160px;
    }
    .beneficio:hover{transform:translateY(-8px);box-shadow:0 18px 36px rgba(2,8,8,0.12)}
    .beneficio .ico{width:56px;height:56px;border-radius:10px;background:linear-gradient(90deg,var(--green-1),var(--green-2));display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px}
    .beneficio h4{color:var(--green-1);font-size:18px;margin:0}
    .beneficio p{color:var(--muted);font-size:14px;margin:0}

    /* clickable variant */
    .beneficio.clickable{cursor:pointer}
    .beneficio.clickable:active{transform:translateY(-2px) scale(.998)}

    /* Footer */
    footer{
      margin-top:40px;padding:36px;text-align:center;color:#fff;font-weight:600;
    }



    /* responsive */
    @media(max-width:1000px){
      .hero{grid-template-columns:1fr; padding:28px}
      .hero-right{order:-1;margin-bottom:18px}
      .beneficios-grid{grid-template-columns:repeat(2,1fr)}
      h1{font-size:36px}
    }
    @media(max-width:620px){
      nav{padding:10px 12px;border-radius:10px}
      .hero{padding:18px}
      .stats{position:static;margin-top:14px;box-shadow:none;border-left:none}
      .beneficios-grid{grid-template-columns:1fr}
      .hero-visual{max-width:100%}
      .blob{display:none}
      h1{font-size:28px}
    }


    .footer {
  background: linear-gradient(to right, #0B6E4F, #2E8B57);
  color: #fff;
  padding: 60px 20px 20px;
  margin-top: 60px;
  font-family: 'Poppins', sans-serif;
}

.footer-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 40px;
  max-width: 1200px;
  margin: auto;
}

.footer-col {
  flex: 1 1 280px;
}

.footer-col h2.logo-footer {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 12px;
}

.footer-col p {
  font-size: 16px;
  line-height: 1.6;
}

.footer-col h3 {
  font-size: 20px;
  margin-bottom: 15px;
}

.footer-col ul {
  list-style: none;
  padding: 0;
}

.footer-col ul li {
  margin-bottom: 10px;
}

.footer-col ul li a {
  color: #fff;
  text-decoration: none;
  font-size: 16px;
  transition: color 0.3s ease;
}

.footer-col ul li a:hover {
  color: #FFC0CB;
}

.social-icons {
  margin-top: 15px;
}

.social-icons a {
  display: inline-block;
  color: #fff;
  font-size: 20px;
  margin-right: 15px;
  transition: transform 0.3s, color 0.3s;
}

.social-icons a:hover {
  color: #FFC0CB;
  transform: scale(1.3);
}

.footer-bottom {
  text-align: center;
  border-top: 1px solid rgba(255,255,255,0.2);
  margin-top: 40px;
  padding-top: 15px;
  font-size: 14px;
}

.footer-bottom a {
  color: #fff;
  text-decoration: underline;
}

@media (max-width: 768px) {
  .footer-container {
    flex-direction: column;
    text-align: center;
  }
  .social-icons a {
    margin: 0 8px;
  }
}
.hero-carrusel {
  position: relative;
  width: 100%;
  height: 550px;
  overflow: hidden;
}

.slider-container {
  position: relative;
  width: 100%;
  height: 100%;
}

.slider {
  display: flex;
  width: 100%;
  height: 100%;
  position: relative;
}

.slide {
  min-width: 100%;
  height: 100%;
  position: absolute;
  top: 0;
  left: 100%;
  opacity: 0;
  transition: all 1s ease-in-out;
}

.slide.active {
  left: 0;
  opacity: 1;
  z-index: 2;
}

.slide img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: brightness(70%);
}

.caption {
  position: absolute;
  bottom: 15%;
  left: 10%;
  color: #fff;
  text-shadow: 0 4px 8px rgba(0,0,0,0.6);
}

.caption h2 {
  font-size: 48px;
  margin-bottom: 10px;
  animation: fadeInUp 1.2s ease;
}

.caption p {
  font-size: 20px;
  animation: fadeInUp 1.6s ease;
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Botones */
.prev, .next {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(0,0,0,0.5);
  border: none;
  color: #fff;
  font-size: 28px;
  padding: 15px;
  border-radius: 50%;
  cursor: pointer;
  z-index: 5;
  transition: background 0.3s ease;
}

.prev:hover, .next:hover {
  background: rgba(0,0,0,0.8);
}

.prev { left: 20px; }
.next { right: 20px; }

/* Dots */
.dots {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 10px;
}

.dot {
  width: 14px;
  height: 14px;
  background: rgba(255,255,255,0.6);
  border-radius: 50%;
  cursor: pointer;
  transition: background 0.3s ease;
}

.dot.active {
  background: #0B6E4F;
}
#chatFloating {
  position: fixed;
  bottom: 100px;
  right: 20px;
  width: 350px;
  height: 450px;
  background:#fff;
  border-radius:12px;
  box-shadow:0 8px 25px rgba(0,0,0,0.4);
  display:none;
  flex-direction: column;
  overflow: hidden;
  z-index:1500;
}

#chatHeader {
  background: var(--green-1);
  color: #fff;
  padding:10px 16px;
  font-weight:700;
  display:flex;
  justify-content: space-between;
  align-items:center;
}

#chatHeader button {
  background:none;
  border:none;
  color:#fff;
  font-size:16px;
  cursor:pointer;
}

#chatIframe {
  flex:1;
  border:none;
  width:100%;
}
/* 🎨 Ranking de farmacias */
.ranking-farmacias {
  margin-top: 25px;
}

.ranking-title {
  font-size: 24px;
  font-weight: 700;
  margin-bottom: 5px;
  color: #fff;
  text-shadow: 0 2px 6px rgba(0,0,0,0.3);
}

.ranking-subtitle {
  font-size: 14px;
  margin-bottom: 15px;
  color: rgba(255,255,255,0.85);
}

.ranking-list {
  display: flex;
  gap: 15px;
  flex-wrap: wrap;
}

.ranking-card {
  position: relative;
  flex: 1;
  min-width: 180px;
  max-width: 220px;
  background: rgba(255,255,255,0.15);
  border-radius: 14px;
  padding: 15px;
  text-align: center;
  backdrop-filter: blur(6px);
  transition: transform .3s ease, box-shadow .3s ease;
  cursor: pointer;
}

.ranking-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 6px 18px rgba(0,0,0,0.25);
}

.badge-posicion {
  position: absolute;
  top: -10px;
  left: -10px;
  background: #ffcc00;
  color: #222;
  font-size: 14px;
  font-weight: bold;
  border-radius: 50%;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}

.farmacia-logo {
  width: 70px;
  height: 70px;
  object-fit: cover;
  border-radius: 50%;
  margin-bottom: 10px;
  border: 3px solid rgba(255,255,255,0.7);
}

.ranking-card h3 {
  font-size: 16px;
  font-weight: 600;
  margin: 8px 0 10px;
  color: #fff;
}

.estrellas {
  font-size: 16px;
  color: gold;
}
.estrellas .fa-star-o {
  color: rgba(255,255,255,0.6);
}
/* Podio */
.podio {
  display: flex;
  justify-content: center;
  align-items: flex-end;
  gap: 20px;
  margin: 30px 0;
}

.posicion {
  text-align: center;
  background: rgba(255,255,255,0.1);
  padding: 15px;
  border-radius: 15px;
  flex: 1;
  max-width: 150px;
  transition: transform 0.3s ease;
}

.posicion img.farmacia-logo {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 10px;
}

.posicion.primero {
  transform: scale(1.2);
  background: linear-gradient(to top, gold, #fff9);
}

.posicion.segundo {
  transform: translateY(20px);
  background: linear-gradient(to top, silver, #fff9);
}

.posicion.tercero {
  transform: translateY(40px);
  background: linear-gradient(to top, #cd7f32, #fff9); /* bronce */
}

.badge-posicion {
  font-weight: bold;
  font-size: 18px;
  margin-bottom: 8px;
  color: #000;
}

.btn-vermas {
  display: inline-block;
  margin-top: 15px;
  padding: 10px 20px;
  background: #FFC0CB;
  color: #000;
  border-radius: 25px;
  font-weight: bold;
  text-decoration: none;
  transition: all 0.3s ease;
}

.btn-vermas:hover {
  background: #50C878;
  color: #fff;
  transform: scale(1.05);
}

.farmacia-wrapper {
  position: relative;
  display: inline-block;
  border-radius: 10px;
  overflow: hidden;
}

.farmacia-logo {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: 10px;
  transition: transform 0.3s ease;
}

.farmacia-wrapper:hover .farmacia-logo {
  transform: scale(1.1);
}

.overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.farmacia-wrapper:hover .overlay {
  opacity: 1;
}

.btn-overlay {
  padding: 8px 15px;
  background: #2ecc71;
  color: #fff;
  font-size: 14px;
  font-weight: bold;
  border-radius: 6px;
  text-decoration: none;
  transition: background 0.3s ease;
}

.btn-overlay:hover {
  background: #27ae60;
}


  </style>
</head>
<body>

  <!-- NAV -->
  <nav>
    <?php include('nav.php')?>
  </nav>

 <!-- HERO WRAP -->
<div class="hero-wrap">
  <div class="blob" aria-hidden="true"></div>

  <section class="hero" role="region" aria-label="Hero principal">
    <div class="hero-left">
      <h1>Conectamos salud, tecnología y tu bienestar</h1>
      <p class="lead">Compara precios, ubica farmacias cercanas y agenda citas médicas en pocos pasos. Plataforma segura, transparente y diseñada para que tu salud sea prioridad.</p>

      <!-- 🏆 Ranking tipo podio -->
      <section class="ranking-farmacias">
        <h2 class="ranking-title">🏆 Top 3 Farmacias</h2>
        <div class="podio">
          <?php
          $sqlRanking = "SELECT ID_EMPRESA, NOMBRE, foto, Calificacion 
                         FROM EMPRESA 
                         ORDER BY Calificacion DESC, NOMBRE ASC 
                         LIMIT 3";
          $ranking = $conexion->query($sqlRanking);

          $farmacias = [];
          if ($ranking && $ranking->num_rows > 0) {
            while ($farm = $ranking->fetch_assoc()) {
              $farmacias[] = $farm;
            }
          }

          // Render podio solo si hay al menos 3
          if (count($farmacias) >= 3) {
            echo '<div class="posicion segundo">';
              echo '<div class="badge-posicion">#2</div>';
              echo '<div class="farmacia-wrapper">';
                echo '<img src="'.(!empty($farmacias[1]['foto']) ? $farmacias[1]['foto'] : 'rutas_fotos/default.jpeg').'" class="farmacia-logo">';
                echo '<div class="overlay">';
                  echo '<a href="aliados/aliado_productos.php?id='.$farmacias[1]['ID_EMPRESA'].'" class="btn-overlay">Ver productos</a>';
                echo '</div>';
              echo '</div>';
              echo '<h3>'.htmlspecialchars($farmacias[1]['NOMBRE']).'</h3>';
            echo '</div>';

            echo '<div class="posicion primero">';
              echo '<div class="badge-posicion">#1</div>';
              echo '<div class="farmacia-wrapper">';
                echo '<img src="'.(!empty($farmacias[0]['foto']) ? $farmacias[0]['foto'] : 'rutas_fotos/default.jpeg').'" class="farmacia-logo">';
                echo '<div class="overlay">';
                  echo '<a href="aliados/aliado_productos.php?id='.$farmacias[0]['ID_EMPRESA'].'" class="btn-overlay">Ver productos</a>';
                echo '</div>';
              echo '</div>';
              echo '<h3>'.htmlspecialchars($farmacias[0]['NOMBRE']).'</h3>';
            echo '</div>';

            echo '<div class="posicion tercero">';
              echo '<div class="badge-posicion">#3</div>';
              echo '<div class="farmacia-wrapper">';
                echo '<img src="'.(!empty($farmacias[2]['foto']) ? $farmacias[2]['foto'] : 'rutas_fotos/default.jpeg').'" class="farmacia-logo">';
                echo '<div class="overlay">';
                  echo '<a href="aliados/aliado_productos.php?id='.$farmacias[2]['ID_EMPRESA'].'" class="btn-overlay">Ver productos</a>';
                echo '</div>';
              echo '</div>';
              echo '<h3>'.htmlspecialchars($farmacias[2]['NOMBRE']).'</h3>';
            echo '</div>';
          }

          ?>
        </div>

        <!-- Botón ver más -->
       <div class="ctas">
  <a class="btn-secundario" href="aliados/aliados.php">
    <i class="fa fa-map-marker" style="margin-right:8px"></i> Ver farmacias
  </a>

  <a class="btn-secundario" href="carrito/carrito_cata.php">
    <i class="fa fa-shopping-cart" style="margin-right:8px"></i> Ver productos
  </a>
</div>



      </section>
      <!-- 🔼 Fin del ranking -->

      <!-- Botones principales -->
     
    </div>

    <!-- 🎠 Carrusel alineado al lado -->
    <div class="hero-right">
      <div class="hero-visual" id="heroVisual" aria-hidden="true">
        <section class="hero-carrusel">
          <section class="hero-carrusel">
  <div class="slider-container">
    <div class="slider">
      <div class="slide active">
        <img src="img/doc.webp" alt="Doctor con tecnología">
        <div class="caption">
          <h2>Bienvenido a MediCorpEx</h2>
          <p>Conectando salud, tecnología y bienestar</p>
        </div>
      </div>
      <div class="slide">
        <img src="img/farma.JPG" alt="Farmacia moderna">
        <div class="caption">
          <h2>Confianza y Precisión</h2>
          <p>Profesionales y tecnología para ti</p>
        </div>
      </div>
      <div class="slide">
        <img src="img/imagen_2.webp" alt="Medicamentos online">
        <div class="caption">
          <h2>Farmacias a tu alcance</h2>
          <p>Compara precios y elige la mejor opción</p>
        </div>
      </div>
      <div class="slide">
        <img src="img/robo.webp" alt="Farmacia futurista">
        <div class="caption">
          <h2>Innovación en Salud</h2>
          <p>El futuro de la atención médica, hoy</p>
        </div>
      </div>
</div>
    </div>


    <!-- Botones -->
    <button class="prev"><i class="fas fa-chevron-left"></i></button>
    <button class="next"><i class="fas fa-chevron-right"></i></button>

    <!-- Indicadores -->
    <div class="dots">
      <span class="dot active"></span>
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
    


        </section>
      </div>
    </div>
  </section>
</div>




 
  <!-- SOBRE NOSOTROS -->
  <main style="padding:28px">
    <section class="sobre-nosotros" id="sobreNosotros">
      <div class="sobre-header">
        <div>
          <div class="sobre-title">¿Por qué elegir <span style="color:var(--green-2)">MediCorpEx</span>?</div>
          <div style="height:8px"></div>
          <div class="sobre-desc">Creemos que la salud debe ser accesible, rápida y segura. Reunimos farmacias y servicios médicos en una plataforma que te permite ahorrar tiempo y dinero.</div>
        </div>

        <div style="text-align:right">
          <div style="font-weight:700;color:var(--muted)">Atención 24/7</div>
          <div style="font-size:13px;color:var(--muted)">Soporte, pedidos y consultas</div>
        </div>
      </div>

      <div class="beneficios-grid" id="beneficios">
        <a class="beneficio clickable" id="card-precios">
          <div class="ico"><i class="fa fa-tags"></i></div>
          <h4>Compara precios</h4>
          <p>Busca el mejor precio entre farmacias aliadas y ahorra.</p>
        </a>

        <div class="beneficio-grid" id="beneficios">
          <a class="beneficio clickable" id="card-aliados">
          <div class="ico"><i class="fa fa-map-marker-alt"></i></div>
          <h4>Nuestras Farmacias</h4>
          <p>Encuentra la farmacia más próxima y sus productos.</p>
          </a>
        </div>

        <a class="beneficio clickable" id="card-citas">
          <div class="ico"><i class="fa fa-calendar-check"></i></div>
          <h4>Agenda tus citas</h4>
          <p>Agenda consultas con profesionales certificados.</p>
        </a>

        <div class="beneficio-grid" id="beneficio">
          <a class="beneficio clickable" id="card-bot">
          <div class="ico"><i class="fa fa-shield-alt"></i></div>
          <h4>Nuestro bot</h4>
          <p>Obtiene ayuda con tus medicamentos segun tus padecimientos medicos y tus sintomas.</p>
          </a>
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer>
    © 2025 MediCorpEx. Todos los derechos reservados.
  </footer>





    <!-- FOOTER -->
<footer style="background:#0B6E4F; color:white; padding:40px 20px; margin-top:50px;">
  <div style="max-width:1200px; margin:auto; display:grid; grid-template-columns:1fr 1fr; gap:30px; align-items:center;">
    
    <!-- Texto contacto -->
    <div>
      <h2 style="font-weight:800; margin-bottom:10px;">Contáctanos</h2>
      <p>📍 Medellín, Colombia</p>
      <p>📞 +57 301 7269 399</p>
      <p>✉ contacto@medicorpex.com</p>


       <!-- Contacto y redes -->
    <div class="footer-col">

</div>

<div class="social-icons">
  <!-- Facebook -->
  <a href="https://www.facebook.com/tuPagina" target="_blank" aria-label="Facebook">
    <i class="fab fa-facebook-f"></i>
  </a>

  <!-- Instagram -->
  <a href="https://www.instagram.com/tuUsuario" target="_blank" aria-label="Instagram">
    <i class="fab fa-instagram"></i>
  </a>

  <!-- WhatsApp (chat directo) -->
  <a href="https://wa.me/573017269399" target="_blank" aria-label="WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>

  <!-- Twitter (X) -->
  <a href="https://twitter.com/tuUsuario" target="_blank" aria-label="Twitter">
    <i class="fab fa-twitter"></i>
  </a>
</div>
 
  <div class="footer-bottom">
    <p>© 2025 MediCorpEx. Todos los derechos reservados. | <a href="#">Política de Privacidad</a></p>
  </div>
    </div>

    <!-- Mapa -->
    <div>
      <iframe
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3971.986770967282!2d-75.56876482589592!3d6.255444293720584!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e4428590a9f94c9%3A0x94fcab4a1b8432ad!2sCl.%2052%20%2314-35%2C%20Medell%C3%ADn%2C%20La%20Candelaria%2C%20Medell%C3%ADn%2C%20Antioquia!5e0!3m2!1ses!2sco!4v1724855600000!5m2!1ses!2sco" 
  width="80%" 
  height="200" 
  style="border:0; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.3)" 
  allowfullscreen 
  loading="lazy" 
  referrerpolicy="no-referrer-when-downgrade">

</iframe>
<!-- BOTÓN FLOTANTE -->


<!-- BOTÓN FLOTANTE -->
<button id="helpBtn" style="
  position: fixed;
  bottom: 20px;
  right: 20px;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  border: none;
  background: var(--green-1);
  color: #fff;
  font-size: 28px;
  cursor: pointer;
  z-index: 2000;
">
  💬
</button>

<!-- CHATBOT FLOTANTE -->
<div id="chatFloating" style="display: none;">
  <div id="chatHeader">
    <span>Chat de ayuda</span>
    <button id="closeChat">✖</button>
  </div>

  <?php if ($logueado): ?>
    <!-- Usuario con sesión → muestra el iframe del chat -->
    <iframe id="chatIframe" src="chatbot.php" frameborder="0"></iframe>
  <?php else: ?>
    <!-- Usuario sin sesión → no carga el iframe -->
    <div id="noChatMsg" style="padding: 20px; text-align: center;">
      <button onclick="promptLogin_chat()" style="padding: 10px 15px; border: none; border-radius: 8px; background: var(--green-1); color: white; cursor: pointer;">
        Inicia sesión para usar el chat
      </button>
    </div>
  <?php endif; ?>
</div>

<!-- SCRIPTS -->
  <script>
    // SweetAlert prompt for login (used in menu and CTA)
    function promptLogin(){
      Swal.fire({
        title: 'Inicia sesión',
        text: 'Para agendar una cita debes iniciar sesión.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Iniciar sesión',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#0B6E4F'
      }).then((result)=>{
        if(result.isConfirmed){
          window.location.href = 'login.php';
        }
      });
    }


    function promptLogin_chat(){
      Swal.fire({
        title: 'Inicia sesión',
        text: 'Para Consultar con MediBot, debes iniciar sesión.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Iniciar sesión',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#0B6E4F'
      }).then((result)=>{
        if(result.isConfirmed){
          window.location.href = 'login.php';
        }
      });
    }


    // SweetAlert prompt for login (used for shopping cart)
    function promptLoginCart(){
      Swal.fire({
        title: 'Inicia sesión',
        text: 'Para acceder al carrito de compras debes iniciar sesión.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Iniciar sesión',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#0B6E4F'
      }).then((result)=>{
        if(result.isConfirmed){
          window.location.href = 'login.php';
        }
      });
    }

    // Behavior: CTA Agendar (desktop)
    document.addEventListener('DOMContentLoaded', function(){
      const cta = document.getElementById('cta-agendar');
      if(cta){
        cta.addEventListener('click', function(){
          // if logged in, redirect; server-side handles $logueado check for showing button
          window.location.href = 'agendar_cita/agendar_cita.php';
        });
      }

      // Card click handlers (Compara precios and Agenda)
      const cardPrecios = document.getElementById('card-precios');
      const cardCitas = document.getElementById('card-citas');
      const cardAliados= document.getElementById('card-aliados');
      const cardBot= document.getElementById('card-bot');

      if(cardBot){
        cardBot.addEventListener('click', function(e){
          e.preventDefault();
          <?php if($logueado): ?>
            window.location.href = 'chatbot.php';
          <?php else: ?>
            window.location.href = 'chatbot.php';
          <?php endif; ?>
        });
      }


      if(cardAliados){
        cardAliados.addEventListener('click', function(e){
          e.preventDefault();
          <?php if($logueado): ?>
            window.location.href = '../aliados/aliados.php';
          <?php else: ?>
            window.location.href = '../aliados/aliados.php';
          <?php endif; ?>
        });
      }


      if(cardPrecios){
        cardPrecios.addEventListener('click', function(e){
          e.preventDefault();
          <?php if($logueado): ?>
            window.location.href = 'carrito/carrito_cata.php';
          <?php else: ?>
           window.location.href = 'carrito/carrito_cata.php';
          <?php endif; ?>
        });
      }

      if(cardCitas){
        cardCitas.addEventListener('click', function(e){
          e.preventDefault();
          <?php if($logueado): ?>
            window.location.href = 'agendar_cita/agendar_cita.php';
          <?php else: ?>
            promptLogin();
          <?php endif; ?>
        });
      }


      // Hover parallax on hero visual (mouse move)
      const heroVisual = document.getElementById('heroVisual');
      const heroImg = document.getElementById('heroImg');
      if(heroVisual){
        heroVisual.addEventListener('mousemove', function(ev){
          const rect = heroVisual.getBoundingClientRect();
          const x = (ev.clientX - rect.left) / rect.width - 0.5;
          const y = (ev.clientY - rect.top) / rect.height - 0.5;
          heroVisual.style.transform = `translateZ(0) rotateX(${ -y * 6 }deg) rotateY(${ x * 8 }deg) translateY(${ -y * 6 }px)`;
          heroImg.style.transform = `translate(${ x * 8 }px, ${ y * 6 }px) scale(1.02)`;
        });
        heroVisual.addEventListener('mouseleave', function(){
          heroVisual.style.transform = 'translateZ(0) rotateX(0deg) rotateY(0deg) translateY(0)';
          heroImg.style.transform = 'translate(0,0) scale(1)';
        });
      }

      // Entrance animations via IntersectionObserver
      const io = new IntersectionObserver((entries)=>{
        entries.forEach(entry=>{
          if(entry.isIntersecting){
            entry.target.style.transition = 'all .8s cubic-bezier(.2,.9,.3,1)';
            entry.target.style.opacity = 1;
            entry.target.style.transform = 'translateY(0)';
            io.unobserve(entry.target);
          }
        });
      }, {threshold: 0.16});

      // Prepare elements
      document.querySelectorAll('.beneficio, .hero-visual, .hero-left, .sobre-desc').forEach(el=>{
        el.style.opacity = 0;
        el.style.transform = 'translateY(18px)';
        io.observe(el);
      });

      // Tilt effect on cards (mouse)
      document.querySelectorAll('.beneficio').forEach(card=>{
        card.addEventListener('mousemove', function(e){
          const rect = card.getBoundingClientRect();
          const x = (e.clientX - rect.left) / rect.width - 0.5;
          const y = (e.clientY - rect.top) / rect.height - 0.5;
          card.style.transform = `perspective(800px) rotateX(${ -y * 6 }deg) rotateY(${ x * 8 }deg) translateY(-6px)`;
        });
        card.addEventListener('mouseleave', function(){
          card.style.transform = '';
        });
      });

    }); // DOMContentLoaded
  </script>

  <!-- SweetAlert bienvenida (manteniendo la lógica original del código) -->
  <?php if ($mostrar_bienvenida): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function(){
      Swal.fire({
        title: '¡Bienvenido, <?= htmlspecialchars($usuario_nombre, ENT_QUOTES, 'UTF-8') ?>!',
        text: 'Has iniciado sesión correctamente en MediCorpEx.',
        icon: 'success',
        background: '#f0fdf4',
        color: '#000',
        confirmButtonText: 'Entrar',
        confirmButtonColor: '#4caf50',
        backdrop: 'rgba(0,0,0,0.4)'
      });
    });
  </script>
  <?php endif; ?>

  <!-- SweetAlert cierre de sesión (manteniendo la lógica original) -->
  <?php if(isset($_GET['cerrada']) && $_GET['cerrada']==1): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function(){
      Swal.fire({
        title:'¡Sesión cerrada!',
        text:'Has cerrado sesión correctamente.',
        icon:'success',
        confirmButtonText:'OK',
        background:'#f0f0f0',
        backdrop:true
      });
    });
  </script>
  <?php endif; ?>


<script>
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
const prev = document.querySelector('.prev');
const next = document.querySelector('.next');

let index = 0;
let interval = setInterval(showNextSlide, 5000);

function showSlide(i) {
  slides.forEach(slide => slide.classList.remove('active'));
  dots.forEach(dot => dot.classList.remove('active'));
  slides[i].classList.add('active');
  dots[i].classList.add('active');
}

function showNextSlide() {
  index = (index + 1) % slides.length;
  showSlide(index);
}

function showPrevSlide() {
  index = (index - 1 + slides.length) % slides.length;
  showSlide(index);
}

next.addEventListener('click', () => {
  showNextSlide();
  resetTimer();
});

prev.addEventListener('click', () => {
  showPrevSlide();
  resetTimer();
});

dots.forEach((dot, i) => {
  dot.addEventListener('click', () => {
    index = i;
    showSlide(index);
    resetTimer();
  });
});

function resetTimer() {
  clearInterval(interval);
  interval = setInterval(showNextSlide, 5000);
}





// --- Chat flotante ---
  const helpBtn = document.getElementById('helpBtn');
  const chatFloating = document.getElementById('chatFloating');
  const closeChat = document.getElementById('closeChat');

  if(helpBtn){
    helpBtn.addEventListener('click', () => {
      <?php if($logueado): ?>
        // Si el usuario está logueado, abre el chat
        chatFloating.style.display = 'flex';
      <?php else: ?>
        // Si NO está logueado, muestra la alerta
        promptLogin_chat();
      <?php endif; ?>
    });
  }

  if(closeChat){
    closeChat.addEventListener('click', () => {
      chatFloating.style.display = 'none';
    });
  }
</script>

</body>
</html>
