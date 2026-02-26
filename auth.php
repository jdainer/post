<?php
session_start();
include 'config/conexion.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conexion, $_POST['user']);
    $pass = $_POST['pass']; 

    // 1. Buscamos el usuario
    $sql = "SELECT * FROM usuarios WHERE usuario = '$user' AND password = '$pass' LIMIT 1";
    $resultado = mysqli_query($conexion, $sql);

    if ($row = mysqli_fetch_assoc($resultado)) {
        
        // 2. CONSULTAR LICENCIA (Solo si el usuario es real)
        $res_licencia = mysqli_query($conexion, "SELECT fecha_vencimiento FROM configuracion WHERE id = 1");
        $licencia = mysqli_fetch_assoc($res_licencia);
        
        $fecha_vencimiento = new DateTime($licencia['fecha_vencimiento']);
        $hoy = new DateTime();
        
        // Calculamos la diferencia
        $diff = $hoy->diff($fecha_vencimiento);
        $dias_restantes = (int)$diff->format('%r%a'); 

        // 3. VERIFICAR SI VENCIÓ
        if ($dias_restantes < 0) {
            header("Location: login.php?error=vencido");
            exit();
        }

        // 4. GUARDAR EN SESIÓN (¡Esto es lo que faltaba!)
        $_SESSION['id_usuario'] = $row['id_usuario'];
        $_SESSION['usuario']    = $row['usuario'];
        $_SESSION['nombre']     = $row['nombre'];
        $_SESSION['rol']        = $row['rol'];
        $_SESSION['dias_prueba'] = $dias_restantes; // Guardamos el número exacto
        
        header("Location: index.php"); 
        exit();

    } else {
        // Falló el login
        header("Location: login.php?error=1");
        exit();
    }
}
?>