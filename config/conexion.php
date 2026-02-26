<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sdm";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
// Configurar moneda y zona horaria de Colombia
setlocale(LC_MONETARY, 'es_CO');
date_default_timezone_set('America/Bogota');
?>