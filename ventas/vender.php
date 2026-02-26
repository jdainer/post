<?php 
include '../config/conexion.php'; 
date_default_timezone_set('America/Bogota');
$fecha_actual = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>- SISTEMA POS</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root { 
            --primary: #6366f1; 
            --success: #10b981; 
            --warning: #f59e0b; 
            --dark: #1e293b; 
            --bg: #f1f5f9;
        }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--bg); 
            margin: 0; 
            padding: 10px;
            display: flex;
            justify-content: center;
        }

        /* Ocupar el 95% de la pantalla en PC */
        .pos-container {
            width: 95%;
            max-width: 1800px;
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 20px;
            margin-top: 10px;
        }

        .card { 
            background: white; 
            padding: 20px; 
            border-radius: 20px; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }

        /* Sección Cliente Inteligente */
        .cliente-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 15px;
            border: 1px solid #e2e8f0;
        }

        .input-group { display: flex; flex-direction: column; gap: 5px; }
        .input-group label { font-size: 0.8rem; font-weight: 700; color: var(--primary); text-transform: uppercase; }
        
        input, select { 
            padding: 12px; 
            border: 2px solid #e2e8f0; 
            border-radius: 10px; 
            font-size: 1rem;
            transition: 0.3s;
        }
        input:focus { border-color: var(--primary); outline: none; background: white; }

        /* Buscador de Productos resaltado */
        .busqueda-resaltada {
            background: #eef2ff;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            border: 2px dashed var(--primary);
        }

        /* Tabla Estilizada */
        .tabla-scroll { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #9bfbd9; padding: 15px; text-align: left; color: #64748b; font-size: 0.85rem; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; }

        /* Panel Lateral de Totales */
        .total-card {
            display: flex;
            flex-direction: column;
            gap: 20px;
            position: sticky;
            top: 10px;
        }

        .total-box { 
            background: var(--dark); 
            color: white; 
            padding: 30px; 
            border-radius: 20px; 
            text-align: center;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        }
        .total-val { font-size: 3rem; font-weight: 800; color: #34d399; display: block; margin: 10px 0; }

        .btn-main {
            width: 100%;
            padding: 18px;
            border: none;
            border-radius: 15px;
            font-weight: 800;
            font-size: 1.1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
        }
        .btn-success { background: var(--success); color: white; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3); }
        .btn-success:hover { transform: translateY(-3px); filter: brightness(1.1); }

        /* Responsividad para Tablets y Celulares */
        @media (max-width: 1024px) {
            .pos-container { grid-template-columns: 1fr; width: 100%; }
            .total-card { position: static; }
        }
        /* Estilo para las sugerencias con etiquetas de colores */
#sugerencias {
    position: absolute;
    width: 50%;
    z-index: 9999;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    border: 1px solid #96d0ff;
    margin-top: 5px;
}

.item-sugerencia {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 15px;
    cursor: pointer;
    border-bottom: 1px solid #06e773;
}

.item-sugerencia:hover { background-color: #0c83fb; }

/* Contenedor de las etiquetas/columnas */
.tags-container {
    display: flex;
    gap: 8px; /* Espacio entre cajitas */
    align-items: center;
}

/* Estilo general de las etiquetas */
.badge-pos {
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    display: inline-block;
}

/* Colores por tipo */
.badge-id { background: #e0f2fe; color: #0369a1; }     /* Azul claro */
.badge-stock { background: #fef3c7; color: #92400e; }  /* Naranja/Amarillo */
.badge-precio { background: #dcfce7; color: #15803d; font-size: 0.85rem; } /* Verde */

.nombre-prod {
    font-weight: 600;
    color: #ff3907;
    flex-grow: 1; /* Para que el nombre ocupe el espacio sobrante */
}
    </style>
</head>
<body>

<form id="form-pos" action="procesar_venta.php" method="POST" style="width: 100%; display: flex; justify-content: center;">
    <div class="pos-container">
        
        <div class="card">
            <div class="cliente-grid">
                <div class="input-group">
                    <label><i data-lucide="credit-card" style="width:14px"></i> Cédula Cliente</label>
                    <input type="text" name="cedula_cliente" id="cedula_cliente" placeholder="Buscar cédula..." onkeyup="buscarCliente(this.value)">
                </div>
                <div class="input-group">
                    <label><i data-lucide="user" style="width:14px"></i> Nombre / Razón Social</label>
                    <input type="text" name="nombre_cliente" id="nombre_cliente" placeholder="Nombre del cliente" required>
                </div>
                <div class="input-group">
                    <label><i data-lucide="user-check" style="width:14px"></i> Vendedor</label>
                    <input type="text" name="vendedor" placeholder="Nombre vendedor" required value="Administrador">
                </div>
                <div class="input-group">
                    <label><i data-lucide="calendar" style="width:14px"></i> Fecha</label>
                    <input type="date" name="fecha" value="<?php echo $fecha_actual; ?>" readonly style="background: #f1f5f9;">
                </div>
            </div>

            <div class="busqueda-resaltada">
                <label style="font-weight: 800; color: var(--primary); display: block; margin-bottom: 10px;">
                    <i data-lucide="search"></i> ESCANEAR O BUSCAR PRODUCTO
                </label>
                <input type="text" id="buscar_producto" style="width: 100%; font-size: 1.2rem; border-color: var(--primary);" placeholder="Escriba el nombre o use el lector de barras..." autocomplete="off" autofocus>
                <div id="sugerencias"></div>
            </div>

            <button type="button" class="btn-main" style="background: #fef3c7; color: #92400e; margin-bottom: 20px; border: 1px solid #fde68a;" onclick="agregarFilaManual()">
                <i data-lucide="plus-circle"></i> Agregar Producto Manual (No registrado)
            </button>

            <div class="tabla-scroll">
                <table id="tabla-venta">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th width="100">Cantidad</th>
                            <th>Precio Unitario</th>
                            <th>Subtotal</th>
                            <th width="50"></th>
                        </tr>
                    </thead>
                    <tbody id="lista-productos">
                        </tbody>
                </table>
            </div>
        </div>

        <div class="total-card">
            <div class="card total-box">
                <span style="letter-spacing: 2px; font-size: 0.9rem; opacity: 0.8;">TOTAL A COBRAR</span>
                <span class="total-val" id="total-final">$ 0</span>
                <input type="hidden" name="total_oculto" id="total_oculto" value="0">
                <span style="font-size: 0.8rem; opacity: 0.7;">Pesos Colombianos (COP)</span>
            </div>

            <div class="card">
                <div class="input-group" style="margin-bottom: 20px;">
                    <label>Método de Pago</label>
                    <select name="metodo_pago" style="width: 100%; font-weight: 700;">
                        <option value="Efectivo">💵 Efectivo</option>
                        <option value="Transferencia">📲 Transferencia (Nequi/Davi)</option>
                        <option value="Tarjeta">💳 Tarjeta Débito/Crédito</option>
                    </select>
                </div>

                <button type="submit" class="btn-main btn-success" id="btn-finalizar">
                    <i data-lucide="rocket"></i> FINALIZAR VENTA
                </button>

                <a href="../index.php" style="display: block; text-align: center; margin-top: 20px; color: #94a3b8; text-decoration: none; font-weight: 600;">
                    <i data-lucide="x-circle" style="vertical-align: middle; width: 16px;"></i> Cancelar Venta
                </a>
            </div>
        </div>

    </div>
</form>

<script>
    // 1. LÓGICA DE CLIENTE: Buscar por cédula o asignar "Consumidor Final"
    function buscarCliente(cedula) {
        if (cedula.length > 3) {
            fetch('buscar_cliente_ajax.php?cedula=' + cedula)
            .then(res => res.json())
            .then(data => {
                if (data.existe) {
                    document.getElementById('nombre_cliente').value = data.nombre + " " + data.apellidos;
                }
            });
        }
    }

    // Al perder el foco o antes de enviar, si el nombre está vacío -> Consumidor Final
    document.getElementById('nombre_cliente').addEventListener('blur', function() {
        if (this.value.trim() === "") {
            this.value = "CONSUMIDOR FINAL";
        }
    });

    // 2. FUNCIÓN MANUAL (Productos no registrados)
    function agregarFilaManual() {
        const tabla = document.getElementById('lista-productos');
        const fila = tabla.insertRow();
        fila.innerHTML = `
            <td><input type="text" name="nombre_manual[]" placeholder="Descripción del producto" required style="width:95%"></td>
            <td><input type="number" name="cant[]" value="1" min="1" onchange="calcularTotales()" style="width:80px"></td>
            <td><input type="number" name="precio_u[]" placeholder="0" onchange="calcularTotales()" style="width:120px"></td>
            <td class="subtotal" style="font-weight:700">$ 0</td>
            <td><button type="button" onclick="this.parentElement.parentElement.remove(); calcularTotales();" style="color:#ef4444; border:none; background:none; cursor:pointer;"><i data-lucide="trash-2"></i></button></td>
            <input type="hidden" name="id_producto[]" value="0">
        `;
        lucide.createIcons();
    }

    // 3. CÁLCULO DE TOTALES (COP)
    function calcularTotales() {
        let filas = document.querySelectorAll('#lista-productos tr');
        let totalGeneral = 0;
        filas.forEach(fila => {
            let cant = fila.querySelector('input[name="cant[]"]').value;
            let precio = fila.querySelector('input[name="precio_u[]"]').value;
            let sub = (cant || 0) * (precio || 0);
            fila.querySelector('.subtotal').innerText = '$ ' + sub.toLocaleString('es-CO');
            totalGeneral += sub;
        });
        document.getElementById('total-final').innerText = '$ ' + totalGeneral.toLocaleString('es-CO');
        document.getElementById('total_oculto').value = totalGeneral;
    }

    // 4. BUSCADOR DE PRODUCTOS (Ajax)
    document.getElementById('buscar_producto').addEventListener('keyup', function() {
        let texto = this.value;
        if (texto.length > 1) {
            fetch('buscar_sugerencias.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'busqueda=' + encodeURIComponent(texto)
            })
            .then(res => res.text())
            .then(data => { document.getElementById('sugerencias').innerHTML = data; });
        } else { document.getElementById('sugerencias').innerHTML = ''; }
    });

    function agregarProducto(id, nombre, precio) {
        const tabla = document.getElementById('lista-productos');
        const fila = tabla.insertRow();
        fila.innerHTML = `
            <td><input type="hidden" name="id_producto[]" value="${id}"><strong>${nombre}</strong></td>
            <td><input type="number" name="cant[]" value="1" min="1" onchange="calcularTotales()" style="width:80px"></td>
            <td><input type="number" name="precio_u[]" value="${precio}" readonly style="width:120px; border:none; background:transparent; font-weight:700"></td>
            <td class="subtotal" style="font-weight:700">$ ${precio.toLocaleString('es-CO')}</td>
            <td><button type="button" onclick="this.parentElement.parentElement.remove(); calcularTotales();" style="color:#ef4444; border:none; background:none; cursor:pointer;"><i data-lucide="trash-2"></i></button></td>
        `;
        document.getElementById('sugerencias').innerHTML = '';
        document.getElementById('buscar_producto').value = '';
        document.getElementById('buscar_producto').focus();
        calcularTotales();
        lucide.createIcons();
    }

    lucide.createIcons();
</script>
 <a href="../index.php" style="color: #888; font-size: 12px;">Regresar al panel</a>
</div>
</body>
</html>