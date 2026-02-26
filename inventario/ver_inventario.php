<?php include '../config/conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>sitema de Inventario </title>
    <style>
        :root { --accent: #00d2d3; --danger: #ff6b6b; --dark: #2d3436; --edit: #f1c40f; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; padding: 30px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #f8f9fa; padding: 15px; text-align: left; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        
        /* Botones CRUD */
        .btn { padding: 6px 12px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 13px; color: white; border: none; cursor: pointer; }
        .btn-borrar { background: var(--danger); }
        .btn-editar { background: var(--edit); color: #2d3436; margin-right: 5px; }
        .btn-nuevo { background: var(--accent); color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; }
        
        .alerta-stock { background-color: #fff5f5; color: var(--danger); font-weight: bold; }
        .badge-critico { background: var(--danger); color: white; padding: 4px 8px; border-radius: 5px; font-size: 11px; }

        /* Estilo simple para inputs en la tabla al editar */
        .input-edit { width: 80px; padding: 5px; border: 1px solid #ddd; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <div>
            <h2>📦 Inventario</h2>
            <a href="../index.php" style="color:#888; text-decoration:none;">← Volver</a>
        </div>
        <a href="registrar_producto.php" class="btn-nuevo">+ Registrar Nuevo</a>
    </header>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Producto</th>
                <th>Costo</th>
                <th>Venta (COP)</th>
                <th>Stock</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Con esto solo verás los productos que NO han sido dados de baja
$sql = "SELECT * FROM inventario WHERE estado = 1 ORDER BY id_producto DESC";
            $resultado = mysqli_query($conexion, $sql);

            while ($row = mysqli_fetch_assoc($resultado)) {
                $critico = ($row['stock_actual'] <= $row['stock_critico']);
                $clase_fila = $critico ? 'alerta-stock' : '';
                ?>
                <tr class="<?php echo $clase_fila; ?>">
                    <form action="acciones_inventario.php" method="POST">
                        <input type="hidden" name="id_producto" value="<?php echo $row['id_producto']; ?>">
                        
                        <td><?php echo $row['codigo_barras']; ?></td>
                        <td><input type="text" name="nombre" class="input-edit" style="width:150px" value="<?php echo $row['nombre_producto']; ?>"></td>
                        <td><input type="number" name="p_compra" class="input-edit" value="<?php echo $row['precio_compra']; ?>"></td>
                        <td><input type="number" name="p_venta" class="input-edit" value="<?php echo $row['precio_venta']; ?>"></td>
                        <td><input type="number" name="stock" class="input-edit" style="width:50px" value="<?php echo $row['stock_actual']; ?>"></td>
                        
                        <td><?php echo $critico ? '<span class="badge-critico">BAJO</span>' : '✅'; ?></td>
                        
                        <td>
                            <button type="submit" name="actualizar" class="btn btn-editar">💾</button>
                            <a href="acciones_inventario.php?borrar=<?php echo $row['id_producto']; ?>" 
                               class="btn btn-borrar" 
                               onclick="return confirm('¿Seguro que quieres eliminar este producto?')">🗑️</a>
                        </td>
                    </form>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>