<?php
include '../config/conexion.php';
date_default_timezone_set('America/Bogota');

// Verificamos que se hayan enviado productos
if (isset($_POST['id_producto']) && is_array($_POST['id_producto'])) {
    
    // 1. Capturar datos principales
    $cliente = mysqli_real_escape_string($conexion, $_POST['cliente'] ?? 'Cliente General');
    $metodo_pago = mysqli_real_escape_string($conexion, $_POST['metodo_pago'] ?? 'Efectivo');
    $total_venta = $_POST['total_oculto'];
    
    // Arrays de productos
    $ids_productos = $_POST['id_producto'];
    $cantidades    = $_POST['cant'];
    $precios_u     = $_POST['precio_u'];

  
  // 2. Insertar la venta en la tabla principal
// Nos aseguramos de enviar el 1 que corresponde al usuario que creamos en SQL
$sql_venta = "INSERT INTO ventas (id_usuario, total_venta, metodo_pago) 
              VALUES (1, '$total_venta', '$metodo_pago')";
    if (mysqli_query($conexion, $sql_venta)) {
        $id_venta = mysqli_insert_id($conexion);

        // 3. Recorrer los productos para detalles e inventario
        foreach ($ids_productos as $index => $id_p) {
            $cantidad = $cantidades[$index];
            $precio   = $precios_u[$index];

            if ($id_p > 0) {
                // --- PRODUCTO DE INVENTARIO ---
                // Insertamos con su ID correspondiente
                $sql_detalle = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) 
                                VALUES ($id_venta, $id_p, $cantidad, $precio, ($cantidad * $precio))";
                mysqli_query($conexion, $sql_detalle);

                // Descontamos del stock
                $sql_update_stock = "UPDATE inventario SET stock_actual = stock_actual - $cantidad WHERE id_producto = $id_p";
                mysqli_query($conexion, $sql_update_stock);
            } else {
                // --- PRODUCTO MANUAL ---
                // El id_producto va como NULL para que no falle la llave foránea
                $sql_detalle_manual = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) 
                                       VALUES ($id_venta, NULL, $cantidad, $precio, ($cantidad * $precio))";
                mysqli_query($conexion, $sql_detalle_manual);
            }
        }
// 4. REGISTRO EN EL NUEVO LIBRO CONTABLE MAESTRO
        $descripcion_conta = "Venta Ticket #$id_venta - Cliente: $cliente ($metodo_pago)";
        
        // Usamos la nueva tabla 'libro_contable' y el tipo 'entrada'
        $sql_libro = "INSERT INTO libro_contable (detalle, tipo, monto, id_referencia, origen) 
                      VALUES ('$descripcion_conta', 'entrada', '$total_venta', $id_venta, 'venta_automatica')";
        
        mysqli_query($conexion, $sql_libro);

        // (Opcional) Puedes dejar el insert a la tabla vieja si quieres respaldo, 
        // pero el que da vida al reporte es el de arriba.

        // 5. Redirigir al éxito con el ID de la venta para el ticket
        header("Location: exito_venta.php?id=$id_venta");
        exit();

    } else {
        echo "Error al registrar la venta: " . mysqli_error($conexion);
    }

} else {
    echo "<script>
            alert('¡Opps! Parece que no hay productos en la lista.');
            window.location.href='vender.php';
          </script>";
}
?>