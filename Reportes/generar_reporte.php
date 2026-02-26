<?php
// 1. CONEXIÓN (Subimos un nivel porque estamos en la carpeta Reportes)
include '../config/conexion.php'; 
date_default_timezone_set('America/Bogota');

// 2. CÁLCULOS (Lógica de base de datos)
// Ganancia Total
$sql_ganancia = "SELECT SUM((dv.precio_unitario - i.precio_compra) * dv.cantidad) as utilidad 
                 FROM detalle_ventas dv 
                 JOIN inventario i ON dv.id_producto = i.id_producto";
$res_ganancia = mysqli_query($conexion, $sql_ganancia);
$utilidad_total = mysqli_fetch_assoc($res_ganancia)['utilidad'] ?? 0;

// Valor del Inventario
$sql_inv = "SELECT SUM(precio_compra * stock_actual) as valor_stock FROM inventario WHERE estado = 1";
$res_inv = mysqli_query($conexion, $sql_inv);
$valor_inventario = mysqli_fetch_assoc($res_inv)['valor_stock'] ?? 0;

// Producto Estrella
$sql_top = "SELECT i.nombre_producto, SUM(dv.cantidad) as total FROM detalle_ventas dv 
            JOIN inventario i ON dv.id_producto = i.id_producto 
            GROUP BY dv.id_producto ORDER BY total DESC LIMIT 1";
$res_top = mysqli_query($conexion, $sql_top);
$top_prod = mysqli_fetch_assoc($res_top);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Rendimiento </title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 40px; color: #2d3436; background: #fff; }
        .header { text-align: center; border-bottom: 2px solid #0984e3; padding-bottom: 20px; margin-bottom: 30px; }
        .kpi-box { 
            background: #f9f9f9; 
            border: 1px solid #eee; 
            padding: 20px; 
            margin-bottom: 15px; 
            border-radius: 10px; 
            text-align: center;
        }
        .monto { font-size: 2rem; color: #00b894; font-weight: bold; }
        .label { color: #636e72; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; }
        .btn-print { background: #0984e3; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body>

    <div class="header">
        <h1>📊 Reporte de Rendimiento</h1>
        <h2>como va mi negocio?</h2>
        <p>Fecha de generación: <?php echo date('d/m/Y H:i A'); ?></p>
    </div>

    <div class="kpi-box">
        <p class="label">Utilidad Total Neta</p>
        <div class="monto">$ <?php echo number_format($utilidad_total, 0, ',', '.'); ?> COP</div>
    </div>

    <div class="kpi-box">
        <p class="label">Valor del Inventario Actual (Costo)</p>
        <div class="monto" style="color: #0984e3;">$ <?php echo number_format($valor_inventario, 0, ',', '.'); ?> COP</div>
    </div>

    <div class="kpi-box">
        <p class="label">Producto Estrella</p>
        <div style="font-size: 1.5rem; font-weight: bold; color: #6c5ce7;">
            <?php echo $top_prod ? $top_prod['nombre_producto'] . " (" . $top_prod['total'] . " u.)" : "Sin ventas registradas"; ?>
        </div>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <button class="btn-print" onclick="window.print()">Imprimir o Guardar PDF</button>
    </div>

</body>
</html>