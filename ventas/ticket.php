<?php
include '../config/conexion.php';

// Obtener el ID de la venta
$id_venta = $_GET['id'];

// 1. Consultar datos de la venta y el cliente
$sql_venta = "SELECT v.*, u.nombre as vendedor 
              FROM ventas v 
              LEFT JOIN usuarios u ON v.id_usuario = u.id_usuario 
              WHERE v.id_venta = $id_venta";
$res_venta = mysqli_query($conexion, $sql_venta);
$venta = mysqli_fetch_assoc($res_venta);

// 2. Consultar los productos de esa venta
$sql_detalle = "SELECT dv.*, i.nombre_producto 
                FROM detalle_ventas dv 
                LEFT JOIN inventario i ON dv.id_producto = i.id_producto 
                WHERE dv.id_venta = $id_venta";
$res_detalle = mysqli_query($conexion, $sql_detalle);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #<?php echo $id_venta; ?> - Variedades SDM</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 14px; background: #f0f0f0; padding: 20px; }
        .ticket { 
            background: white; width: 300px; margin: 0 auto; padding: 20px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); border: 1px solid #ddd;
        }
        .header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; }
        .info { font-size: 12px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; border-bottom: 1px solid #000; }
        .total { border-top: 1px dashed #000; margin-top: 10px; padding-top: 10px; font-weight: bold; font-size: 16px; text-align: right; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; }
        
        /* Botones de control para no salir en la impresión */
        .no-print { text-align: center; margin-top: 20px; }
        .btn { padding: 10px 20px; background: #0084ff; color: white; text-decoration: none; border-radius: 5px; cursor: pointer; border: none; }
        @media print { .no-print { display: none; } body { background: white; padding: 0; } .ticket { box-shadow: none; border: none; } }
    </style>
</head>
<body>

<div class="ticket">
    <div class="header">
        <h2>facturado  por </h2>
        <p>aria$oftware<br>-------<br>-------------</p>
    </div>

    <div class="info">
        <b>Ticket:</b> #<?php echo $id_venta; ?><br>
        <b>Fecha:</b> <?php echo $venta['fecha_venta']; ?><br>
        <b>Atendido por:</b> <?php echo $venta['vendedor']; ?><br>
        <b>Metodo:</b> <?php echo $venta['metodo_pago']; ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>Cant</th>
                <th>Producto</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while($item = mysqli_fetch_assoc($res_detalle)): ?>
            <tr>
                <td><?php echo $item['cantidad']; ?></td>
                <td><?php echo $item['nombre_producto'] ?? 'Producto Manual'; ?></td>
                <td>$<?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="total">
        TOTAL: $<?php echo number_format($venta['total_venta'], 0, ',', '.'); ?> COP
    </div>

    <div class="footer">
        ¡Gracias por su compra!<br>informes sobre esta factura cel 3138094678
    </div>
</div>

<div class="no-print">
    <button class="btn" onclick="window.print()">🖨️ Imprimir Ticket</button>
    <a href="vender.php" class="btn" style="background: #00b894;">🛒 Nueva Venta</a>
    <br><br>
    <a href="../index.php" style="color: #888; font-size: 12px;">Regresar al panel</a>
</div>

</body>
</html>