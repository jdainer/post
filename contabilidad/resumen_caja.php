<?php
include '../config/conexion.php';
date_default_timezone_set('America/Bogota');

$filtro = $_GET['periodo'] ?? 'hoy';

// 1. OBTENER DATOS DE LA NUEVA TABLA
$sql = "SELECT * FROM libro_contable ORDER BY fecha ASC";
$res = mysqli_query($conexion, $sql);

$saldo_acumulado = 0;
$movimientos = [];

if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        // Lógica matemática limpia: entrada suma, salida resta
        if ($row['tipo'] == 'entrada') {
            $saldo_acumulado += (float)$row['monto'];
        } else {
            $saldo_acumulado -= (float)$row['monto'];
        }
        $row['saldo_fila'] = $saldo_acumulado;
        $movimientos[] = $row;
    }
}

// 2. TOTALES PARA LAS CAJAS (SEGÚN FILTRO)
$condicion = "DATE(fecha) = CURDATE()";
if($filtro == 'semana') { $condicion = "YEARWEEK(fecha, 1) = YEARWEEK(CURDATE(), 1)"; }
if($filtro == 'mes') { $condicion = "MONTH(fecha) = MONTH(CURDATE()) AND YEAR(fecha) = YEAR(CURDATE())"; }

$res_stats = mysqli_query($conexion, "SELECT 
    SUM(CASE WHEN tipo = 'entrada' THEN monto ELSE 0 END) as ingresos,
    SUM(CASE WHEN tipo = 'salida' THEN monto ELSE 0 END) as egresos
    FROM libro_contable WHERE $condicion");
$stats = mysqli_fetch_assoc($res_stats);

$t_entradas = $stats['ingresos'] ?? 0;
$t_salidas = $stats['egresos'] ?? 0;

$mostrar = array_reverse($movimientos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libro Contable Maestro</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        /* Estilo de Cajas */
        .grid-cajas { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .caja { background: white; padding: 20px; border-radius: 15px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .caja b { display: block; font-size: 1.8rem; margin-top: 10px; }
        
        /* Colores de Cajas */
        .caja-in { border-bottom: 5px solid #0000FF; color: #0000FF; }
        .caja-out { border-bottom: 5px solid #FF0000; color: #FF0000; }
        .caja-total { border-bottom: 5px solid #00b894; color: #00b894; }

        /* Botones */
        .btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; }
        .btn-reg { background: #00b894; color: white; }
        .btn-pan { background: white; color: #666; border: 1px solid #ddd; }

        /* Tabla */
        .tabla-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #34495e; color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        
        .entrada { color: #0000FF; font-weight: bold; }
        .salida { color: #FF0000; font-weight: bold; }
        .saldo { font-weight: bold; background: #f9f9f9; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>📖 Libro Contable Maestro</h1>
        <div>
            <a href="../index.php" class="btn btn-pan">Panel Principal</a>
            <a href="registrar_movimiento.php" class="btn btn-reg">+ Registrar Movimiento</a>
            <a href="buscar_facturas.php" class="btn btn-reg">buscar facturas</a>

        </div>
    </div>

    <div class="grid-cajas">
        <div class="caja caja-in">
            <small>ENTRADAS (<?php echo $filtro; ?>)</small>
            <b>$ <?php echo number_format($t_entradas, 0, ',', '.'); ?></b>
        </div>
        <div class="caja caja-out">
            <small>SALIDAS (<?php echo $filtro; ?>)</small>
            <b>$ <?php echo number_format($t_salidas, 0, ',', '.'); ?></b>
        </div>
        <div class="caja caja-total">
            <small>SALDO REAL EN CAJA</small>
            <b style="color: <?php echo $saldo_acumulado < 0 ? '#FF0000' : '#00b894'; ?>">
                $ <?php echo number_format($saldo_acumulado, 0, ',', '.'); ?>
            </b>
        </div>
    </div>

    <div class="tabla-card">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Concepto / Detalle</th>
                    <th>Entrada (+)</th>
                    <th>Salida (-)</th>
                    <th>Saldo en Caja</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mostrar as $m): ?>
                <tr>
                    <td><?php echo date('d/m/Y H:i', strtotime($m['fecha'])); ?></td>
                    <td><?php echo $m['detalle']; ?></td>
                    <td class="entrada"><?php echo $m['tipo'] == 'entrada' ? number_format($m['monto'], 0, ',', '.') : '-'; ?></td>
                    <td class="salida"><?php echo $m['tipo'] == 'salida' ? number_format($m['monto'], 0, ',', '.') : '-'; ?></td>
                    <td class="saldo">$ <?php echo number_format($m['saldo_fila'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>