<?php
include '../config/conexion.php';

// 1. OBTENER LOS DATOS DEL CLIENTE
if (isset($_GET['cedula'])) {
    $cedula = mysqli_real_escape_string($conexion, $_GET['cedula']);
    $resultado = mysqli_query($conexion, "SELECT * FROM clientes WHERE cedula = '$cedula'");
    $cliente = mysqli_fetch_assoc($resultado);

    // Si la cédula no existe en la DB, regresamos a la lista
    if (!$cliente) {
        header("Location: lista_clientes.php");
        exit();
    }
} else {
    header("Location: lista_clientes.php");
    exit();
}

// 2. PROCESAR LA ACTUALIZACIÓN CUANDO SE PRESIONE EL BOTÓN
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre    = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellidos = mysqli_real_escape_string($conexion, $_POST['apellidos']);
    $celular   = mysqli_real_escape_string($conexion, $_POST['celular']);
    $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);
    $ced_actual = $_POST['cedula_original'];

    $sql = "UPDATE clientes SET 
            nombre = '$nombre', 
            apellidos = '$apellidos', 
            celular = '$celular', 
            direccion = '$direccion' 
            WHERE cedula = '$ced_actual'";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('¡Cliente actualizado con éxito!'); window.location.href='lista_clientes.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente | </title>
    <style>
        body { font-family: sans-serif; background: #f0f4f8; padding: 50px; }
        .form-card { background: white; padding: 30px; border-radius: 20px; max-width: 500px; margin: auto; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { background: #6366f1; color: white; border: none; padding: 15px; width: 100%; border-radius: 10px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="nav-top">
        <a href="../index.php" class="btn-back">
            <i data-lucide="home" size="18"></i> Inicio
        </a>
    </div>
<div class="form-card">
    <h2>✏️ Editar Cliente</h2>
    <form method="POST">
        <input type="hidden" name="cedula_original" value="<?php echo $cliente['cedula']; ?>">

        <label>Cédula (No editable):</label>
        <input type="text" value="<?php echo $cliente['cedula']; ?>" disabled>

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $cliente['nombre']; ?>" required>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" value="<?php echo $cliente['apellidos']; ?>" required>

        <label>Celular:</label>
        <input type="text" name="celular" value="<?php echo $cliente['celular']; ?>" required>

        <label>Dirección:</label>
        <input type="text" name="direccion" value="<?php echo $cliente['direccion']; ?>" required>

        <button type="submit">Guardar Cambios</button>
        <a href="lista_clientes.php" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration:none;">Cancelar</a>
    </form>
</div>

</body>
</html>