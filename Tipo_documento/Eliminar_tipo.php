<?php
//include_once "conexionpais.php";

//CONECTARME CON PDO

try {
    //Interfaz de conexion
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
   
  } catch (PDOException $e) {
    //Casa de que ocurra algun error
     echo "Fallo la conexión ".$e->getMessage();
  }



try {
    //Variables...
$vcodigo = filter_var($_GET['code']);


$delete = $conexion->prepare("DELETE FROM tipo_de_documento WHERE CODIGO = :codiguito");
$delete->bindParam(':codiguito', $vcodigo);
$delete->execute();

header("location: Tipo_documento.php");

} catch (PDOException $e) {
    //Error;
    $error = $e->getCode();

    
    if ($error==23000){
      echo '<script>confirmar=confirm("Ese tiene asociado registros no puede borrarse");
              if (confirmar)
                window.location.href="Tipo_documento.php";</script>';
              echo "<a href=Tipo_documento.php>Volver</a>";
    }else{
      echo 'Error: ' . $e->getMessage();
      echo '<br>Código: ' . $e->getCode();
      echo "<br><a href='Tipo_documento.php'>Volver</a>";
    }

}
?>