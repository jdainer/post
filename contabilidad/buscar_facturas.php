<?php
include '../config/conexion.php';

// Filtros de búsqueda
$busqueda = $_GET['q'] ?? '';
$fecha_f = $_GET['fecha'] ?? '';

$sql = "SELECT v.*, u.nombre as vendedor 
        FROM ventas v 
        LEFT JOIN usuarios u ON v.id_usuario = u.id_usuario 
        WHERE 1=1";

if ($busqueda != '') {
    $sql .= " AND (v.id_venta LIKE '%$busqueda%' OR v.metodo_pago LIKE '%$busqueda%')";
}
if ($fecha_f != '') {
    $sql .= " AND DATE(v.fecha_venta) = '$fecha_f'";
}

$sql .= " ORDER BY v.id_venta DESC LIMIT 50";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Ventas -de mi negocio</title>
    <style>
        :root { --primary: #0984e3; --success: #00b894; --dark: #2d3436; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .filtros { display: flex; gap: 15px; margin-bottom: 25px; align-items: flex-end; }
        .form-group { display: flex; flex-direction: column; }
        input { padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; padding: 12px; background: #f8f9fa; border-bottom: 2px solid #eee; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .btn { padding: 8px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
        .btn-print { background: var(--primary); color: white; }
        .btn-search { background: var(--dark); color: white; border: none; cursor: pointer; padding: 11px 20px; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>🔎 Buscador de Facturas Antiguas</h2>
            <a href="../index.php" style="color: var(--primary); text-decoration: none; font-weight: bold;">← Volver al Panel</a>
        </div>

        <form method="GET" class="filtros">
            <div class="form-group">
                <label>N° Factura:</label>
                <input type="text" name="q" value="<?php echo $busqueda; ?>" placeholder="Ej: 105">
            </div>
            <div class="form-group">
                <label>Fecha específica:</label>
                <input type="date" name="fecha" value="<?php echo $fecha_f; ?>">
            </div>
            <button type="submit" class="btn-search">BUSCAR</button>
            <a href="buscar_facturas.php" style="padding: 10px; color: #888;">Limpiar</a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Ticket #</th>
                    <th>Fecha y Hora</th>
                    <th>Vendedor</th>
                    <th>Método</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($v = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td><strong>#<?php echo $v['id_venta']; ?></strong></td>
                    <td><?php echo date('d/m/Y h:i A', strtotime($v['fecha_venta'])); ?></td>
                    <td><?php echo $v['vendedor'] ?? 'Admin'; ?></td>
                    <td><?php echo $v['metodo_pago']; ?></td>
                    <td style="color: var(--success); font-weight: bold;">
                        $<?php echo number_format($v['total_venta'], 0, ',', '.'); ?>
                    </td>
                    <td>
                        <a href="../ventas/ticket.php?id=<?php echo $v['id_venta']; ?>" class="btn btn-print" target="_blank">📄 Ver/Imprimir</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($resultado) == 0): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: #888;">
                        No se encontraron facturas con esos criterios.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>