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


$delete = $conexion->prepare("DELETE FROM metodo_pago WHERE metodo_pago_id = :codiguito");
$delete->bindParam(':codiguito', $vcodigo);
$delete->execute();

header("location: metodo_pago.php");

} catch (PDOException $e) {
    //Error;
    $error = $e->getCode();

    
    if ($error==23000){
      echo '<script>confirmar=confirm("Ese tiene asociado registros no puede borrarse");
              if (confirmar)
                window.location.href="metodo_pago.php";</script>';
              echo "<a href=metodo_pago.php>Volver</a>";
    }else{
      echo 'Error' . $e->getMessage();
      echo 'Error' . $e->getCode();
      echo "<a href=metodo_pago.php>Volver</a>";
    }

}
?>```