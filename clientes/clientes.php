<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Clientes | </title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        :root {
            --primary: #6366f1;
            --primary-light: #e0e7ff;
            --bg-gradient: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --white: #ffffff;
            --shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 650px;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- NAVEGACIÓN SUPERIOR --- */
        .nav-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-back, .btn-list {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.2s;
            padding: 10px 16px;
            border-radius: 12px;
        }

        .btn-back { color: var(--text-gray); }
        .btn-back:hover { color: var(--primary); background: rgba(99, 102, 241, 0.05); }

        .btn-list { 
            background: var(--white);
            color: var(--primary);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        .btn-list:hover { 
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        /* --- ENCABEZADO --- */
        .header-box {
            text-align: center;
            margin-bottom: 30px;
        }

        .header-box h1 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0;
            letter-spacing: -1px;
        }

        .header-box p {
            color: var(--text-gray);
            margin-top: 5px;
        }

        /* --- TARJETA DEL FORMULARIO --- */
        .form-card {
            background: var(--white);
            padding: 40px;
            border-radius: 32px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.7);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .full-width { grid-column: span 2; }

        .input-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #f1f5f9;
            border-radius: 16px;
            font-size: 1rem;
            color: var(--text-dark);
            transition: all 0.3s ease;
            box-sizing: border-box;
            background: #f8fafc;
        }

        .input-group input:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        /* --- BOTONES --- */
        .btn-submit {
            background: var(--primary);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 18px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
            margin-top: 10px;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }

        .btn-submit:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(99, 102, 241, 0.4);
        }

        .required { color: #ef4444; margin-left: 2px; }
    </style>
</head>
<body>

<div class="container">
    <div class="nav-top">
        <a href="../index.php" class="btn-back">
            <i data-lucide="home" size="18"></i> Inicio
        </a>
        <a href="lista_clientes.php" class="btn-list">
            <i data-lucide="users" size="18"></i> Ver Lista de Clientes
        </a>
    </div>

    <div class="header-box">
        <h1>Nuevo Cliente</h1>
        <p>Completa la información para el registro en el sistema</p>
    </div>

    <div class="form-card">
        <form action="guardar_clientes.php" method="POST" class="form-grid">
            <div class="input-group full-width">
                <label>Número de Cédula <span class="required">*</span></label>
                <input type="text" name="cedula" required placeholder="Ej: 1061789..." autocomplete="off">
            </div>

            <div class="input-group">
                <label>Nombres <span class="required">*</span></label>
                <input type="text" name="nombre" required placeholder="Nombre completo">
            </div>

            <div class="input-group">
                <label>Apellidos</label>
                <input type="text" name="apellidos" placeholder="Apellidos">
            </div>

            <div class="input-group">
                <label>Teléfono Celular <span class="required">*</span></label>
                <input type="tel" name="celular" required placeholder="300 000 0000">
            </div>

            <div class="input-group">
                <label>Dirección de Residencia</label>
                <input type="text" name="direccion" placeholder="Calle, Barrio, Casa">
            </div>

            <div class="full-width" style="margin-top: 10px;">
                <button type="submit" class="btn-submit">
                    <i data-lucide="user-plus"></i> Finalizar Registro
                </button>
            </div>
        </form>
    </div>

    <p style="text-align: center; color: var(--text-gray); font-size: 0.8rem; margin-top: 30px;">
        © 2026 |aria$oftware Sistema de Gestión Privado
    </p>
</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>