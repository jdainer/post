<?php include '../config/conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>- Registrar Producto</title>
    <style>
        :root { --accent: #00d2d3; --dark: #2d3436; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; display: flex; justify-content: center; padding: 40px; }
        .form-container { 
            background: white; padding: 30px; border-radius: 20px; 
            width: 500px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-top: 8px solid var(--accent);
        }
        h2 { color: var(--dark); text-align: center; margin-bottom: 25px; }
        .grupo { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #555; }
        input, textarea { 
            width: 100%; padding: 10px; border: 1px solid #ddd; 
            border-radius: 8px; box-sizing: border-box; font-size: 1rem;
        }
        input:focus { border-color: var(--accent); outline: none; background: #f9ffff; }
        .row { display: flex; gap: 15px; }
        .row .grupo { flex: 1; }
        .btn-guardar { 
            width: 100%; padding: 12px; background: var(--accent); 
            border: none; color: white; font-weight: bold; 
            border-radius: 10px; cursor: pointer; font-size: 1.1rem;
            transition: background 0.3s; margin-top: 10px;
        }
        .btn-guardar:hover { background: #01a3a4; }
        .volver { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>📦 Nuevo Producto</h2>
    <form action="guardar_producto.php" method="POST">
        
        <div class="grupo">
            <label>Código de Barras:</label>
            <input type="text" name="codigo_barras" placeholder="Escanee o digite el código" autofocus required>
        </div>

        <div class="grupo">
            <label>Nombre del Producto:</label>
            <input type="text" name="nombre_producto" required>
        </div>

        <div class="grupo">
            <label>Descripción:</label>
            <textarea name="descripcion" rows="2"></textarea>
        </div>

        <div class="row">
            <div class="grupo">
                <label>Precio Compra (COP):</label>
                <input type="number" name="precio_compra" placeholder="$" required min="0">
            </div>
            <div class="grupo">
                <label>Precio Venta (COP):</label>
                <input type="number" name="precio_venta" placeholder="$" required min="0">
            </div>
        </div>

        <div class="row">
            <div class="grupo">
                <label>Stock Inicial:</label>
                <input type="number" name="stock_actual" value="0" required min="0">
            </div>
            <div class="grupo">
                <label>Stock Crítico (Alerta):</label>
                <input type="number" name="stock_critico" value="5" required min="1">
            </div>
        </div>

        <button type="submit" class="btn-guardar">Guardar en Inventario</button>
        <a href="ver_inventario.php" class="volver">← atras</a>
    </form>
</div>

</body>
</html>