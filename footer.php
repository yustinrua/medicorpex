<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>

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


    </style>
</head>
<body>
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
    
</body>
</html>