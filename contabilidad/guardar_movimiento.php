<?php
include '../config/conexion.php';
date_default_timezone_set('America/Bogota');

// 1. Recibimos los datos del formulario manual
$detalle = mysqli_real_escape_string($conexion, $_POST['descripcion']);
$monto   = $_POST['monto'];
// IMPORTANTE: Asegúrate de que el formulario envíe 'entrada' o 'salida' en minúsculas
$tipo    = $_POST['tipo']; 

// 2. CAMBIO MAESTRO: Aquí es donde antes decía 'contabilidad'
// Ahora lo mandamos a 'libro_contable'
$sql = "INSERT INTO libro_contable (detalle, tipo, monto, origen) 
        VALUES ('$detalle', '$tipo', '$monto', 'manual')";

if(mysqli_query($conexion, $sql)) {
    // Si todo sale bien, volvemos al resumen para ver el movimiento
    header("Location: resumen_caja.php");
    exit();
} else {
    echo "Error al registrar en el nuevo libro: " . mysqli_error($conexion);
}
?>