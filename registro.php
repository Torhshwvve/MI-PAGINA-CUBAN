<?php
require_once 'config/config.php';
require_once 'includes/Usuario.php';

$error = '';
$success = '';

// Si ya está logueado, redirigir
if (estaLogueado()) {
    redirigir(esAdmin() ? 'admin/dashboard.php' : 'usuario/dashboard.php');
}

// Procesar registro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registro'])) {
    $datos = [
        'username' => sanitize($_POST['username']),
        'email' => sanitize($_POST['email']),
        'password' => $_POST['password'],
        'nombre_completo' => sanitize($_POST['nombre_completo'])
    ];
    
    $password_confirm = $_POST['password_confirm'];
    
    if (empty($datos['username']) || empty($datos['email']) || empty($datos['password'])) {
        $error = 'Todos los campos son obligatorios';
    } elseif ($datos['password'] !== $password_confirm) {
        $error = 'Las contraseñas no coinciden';
    } else {
        $usuario = new Usuario();
        $resultado = $usuario->crear($datos);
        
        if ($resultado['success']) {
            $success = $resultado['message'] . ' Ya puedes iniciar sesión.';
        } else {
            $error = $resultado['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Cuban Hacks</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 100%);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            padding: 20px 0;
        }
        
        .bg-animated {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .bg-animated::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(0, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
        }
        
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }
        
        .container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }
        
        .main-content {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 80px);
            padding: 40px 20px;
        }
        
        .register-container {
            width: 100%;
            max-width: 500px;
        }
        
        .register-box {
            background: rgba(20, 25, 45, 0.9);
            border: 2px solid rgba(0, 255, 255, 0.3);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 0 40px rgba(0, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h1 {
            font-size: 2.5em;
            background: linear-gradient(45deg, #00ffff, #00ff88);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(0, 255, 255, 0.5);
            margin-bottom: 10px;
        }
        
        .logo p {
            color: #00ffff;
            font-size: 0.9em;
            opacity: 0.8;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #00ffff;
            font-weight: 500;
            font-size: 0.95em;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            background: rgba(10, 14, 39, 0.8);
            border: 2px solid rgba(0, 255, 255, 0.3);
            border-radius: 10px;
            color: #fff;
            font-size: 1em;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #00ffff;
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.5);
        }
        
        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(45deg, #00ffff, #00ff88);
            border: none;
            border-radius: 10px;
            color: #0a0e27;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 255, 255, 0.6);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.95em;
        }
        
        .alert-error {
            background: rgba(255, 0, 0, 0.2);
            border: 1px solid rgba(255, 0, 0, 0.5);
            color: #ff6b6b;
        }
        
        .alert-success {
            background: rgba(0, 255, 0, 0.2);
            border: 1px solid rgba(0, 255, 0, 0.5);
            color: #51cf66;
        }
        
        .links {
            margin-top: 25px;
            text-align: center;
        }
        
        .links a {
            color: #00ffff;
            text-decoration: none;
            font-size: 0.95em;
            transition: all 0.3s ease;
        }
        
        .links a:hover {
            text-shadow: 0 0 10px rgba(0, 255, 255, 0.8);
        }
        
        .divider {
            margin: 20px 0;
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
        }
        
        .password-strength {
            height: 5px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
        }
        
        .back-to-main {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-to-main a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.9em;
            transition: all 0.3s ease;
        }
        
        .back-to-main a:hover {
            color: #00ffff;
        }
    </style>
</head>
<body>
    <div class="bg-animated"></div>
    
    <?php renderNavbar(); ?>
    
    <div class="main-content">
        <div class="register-container">
        <div class="register-box">
            <div class="logo">
                <h1>⚡ CUBAN HACKS</h1>
                <p>Crear Nueva Cuenta</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>📝 Nombre Completo</label>
                    <input type="text" name="nombre_completo" placeholder="Tu nombre completo" required>
                </div>
                
                <div class="form-group">
                    <label>👤 Usuario</label>
                    <input type="text" name="username" placeholder="Elige un nombre de usuario" required>
                </div>
                
                <div class="form-group">
                    <label>📧 Email</label>
                    <input type="email" name="email" placeholder="tu@email.com" required>
                </div>
                
                <div class="form-group">
                    <label>🔒 Contraseña</label>
                    <input type="password" name="password" placeholder="Mínimo 8 caracteres" required minlength="8">
                </div>
                
                <div class="form-group">
                    <label>🔒 Confirmar Contraseña</label>
                    <input type="password" name="password_confirm" placeholder="Repite tu contraseña" required>
                </div>
                
                <button type="submit" name="registro" class="btn">
                    🚀 Crear Cuenta
                </button>
            </form>
            
            <div class="divider">───────</div>
            
            <div class="links">
                <a href="login.php">¿Ya tienes cuenta? Inicia sesión aquí</a>
            </div>
            
            <div class="back-to-main">
                <a href="<?= URL_INICIO ?>">← Volver a Cuban Hacks Store</a>
            </div>
        </div>
    </div>
    </div>
    
    <?php renderFooter(); ?>
</body>
</html>
