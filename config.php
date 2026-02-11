<?php
// config/config.php
// Configuración general del sistema

session_start();

// Configuración del sitio
define('SITE_NAME', 'Cuban Hacks');
define('SITE_URL', 'http://localhost'); // Cambiar a tu dominio
define('SITE_VERSION', '1.0.0');

// Zona horaria
date_default_timezone_set('America/Havana');

// Configuración de seguridad
define('SESSION_LIFETIME', 3600 * 24); // 24 horas
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutos

// Rutas del sistema
define('BASE_PATH', dirname(__DIR__));
define('CONFIG_PATH', BASE_PATH . '/config');
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('ASSETS_PATH', BASE_PATH . '/assets');

// Incluir configuración del sitio, database y navbar
require_once CONFIG_PATH . '/site_config.php';
require_once CONFIG_PATH . '/database.php';
require_once INCLUDES_PATH . '/navbar.php';

// Función para sanitizar datos
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Función para validar email
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Función para generar token seguro
function generarToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Función para verificar si el usuario está logueado
function estaLogueado() {
    return isset($_SESSION['usuario_id']) && isset($_SESSION['token']);
}

// Función para verificar si es admin
function esAdmin() {
    return estaLogueado() && isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
}

// Función para redirigir
function redirigir($url) {
    header("Location: " . $url);
    exit();
}

// Función para obtener IP del usuario
function obtenerIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

// Función para formatear moneda
function formatearMoneda($cantidad) {
    return '$' . number_format($cantidad, 2, '.', ',');
}

// Función para registrar log de actividad
function registrarLog($usuario_id, $accion, $descripcion = '') {
    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO logs_actividad (usuario_id, accion, descripcion, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$usuario_id, $accion, $descripcion, obtenerIP()]);
        return true;
    } catch(PDOException $e) {
        return false;
    }
}
