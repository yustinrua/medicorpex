<?php
include("../conexion.php");
include("../nav.php");

// Traemos empresas ordenadas por ranking (suponiendo campo RANKING y Calificacion)
$query = "SELECT ID_EMPRESA, NOMBRE, foto, Calificacion 
                         FROM EMPRESA 
                         ORDER BY Calificacion DESC";
$result = $conexion->query($query);
$empresas = $result->fetch_all(MYSQLI_ASSOC);

// Función para imprimir estrellas
function renderStars($rating) {
  $html = "";
  for ($i = 1; $i <= 5; $i++) {
    if ($i <= $rating) {
      $html .= '<i class="fa-solid fa-star"></i>'; // estrella llena
    } else {
      $html .= '<i class="fa-regular fa-star"></i>'; // estrella vacía
    }
  }
  return $html;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ranking de Aliados</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <style>

    :root {
  --green-1:#0B6E4F;
  --green-2:#2E8B57;
  --accent:#50C878;
  --pink:#FFC0CB;
  --glass: rgba(255,255,255,0.14);
  --white-opaque: rgba(255,255,255,0.95);
  --card-bg: #ffffff;
  --muted:#6b6b6b;
  --gold: #FFD700;
  --silver: #C0C0C0;
  --bronze: #CD7F32;
}

    h2 {
  text-align: center;
  margin: 100px 0 40px;
  font-size: 3rem;
  font-weight: 900;
  color: #fff;
  letter-spacing: 2px;
  text-transform: uppercase;
  text-shadow: 0 4px 10px rgba(0,0,0,0.6);
  position: relative;
}

h2::after {
  content: "";
  display: block;
  width: 80px;
  height: 4px;
  background: var(--gold);
  margin: 12px auto 0;
  border-radius: 2px;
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

    }
    h2 {
      text-align: center;
      margin: 140px 0 40px;
      font-size: 2.6rem;
      font-weight: 800;
      color: #fff;
    }

    /* PODIO */
    .podio {
      display: flex;
      justify-content: center;
      align-items: flex-end;
      gap: 2rem;
      margin-bottom: 3rem;
    }
    .puesto {
      background: rgba(255,255,255,0.1);
      border-radius: 14px;
      text-align: center;
      padding: 1rem;
      flex: 1;
      max-width: 220px;
      transition: transform 0.3s;
    }
    .puesto img {
      width: 100px;
      height: 100px;
      object-fit: contain;
      background: #fff;
      border-radius: 50%;
      padding: 8px;
      margin-bottom: 1rem;
    }
    .puesto h3 { font-size: 1.2rem; margin: 0.5rem 0; color: #fff; }
    .puesto span { display:block; font-size: 1rem; font-weight: bold; margin-bottom: .6rem; }
    .puesto.gold { border: 3px solid var(--gold); transform: scale(1.1); }
    .puesto.silver { border: 3px solid var(--silver); }
    .puesto.bronze { border: 3px solid var(--bronze); }
    .puesto:hover { transform: scale(1.15); }

    .stars { color: #FFD700; margin-bottom: 0.5rem; font-size: 1.1rem; }

    .btn-ver {
      background: var(--green-1);
      color: #fff;
      padding: 0.5rem 1rem;
      border-radius: 8px;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 600;
      transition: background 0.3s;
      display: inline-block;
    }
    .btn-ver:hover { background: var(--green-2); }

    /* RESTO */
    .aliados-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.5rem;
      padding: 2rem;
      max-width: 1200px;
      margin: 0 auto 3rem;
    }
    .aliado-card {
      background: rgba(255,255,255,0.05);
      border-radius: 14px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 1rem;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .aliado-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    }
    .aliado-card img {
      width: 100px;
      height: 100px;
      object-fit: contain;
      background: #fff;
      border-radius: 50%;
      margin-bottom: 1rem;
    }
    .aliado-card h3 {
      font-size: 1.1rem;
      color: #fff;
      margin-bottom: 0.3rem;
      text-align: center;
    }
    .ranking-num {
      font-weight: bold;
      color: #FFD700;
      margin-bottom: 0.5rem;
    }

    .ver-mas {
      display: block;
      margin: 0 auto 4rem;
      background: #FFD700;
      color: #000;
      padding: 0.9rem 2rem;
      border-radius: 10px;
      text-decoration: none;
      font-size: 1.1rem;
      font-weight: bold;
      transition: transform 0.3s, background 0.3s;
      text-align:center;
    }
    .ver-mas:hover {
      background: #FFC300;
      transform: scale(1.05);
    }
  </style>
</head>
<body>

<h2>🏆 Ranking de Aliados</h2>

<!-- TOP 3 -->
<div class="podio">
  <?php if(count($empresas) >= 3): ?>
    <div class="puesto silver">
      <img src="<?php echo $empresas[1]['foto'] ?: 'rutas_fotos/default.jpeg'; ?>" alt="">
      <h3><?php echo $empresas[1]['NOMBRE']; ?></h3>
      <span>🥈 2° Lugar</span>
      <div class="stars"><?php echo renderStars($empresas[1]['Calificacion']); ?></div>
      <a href="aliado_productos.php?id=<?php echo $empresas[1]['ID_EMPRESA']; ?>" class="btn-ver">Ver más</a>
    </div>
    <div class="puesto gold">
      <img src="<?php echo $empresas[0]['foto'] ?: 'rutas_fotos/default.jpeg'; ?>" alt="">
      <h3><?php echo $empresas[0]['NOMBRE']; ?></h3>
      <span>🥇 1° Lugar</span>
      <div class="stars"><?php echo renderStars($empresas[0]['Calificacion']); ?></div>
      <a href="aliado_productos.php?id=<?php echo $empresas[0]['ID_EMPRESA']; ?>" class="btn-ver">Ver más</a>
    </div>
    <div class="puesto bronze">
      <img src="<?php echo $empresas[2]['foto'] ?: 'rutas_fotos/default.jpeg'; ?>" alt="">
      <h3><?php echo $empresas[2]['NOMBRE']; ?></h3>
      <span>🥉 3° Lugar</span>
      <div class="stars"><?php echo renderStars($empresas[2]['Calificacion']); ?></div>
      <a href="aliado_productos.php?id=<?php echo $empresas[2]['ID_EMPRESA']; ?>" class="btn-ver">Ver más</a>
    </div>
  <?php endif; ?>
</div>

<!-- RESTO -->
<div class="aliados-container">
  <?php for($i = 3; $i < count($empresas); $i++): ?>
    <div class="aliado-card">
      <div class="ranking-num">#<?php echo $i+1; ?></div>
      <img src="<?php echo $empresas[$i]['foto'] ?: 'rutas_fotos/default.jpeg'; ?>" alt="">
      <h3><?php echo $empresas[$i]['NOMBRE']; ?></h3>
      <div class="stars"><?php echo renderStars($empresas[$i]['Calificacion']); ?></div>
      <a href="aliado_productos.php?id=<?php echo $empresas[$i]['ID_EMPRESA']; ?>" class="btn-ver">Ver productos</a>
    </div>
  <?php endfor; ?>
</div>



<footer>
  <?php include("../footer.php"); ?>
</footer>

</body>
</html>
