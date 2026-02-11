<?php
// config/site_config.example.php
// Archivo de ejemplo de configuración del sitio
// COPIA ESTE ARCHIVO como site_config.php y configura tus URLs

// URL principal del sitio Cuban Hacks
define('MAIN_SITE_URL', 'https://cubanhacks.com');

// URLs específicas del sitio principal
define('URL_INICIO', MAIN_SITE_URL . '/');
define('URL_PRODUCTOS', MAIN_SITE_URL . '/products.php');
define('URL_AFILIACION', MAIN_SITE_URL . '/flourite_affiliation.php');
define('URL_BYPASS_ID', MAIN_SITE_URL . '/bypass_id.php');
define('URL_LDCLOUD', MAIN_SITE_URL . '/ldcloud_new.php');
define('URL_REDES_SOCIALES', MAIN_SITE_URL . '/servicios_smm.php');
define('URL_TUTORIALES', MAIN_SITE_URL . '/tutoriales.php');
define('URL_RANKINGS', MAIN_SITE_URL . '/ranking.php');
define('URL_LOGIN_PRINCIPAL', MAIN_SITE_URL . '/login.php');
define('URL_REGISTRO_PRINCIPAL', MAIN_SITE_URL . '/register.php');
define('URL_SOPORTE', 'https://wa.me/584128975265?text=Hola%2C%20necesito%20soporte%20en%20CubanHacks.%20¿Pueden%20ayudarme%3F');

// URL de este sistema de gestión
// CAMBIAR según donde subas este sistema
define('SISTEMA_URL', 'https://gestion.cubanhacks.com'); // O tu dominio/subdirectorio

// URLs del sistema de gestión
define('SISTEMA_LOGIN', SISTEMA_URL . '/login.php');
define('SISTEMA_REGISTRO', SISTEMA_URL . '/registro.php');
define('SISTEMA_DASHBOARD_USER', SISTEMA_URL . '/usuario/dashboard.php');
define('SISTEMA_DASHBOARD_ADMIN', SISTEMA_URL . '/admin/dashboard.php');
