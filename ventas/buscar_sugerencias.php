<?php
include '../config/conexion.php';

// Verificamos que se haya enviado algo en la búsqueda
if (isset($_POST['busqueda'])) {
    $b = mysqli_real_escape_string($conexion, $_POST['busqueda']); // Correcto ✅
    
    // Buscamos por código de barras O por nombre del producto
    $sql = "SELECT * FROM inventario 
            WHERE codigo_barras LIKE '%$b%' 
            OR nombre_producto LIKE '%$b%' 
            LIMIT 5"; // Solo mostramos los 5 más cercanos
            
    $resultado = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        echo '<ul class="lista-resultados">';
        while ($p = mysqli_fetch_assoc($resultado)) {
            // Creamos un elemento de lista que al hacer clic llame a la función agregar
            echo '<li onclick="agregarProducto('.$p['id_producto'].', \''.$p['nombre_producto'].'\', '.$p['precio_venta'].')">';
            echo '<strong>'.$p['nombre_producto'].'</strong> - $'.number_format($p['precio_venta'], 0, ',', '.').' COP (Stock: '.$p['stock_actual'].')';
            echo '</li>';
        }
        echo '</ul>';
    } else {
        echo '<div style="padding:10px; color:red;">No se encontró el producto...</div>';
    }
}
?>