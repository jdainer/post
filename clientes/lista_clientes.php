<?php
// 1. CONEXIÓN
include '../config/conexion.php';

// 2. CONSULTA CORREGIDA (Sin usar 'id')
// Ordenamos por 'cedula' porque es la columna que sí existe en tu tabla
// Solo traemos los clientes activos
$sql = "SELECT * FROM clientes WHERE estado = 1 ORDER BY cedula DESC";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die("Error en la base de datos: " . mysqli_error($conexion));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>| Lista de Clientes</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root { --primary: #6366f1; --accent: #ff6b6b; --bg: #f0f4f8; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg); padding: 40px; margin: 0; }
        .card { background: white; border-radius: 24px; padding: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border-top: 6px solid var(--accent); max-width: 1100px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #e2e8f0; color: #64748b; font-size: 0.8rem; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: #1e293b; }
        .btn-edit { background: #e0f2fe; color: #0369a1; padding: 8px 12px; border-radius: 10px; text-decoration: none; font-weight: 600; }
        .btn-delete { background: #fee2e2; color: #b91c1c; padding: 8px 12px; border-radius: 10px; text-decoration: none; font-weight: 600; margin-left: 5px; }
    </style>
</head>
<body>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>👥 Clientes Registrados</h2>
        <a href="clientes.php" style="background: var(--primary); color: white; padding: 12px 20px; border-radius: 12px; text-decoration: none; font-weight: 700;">+ Nuevo Cliente</a>
    </div>

    <table
        <thead>
            <tr>
                <th>Cédula</th>
                <th>Nombre</th>
                <th>Celular</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td><strong><?php echo $row['cedula']; ?></strong></td>
                <td><?php echo $row['nombre'] . " " . $row['apellidos']; ?></td>
                <td><?php echo $row['celular']; ?></td>
                <td><?php echo $row['direccion']; ?></td>
                <td>
                    <a href="editar_cliente.php?cedula=<?php echo $row['cedula']; ?>" class="btn-edit">Editar</a>
                    <a href="eliminar_cliente.php?cedula=<?php echo $row['cedula']; ?>" class="btn-delete" onclick="return confirm('¿Eliminar registro?');">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>lucide.createIcons();</script>
</body>
</html>