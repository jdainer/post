<?php
session_start(); // 1. Identifica la sesión actual
session_unset(); // 2. Limpia todas las variables (nombre, rol, días de prueba)
session_destroy(); // 3. Destruye la sesión en el servidor

// 4. Redirige al login con un mensaje de éxito
header("Location: login.php?msg=sesion_cerrada");
exit();
?>