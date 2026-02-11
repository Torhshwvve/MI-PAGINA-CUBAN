<?php
// includes/Usuario.php
// Clase para gestionar usuarios

class Usuario {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Crear nuevo usuario
    public function crear($datos) {
        try {
            // Validar datos
            if (empty($datos['username']) || empty($datos['email']) || empty($datos['password'])) {
                return ['success' => false, 'message' => 'Todos los campos son obligatorios'];
            }
            
            if (!validarEmail($datos['email'])) {
                return ['success' => false, 'message' => 'Email inválido'];
            }
            
            if (strlen($datos['password']) < PASSWORD_MIN_LENGTH) {
                return ['success' => false, 'message' => 'La contraseña debe tener al menos ' . PASSWORD_MIN_LENGTH . ' caracteres'];
            }
            
            // Verificar si el usuario ya existe
            $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE username = ? OR email = ?");
            $stmt->execute([$datos['username'], $datos['email']]);
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'El usuario o email ya existe'];
            }
            
            // Hash de la contraseña
            $passwordHash = password_hash($datos['password'], PASSWORD_BCRYPT);
            
            // Insertar usuario
            $stmt = $this->db->prepare("INSERT INTO usuarios (username, email, password, nombre_completo, rol_id, ip_registro) VALUES (?, ?, ?, ?, 2, ?)");
            $stmt->execute([
                $datos['username'],
                $datos['email'],
                $passwordHash,
                $datos['nombre_completo'] ?? '',
                obtenerIP()
            ]);
            
            $usuarioId = $this->db->lastInsertId();
            registrarLog($usuarioId, 'registro', 'Nuevo usuario registrado');
            
            return ['success' => true, 'message' => 'Usuario creado exitosamente', 'usuario_id' => $usuarioId];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Error al crear usuario: ' . $e->getMessage()];
        }
    }
    
    // Obtener usuario por ID
    public function obtenerPorId($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                LEFT JOIN roles r ON u.rol_id = r.id 
                WHERE u.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }
    
    // Obtener usuario por username
    public function obtenerPorUsername($username) {
        try {
            $stmt = $this->db->prepare("
                SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                LEFT JOIN roles r ON u.rol_id = r.id 
                WHERE u.username = ?
            ");
            $stmt->execute([$username]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }
    
    // Obtener todos los usuarios (para admin)
    public function obtenerTodos($limit = 100, $offset = 0) {
        try {
            $stmt = $this->db->prepare("
                SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                LEFT JOIN roles r ON u.rol_id = r.id 
                ORDER BY u.created_at DESC 
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$limit, $offset]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    // Actualizar saldo
    public function actualizarSaldo($usuarioId, $nuevoSaldo) {
        try {
            $stmt = $this->db->prepare("UPDATE usuarios SET saldo = ? WHERE id = ?");
            $stmt->execute([$nuevoSaldo, $usuarioId]);
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }
    
    // Actualizar último login
    public function actualizarUltimoLogin($usuarioId) {
        try {
            $stmt = $this->db->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?");
            $stmt->execute([$usuarioId]);
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }
    
    // Cambiar estado
    public function cambiarEstado($usuarioId, $estado) {
        try {
            $stmt = $this->db->prepare("UPDATE usuarios SET estado = ? WHERE id = ?");
            $stmt->execute([$estado, $usuarioId]);
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }
    
    // Cambiar rol
    public function cambiarRol($usuarioId, $rolId) {
        try {
            $stmt = $this->db->prepare("UPDATE usuarios SET rol_id = ? WHERE id = ?");
            $stmt->execute([$rolId, $usuarioId]);
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }
    
    // Eliminar usuario
    public function eliminar($usuarioId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->execute([$usuarioId]);
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }
    
    // Contar usuarios
    public function contar() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM usuarios");
            $result = $stmt->fetch();
            return $result['total'];
        } catch(PDOException $e) {
            return 0;
        }
    }
}
