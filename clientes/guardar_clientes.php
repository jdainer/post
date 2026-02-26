<?php
// 1. RUTA CORRECTA: Salir de 'clientes' (../) y entrar en 'config/'
include '../config/conexion.php'; 

// 2. VERIFICACIÓN DE CONEXIÓN
if (!$conexion) {
    die("Error: No se pudo conectar. Revisa que en config/conexion.php la variable se llame \$conexion");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Limpiamos los datos para seguridad
    $cedula    = mysqli_real_escape_string($conexion, $_POST['cedula']);
    $nombre    = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellidos = mysqli_real_escape_string($conexion, $_POST['apellidos']);
    $celular   = mysqli_real_escape_string($conexion, $_POST['celular']);
    $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);

    // 3. INSERTAR EN LA BASE DE DATOS
    $sql = "INSERT INTO clientes (cedula, nombre, apellidos, celular, direccion) 
            VALUES ('$cedula', '$nombre', '$apellidos', '$celular', '$direccion')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>
                alert('¡Cliente registrado con éxito en tu base de datos!');
                window.location.href='clientes.php';
              </script>";
    } else {
        // Error por si la cédula ya existe (Duplicado)
        if (mysqli_errno($conexion) == 1062) {
            echo "<script>alert('Error: La cédula $cedula ya está registrada.'); window.history.back();</script>";
        } else {
            echo "Error al guardar: " . mysqli_error($conexion);
        }
    }
}
?>