<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Variables de sesión
$usuario_nombre = $_SESSION['usuario'] ?? '';
$usuario_foto = $_SESSION['Foto'] ?? 'img/default-user.png';
$logueado = !empty($usuario_nombre);
?>

<nav>
  <div class="logo">MediCorpex</div>

  <!-- Botón hamburguesa -->
  <button class="menu-toggle" id="menu-toggle">
    <i class="fas fa-bars"></i>
  </button>

  <!-- Contenedor de links -->
  <div class="nav-links" id="nav-links">

    <!-- Mensaje de bienvenida -->
    <?php if ($logueado): ?>
      <div class="welcome-message">
        <img src="<?= htmlspecialchars($usuario_foto) ?>" alt="Foto de usuario">
        <span>Bienvenido, <?= htmlspecialchars($usuario_nombre) ?></span>
      </div>
    <?php endif; ?>

    <!-- Distribución en columnas -->
    <div class="nav-columns">
      
      <!-- Columna izquierda -->
      <div class="nav-column">
        <h4>Navegación</h4>
        <a href="http://localhost/pag_principal.php"><i class="fas fa-home"></i> Inicio</a>
        <a href="http://localhost/sobre_nosotros.php"><i class="fas fa-users"></i> Sobre Nosotros</a>
        <a href="contacto.php"><i class="fas fa-envelope"></i> Contáctenos</a>
      </div>

      <!-- Columna derecha -->
      <div class="nav-column">
        <h4>Acciones</h4>
        <?php if(!$logueado): ?>
          <a href="#" class="primary" onclick="promptLogin()"><i class="fas fa-calendar-check"></i> Agenda tu cita</a>
          <a href="http://localhost/login.php" class="cta"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</a>
        <?php else: ?>
          <a href="http://localhost/agendar_cita/agendar_cita.php" class="primary"><i class="fas fa-calendar-check"></i> Agenda tu cita</a>
          <a href="http://localhost/mis_citas.php"><i class="fas fa-notes-medical"></i> Mis citas</a>
          <a href="carrito/ver_carrito.php"><i class="fas fa-shopping-cart"></i> Carrito</a>
        <?php endif; ?>
      </div>
    </div> <!-- cierre nav-columns -->

    <!-- Botón de cerrar sesión abajo -->
    <?php if($logueado): ?>
      <a href="http://localhost/cerrar_sesion.php" class="logout"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    <?php endif; ?>

  </div>
</nav>

<style>
:root {
  --verde: #2E8B57;
  --verde-hover: #0B6E4F;
  --cta: #FFD700;
  --cta-hover: #FFC107;
  --logout: #e63946;
  --logout-hover: #c1121f;
  --glass: rgba(46, 139, 87, 0.65);
}

/* NAVBAR */
nav {
  position: fixed;
  top: 15px;
  left: 50%;
  transform: translateX(-50%);
  width: 100%;
  max-width: 1100px;
  background: var(--glass);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 20px;
  backdrop-filter: blur(10px);
  border-radius: 20px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
  z-index: 1000;
}

.logo {
  font-weight: 800;
  font-size: 1.8rem;
  color: white;
}

.menu-toggle {
  font-size: 1.8rem;
  cursor: pointer;
  color: white;
  background: none;
  border: none;
}

/* LINKS */
.nav-links {
  position: absolute;
  top: 100%;
  right: 0;
  background: var(--glass);
  backdrop-filter: blur(12px);
  border-radius: 18px;
  margin-top: 12px;
  padding: 24px;
  display: flex;
  flex-direction: column; /* flex vertical */
  gap: 20px;
  opacity: 0;
  transform: translateY(-10px);
  pointer-events: none;
  transition: all 0.3s ease;
  min-width: 500px;
  max-height: 90vh;
  box-shadow: 0 10px 25px rgba(0,0,0,0.18);
}

.nav-links.show {
  opacity: 1;
  transform: translateY(0);
  pointer-events: auto;
  overflow-y: auto; /* scroll si es muy largo */
}

/* Bienvenida */
.welcome-message {
  text-align: center;
  font-size: 1rem;
  font-weight: bold;
  color: #000;
  border-bottom: 1px solid rgba(0,0,0,0.2);
  padding-bottom: 12px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
}

.welcome-message img {
  width: 65px;
  height: 65px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #000;
}

/* Distribución en columnas */
.nav-columns {
  display: grid;
  grid-template-columns: 1fr 1fr; /* siempre dos columnas */
  gap: 20px;
}

.nav-column h4 {
  font-size: 1.1rem;
  color: #000;
  margin-bottom: 10px;
  font-weight: bold;
  border-bottom: 1px solid rgba(0,0,0,0.2);
  padding-bottom: 5px;
}

/* Enlaces */
.nav-links a {
  display: block;
  color: #000;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
  padding: 10px 14px;
  border-radius: 10px;
  font-size: 1rem;
}

.nav-links a:hover {
  background: rgba(0,0,0,0.1);
}

/* Acciones destacadas */
.nav-links a.cta {
  background: var(--cta);
  color: #000;
  font-weight: 600;
  text-align: center;
}

.nav-links a.cta:hover {
  background: var(--cta-hover);
}

.nav-links a.primary {
  background: var(--verde);
  color: #fff;
  font-weight: 600;
  text-align: center;
}

.nav-links a.primary:hover {
  background: var(--verde-hover);
}

/* Botón cerrar sesión */
.nav-links a.logout {
  margin-top: auto;   /* siempre al final */
  width: 100%;
  display: block;
  background: var(--logout);
  color: white;
  font-weight: 600;
  text-align: center;
  padding: 12px;
  border-radius: 12px;
}

.nav-links a.logout:hover {
  background: var(--logout-hover);
  transform: scale(1.05);
}
</style>

<script>
const toggleBtn = document.getElementById("menu-toggle");
const navLinks = document.getElementById("nav-links");

toggleBtn.addEventListener("click", () => {
  navLinks.classList.toggle("show");
  toggleBtn.innerHTML = navLinks.classList.contains("show")
    ? '<i class="fas fa-times"></i>'
    : '<i class="fas fa-bars"></i>';
});
</script>
