<?php
// index.php
// Página principal - redirige al login o dashboard según el estado de sesión

require_once 'config/config.php';

if (estaLogueado()) {
    redirigir(esAdmin() ? 'admin/dashboard.php' : 'usuario/dashboard.php');
} else {
    redirigir('login.php');
}
