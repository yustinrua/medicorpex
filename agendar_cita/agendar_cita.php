<?php
session_start();

// Conexión a la base de datos
$conn = new mysqli("localhost", "root", "", "medicorpex");

// Verifica si hubo un error de conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$sql2 = "SELECT * FROM especialidad";
$result2 = $conn->query($sql2);

// Capturar especialidad seleccionada
$especialidadSeleccionada = isset($_POST['especialidad']) ? intval($_POST['especialidad']) : 0;

// Consultar médicos solo si hay especialidad seleccionada
$medicos = [];
if ($especialidadSeleccionada > 0) {
    $sqlMedicos = "SELECT usuario_id, NOMBRE FROM usuario WHERE TIPO_USUARIO = 'MED' AND Especializacion = $especialidadSeleccionada";
    $resultMedicos = $conn->query($sqlMedicos);

    if ($resultMedicos && $resultMedicos->num_rows > 0) {
        while ($row = $resultMedicos->fetch_assoc()) {
            $medicos[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agendar Cita - MediCorpEx</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <style>
  * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #0B6E4F, #2E8B57, #50C878, #FFC0CB);
      color: white;
    }

    /* Estilos del header y nav */
header {
  background: rgba(255, 255, 255, 0.95);
  padding: 15px 40px;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
  z-index: 999;
}

header nav {
  display: flex;
  justify-content: space-between; /* Logo a la izquierda, botón a la derecha */
  align-items: center;
}

.logo-link h1 {
  margin: 0;
  font-size: 28px;
  color: #0B6E4F;
  font-weight: 700;
}

/* Ocultar bullets en el ul */
header nav ul {
  list-style: none;
  margin: 0;
  padding: 0;
}

header nav ul li {
  display: inline-block;
}

/* Botón Inicio */
header nav .btn-inicio {
  background: linear-gradient(135deg, #0B6E4F, #2E8B57);
  color: #fff;
  font-weight: bold;
  padding: 10px 22px;
  border-radius: 50px;
  text-decoration: none;
  box-shadow: 0 4px 12px rgba(11, 110, 79, 0.4);
  transition: all 0.3s ease-in-out;
  position: relative;
  overflow: hidden;
}

header nav .btn-inicio::before {
  content: "";
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: rgba(255, 255, 255, 0.2);
  transform: skewX(-25deg);
  transition: left 0.4s;
}

header nav .btn-inicio:hover::before {
  left: 100%;
}

header nav .btn-inicio:hover {
  background: linear-gradient(135deg, #2E8B57, #50C878);
  box-shadow: 0 6px 16px rgba(46, 139, 87, 0.6);
  transform: translateY(-2px);
}

    header h1 {
      font-size: 28px;
      color: #0B6E4F;
    }

    .form-container {
      margin: 120px auto;
      background-color: rgba(255, 255, 255, 0.95);
      color: #333;
      max-width: 600px;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #0B6E4F;
    }

    form label {
      display: block;
      margin: 15px 0 5px;
      font-weight: 600;
    }

    /* Estilo base del logo */
.logo-link {
  color: #0B6E4F;
  text-decoration: none;
  position: relative;
  display: inline-block;
  font-weight: bold;
  overflow: hidden;
}

/* Animación tipo "brillo" igual al botón */
.logo-link::before {
  content: "";
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: rgba(255, 255, 255, 0.3);
  transform: skewX(-25deg);
  transition: left 0.4s ease-in-out;
}

/* Efecto hover: pasa el brillo */
.logo-link:hover::before {
  left: 100%;
}

/* Cambio sutil de color y ligera elevación */
.logo-link:hover h1 {
  color: #2E8B57;
  transform: translateY(-2px);
  transition: color 0.3s ease, transform 0.3s ease;
}




    form input, form select {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    form button {
      background-color: #0B6E4F;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 20px;
      width: 100%;
    }

    form button:hover {
      background-color: #007d59;
    }

  

</style>


</head>



<body>



<header>
    <nav>
        <a href="..\pag_principal.php" class="logo-link">
            <h1>MediCorpEx</h1>
        </a>
        <ul>
            <li><a href="..\pag_principal.php" class="btn-inicio">Inicio</a></li>
        </ul>
    </nav>
</header>



<div class="form-container">
  <h2>Agendar Nueva Cita</h2>

  <!-- ÚNICO FORMULARIO -->
  <form action="agendar_cita.php" method="POST">
    <label for="fecha">Fecha:</label>
    <input type="date" name="fecha" id="fecha" value="<?= $_POST['fecha'] ?? '' ?>">

    <label for="hora">Hora:</label>
    <input type="time" name="hora" id="hora" value="<?= $_POST['hora'] ?? '' ?>">

    <!-- Especialidad -->
    <label for="especialidad">Especialidad:</label>
    <select name="especialidad" id="especialidad" onchange="this.form.submit()">
        <option value="">Seleccione una especialidad</option>
        <?php while ($row = $result2->fetch_assoc()): ?>
            <option value="<?= $row['Id_Especialidad'] ?>" <?= ($especialidadSeleccionada == $row['Id_Especialidad']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($row['Descripcion']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <!-- Médico -->
    <label for="medico">Médico:</label>
    <select name="medico" id="medico">
        <option value="">Seleccione un médico</option>
        <?php foreach ($medicos as $medico): ?>
            <option value="<?= $medico['usuario_id'] ?>"><?= htmlspecialchars($medico['NOMBRE']) ?></option>
        <?php endforeach; ?>
    </select>

    <!-- Motivo -->
    <label for="motivo">Motivo:</label>
    <input type="text" name="motivo" id="motivo" value="<?= $_POST['motivo'] ?? '' ?>">

    <!-- Botón final -->
    <button type="submit" formaction="guardar_cita.php">Agendar Cita</button>
  </form>
</div>
</body>
</html>
