<?php
$host = 'localhost';
$db = 'medicorpex';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verificar que los campos existan
    if (!isset($_POST['CODIGO']) || !isset($_POST['DESCRIPCION']) || !isset($_POST['FUNCION'])) {
        throw new Exception("Faltan campos requeridos en el formulario");
    }

    $CODIGO = filter_var($_POST['CODIGO'], FILTER_SANITIZE_STRING);
    $DESCRIPCION = filter_var($_POST['DESCRIPCION'], FILTER_SANITIZE_STRING);
    $FUNCION = filter_var($_POST['FUNCION'], FILTER_SANITIZE_STRING);

    // Validar que no estén vacíos
    if (empty($CODIGO) || empty($DESCRIPCION) || empty($FUNCION)) {
        throw new Exception("Los campos no pueden estar vacíos");
    }

    $sql = "INSERT INTO tipo_de_usuario (CODIGO, DESCRIPCION, FUNCION)
            VALUES (:CODIGO, :DESCRIPCION, :FUNCION)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':CODIGO' => $CODIGO,
        ':DESCRIPCION' => $DESCRIPCION,
        ':FUNCION' => $FUNCION
    ]);

    header("Location: Tipo_usuario.php");
    exit;
} catch (PDOException $e) {
    $error = $e->getCode();
    
    if ($error == 23000) {
        echo '<script>
            confirmar = confirm("Ese código de tipo de usuario ya existe");
            if (confirmar) {
                window.location.href = "Tipo_usuario.php";
            }
        </script>';
        echo "<a href='Tipo_usuario.php'>Volver</a>";
    } else {
        echo "Error al insertar: " . $e->getMessage();
        echo "<br><a href='Tipo_usuario.php'>Volver</a>";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    echo "<br><a href='Tipo_usuario.php'>Volver</a>";
}
?>
