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
    $cod_consulta = filter_var($_POST['cod_consulta']);
    $cod_diagnostico= filter_var($_POST['cod_diagnostico']);
    $Observaciones = filter_var($_POST['Observaciones']);
   
    

    $insertar = $conexion->prepare("insert into consulta_diagnostico (
       cod_consulta,
        cod_diagnostico,
        Observaciones)
        values (:A,:B,:C)");
        

        $insertar->bindParam(':A', $cod_consulta);
        $insertar->bindParam(':B', $cod_diagnostico);
        $insertar->bindParam(':C', $Observaciones);
       
        
       
        $insertar->execute();
        

        header("location:consulta_diagnostico.php");

 }
 
 catch (PDOException $e) {
            //Error;
            $error= $e->getCode();
        
            if ($error==23000){
              echo '<script>confirmar=confirm("Ese codigo ya existe");
                      if (confirmar)
                        window.location.href="consulta_diagnostico.php";</script>';
                      echo "<a href=.consulta_diagnostico.php>Volver</a>";
            }else{
              echo 'Error' . $e->getMessage();
              echo 'Error' . $e->getCode();
              echo "<a href=consulta_diagnostico.php>Volver</a>";
            }
        }
        
    
        
            
            