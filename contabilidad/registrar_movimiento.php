<?php
include '../config/conexion.php';
date_default_timezone_set('America/Bogota');
$fecha_actual = date('Y-m-d\TH:i'); 

if ($_POST) {
    $fecha = $_POST['fecha'];
    $detalle = mysqli_real_escape_string($conexion, $_POST['detalle']);
    $tipo = $_POST['tipo']; // Ahora recibirá 'entrada' o 'salida'
    $monto = $_POST['monto'];

    // CAMBIO CLAVE: Ahora insertamos en libro_contable con la estructura nueva
    $sql = "INSERT INTO libro_contable (fecha, detalle, tipo, monto, origen) 
            VALUES ('$fecha', '$detalle', '$tipo', '$monto', 'manual')";
    
    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Movimiento Guardado en Libro Contable ✅'); window.location.href='resumen_caja.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Movimiento</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; padding: 40px; display: flex; justify-content: center; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-guardar { width: 100%; padding: 15px; background: #00b894; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 1rem; }
        .btn-cancelar { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h2>📝 Registrar Movimiento</h2>
    <form method="POST">
        <div class="form-group">
            <label>Fecha y Hora:</label>
            <input type="datetime-local" name="fecha" value="<?php echo $fecha_actual; ?>" required>
        </div>
        <div class="form-group">
            <label>Detalle / Concepto:</label>
            <textarea name="detalle" placeholder="Ej: Pago de luz, Compra de mercancía, etc." required></textarea>
        </div>
        <div class="form-group">
            <label>Tipo:</label>
            <select name="tipo" required>
                <option value="entrada">➕ Entrada (Ingreso)</option>
                <option value="salida">➖ Salida (Egreso/Gasto)</option>
            </select>
        </div>
        <div class="form-group">
            <label>Monto (Pesos Colombianos):</label>
            <input type="number" name="monto" placeholder="0" required>
        </div>
        <button type="submit" class="btn-guardar">💾 GUARDAR EN LIBRO CONTABLE</button>
        <a href="resumen_caja.php" class="btn-cancelar">Volver al Resumen</a>
    </form>
</div>

</body>
</html>