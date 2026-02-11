<?php
// includes/Transaccion.php
// Clase para gestionar transacciones

class Transaccion {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Crear transacción
    public function crear($datos) {
        try {
            $this->db->beginTransaction();
            
            // Obtener saldo actual
            $stmt = $this->db->prepare("SELECT saldo FROM usuarios WHERE id = ? FOR UPDATE");
            $stmt->execute([$datos['usuario_id']]);
            $usuario = $stmt->fetch();
            
            if (!$usuario) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Usuario no encontrado'];
            }
            
            $saldoAnterior = $usuario['saldo'];
            $monto = $datos['monto'];
            
            // Calcular nuevo saldo según tipo de transacción
            switch($datos['tipo']) {
                case 'deposito':
                case 'ajuste':
                    $saldoNuevo = $saldoAnterior + $monto;
                    break;
                case 'retiro':
                case 'compra':
                    if ($saldoAnterior < $monto) {
                        $this->db->rollBack();
                        return ['success' => false, 'message' => 'Saldo insuficiente'];
                    }
                    $saldoNuevo = $saldoAnterior - $monto;
                    break;
                default:
                    $this->db->rollBack();
                    return ['success' => false, 'message' => 'Tipo de transacción inválido'];
            }
            
            // Insertar transacción
            $stmt = $this->db->prepare("
                INSERT INTO transacciones 
                (usuario_id, tipo, monto, saldo_anterior, saldo_nuevo, descripcion, metodo, estado, admin_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $datos['usuario_id'],
                $datos['tipo'],
                $monto,
                $saldoAnterior,
                $saldoNuevo,
                $datos['descripcion'] ?? '',
                $datos['metodo'] ?? '',
                $datos['estado'] ?? 'completada',
                $datos['admin_id'] ?? null
            ]);
            
            $transaccionId = $this->db->lastInsertId();
            
            // Actualizar saldo del usuario
            $stmt = $this->db->prepare("UPDATE usuarios SET saldo = ? WHERE id = ?");
            $stmt->execute([$saldoNuevo, $datos['usuario_id']]);
            
            $this->db->commit();
            
            // Registrar log
            registrarLog(
                $datos['usuario_id'], 
                'transaccion_' . $datos['tipo'], 
                "Monto: $monto, Saldo nuevo: $saldoNuevo"
            );
            
            return [
                'success' => true, 
                'message' => 'Transacción completada exitosamente',
                'transaccion_id' => $transaccionId,
                'saldo_nuevo' => $saldoNuevo
            ];
            
        } catch(PDOException $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Error en la transacción: ' . $e->getMessage()];
        }
    }
    
    // Obtener transacciones de un usuario
    public function obtenerPorUsuario($usuarioId, $limit = 50, $offset = 0) {
        try {
            $stmt = $this->db->prepare("
                SELECT t.*, u.username as admin_username
                FROM transacciones t
                LEFT JOIN usuarios u ON t.admin_id = u.id
                WHERE t.usuario_id = ?
                ORDER BY t.created_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$usuarioId, $limit, $offset]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    // Obtener todas las transacciones (para admin)
    public function obtenerTodas($limit = 100, $offset = 0) {
        try {
            $stmt = $this->db->prepare("
                SELECT t.*, u.username, a.username as admin_username
                FROM transacciones t
                LEFT JOIN usuarios u ON t.usuario_id = u.id
                LEFT JOIN usuarios a ON t.admin_id = a.id
                ORDER BY t.created_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$limit, $offset]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    // Obtener estadísticas de transacciones
    public function obtenerEstadisticas($usuarioId = null) {
        try {
            $where = $usuarioId ? "WHERE usuario_id = ?" : "";
            $params = $usuarioId ? [$usuarioId] : [];
            
            $stmt = $this->db->prepare("
                SELECT 
                    COUNT(*) as total_transacciones,
                    SUM(CASE WHEN tipo = 'deposito' THEN monto ELSE 0 END) as total_depositos,
                    SUM(CASE WHEN tipo = 'retiro' THEN monto ELSE 0 END) as total_retiros,
                    SUM(CASE WHEN tipo = 'compra' THEN monto ELSE 0 END) as total_compras
                FROM transacciones
                $where
            ");
            $stmt->execute($params);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }
    
    // Cambiar estado de transacción
    public function cambiarEstado($transaccionId, $estado) {
        try {
            $stmt = $this->db->prepare("UPDATE transacciones SET estado = ? WHERE id = ?");
            $stmt->execute([$estado, $transaccionId]);
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }
    
    // Contar transacciones
    public function contar($usuarioId = null) {
        try {
            if ($usuarioId) {
                $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM transacciones WHERE usuario_id = ?");
                $stmt->execute([$usuarioId]);
            } else {
                $stmt = $this->db->query("SELECT COUNT(*) as total FROM transacciones");
            }
            $result = $stmt->fetch();
            return $result['total'];
        } catch(PDOException $e) {
            return 0;
        }
    }
}
