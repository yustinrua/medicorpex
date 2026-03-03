<?php
session_start();

// Variables de sesión
$usuario_nombre = $_SESSION['usuario'] ?? '';
$logueado = isset($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Nuestro Equipo - MediCorpEx</title>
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

    /* NAV */
    nav {
      position:fixed;
      top:12px;
      left:50%;
      transform:translateX(-50%);
      width:92%;
      max-width:1200px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:20px;
      padding:14px 20px;
      backdrop-filter: blur(8px);
      background: var(--glass);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 20px;
      z-index: 1000;
    }

    .logo {
      font-size: 1.4rem;
      font-weight: 800;
      color: white;
      text-decoration: none;
    }

    .nav-links {
      display: flex;
      gap: 25px;
      align-items: center;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
      padding: 8px 16px;
      border-radius: 12px;
    }

    .nav-links a:hover {
      background: rgba(255,255,255,0.2);
      transform: translateY(-2px);
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 15px;
      color: white;
    }

    .user-info .welcome {
      font-weight: 500;
    }

    .logout-btn {
      background: rgba(255,255,255,0.2);
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 12px;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .logout-btn:hover {
      background: rgba(255,255,255,0.3);
      transform: translateY(-2px);
    }

    /* MAIN CONTENT */
    .main-content {
      padding: 120px 20px 60px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .hero-section {
      text-align: center;
      margin-bottom: 80px;
    }

    .hero-title {
      font-size: 3.5rem;
      font-weight: 800;
      color: white;
      margin-bottom: 20px;
      text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    .hero-subtitle {
      font-size: 1.3rem;
      color: rgba(255,255,255,0.9);
      font-weight: 400;
      max-width: 600px;
      margin: 0 auto;
      line-height: 1.6;
    }

    /* FLOATING BUTTON */
    .floating-btn {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 60px;
      height: 60px;
      background: var(--accent);
      border: none;
      border-radius: 50%;
      color: white;
      font-size: 1.5rem;
      cursor: pointer;
      box-shadow: 0 8px 25px rgba(80, 200, 120, 0.4);
      transition: all 0.3s ease;
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .floating-btn:hover {
      transform: translateY(-5px) scale(1.1);
      box-shadow: 0 12px 35px rgba(80, 200, 120, 0.6);
      background: var(--green-2);
    }

    .floating-btn i {
      transition: transform 0.3s ease;
    }

    .floating-btn:hover i {
      transform: scale(1.2);
    }

    /* FLOATING MENU */
    .floating-menu {
      position: fixed;
      bottom: 100px;
      right: 30px;
      background: var(--white-opaque);
      border-radius: 20px;
      padding: 20px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.2);
      backdrop-filter: blur(10px);
      z-index: 999;
      opacity: 0;
      visibility: hidden;
      transform: translateY(20px);
      transition: all 0.3s ease;
    }

    .floating-menu.active {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .floating-menu-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 16px;
      border-radius: 12px;
      color: var(--green-1);
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
      margin-bottom: 8px;
    }

    .floating-menu-item:last-child {
      margin-bottom: 0;
    }

    .floating-menu-item:hover {
      background: var(--accent);
      color: white;
      transform: translateX(-5px);
    }

    .floating-menu-item i {
      width: 20px;
      text-align: center;
    }

    /* TEAM SECTION */
    .team-section {
      background: var(--white-opaque);
      border-radius: 30px;
      padding: 60px 40px;
      margin: 40px 0;
      backdrop-filter: blur(10px);
      box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    }

    .section-title {
      text-align: center;
      font-size: 2.5rem;
      font-weight: 800;
      color: var(--green-1);
      margin-bottom: 20px;
    }

    .section-subtitle {
      text-align: center;
      font-size: 1.1rem;
      color: var(--muted);
      margin-bottom: 50px;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 40px;
      margin-top: 50px;
    }

    .team-card {
      background: var(--card-bg);
      border-radius: 20px;
      padding: 30px;
      text-align: center;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      border: 1px solid rgba(80, 200, 120, 0.1);
    }

    .team-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    }

    .team-avatar {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--green-1), var(--accent));
      margin: 0 auto 25px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      color: white;
      box-shadow: 0 10px 30px rgba(11, 110, 79, 0.3);
    }

    .team-name {
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--green-1);
      margin-bottom: 10px;
    }

    .team-role {
      font-size: 1rem;
      color: var(--accent);
      font-weight: 600;
      margin-bottom: 15px;
    }

    .team-description {
      font-size: 0.95rem;
      color: var(--muted);
      line-height: 1.6;
      margin-bottom: 20px;
    }

    .team-social {
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .social-link {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: var(--green-1);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .social-link:hover {
      background: var(--accent);
      transform: translateY(-3px);
    }

    /* CONTACT SECTION */
    .contact-section {
      background: var(--white-opaque);
      border-radius: 30px;
      padding: 60px 40px;
      margin: 40px 0;
      backdrop-filter: blur(10px);
      box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    }

    .contact-container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: start;
    }

    .contact-info h2 {
      font-size: 2.5rem;
      font-weight: 800;
      color: var(--green-1);
      margin-bottom: 20px;
    }

    .contact-info p {
      font-size: 1.1rem;
      color: var(--muted);
      margin-bottom: 40px;
      line-height: 1.6;
    }

    .social-links {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .social-item {
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 15px 20px;
      background: var(--card-bg);
      border-radius: 15px;
      text-decoration: none;
      color: var(--green-1);
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .social-item:hover {
      transform: translateX(10px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      background: var(--accent);
      color: white;
    }

    .social-icon {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: var(--green-1);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      transition: all 0.3s ease;
    }

    .social-item:hover .social-icon {
      background: white;
      color: var(--accent);
      transform: scale(1.1);
    }

    .social-text {
      flex: 1;
    }

    .social-text h4 {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 5px;
    }

    .social-text p {
      font-size: 0.9rem;
      opacity: 0.8;
      margin: 0;
    }

    .map-container {
      background: var(--card-bg);
      border-radius: 20px;
      padding: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .map-container h3 {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--green-1);
      margin-bottom: 20px;
      text-align: center;
    }

    .map-iframe {
      width: 100%;
      height: 300px;
      border: none;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .hero-title {
        font-size: 2.5rem;
      }
      
      .nav-links {
        display: none;
      }
      
      .team-grid {
        grid-template-columns: 1fr;
        gap: 30px;
      }
      
      .floating-btn {
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
      }

      .contact-container {
        grid-template-columns: 1fr;
        gap: 40px;
      }

      .contact-info h2 {
        font-size: 2rem;
      }

      .map-iframe {
        height: 250px;
      }
    }
  </style>
</head>
<body>
  <!-- NAVIGATION -->
  <nav>
    <a href="pag_principal.php" class="logo">MediCorpEx</a>
    <div class="nav-links">
      <a href="pag_principal.php">Inicio</a>
      <a href="Producto/Producto.php">Productos</a>
      <a href="Delivery/Delivery.php">Delivery</a>
      <a href="consulta_diagnostico/consulta_diagnostico.php">Diagnóstico</a>
    </div>
    <div class="user-info">
      <?php if ($logueado): ?>
        <span class="welcome">¡Hola, <?php echo htmlspecialchars($usuario_nombre); ?>!</span>
        <a href="login.php" class="logout-btn">Cerrar Sesión</a>
      <?php else: ?>
        <a href="login.php" class="logout-btn">Iniciar Sesión</a>
      <?php endif; ?>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <!-- HERO SECTION -->
    <div class="hero-section">
      <h1 class="hero-title">Nuestro Equipo</h1>
      <p class="hero-subtitle">
        Conoce a los profesionales que hacen posible MediCorpEx, 
        comprometidos con tu salud y bienestar.
      </p>
    </div>

    <!-- FOUNDERS SECTION -->
    <div class="team-section" id="fundadores">
      <h2 class="section-title">Nuestros Fundadores</h2>
      <p class="section-subtitle">
        Los visionarios que dieron vida a MediCorpEx, 
        comprometidos con revolucionar la atención médica.
      </p>
      
      <div class="team-grid">
        <!-- Fundador 1 -->
        <div class="team-card">
          <div class="team-avatar">
            <i class="fas fa-crown"></i>
          </div>
          <h3 class="team-name">. Ing. Yustin Alexander Rua Gonzales</h3>
          <p class="team-role">Fundador y CEO</p>
          <p class="team-description">
            Visionario de la medicina digital con más de 20 años de experiencia. 
            Lideró la creación de MediCorpEx con la misión de democratizar la salud.
          </p>
          <div class="team-social">
            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
          </div>
        </div>

        <!-- Fundador 2 -->
        <div class="team-card">
          <div class="team-avatar">
            <i class="fas fa-lightbulb"></i>
          </div>
          <h3 class="team-name">Ing. David Roman Montoya</h3>
          <p class="team-role">Co-fundadora y CTO</p>
          <p class="team-description">
            Ingeniera en sistemas especializada en salud digital. 
            Desarrolló la plataforma tecnológica que hace posible nuestros servicios.
          </p>
          <div class="team-social">
            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="social-link"><i class="fab fa-github"></i></a>
            <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
          </div>
        </div>

        <!-- Fundador 3 -->
        <div class="team-card">
          <div class="team-avatar">
            <i class="fas fa-chart-line"></i>
          </div>
          <h3 class="team-name">Contador. Jeronimo Rodas Torres</h3>
          <p class="team-role">Co-fundador y CFO</p>
          <p class="team-description">
            Experto en finanzas y estrategia empresarial. 
            Su visión financiera permitió el crecimiento sostenible de MediCorpEx.
          </p>
          <div class="team-social">
            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
          </div>
        </div>

        <!-- Fundador 4 -->
        <div class="team-card">
          <div class="team-avatar">
            <i class="fas fa-handshake"></i>
          </div>
          <h3 class="team-name">Lic. Raul David Mejia Morales</h3>
          <p class="team-role">Co-fundadora y Directora Médica</p>
          <p class="team-description">
            Especialista en medicina preventiva y salud pública. 
            Su experiencia clínica definió los estándares de calidad de MediCorpEx.
          </p>
          <div class="team-social">
            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
            <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
          </div>
        </div>
      </div>
    </div>

    <!-- TEAM SECTION -->
    <div class="team-section" id="equipo">
      <h2 class="section-title">Conoce a Nuestro Equipo</h2>
      <p class="section-subtitle">
        Un equipo multidisciplinario de profesionales de la salud 
        dedicados a brindarte la mejor atención médica.
      </p>
      
      <div class="team-grid">
        <!-- Perfil 1 -->
        <div class="team-card">
          <div class="team-avatar">
            <i class="fas fa-user-md"></i>
          </div>
          <h3 class="team-name">Dr. Carlos Mendoza</h3>
          <p class="team-role">Director Médico</p>
          <p class="team-description">
            Especialista en medicina interna con más de 15 años de experiencia. 
            Lidera nuestro equipo médico con pasión y dedicación.
          </p>
          <div class="team-social">
            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
          </div>
        </div>

        <!-- Perfil 2 -->
        <div class="team-card">
          <div class="team-avatar">
            <i class="fas fa-user-nurse"></i>
          </div>
          <h3 class="team-name">Dra. Ana Rodríguez</h3>
          <p class="team-role">Coordinadora de Enfermería</p>
          <p class="team-description">
            Enfermera especializada en cuidados intensivos. 
            Su experiencia y calidez humana marcan la diferencia en cada consulta.
          </p>
          <div class="team-social">
            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
            <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
          </div>
        </div>

        <!-- Perfil 3 -->
        <div class="team-card">
          <div class="team-avatar">
            <i class="fas fa-stethoscope"></i>
          </div>
          <h3 class="team-name">Dr. Miguel Torres</h3>
          <p class="team-role">Especialista en Cardiología</p>
          <p class="team-description">
            Cardiólogo con amplia experiencia en diagnóstico y tratamiento 
            de enfermedades cardiovasculares. Comprometido con la prevención.
          </p>
          <div class="team-social">
            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
          </div>
        </div>

        <!-- Perfil 4 -->
        <div class="team-card">
          <div class="team-avatar">
            <i class="fas fa-heartbeat"></i>
          </div>
          <h3 class="team-name">Dra. Laura González</h3>
          <p class="team-role">Psicóloga Clínica</p>
          <p class="team-description">
            Especialista en salud mental y bienestar emocional. 
            Su enfoque integral complementa perfectamente nuestro servicio médico.
          </p>
          <div class="team-social">
            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
          </div>
        </div>
      </div>
    </div>

    

         
            


  <!-- FLOATING MENU -->
  <div class="floating-menu" id="floatingMenu">
    <a href="#" class="floating-menu-item" onclick="scrollToSection('fundadores')">
      <i class="fas fa-crown"></i>
      <span>Fundadores</span>
    </a>
    <a href="#" class="floating-menu-item" onclick="scrollToSection('equipo')">
      <i class="fas fa-users"></i>
      <span>Equipo</span>
    </a>
  </div>

  <!-- FLOATING BUTTON -->
  <button class="floating-btn" onclick="toggleFloatingMenu()" title="Ver nuestro equipo">
    <i class="fas fa-users"></i>
  </button>

  <script>
    function toggleFloatingMenu() {
      const menu = document.getElementById('floatingMenu');
      menu.classList.toggle('active');
    }

    function scrollToSection(sectionId) {
      const section = document.getElementById(sectionId);
      if (section) {
        section.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
      // Cerrar el menú después de hacer clic
      document.getElementById('floatingMenu').classList.remove('active');
    }

    // Cerrar el menú flotante al hacer clic fuera de él
    document.addEventListener('click', function(event) {
      const menu = document.getElementById('floatingMenu');
      const button = document.querySelector('.floating-btn');
      
      if (!menu.contains(event.target) && !button.contains(event.target)) {
        menu.classList.remove('active');
      }
    });

    // Smooth scroll for all anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  </script>
</body>
</html>