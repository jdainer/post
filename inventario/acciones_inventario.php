<?php
include '../config/conexion.php';

// dar de baja un producto
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    
    // Ya no borramos, ahora "DAMOS DE BAJA"
    $sql = "UPDATE inventario SET estado = 0 WHERE id_producto = $id";
    
    if (mysqli_query($conexion, $sql)) {
        header("Location: ver_inventario.php?msj=baja");
        exit();
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}

// ACCIÓN: ACTUALIZAR PRODUCTO (EDITAR)
if (isset($_POST['actualizar'])) {
    $id = $_POST['id_producto'];
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $p_compra = $_POST['p_compra'];
    $p_venta = $_POST['p_venta'];
    $stock = $_POST['stock'];

    $sql = "UPDATE inventario SET 
            nombre_producto = '$nombre', 
            precio_compra = '$p_compra', 
            precio_venta = '$p_venta', 
            stock_actual = '$stock' 
            WHERE id_producto = $id";
            
    if (mysqli_query($conexion, $sql)) {
        header("Location: inventario.php?msj=actualizado");
    }
}
?>