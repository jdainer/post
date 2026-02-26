<?php
include '../config/conexion.php';

if ($_POST) {
    $codigo      = $_POST['codigo_barras'];
    $nombre      = $_POST['nombre_producto'];
    $desc        = $_POST['descripcion'];
    $p_compra    = $_POST['precio_compra'];
    $p_venta     = $_POST['precio_venta'];
    $stock       = $_POST['stock_actual'];
    $critico     = $_POST['stock_critico'];

    $sql = "INSERT INTO inventario (codigo_barras, nombre_producto, descripcion, precio_compra, precio_venta, stock_actual, stock_critico) 
            VALUES ('$codigo', '$nombre', '$desc', '$p_compra', '$p_venta', '$stock', '$critico')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>
                alert('¡Producto registrado con éxito en la base de datos!');
                window.location.href='registrar_producto.php';
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
    }
}
?>