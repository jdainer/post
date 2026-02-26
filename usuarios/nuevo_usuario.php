<?php
session_start();
include '../config/conexion.php';

// Solo el admin puede entrar a esta página
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $usu = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $pas = $_POST['password']; // Si usas MD5 en el login, pon md5($_POST['password'])
    $rol = $_POST['rol'];

    $sql = "INSERT INTO usuarios (nombre, usuario, password, rol) VALUES ('$nom', '$usu', '$pas', '$rol')";
    
    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('¡Usuario $usu creado como $rol!'); window.location.href='lista_usuarios.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Usuario |</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f1f5f9; display: flex; justify-content: center; padding: 50px; }
        .card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 15px rgba(0,0,0,0.05); width: 100%; max-width: 400px; }
        .header { text-align: center; margin-bottom: 25px; }
        .header i { color: #6366f1; margin-bottom: 10px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #475569; font-size: 0.9rem; }
        input, select { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #e2e8f0; border-radius: 10px; box-sizing: border-box; }
        button { width: 100%; background: #6366f1; color: white; border: none; padding: 14px; border-radius: 10px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background: #4f46e5; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <i data-lucide="user-plus" size="40"></i>
            <h2>Registrar Usuario</h2>
        </div>
        <form method="POST">
            <label>Nombre del Empleado</label>
            <input type="text" name="nombre" placeholder="Ej: Santiago Mendoza" required>

            <label>Usuario (Login)</label>
            <input type="text" name="usuario" placeholder="Ej: santiago2026" required>

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="••••••••" required>

            <label>Nivel de Acceso (Rol)</label>
            <select name="rol">
                <option value="vendedor">Vendedor (Ventas y Clientes)</option>
                <option value="invitado">Invitado (Solo ver)</option>
                <option value="admin">Administrador (Control Total)</option>
            </select>

            <button type="submit">CREAR CUENTA</button>
            <a href="lista_usuarios.php" style="display:block; text-align:center; margin-top:15px; color:#64748b; text-decoration:none; font-size:0.8rem;">Volver a la lista</a>
        </form>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>