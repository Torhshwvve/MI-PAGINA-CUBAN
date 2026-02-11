<?php
// includes/Auth.php
// Clase para gestionar autenticación

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Login de usuario
    public function login($username, $password) {
        try {
            // Buscar usuario
            $stmt = $this->db->prepare("
                SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                LEFT JOIN roles r ON u.rol_id = r.id 
                WHERE u.username = ? OR u.email = ?
            ");
            $stmt->execute([$username, $username]);
            $usuario = $stmt->fetch();
            
            if (!$usuario) {
                return ['success' => false, 'message' => 'Usuario o contraseña incorrectos'];
            }
            
            // Verificar estado
            if ($usuario['estado'] !== 'activo') {
                return ['success' => false, 'message' => 'Usuario inactivo o suspendido'];
            }
            
            // Verificar contraseña
            if (!password_verify($password, $usuario['password'])) {
                registrarLog($usuario['id'], 'login_fallido', 'Intento de login con contraseña incorrecta');
                return ['success' => false, 'message' => 'Usuario o contraseña incorrectos'];
            }
            
            // Crear sesión
            $token = generarToken(32);
            $expiresAt = date('Y-m-d H:i:s', time() + SESSION_LIFETIME);
            
            $stmt = $this->db->prepare("
                INSERT INTO sesiones (usuario_id, token, ip_address, user_agent, expires_at) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $usuario['id'],
                $token,
                obtenerIP(),
                $_SERVER['HTTP_USER_AGENT'] ?? '',
                $expiresAt
            ]);
            
            // Actualizar último login
            $stmt = $this->db->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?");
            $stmt->execute([$usuario['id']]);
            
            // Establecer variables de sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['username'] = $usuario['username'];
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['rol'] = $usuario['rol_nombre'];
            $_SESSION['token'] = $token;
            $_SESSION['login_time'] = time();
            
            // Registrar log
            registrarLog($usuario['id'], 'login_exitoso', 'Login exitoso desde ' . obtenerIP());
            
            return ['success' => true, 'message' => 'Login exitoso', 'usuario' => $usuario];
            
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Error en el login: ' . $e->getMessage()];
        }
    }
    
    // Logout
    public function logout() {
        try {
            if (isset($_SESSION['usuario_id']) && isset($_SESSION['token'])) {
                // Eliminar sesión de la base de datos
                $stmt = $this->db->prepare("DELETE FROM sesiones WHERE token = ?");
                $stmt->execute([$_SESSION['token']]);
                
                // Registrar log
                registrarLog($_SESSION['usuario_id'], 'logout', 'Cierre de sesión');
            }
            
            // Destruir sesión
            session_unset();
            session_destroy();
            
            return ['success' => true, 'message' => 'Sesión cerrada'];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Error al cerrar sesión'];
        }
    }
    
    // Verificar sesión
    public function verificarSesion() {
        if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['token'])) {
            return false;
        }
        
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM sesiones 
                WHERE usuario_id = ? AND token = ? AND expires_at > NOW()
            ");
            $stmt->execute([$_SESSION['usuario_id'], $_SESSION['token']]);
            $sesion = $stmt->fetch();
            
            if (!$sesion) {
                $this->logout();
                return false;
            }
            
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }
    
    // Limpiar sesiones expiradas
    public function limpiarSesionesExpiradas() {
        try {
            $stmt = $this->db->prepare("DELETE FROM sesiones WHERE expires_at < NOW()");
            $stmt->execute();
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }
    
    // Obtener sesiones activas de un usuario
    public function obtenerSesionesActivas($usuarioId) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM sesiones 
                WHERE usuario_id = ? AND expires_at > NOW()
                ORDER BY created_at DESC
            ");
            $stmt->execute([$usuarioId]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    // Cerrar todas las sesiones de un usuario
    public function cerrarTodasSesiones($usuarioId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM sesiones WHERE usuario_id = ?");
            $stmt->execute([$usuarioId]);
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }
    
    // Cambiar contraseña
    public function cambiarPassword($usuarioId, $passwordActual, $passwordNueva) {
        try {
            // Obtener usuario
            $stmt = $this->db->prepare("SELECT password FROM usuarios WHERE id = ?");
            $stmt->execute([$usuarioId]);
            $usuario = $stmt->fetch();
            
            if (!$usuario) {
                return ['success' => false, 'message' => 'Usuario no encontrado'];
            }
            
            // Verificar contraseña actual
            if (!password_verify($passwordActual, $usuario['password'])) {
                return ['success' => false, 'message' => 'Contraseña actual incorrecta'];
            }
            
            // Validar nueva contraseña
            if (strlen($passwordNueva) < PASSWORD_MIN_LENGTH) {
                return ['success' => false, 'message' => 'La contraseña debe tener al menos ' . PASSWORD_MIN_LENGTH . ' caracteres'];
            }
            
            // Actualizar contraseña
            $passwordHash = password_hash($passwordNueva, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $stmt->execute([$passwordHash, $usuarioId]);
            
            // Registrar log
            registrarLog($usuarioId, 'cambio_password', 'Cambio de contraseña exitoso');
            
            return ['success' => true, 'message' => 'Contraseña actualizada exitosamente'];
            
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Error al cambiar contraseña'];
        }
    }
}
