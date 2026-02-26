<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login 🔐</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root { 
            --primary: #4f46e5; 
            --secondary: #818cf8;
            --dark: #1e293b;
        }

        /* Fondo animado */
        body { 
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif; 
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
            overflow: hidden;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Tarjeta con Glassmorphism */
        .login-card { 
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px);
            padding: 40px; 
            border-radius: 30px; 
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); 
            width: 380px; 
            text-align: center; 
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .icon-box { 
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            width: 70px; height: 70px; 
            border-radius: 20px; 
            display: flex; align-items: center; justify-content: center; 
            margin: 0 auto 20px; 
            color: white;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
            transform: rotate(-5deg);
        }

        h2 { color: var(--dark); margin: 0; font-size: 1.8rem; font-weight: 800; }
        
        .motto { 
            color: #64748b; 
            font-style: italic; 
            font-size: 0.9rem; 
            margin: 10px 0 25px;
            line-height: 1.4;
        }

        .input-group { text-align: left; margin-bottom: 15px; }
        label { font-size: 0.8rem; font-weight: 700; color: var(--dark); margin-left: 5px; }

        input { 
            width: 100%; padding: 14px; 
            margin-top: 5px;
            border: 2px solid #f1f5f9; 
            border-radius: 15px; 
            box-sizing: border-box; 
            font-size: 1rem; 
            transition: 0.3s;
            background: #f8fafc;
        }

        input:focus { 
            border-color: var(--primary); 
            background: white;
            outline: none;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        button { 
            width: 100%; 
            background: var(--dark); 
            color: white; 
            border: none; 
            padding: 16px; 
            border-radius: 15px; 
            font-weight: 700; 
            font-size: 1rem;
            cursor: pointer; 
            transition: 0.3s; 
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        button:hover { 
            background: #000; 
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(0,0,0,0.3);
        }

        /* Info de Seguridad */
        .security-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #dcfce7;
            color: #166534;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-top: 25px;
        }

        .error { 
            color: #ef4444; font-size: 0.85rem; 
            margin-top: 15px; background: #fee2e2; 
            padding: 10px; border-radius: 12px; 
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="icon-box">
    <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="currentColor" class="bi bi-person-lock" viewBox="0 0 16 16">
  <path d="M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m0 5.996V14H3s-1 0-1-1 1-4 6-4q.845.002 1.544.107a4.5 4.5 0 0 0-.803.918A11 11 0 0 0 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664zM9 13a1 1 0 0 1 1-1v-1a2 2 0 1 1 4 0v1a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1zm3-3a1 1 0 0 0-1 1v1h2v-1a1 1 0 0 0-1-1"/>
</svg>
    </div>
    
    <h2>La organización es el puente entre tus metas y tus logros</h2>
  

    <form action="auth.php" method="POST">
        <div class="input-group">
            <label>Usuario</label>
            <input type="text" name="user" placeholder="Tu usuario" required autofocus>
        </div>
        
      <div class="input-group">
    <label>Contraseña</label>
    <div style="position: relative;">
        <input type="password" name="pass" id="password" placeholder="••••••••" required>
        <span id="togglePassword" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #64748b;">
            <i data-lucide="eye" id="eyeIcon" style="width: 20px; height: 20px;"></i>
        </span>
    </div>
</div>

        <button type="submit">
            INGRESAR AHORA
            <i data-lucide="arrow-right" style="width: 18px;"></i>
        </button>
    </form>
<?php if(isset($_GET['msg']) && $_GET['msg'] == 'sesion_cerrada'): ?>
    <p style="color: #16a34a; background: #dcfce7; padding: 10px; border-radius: 12px; font-size: 0.85rem;">
        ✅ no olvides cerrar sesion  de forma segura.
    </p>
<?php endif; ?>
    <?php if(isset($_GET['error'])): ?>
        <p class="error">⚠️ Credenciales incorrectas. Verifica e intenta de nuevo.</p>
    <?php endif; ?>

    <div class="security-badge">
        <i data-lucide="lock" style="width: 12px;"></i>
        SISTEMA  ARIA$OFTWARE PROTEGIDO Y CIFRADO 
    </div>
</div>

<script>
    lucide.createIcons();

    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    const eyeIcon = document.querySelector('#eyeIcon');

    togglePassword.addEventListener('click', function (e) {
        // Cambiamos el tipo de input
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // Cambiamos el icono dinámicamente
        if (type === 'text') {
            eyeIcon.setAttribute('data-lucide', 'eye-off');
        } else {
            eyeIcon.setAttribute('data-lucide', 'eye');
        }
        
        // Refrescamos los iconos de Lucide para que se vea el cambio
        lucide.createIcons();
    });
</script>

</body>
</html>