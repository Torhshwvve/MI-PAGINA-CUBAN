<?php
// includes/navbar.php
// Navbar consistente con Cuban Hacks principal

function renderNavbar($pagina_activa = '') {
    // Determinar si el usuario está logueado en el sistema de gestión
    $logueado_sistema = isset($_SESSION['usuario_id']);
    $es_admin = isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
    $username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
    
    ?>
    <style>
        .cubanhacks-navbar {
            background: rgba(10, 14, 39, 0.95);
            border-bottom: 2px solid rgba(0, 255, 255, 0.3);
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 255, 255, 0.2);
        }
        
        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }
        
        .navbar-brand {
            font-size: 1.8em;
            font-weight: bold;
            padding: 15px 0;
            background: linear-gradient(45deg, #00ffff, #00ff88);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 5px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .navbar-menu a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            padding: 20px 15px;
            display: inline-block;
            font-size: 0.95em;
            font-weight: 500;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }
        
        .navbar-menu a:hover {
            color: #00ffff;
            border-bottom: 2px solid #00ffff;
            background: rgba(0, 255, 255, 0.05);
        }
        
        .navbar-menu a.active {
            color: #00ffff;
            border-bottom: 2px solid #00ffff;
            background: rgba(0, 255, 255, 0.1);
        }
        
        .navbar-badge {
            background: linear-gradient(45deg, #ff00ff, #00ffff);
            color: #fff;
            font-size: 0.65em;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 5px;
            font-weight: bold;
        }
        
        .navbar-user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .navbar-user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #00ffff;
            font-size: 0.95em;
        }
        
        .btn-navbar {
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9em;
            transition: all 0.3s ease;
            border: 2px solid;
        }
        
        .btn-login {
            background: transparent;
            border-color: #00ffff;
            color: #00ffff;
        }
        
        .btn-login:hover {
            background: rgba(0, 255, 255, 0.1);
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.5);
        }
        
        .btn-register {
            background: linear-gradient(45deg, #00ffff, #00ff88);
            border-color: transparent;
            color: #0a0e27;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 255, 255, 0.6);
        }
        
        .btn-dashboard {
            background: linear-gradient(45deg, #ff00ff, #00ffff);
            border-color: transparent;
            color: #fff;
        }
        
        .btn-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 0, 255, 0.6);
        }
        
        /* Mobile menu */
        .mobile-menu-btn {
            display: none;
            background: transparent;
            border: 2px solid #00ffff;
            color: #00ffff;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.2em;
        }
        
        @media (max-width: 1024px) {
            .navbar-menu {
                display: none;
            }
            
            .mobile-menu-btn {
                display: block;
            }
        }
    </style>
    
    <nav class="cubanhacks-navbar">
        <div class="navbar-container">
            <a href="<?= URL_INICIO ?>" class="navbar-brand">
                ⚡ CUBAN HACKS
            </a>
            
            <ul class="navbar-menu">
                <li><a href="<?= URL_INICIO ?>" <?= $pagina_activa === 'inicio' ? 'class="active"' : '' ?>>Inicio</a></li>
                <li><a href="<?= URL_PRODUCTOS ?>" <?= $pagina_activa === 'productos' ? 'class="active"' : '' ?>>Productos</a></li>
                <li><a href="<?= URL_AFILIACION ?>" <?= $pagina_activa === 'afiliacion' ? 'class="active"' : '' ?>>Afiliación Flourite</a></li>
                <li><a href="<?= URL_BYPASS_ID ?>" <?= $pagina_activa === 'bypass' ? 'class="active"' : '' ?>>Bypass ID</a></li>
                <li><a href="<?= URL_LDCLOUD ?>" <?= $pagina_activa === 'ldcloud' ? 'class="active"' : '' ?>>LD Cloud<span class="navbar-badge">HOT</span></a></li>
                <li><a href="<?= URL_REDES_SOCIALES ?>" <?= $pagina_activa === 'redes' ? 'class="active"' : '' ?>>Redes Sociales</a></li>
                <li><a href="<?= URL_TUTORIALES ?>" <?= $pagina_activa === 'tutoriales' ? 'class="active"' : '' ?>>Tutoriales<span class="navbar-badge">NEW</span></a></li>
                <li><a href="<?= URL_RANKINGS ?>" <?= $pagina_activa === 'rankings' ? 'class="active"' : '' ?>>Rankings</a></li>
            </ul>
            
            <div class="navbar-user-menu">
                <?php if ($logueado_sistema): ?>
                    <div class="navbar-user-info">
                        <span>👤 <?= htmlspecialchars($username) ?></span>
                    </div>
                    <?php if ($es_admin): ?>
                        <a href="<?= SISTEMA_DASHBOARD_ADMIN ?>" class="btn-navbar btn-dashboard">Panel Admin</a>
                    <?php else: ?>
                        <a href="<?= SISTEMA_DASHBOARD_USER ?>" class="btn-navbar btn-dashboard">Mi Panel</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?= URL_LOGIN_PRINCIPAL ?>" class="btn-navbar btn-login">Iniciar Sesión</a>
                    <a href="<?= URL_REGISTRO_PRINCIPAL ?>" class="btn-navbar btn-register">Registrarse</a>
                <?php endif; ?>
                
                <button class="mobile-menu-btn">☰</button>
            </div>
        </div>
    </nav>
    <?php
}

// Función para renderizar el footer consistente
function renderFooter() {
    ?>
    <style>
        .cubanhacks-footer {
            background: rgba(10, 14, 39, 0.95);
            border-top: 2px solid rgba(0, 255, 255, 0.3);
            padding: 40px 0 20px;
            margin-top: 60px;
            color: rgba(255, 255, 255, 0.8);
        }
        
        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 30px;
        }
        
        .footer-section h3 {
            color: #00ffff;
            margin-bottom: 15px;
            font-size: 1.2em;
        }
        
        .footer-section ul {
            list-style: none;
            padding: 0;
        }
        
        .footer-section ul li {
            margin-bottom: 10px;
        }
        
        .footer-section a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-section a:hover {
            color: #00ffff;
            padding-left: 5px;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(0, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.6);
        }
        
        .footer-bottom a {
            color: #00ffff;
            text-decoration: none;
        }
        
        .footer-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        
        .footer-stat {
            text-align: center;
        }
        
        .footer-stat-value {
            font-size: 1.5em;
            color: #00ffff;
            font-weight: bold;
        }
        
        .footer-stat-label {
            font-size: 0.9em;
            color: rgba(255, 255, 255, 0.6);
        }
    </style>
    
    <footer class="cubanhacks-footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>⚡ Cuban Hacks</h3>
                    <p>La mejor tienda de llaves digitales para gamers. Productos premium, precios competitivos y soporte 24/7.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Enlaces Rápidos</h3>
                    <ul>
                        <li><a href="<?= URL_INICIO ?>">Inicio</a></li>
                        <li><a href="<?= URL_PRODUCTOS ?>">Productos</a></li>
                        <li><a href="<?= URL_TUTORIALES ?>">Tutoriales</a></li>
                        <li><a href="<?= URL_SOPORTE ?>">Soporte</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Mi Cuenta</h3>
                    <ul>
                        <li><a href="<?= URL_LOGIN_PRINCIPAL ?>">Iniciar Sesión</a></li>
                        <li><a href="<?= URL_REGISTRO_PRINCIPAL ?>">Registrarse</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Soporte</h3>
                    <ul>
                        <li><a href="<?= URL_SOPORTE ?>" target="_blank">WhatsApp</a></li>
                        <li><a href="<?= URL_INICIO ?>">FAQ</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-stats">
                <div class="footer-stat">
                    <div class="footer-stat-value">1000+</div>
                    <div class="footer-stat-label">Productos</div>
                </div>
                <div class="footer-stat">
                    <div class="footer-stat-value">5000+</div>
                    <div class="footer-stat-label">Clientes</div>
                </div>
                <div class="footer-stat">
                    <div class="footer-stat-value">24/7</div>
                    <div class="footer-stat-label">Soporte</div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>© 2026 <a href="<?= URL_INICIO ?>">CubanHacks Store</a>. Todos los derechos reservados.</p>
                <p>Powered by CyberTech | Seguro SSL | Pagos Seguros | Entrega Inmediata</p>
            </div>
        </div>
    </footer>
    <?php
}
?>
