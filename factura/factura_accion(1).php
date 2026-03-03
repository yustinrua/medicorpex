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
    $factura_id = filter_var($_POST['factura_id']);
    $id=filter_var($_POST['factura_id']);
    $ID_PRODUCTO=filter_var($_POST['ID_PRODUCTO']);
    $cantidad=filter_var($_POST['cantidad']);
    $precio_unitario=filter_var($_POST['precio']);
    $sub_total=filter_var($_POST['subtotal']);
    $descuento=filter_var($_POST['descuento']);
    $impuesto=filter_var($_POST['impuesto']);
    $total=filter_var($_POST['total']);
    $fecha= filter_var($_POST['fecha']);
    $usuario_id = filter_var($_POST['usuario_id']);
    $metodo_pago_id = filter_var($_POST['metodo_pago_id']);
    $total = filter_var($_POST['total']);
    $ID_PRODUCTO=filter_var($_POST['ID_PRODUCTO']);
    

    $insertar = $conexion->prepare("insert into factura(
        factura_id,
        fecha,
        usuario_id,
        metodo_pago_id,
        total)
        values (:A,:B,:C,:D,:E)");

        

        $insertar->bindParam(':A', $factura_id);
        $insertar->bindParam(':B', $fecha);
        $insertar->bindParam(':C', $usuario_id);
        $insertar->bindParam(':D', $metodo_pago_id);
        $insertar->bindParam(':E', $total);
        $insertar2=$conexion->prepare("INSERT INTO factura_detalle(
        factura_id,
        id,
        ID_PRODUCTO,
        cantidad,
        precio_unitario,
        sub_total,
        descuento,
        impuesto,
        total,
        fecha_factura)
        VALUES (:F,:G,:H,:I,:J,:K,:L,:M,:N,:O)");

        $insertar2->bindParam(':F',$factura_id);
        $insertar2->bindParam(':G',$id);
        $insertar2->bindParam(':H',$ID_PRODUCTO);
        $insertar2->bindParam(':I',$cantidad);
        $insertar2->bindParam(':J',$precio_unitario);
        $insertar2->bindParam(':K',$sub_total);
        $insertar2->bindParam(':L',$descuento);
        $insertar2->bindParam(':M',$impuesto);
        $insertar2->bindParam(':N',$total);
        $insertar2->bindParam(':O',$fecha);







        
        
       
        $insertar->execute();
        $insertar2->execute();

        header("location:factura.php");

 }
 
 catch (PDOException $e) {
            //Error;
            $error= $e->getCode();
        
            if ($error==23000){
              echo '<script>confirmar=confirm("Ese codigo de ciudad ya existe");
                      if (confirmar)
                        window.location.href="factura.php";</script>';
                      echo "<a href=factura.php>Volver</a>";
            }else{
              echo 'Error' . $e->getMessage();
              echo 'Error' . $e->getCode();
              echo "<a href=factura.php>Volver</a>";
            }
        }
        
    
        
            
            
    

