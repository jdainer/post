<?php
// Conectamos a la base de datos (Asegúrate de que la ruta a conexion.php sea correcta)
include 'config/conexion.php'; 

// Configuramos la zona horaria de Colombia
date_default_timezone_set('America/Bogota');

// --- 1. GANANCIA TOTAL (Venta menos Costo) ---
$sql_ganancia = "SELECT SUM((dv.precio_unitario - i.precio_compra) * dv.cantidad) as utilidad 
                 FROM detalle_ventas dv 
                 JOIN inventario i ON dv.id_producto = i.id_producto";
$res_ganancia = mysqli_query($conexion, $sql_ganancia);
$data_ganancia = mysqli_fetch_assoc($res_ganancia);
$utilidad_total = $data_ganancia['utilidad'] ?? 0;

// --- 2. VALOR TOTAL DEL INVENTARIO (Lo que hay en bodega) ---
$sql_inv = "SELECT SUM(precio_compra * stock_actual) as valor_stock 
            FROM inventario 
            WHERE estado = 1";
$res_inv = mysqli_query($conexion, $sql_inv);
$data_inv = mysqli_fetch_assoc($res_inv);
$valor_inventario = $data_inv['valor_stock'] ?? 0;

// --- 3. PRODUCTO MÁS VENDIDO (El "Estrella") ---
$sql_top = "SELECT i.nombre_producto, SUM(dv.cantidad) as total_vendido 
            FROM detalle_ventas dv 
            JOIN inventario i ON dv.id_producto = i.id_producto 
            GROUP BY dv.id_producto 
            ORDER BY total_vendido DESC LIMIT 1";
$res_top = mysqli_query($conexion, $sql_top);
$top_prod = mysqli_fetch_assoc($res_top);
?>