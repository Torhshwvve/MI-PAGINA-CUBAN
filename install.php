<?php
// install.php
// Script de instalación del sistema

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configuración de la base de datos
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'cubanhacks_system';

echo "<h2>🚀 Instalador de Cuban Hacks System</h2>";
echo "<p>Iniciando instalación...</p>";

try {
    // Conectar a MySQL sin seleccionar base de datos
    $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p>✅ Conexión a MySQL exitosa</p>";
    
    // Crear base de datos
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p>✅ Base de datos '$db_name' creada/verificada</p>";
    
    // Seleccionar base de datos
    $pdo->exec("USE $db_name");
    
    // Crear tabla de roles
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS roles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(50) NOT NULL UNIQUE,
            permisos TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>✅ Tabla 'roles' creada</p>";
    
    // Crear tabla de usuarios
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            nombre_completo VARCHAR(100),
            saldo DECIMAL(10,2) DEFAULT 0.00,
            rol_id INT DEFAULT 2,
            estado ENUM('activo', 'inactivo', 'suspendido') DEFAULT 'activo',
            ultimo_login DATETIME,
            ip_registro VARCHAR(45),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (rol_id) REFERENCES roles(id)
        )
    ");
    echo "<p>✅ Tabla 'usuarios' creada</p>";
    
    // Crear tabla de transacciones
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS transacciones (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT NOT NULL,
            tipo ENUM('deposito', 'retiro', 'compra', 'ajuste') NOT NULL,
            monto DECIMAL(10,2) NOT NULL,
            saldo_anterior DECIMAL(10,2) NOT NULL,
            saldo_nuevo DECIMAL(10,2) NOT NULL,
            descripcion VARCHAR(255),
            metodo VARCHAR(50),
            estado ENUM('pendiente', 'completada', 'cancelada') DEFAULT 'completada',
            admin_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
            FOREIGN KEY (admin_id) REFERENCES usuarios(id)
        )
    ");
    echo "<p>✅ Tabla 'transacciones' creada</p>";
    
    // Crear tabla de sesiones
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS sesiones (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT NOT NULL,
            token VARCHAR(64) NOT NULL UNIQUE,
            ip_address VARCHAR(45),
            user_agent VARCHAR(255),
            expires_at DATETIME NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        )
    ");
    echo "<p>✅ Tabla 'sesiones' creada</p>";
    
    // Crear tabla de logs
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS logs_actividad (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT,
            accion VARCHAR(100) NOT NULL,
            descripcion TEXT,
            ip_address VARCHAR(45),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        )
    ");
    echo "<p>✅ Tabla 'logs_actividad' creada</p>";
    
    // Insertar roles
    $stmt = $pdo->query("SELECT COUNT(*) FROM roles");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("
            INSERT INTO roles (nombre, permisos) VALUES 
            ('admin', 'all'),
            ('usuario', 'basic')
        ");
        echo "<p>✅ Roles insertados</p>";
    } else {
        echo "<p>ℹ️ Roles ya existentes</p>";
    }
    
    // Crear usuario administrador
    // Usuario: admin | Contraseña: CubanHacks2024!
    $admin_password = password_hash('CubanHacks2024!', PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE username = 'admin'");
    $stmt->execute();
    
    if ($stmt->fetchColumn() == 0) {
        $pdo->prepare("
            INSERT INTO usuarios (username, email, password, nombre_completo, saldo, rol_id, estado) 
            VALUES ('admin', 'admin@cubanhacks.com', ?, 'Administrador del Sistema', 10000.00, 1, 'activo')
        ")->execute([$admin_password]);
        echo "<p>✅ Usuario administrador creado</p>";
        echo "<p><strong>👤 Usuario Admin:</strong> admin</p>";
        echo "<p><strong>🔒 Contraseña Admin:</strong> CubanHacks2024!</p>";
    } else {
        echo "<p>ℹ️ Usuario admin ya existe</p>";
    }
    
    // Crear usuario demo
    // Usuario: demo | Contraseña: Demo2024!
    $demo_password = password_hash('Demo2024!', PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE username = 'demo'");
    $stmt->execute();
    
    if ($stmt->fetchColumn() == 0) {
        $pdo->prepare("
            INSERT INTO usuarios (username, email, password, nombre_completo, saldo, rol_id, estado) 
            VALUES ('demo', 'demo@cubanhacks.com', ?, 'Usuario Demo', 500.00, 2, 'activo')
        ")->execute([$demo_password]);
        echo "<p>✅ Usuario demo creado</p>";
        echo "<p><strong>👤 Usuario Demo:</strong> demo</p>";
        echo "<p><strong>🔒 Contraseña Demo:</strong> Demo2024!</p>";
    } else {
        echo "<p>ℹ️ Usuario demo ya existe</p>";
    }
    
    // Crear índices
    try {
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_usuario_email ON usuarios(email)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_usuario_username ON usuarios(username)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_transacciones_usuario ON transacciones(usuario_id)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_sesiones_token ON sesiones(token)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_sesiones_usuario ON sesiones(usuario_id)");
        echo "<p>✅ Índices creados</p>";
    } catch(PDOException $e) {
        echo "<p>ℹ️ Índices ya existentes o no soportados en esta versión de MySQL</p>";
    }
    
    echo "<br><h3 style='color: #00ff00;'>🎉 ¡Instalación completada exitosamente!</h3>";
    echo "<br><h4>📋 Credenciales de Acceso:</h4>";
    echo "<div style='background: #1a1a2e; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
    echo "<p><strong>🔐 ADMINISTRADOR:</strong></p>";
    echo "<p>Usuario: <strong>admin</strong></p>";
    echo "<p>Contraseña: <strong>CubanHacks2024!</strong></p>";
    echo "<br>";
    echo "<p><strong>👤 USUARIO DEMO:</strong></p>";
    echo "<p>Usuario: <strong>demo</strong></p>";
    echo "<p>Contraseña: <strong>Demo2024!</strong></p>";
    echo "</div>";
    echo "<br><p><a href='login.php' style='background: linear-gradient(45deg, #00ffff, #00ff88); padding: 15px 30px; color: #000; text-decoration: none; border-radius: 10px; font-weight: bold;'>🚀 IR AL LOGIN</a></p>";
    echo "<br><p style='color: #ff6b6b;'><strong>⚠️ IMPORTANTE:</strong> Por seguridad, elimina el archivo install.php después de la instalación.</p>";
    
} catch(PDOException $e) {
    echo "<p style='color: #ff6b6b;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 100%);
        color: #fff;
        padding: 40px;
    }
    h2 {
        background: linear-gradient(45deg, #00ffff, #00ff88);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
