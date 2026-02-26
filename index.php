<?php
session_start(); // <--- ESTO ES LO QUE FALTA
include 'config/conexion.php'; 

// El resto de tu código...
?><?php

// Consultamos la configuración
$res_conf = mysqli_query($conexion, "SELECT fecha_vencimiento FROM configuracion WHERE id = 1");
$conf = mysqli_fetch_assoc($res_conf);

$fecha_final = new DateTime($conf['fecha_vencimiento']);
$hoy = new DateTime();
$diferencia = $hoy->diff($fecha_final);
$dias_restantes = $diferencia->format('%r%a'); // El %r pondrá un signo menos si ya venció

// 2. CÁLCULOS ADICIONALES
$sql_total_prods = "SELECT SUM(stock_actual) as total_items FROM inventario WHERE estado = 1";
$res_total_prods = mysqli_query($conexion, $sql_total_prods);
$total_articulos = mysqli_fetch_assoc($res_total_prods)['total_items'] ?? 0;
$fecha_hoy = date('d') . " de " . date('M') . ", " . date('Y');
?>

<?php
// --- 1. GANANCIA (Tabla: ventas | Columna: utilidad) ---
$res_ganancia = mysqli_query($conexion, "SELECT SUM(utilidad) as total FROM ventas");
$utilidad_total = ($res_ganancia) ? mysqli_fetch_assoc($res_ganancia)['total'] : 0;

// --- 2. INVERSIÓN (Tabla: inventario | Columnas: precio_compra y stock_actual) ---
// Usamos stock_actual que es el nombre real en tu base de datos
$res_inversion = mysqli_query($conexion, "SELECT SUM(precio_compra * stock_actual) as total FROM inventario");
$valor_inventario = ($res_inversion) ? mysqli_fetch_assoc($res_inversion)['total'] : 0;

// --- 3. STOCK TOTAL (Tabla: inventario | Columna: stock_actual) ---
$res_stock = mysqli_query($conexion, "SELECT SUM(stock_actual) as total FROM inventario");
$stock_total = ($res_stock) ? mysqli_fetch_assoc($res_stock)['total'] : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>| ARIA$OFTWARE</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #71d4fb86;
            --white: #ffffff;
            --primary: #1e40af;
            --text-main: #2d3436;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            margin: 0;
            color: var(--text-main);
        }

        /* --- ESTILO ENCABEZADO (IMAGEN 1) --- */
        .top-bar {
            background: var(--white);
            padding: 12px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .hero-header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            padding: 60px 40px 110px 40px;
            color: white;
            border-radius: 0 0 40px 40px;
        }

        .hero-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-badge {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 15px 25px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* --- ESTILO TARJETAS (IMAGEN 2) --- */
        .container { 
            max-width: 1400px; 
            margin: -60px auto 50px auto; 
            padding: 0 20px; 
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
        }

        .card {
            background: var(--white);
            border-radius: 24px;
            padding: 35px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 350px;
            border-top: 6px solid transparent; /* Se define en cada clase */
        }

        .card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }

        /* Bordes de colores de la Imagen 2 */
        .card.inventario { border-top-color: #00d2d3; }
        .card.ventas { border-top-color: #ff9f43; }
        .card.reportes { border-top-color: #5f27cd; }
        .card.usuarios { border-top-color: #ff6b6b; }
        .card.contabilidad { border-top-color: #54a0ff; }
        .card.clientes { border-top-color: #2d3436; }
        .card.salir { border-top-color: #fc06f3; }

        .icon-img { font-size: 50px; margin-bottom: 20px; display: block; }
        
        .card h3 { font-size: 1.4rem; margin: 10px 0; color: #2d3436; font-weight: 700; }
        .card p { font-size: 0.95rem; color: #636e72; line-height: 1.5; margin-bottom: 25px; flex-grow: 1; }

        /* Estilo KPI dentro de la tarjeta de Reportes */
        .kpi-mini-box {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: left;
            font-size: 0.85rem;
        }

        /* Botones estilizados */
        .btn {
            background-color: #3b82f6;
            color: white;
            padding: 14px 25px;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
            display: inline-block;
        }

        .btn:hover { background-color: #1e40af; transform: scale(1.02); }
        .btn-red { background-color: #ee5253; }
        .btn-red:hover { background-color: #c0392b; }

        /* Animación Pulso */
        .pulse {
            width: 10px; height: 10px; background: #4ade80; border-radius: 50%;
            animation: pulse-green 2s infinite; display: inline-block; margin-right: 5px;
        }
        @keyframes pulse-green {
            0% { box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(74, 222, 128, 0); }
            100% { box-shadow: 0 0 0 0 rgba(74, 222, 128, 0); }
        }
    </style>
</head>
<body>
<div class="alerta-prueba">
    <?php 
    // Usamos ?? 0 para que si no existe la sesión, al menos muestre 0 y no de error
    $dias = $_SESSION['dias_prueba'] ?? 0; 
    
    
    if($dias <= 5) {
        echo "<p style='color:#ef4444; font-weight:bold; background:#fee2e2; padding:10px; border-radius:10px;'>
                ⚠️ ¡ATENCIÓN! Quedan solo $dias días de prueba.</p>";
    } else {
        echo "<p style='color: #6366f1; font-weight: 500;'>
                ✅ Suscripción activa: Faltan $dias días.</p>";
    }
    ?>
</div>
</div>
<div class="top-bar">
    <div style="font-weight: 800; color: var(--primary); font-size: 1.3rem;">🖥️ ARIA$OFTWARE<span style="color:#000">SYSTEM🙋‍♂️</span></div>
    <div style="font-size: 0.85rem; color: #64748b;">
        <span class="pulse"></span> <strong>CONECTADO A LA BASE DE DATOS</strong> | IP <?php echo $_SERVER['REMOTE_ADDR']; ?>
    </div>
</div>

<header class="hero-header">
    <div class="hero-content">
        <div>
            <h1 style="font-size: 2.8rem; margin: 0; font-weight: 800;">BIENVENIDO A TU NEGOCIO </h1>
            <h2 style="font-size: 1.1rem; opacity: 0.9; margin-top: 10px;"> Hoy es <strong><?php echo $fecha_hoy; ?></strong> <br>El éxito es la suma de pequeños esfuerzos repetidos día tras día.</h2>
            <div style="background: #dcfce7; color: #15803d; padding: 6px 15px; border-radius: 20px; display: inline-block; font-size: 0.8rem; font-weight: 700; margin-top: 15px;">
                MODO ADMINISTRADOR ACTIVO
            </div>
        </div>
        <div class="user-badge">
            <div style="width: 50px; height: 50px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; color: var(--primary); font-weight: bold;">ok</div>
            <div style="text-align: left;">
                <div style="font-weight: 700;">USUARIO CONECTADO</div>
                <div style="font-size: 0.8rem; opacity: 0.8;">todos los movimientos en el sistema quedan registrados a su nombre </div>
            </div>
        </div>
    </div>
</header>

<div class="container">
    <div class="grid">
        <div class="card inventario">
            <span class="icon-img">📦</span>
            <h3>INVENTARIO</h3>
            <p>Control de existencias, entrada de productos y alertas de stock bajo en tiempo real.</p>
            <a href="inventario/ver_inventario.php" class="btn">Gestionar Inventario</a>
        </div>

        <div class="card ventas">
            <span class="icon-img">🛒</span>
            <h2>VENTAS</h2>
            <p>Terminal punto de venta (POS), facturación y registro de transacciones diarias.</p>
            <a href="ventas/vender.php" class="btn" style="background-color: #05fa2e;">Nueva Venta</a>
        </div>


        <div class="card contabilidad">
            <span class="icon-img">📒</span>
            <h3>CONTABILIDAD</h3>
            <p>Balance general, flujo de caja y gestión de gastos operativos de la empresa.</p>
            <a href="contabilidad/resumen_caja.php" class="btn" style="background-color: #54a0ff;">movimientos, facturas +</a>
        </div>

        <div class="card usuarios">
            <span class="icon-img">👥</span>
            <h3>CLIENTES</h3>
            <p>una base de datos solida de tus clientes  .</p>
            <a href="clientes/clientes.php" class="btn" style="background-color: #ff6b6b;">agregar clientes</a>
        </div>

 <div class="card reportes">
            <span class="icon-img">📈</span>
            <h3>REPORTES</h3>
            <div class="kpi-mini-box">
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                    <span>Ganancia:</span> <strong style="color: #10b981;">$<?php echo number_format($utilidad_total, 0, ',', '.'); ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                    <span>Inversión:</span> <strong>$<?php echo number_format($valor_inventario, 0, ',', '.'); ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Stock:</span> <strong><?php echo number_format($total_articulos, 0, ',', '.'); ?> unds.</strong>
                </div>
            </div>
            <p>Análisis de rendimiento y productos más vendidos.</p>
            <a href="reportes/generar_reporte.php" target="_blank" class="btn" style="background-color: #5f27cd;">Generar PDF</a>
        </div>
        
        <div class="card clientes">
            <span class="icon-img">🛡️</span>
            <h3>USUARIOS</h3>
            <p>Controla quien puede ingresar a tu sistema para que sea seguro</p>
            <a href="usuarios/lista_usuarios.php" class="btn" style="background-color: #fa05b0;">administrar usuarios</a>
        </div>
    

        <div class="card salir">
            <span class="icon-img">🔒</span>
            <h3>SEGURIDAD</h3>
            <p>Finalizar sesión actual y limpiar caché de seguridad del sistema.</p>
           <a href="logout.php" class="btn" style=" background-color: #fec300;">Cerrar Sesión</a> 
          </div>
    </div>

    <div style="text-align: center; margin-top: 50px; color: #1905f8; font-size: 0.9rem;">
        © 2026 |Desarrollado por |JHON DAINER ARIAS| una marca  aria$oftware
    </div>
</div>

</body>
</html>