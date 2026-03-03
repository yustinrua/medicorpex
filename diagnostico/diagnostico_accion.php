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
   
    

    $insertar = $conexion->prepare("INSERT INTO diagnostico(
        COD_DIAGNOSTICO,
        DESCRIPCION)
        VALUES (:A,:B)");
        

        $insertar->bindParam(':A', $COD_DIAGNOSTICO);
        $insertar->bindParam(':B', $DESCRIPCION);
       
        
       
        $insertar->execute();
        

        header("location:diagnostico.php");

 }
 
 catch (PDOException $e) {
            //Error;
            $error= $e->getCode();
        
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
        
    
        
            
            
    

