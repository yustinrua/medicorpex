<?php
try {
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', '');
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // 💥 ACTIVAR EXCEPCIONES
} catch (PDOException $e) {
    echo "Fallo la conexión: " . $e->getMessage();
    exit;
}

try {
    $vcodigo = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    $delete = $conexion->prepare("DELETE FROM tipo_de_usuario WHERE CODIGO = :codiguito");
    $delete->bindParam(':codiguito', $vcodigo, PDO::PARAM_INT);
    $delete->execute();

    header("Location: Tipo_usuario.php");
    exit;
} catch (PDOException $e) {
    $error = $e->getCode();

    if ($error == 23000) {
        // El tipo de usuario tiene registros asociados
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Error al eliminar</title>
            <style>
                body {
                    font-family: 'Poppins', sans-serif;
                    background-color: #f8d7da;
                    color: #721c24;
                    padding: 40px;
                    text-align: center;
                }
                .error-box {
                    background-color: #f5c6cb;
                    padding: 20px;
                    border-radius: 10px;
                    display: inline-block;
                    box-shadow: 0 0 10px rgba(0,0,0,0.1);
                }
                a {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 10px 15px;
                    background-color: #721c24;
                    color: white;
                    text-decoration: none;
                    border-radius: 5px;
                }
                a:hover {
                    background-color: #a71d2a;
                }
            </style>
        </head>
        <body>
            <div class='error-box'>
                <h2>No se puede eliminar el tipo de usuario</h2>
                <p>Este tipo de usuario tiene registros asociados y no puede ser borrado.</p>
                <a href='Tipo_usuario.php'>Volver</a>
            </div>
        </body>
        </html>";
        exit;
    } else {
        echo "Error: " . $e->getMessage();
        echo "<br><a href='Tipo_usuario.php'>Volver</a>";
    }
}
?>