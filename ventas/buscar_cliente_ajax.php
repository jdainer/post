<?php
include '../config/conexion.php';

$cedula = mysqli_real_escape_string($conexion, $_GET['cedula']);

$sql = "SELECT nombre, apellidos FROM clientes WHERE cedula = '$cedula' AND estado = 1 LIMIT 1";
$resultado = mysqli_query($conexion, $sql);

$respuesta = ['existe' => false];

if ($row = mysqli_fetch_assoc($resultado)) {
    $respuesta = [
        'existe' => true,
        'nombre' => $row['nombre'],
        'apellidos' => $row['apellidos']
    ];
}

// Devolvemos la respuesta en formato JSON para que el JavaScript la entienda
header('Content-Type: application/json');
echo json_encode($respuesta);
?>