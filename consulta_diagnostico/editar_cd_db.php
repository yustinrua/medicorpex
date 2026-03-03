<?php

// conexion base de datos con PDO
try {
    //Interfaz de conexion
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
    
} catch (PDOException $e) {
    //Casa de que ocurra algun error
    echo "Fallo la conexion ".$e->getMessage();
}





try {
    //Variables...
    $COD_DIAGNOSTICO = filter_var($_POST['cod_diagnostico']);
    $cod_consulta= filter_var($_POST['cod_consulta']);
    $observaciones= filter_var($_POST['Observaciones']);


    $update = $conexion->prepare("UPDATE consulta_diagnostico SET 
        
        Observaciones=:B
        
        WHERE cod_consulta = :claveprimaria
        AND cod_diagnostico= :pk_fk");
                
        $update->bindParam(':B', $observaciones);
        $update->bindParam(':claveprimaria',$cod_consulta);
        $update->bindParam(':pk_fk',$COD_DIAGNOSTICO);
        
        $update->execute();
        
        
        header("location:consulta_diagnostico.php");

 }
 catch (PDOException $e) {
           //Error;
           // $error= $e->getCode();
            echo 'Error' . $e->getMessage();
              echo 'Error' . $e->getCode();
            
        
            if ($error==23000){
              echo '<script>confirmar=confirm("Ese codigo de ciudad ya existe");
                      if (confirmar)
                        window.location.href="consulta_diagnostico.php";</script>';
                      echo "<a href=consulta_diagnostico.php>Volver</a>";
            }else{
              echo 'Error' . $e->getMessage();
              echo 'Error' . $e->getCode();
              echo "<a href=consulta_diagnostico.php>Volver</a>";
            }
        }
        
    
        
            
            
    //ierra el if de la página 17

