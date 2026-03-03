<?php

// conexion base de datos con PDO
try {
    //Interfaz de conexion
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
    
} catch (PDOException $e) {
    //Casa de que ocurra algun error
    echo "Fallo la conexion ".$e->getMessage();
}


//Se verifica que la solicitud sea POST NO se verifica que el archivo haya sido subido.

/*¿Qué hace esto?
$_SERVER['REQUEST_METHOD'] === 'POST': asegura que el formulario fue enviado vía POST.
isset($_FILES['foto']): verifica que el campo foto exista.
$_FILES['foto']['error'] === UPLOAD_ERR_OK: comprueba que no hubo errores al subir el archivo.
$_FILES['foto']['size'] > 0: asegura que el archivo no está vacío.
*/

//
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 
//verifica si se cargó la foto toma la nueva ruta ó deja la que estaba si no se cargo nada
    if(isset($_FILES['foto']) &&
        $_FILES['foto']['error'] === UPLOAD_ERR_OK &&
        $_FILES['foto']['size'] > 0){
               //ruta para guardar el archivo de foto física
            $target_dir = "C:/xampp/htdocs/img/";
            //concateno con el nombre del archivo para guardar en el servidor el archivo fisico
            $target_file = $target_dir . basename($_FILES["foto"]["name"]);

            //ruta para guardar en el registro de la base de datos
            $foto_guardar="http://localhost/img/";
            //concateno con el nombre para guardar en la base de datos
            $target_file1 = $foto_guardar . basename($_FILES["foto"]["name"]);
        
            
        // Verifica el tipo de archivo (por ejemplo, solo imágenes)
            $check = getimagesize($_FILES["foto"]["tmp_name"]);
            if ($check === false) {
            echo "El archivo no es una imagen.";
            exit;
            }

        // Verifica el tamaño del archivo (por ejemplo, máximo 5MB)
        if ($_FILES["foto"]["size"] > 5000000) {
            echo "El archivo es demasiado grande.";
            exit;
        }


        // Mueve el archivo a la ruta de destino
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            $foto_path = $target_file;
            echo "El archivo se ha subido correctamente: " . $foto_path;
        } else {
            echo "Hubo un error al subir el archivo.";
        }
                
        $foto = $target_file1;
    } //Fin del Si


    else{



                    try {
                    // Ejecutando sql
                    $id = filter_var($_POST['ID_EMPRESA']);
                    $consulta = $conexion->query("select foto from empresa where ID_EMPRESA='".$id."';");
                    
                    $linea = $consulta->fetch(mode: PDO::FETCH_ASSOC); 
                    $foto = $linea['foto'];
                   
    
                                                } 
                    catch (PDOException $e) {
                        echo $e->getMessage();
                        }
    }


/*temmina el if de si cargó el archivo*/


try {
    //Variables...
   $ID_EMPRESA = filter_var($_POST['ID_EMPRESA']);
    $NOMBRE= filter_var($_POST['NOMBRE']);
    $CORREO = filter_var($_POST['CORREO']);
    $PAGINA_WEB = filter_var($_POST['PAGINA_WEB']);
    $DIRECCION = filter_var($_POST['DIRECCION']);
    $update = $conexion->prepare("UPDATE empresa SET 
        NOMBRE =:A,
        CORREO=:B,
        PAGINA_WEB=:C,
        DIRECCION=:D, 
        foto=:E
        WHERE ID_EMPRESA = :claveprimaria");
                
        $update->bindParam(':A', $NOMBRE);
        $update->bindParam(':B', $CORREO);
        $update->bindParam(':C', $PAGINA_WEB);
        $update->bindParam(':D', $DIRECCION);
        $update->bindParam(':E', $foto);
        $update->bindParam(':claveprimaria',$ID_EMPRESA);
        $update->execute();
        
        
        header("location:empresa_Read.php");

 }
 catch (PDOException $e) {
           //Error;
           // $error= $e->getCode();
            echo 'Error' . $e->getMessage();
              echo 'Error' . $e->getCode();
            
        
            if ($error==23000){
              echo '<script>confirmar=confirm("Ese codigo de ciudad ya existe");
                      if (confirmar)
                        window.location.href="empresa_Read.php";</script>';
                      echo "<a href=empresa_Read.php>Volver</a>";
            }else{
              echo 'Error' . $e->getMessage();
              echo 'Error' . $e->getCode();
              echo "<a href=empresa_Read.php>Volver</a>";
            }
        }
        
    
        
            
            
    }//cierra el if de la página 17

