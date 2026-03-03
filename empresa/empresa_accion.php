<?php

// conexion base de datos con PDO
try {
    //Interfaz de conexion
    $conexion = new PDO('mysql:host=localhost;port=3306;dbname=medicorpex;', 'root', ''); 
    
} catch (PDOException $e) {
    //Casa de que ocurra algun error
    echo "Fallo la conexion ".$e->getMessage();
}


//Se verifica que la solicitud sea POST y que el archivo haya sido subido.

//
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['foto'])) {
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

try {
    //Variables...
    $ID_EMPRESA = filter_var($_POST['ID_EMPRESA']);
    $NOMBRE= filter_var($_POST['NOMBRE']);
    $CORREO = filter_var($_POST['CORREO']);
    $PAGINA_WEB = filter_var($_POST['PAGINA_WEB']);
    $DIRECCION = filter_var($_POST['DIRECCION']);
    $foto= filter_var($_POST['foto']);
    $foto = $target_file1;
    

    $insertar = $conexion->prepare("insert into empresa(
        ID_EMPRESA,
        NOMBRE,
        CORREO,
        DIRECCION,
        PAGINA_WEB,
        foto)
        values (:A,:B,:C,:D,:E,:F)");
        

        $insertar->bindParam(':A', $ID_EMPRESA);
        $insertar->bindParam(':B', $NOMBRE);
        $insertar->bindParam(':C', $CORREO);
        $insertar->bindParam(':D', $DIRECCION);
        $insertar->bindParam(':E', $PAGINA_WEB);


        $insertar->bindParam(':F', $foto);
       
        
       
        $insertar->execute();
        

        header("location:Empresa_Read.php");

 }
 
 catch (PDOException $e) {
            //Error;
            $error= $e->getCode();
        
            if ($error==23000){
              echo '<script>confirmar=confirm("Ese codigo de ciudad ya existe");
                      if (confirmar)
                        window.location.href="Empresa_Read.php";</script>';
                      echo "<a href=Empresa_Read.php>Volver</a>";
            }else{
              echo 'Error' . $e->getMessage();
              echo 'Error' . $e->getCode();
              echo "<a href=Empresa_Read.php>Volver</a>";
            }
        }
        
    
        
            
            
    }

else{
    echo "llene el campo foto";
}