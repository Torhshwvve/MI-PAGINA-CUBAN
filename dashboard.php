<?php
require_once '../config/config.php';
require_once '../includes/Auth.php';
require_once '../includes/Usuario.php';
require_once '../includes/Transaccion.php';

// Verificar sesión
$auth = new Auth();
if (!$auth->verificarSesion() || !estaLogueado()) {
    redirigir('../login.php');
}

// Obtener datos del usuario
$usuario_obj = new Usuario();
$usuario = $usuario_obj->obtenerPorId($_SESSION['usuario_id']);

// Obtener transacciones
$transaccion_obj = new Transaccion();
$transacciones = $transaccion_obj->obtenerPorUsuario($_SESSION['usuario_id'], 10);
$estadisticas = $transaccion_obj->obtenerEstadisticas($_SESSION['usuario_id']);

// Logout
if (isset($_GET['logout'])) {
    $auth->logout();
    redirigir('../login.php');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Cuban Hacks</title>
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
        
        .navbar {
            background: rgba(20, 25, 45, 0.95);
            border-bottom: 2px solid rgba(0, 255, 255, 0.3);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            font-size: 1.5em;
            background: linear-gradient(45deg, #00ffff, #00ff88);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
        }
        
        .navbar-user {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info {
            text-align: right;
        }
        
        .user-name {
            color: #00ffff;
            font-weight: 600;
        }
        
        .user-role {
            font-size: 0.85em;
            color: rgba(255, 255, 255, 0.6);
        }
        
        .btn-logout {
            padding: 8px 20px;
            background: rgba(255, 0, 0, 0.2);
            border: 1px solid rgba(255, 0, 0, 0.5);
            border-radius: 8px;
            color: #ff6b6b;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background: rgba(255, 0, 0, 0.3);
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.5);
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .welcome-section {
            background: rgba(20, 25, 45, 0.9);
            border: 2px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
        }
        
        .welcome-section h1 {
            font-size: 2em;
            margin-bottom: 10px;
            color: #00ffff;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: rgba(20, 25, 45, 0.9);
            border: 2px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 30px rgba(0, 255, 255, 0.4);
        }
        
        .stat-icon {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        
        .stat-value {
            font-size: 2em;
            font-weight: bold;
            color: #00ffff;
        }
        
        .section {
            background: rgba(20, 25, 45, 0.9);
            border: 2px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
        }
        
        .section-title {
            font-size: 1.5em;
            margin-bottom: 20px;
            color: #00ffff;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .transactions-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .transactions-table th {
            background: rgba(0, 255, 255, 0.1);
            padding: 15px;
            text-align: left;
            color: #00ffff;
            border-bottom: 2px solid rgba(0, 255, 255, 0.3);
        }
        
        .transactions-table td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .transactions-table tr:hover {
            background: rgba(0, 255, 255, 0.05);
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }
        
        .badge-deposito {
            background: rgba(0, 255, 0, 0.2);
            color: #51cf66;
        }
        
        .badge-retiro {
            background: rgba(255, 165, 0, 0.2);
            color: #ffa94d;
        }
        
        .badge-compra {
            background: rgba(255, 0, 0, 0.2);
            color: #ff6b6b;
        }
        
        .badge-completada {
            background: rgba(0, 255, 0, 0.2);
            color: #51cf66;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>
    <div class="bg-animated"></div>
    
    <?php renderNavbar(); ?>
    
    <div class="container">
        <div class="welcome-section">
            <h1>🎮 Bienvenido, <?= htmlspecialchars($usuario['nombre_completo'] ?: $usuario['username']) ?>!</h1>
            <p>Panel de control de usuario</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-label">Saldo Disponible</div>
                <div class="stat-value"><?= formatearMoneda($usuario['saldo']) ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-label">Total Depósitos</div>
                <div class="stat-value"><?= formatearMoneda($estadisticas['total_depositos'] ?? 0) ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">🛒</div>
                <div class="stat-label">Total Compras</div>
                <div class="stat-value"><?= formatearMoneda($estadisticas['total_compras'] ?? 0) ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">📈</div>
                <div class="stat-label">Transacciones</div>
                <div class="stat-value"><?= $estadisticas['total_transacciones'] ?? 0 ?></div>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">
                <span>📋</span>
                <span>Últimas Transacciones</span>
            </div>
            
            <?php if (count($transacciones) > 0): ?>
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th>Monto</th>
                            <th>Saldo</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($transacciones as $trans): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($trans['created_at'])) ?></td>
                                <td><span class="badge badge-<?= $trans['tipo'] ?>"><?= ucfirst($trans['tipo']) ?></span></td>
                                <td><?= htmlspecialchars($trans['descripcion']) ?></td>
                                <td><?= formatearMoneda($trans['monto']) ?></td>
                                <td><?= formatearMoneda($trans['saldo_nuevo']) ?></td>
                                <td><span class="badge badge-<?= $trans['estado'] ?>"><?= ucfirst($trans['estado']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-data">
                    <p>No hay transacciones registradas</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div style="text-align: center; margin: 40px 0;">
        <a href="?logout=1" style="padding: 12px 30px; background: rgba(255, 0, 0, 0.2); border: 1px solid rgba(255, 0, 0, 0.5); border-radius: 10px; color: #ff6b6b; text-decoration: none; font-weight: bold; transition: all 0.3s ease; display: inline-block;">
            🚪 Cerrar Sesión
        </a>
    </div>
    
    <?php renderFooter(); ?>
</body>
</html>
