<?php
session_start();
include '../config/conexion.php';

// Si no existe la sesión o el rol no está definido
if (!isset($_SESSION['rol'])) {
   // Si el Login está DENTRO de la carpeta usuarios:
header("Location: ../index.php"); 

// Si el Login está AFUERA (en la carpeta raiz):
header("Location: index.php");
}

// Ahora sí preguntamos si es admin
if ($_SESSION['rol'] !== 'admin') {
    echo "<div style='text-align:center; padding:50px; font-family:sans-serif;'>
            <h1 style='color:red;'>🚫 ACCESO DENEGADO</h1>
            <p>Solo el administrador  puede entrar aquí.</p>
            <a href='../index.php'>Volver al inicio</a>
          </div>";
    exit();
}

// Si llega aquí, es porque es admin y todo está bien
$sql = "SELECT * FROM usuarios ORDER BY nombre ASC";
$res = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios | registrados</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root { --primary: #6366f1; --bg: #f8fafc; }
        body { font-family: sans-serif; background: var(--bg); padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 15px rgba(0,0,0,0.05); max-width: 900px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 12px; border-bottom: 2px solid #edf2f7; color: #64748b; font-size: 0.8rem; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #edf2f7; }
        .badge-rol { padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: bold; }
        .admin { background: #fee2e2; color: #991b1b; }
        .vendedor { background: #dcfce7; color: #166534; }
    </style>
</head>
<body>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>👥 Gestión de Usuarios</h2>
        <a href="nuevo_usuario.php" style="background:var(--primary); color:white; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:700;">+ Nuevo Usuario</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($user = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><strong><?php echo $user['nombre']; ?></strong></td>
                <td><?php echo $user['usuario']; ?></td>
                <td>
                    <span class="badge-rol <?php echo $user['rol']; ?>">
                        <?php echo strtoupper($user['rol']); ?>
                    </span>
                </td>
                <td>
                    <a href="editar_usuario.php?id=<?php echo $user['id_usuario']; ?>" style="color:var(--primary); text-decoration:none;">Editar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>