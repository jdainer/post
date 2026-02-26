<?php
include '../config/conexion.php';

if (isset($_GET['cedula'])) {
    $cedula = mysqli_real_escape_string($conexion, $_GET['cedula']);
    
    // Cambiamos el estado a 0 (Inactivo) en lugar de DELETE
    $sql = "UPDATE clientes SET estado = 0 WHERE cedula = '$cedula'";
    
    if (mysqli_query($conexion, $sql)) {
        // Redirigir con éxito
        header("Location: lista_clientes.php?msg=baja_ok");
    } else {
        echo "Error al procesar: " . mysqli_error($conexion);
    }
}
?>