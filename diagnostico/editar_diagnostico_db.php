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
   $COD_DIAGNOSTICO = filter_var($_POST['COD_DIAGNOSTICO']);
    $DESCRIPCION= filter_var($_POST['DESCRIPCION']);
    $update = $conexion->prepare("UPDATE diagnostico SET 
        
        DESCRIPCION=:B
        
        WHERE COD_DIAGNOSTICO = :claveprimaria");
                
        $update->bindParam(':B', $DESCRIPCION);
        $update->bindParam(':claveprimaria',$COD_DIAGNOSTICO);
        $update->execute();
        
        
        header("location:diagnostico.php");

 }
 catch (PDOException $e) {
           //Error;
           // $error= $e->getCode();
            echo 'Error' . $e->getMessage();
              echo 'Error' . $e->getCode();
            
        
            if ($error==23000){
              echo '<script>confirmar=confirm("Ese codigo de ciudad ya existe");
                      if (confirmar)
                        window.location.href="diagnostico.php";</script>';
                      echo "<a href=diagnostico.php>Volver</a>";
            }else{
              echo 'Error' . $e->getMessage();
              echo 'Error' . $e->getCode();
              echo "<a href=diagnostico.php>Volver</a>";
            }
        }
        
    
        
            
            
    //ierra el if de la página 17

