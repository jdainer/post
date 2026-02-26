<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Venta Exitosa</title>
    <style>
        body { font-family: sans-serif; background: #f0f4f8; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .card-exito { background: white; padding: 40px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .icon { font-size: 60px; color: #00b894; }
        .btn-group { display: flex; gap: 15px; margin-top: 30px; }
        .btn { padding: 15px 25px; border-radius: 10px; text-decoration: none; font-weight: bold; color: white; flex: 1; }
        .btn-ticket { background: #0984e3; }
        .btn-seguir { background: #00b894; }
    </style>
</head>
<body>
    <div class="card-exito">
        <div class="icon">✅</div>
        <h1>¡Venta Exitosa!</h1>
        <p>El inventario ha sido actualizado y el dinero registrado en contabilidad.</p>
        
        <div class="btn-group">
            <a href="ticket.php?id=<?php echo $_GET['id']; ?>" class="btn btn-ticket">📄 Mostrar Ticket</a>
            <a href="vender.php" class="btn btn-seguir">🛒 Seguir Vendiendo</a>
        </div>
        <br>
        <a href="../index.php" style="color: #888;">Volver al Inicio</a>
    </div>
</body>
</html>