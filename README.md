# ⚡ Cuban Hacks - Sistema de Gestión de Usuarios

Sistema completo de gestión de usuarios integrado con [CubanHacks.com](https://cubanhacks.com), diseñado para administrar saldos, transacciones y roles de usuarios.

![Cuban Hacks](https://img.shields.io/badge/Cuban-Hacks-00ffff?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=for-the-badge&logo=mysql)

## 🎯 Características

- ✅ **Sistema de Autenticación** completo con registro y login
- ✅ **Panel de Usuario** con visualización de saldo y transacciones
- ✅ **Panel de Administración** con gestión total del sistema
- ✅ **Gestión de Saldo** (depósitos, retiros, compras, ajustes)
- ✅ **Sistema de Roles** (Administrador / Usuario)
- ✅ **Logs de Actividad** completos
- ✅ **Sesiones Seguras** con tokens únicos
- ✅ **Integración completa** con Cuban Hacks principal
- ✅ **Navbar y Footer consistentes** con el sitio principal
- ✅ **Diseño Gaming/Cyberpunk** estilo Cuban Hacks

## 📋 Requisitos del Sistema

- **PHP**: 7.4 o superior
- **MySQL**: 5.7 o superior / MariaDB 10.2+
- **Apache/Nginx** con mod_rewrite
- **Extensiones PHP**:
  - PDO
  - PDO_MySQL
  - mbstring
  - session

## 🚀 Instalación

### 1. Clonar el Repositorio

```bash
git clone https://github.com/tu-usuario/cubanhacks-gestion.git
cd cubanhacks-gestion
```

### 2. Configurar Base de Datos

```bash
# Copiar archivos de ejemplo
cp config/database.example.php config/database.php
cp config/site_config.example.php config/site_config.php
```

Editar `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'cubanhacks_system');
define('DB_USER', 'tu_usuario');     // CAMBIAR
define('DB_PASS', 'tu_contraseña');  // CAMBIAR
```

### 3. Configurar URLs del Sitio

Editar `config/site_config.php`:
```php
// Si subes en un subdominio
define('SISTEMA_URL', 'https://gestion.cubanhacks.com');

// O si subes en un subdirectorio
define('SISTEMA_URL', 'https://cubanhacks.com/gestion');
```

### 4. Ejecutar Instalador

Accede a: `http://tu-dominio.com/install.php`

El instalador creará automáticamente:
- Base de datos y tablas
- Usuario administrador
- Usuario demo para pruebas

### 5. Eliminar Instalador

```bash
rm install.php
```

## 🔐 Credenciales por Defecto

### Administrador
```
Usuario: admin
Contraseña: CubanHacks2024!
```

### Usuario Demo
```
Usuario: demo
Contraseña: Demo2024!
```

**⚠️ IMPORTANTE:** Cambia estas contraseñas inmediatamente después de la instalación.

## 📁 Estructura del Proyecto

```
cubanhacks-gestion/
├── config/
│   ├── config.php              # Configuración general
│   ├── database.php            # Configuración BD (crear desde .example)
│   ├── site_config.php         # URLs del sitio (crear desde .example)
│   ├── database.example.php    # Ejemplo de configuración BD
│   └── site_config.example.php # Ejemplo de configuración URLs
├── includes/
│   ├── Auth.php                # Autenticación y sesiones
│   ├── Usuario.php             # Gestión de usuarios
│   ├── Transaccion.php         # Gestión de transacciones
│   └── navbar.php              # Navbar y footer consistentes
├── admin/
│   └── dashboard.php           # Panel de administración
├── usuario/
│   └── dashboard.php           # Panel de usuario
├── index.php                   # Página principal
├── login.php                   # Login del sistema
├── registro.php                # Registro de usuarios
├── database.sql                # Script SQL
├── .htaccess                   # Seguridad Apache
├── .gitignore                  # Archivos ignorados
└── README.md                   # Este archivo
```

## 🔧 Configuración para GitHub

### Archivos a NO incluir en el repositorio
(ya configurados en `.gitignore`):
- `config/database.php`
- `config/site_config.php`
- `install.php` (después de usarlo)

### Archivos de ejemplo incluidos:
- `config/database.example.php`
- `config/site_config.example.php`

## 🎨 Integración con Cuban Hacks Principal

Este sistema está completamente integrado con el sitio principal de Cuban Hacks:

### Navbar Consistente
- Todos los enlaces del navbar apuntan al sitio principal
- Productos, Tutoriales, Rankings, etc. → `https://cubanhacks.com`
- Login/Registro principal → Sitio principal
- Panel de gestión → Este sistema

### Footer Consistente
- Mismo diseño que el sitio principal
- Enlaces a páginas principales
- Estadísticas consistentes

### Flujo de Usuario
1. Usuario llega al sitio principal: `cubanhacks.com`
2. Usuario puede acceder al panel de gestión: `gestion.cubanhacks.com`
3. Navbar mantiene acceso a todas las secciones principales
4. Experiencia unificada en todo el sitio

## 📊 Uso del Sistema

### Como Usuario
1. Registro o login en el panel
2. Ver saldo disponible
3. Historial de transacciones
4. Estadísticas personales

### Como Administrador
1. Login con cuenta de admin
2. Gestión completa de usuarios:
   - Agregar/quitar saldo
   - Cambiar estado (activo/inactivo/suspendido)
   - Ver todas las transacciones
3. Estadísticas globales del sistema

## 🔒 Seguridad

El sistema incluye:
- ✅ Contraseñas hasheadas con bcrypt
- ✅ Sesiones seguras con tokens únicos
- ✅ Protección contra SQL Injection (PDO prepared statements)
- ✅ Protección XSS (sanitización de datos)
- ✅ Logs de actividad completos
- ✅ Validación de permisos por rol
- ✅ Archivos de configuración protegidos (.htaccess)

## 🛠️ Personalización

### Cambiar Colores
Edita los archivos PHP en las secciones `<style>` para personalizar:
- Gradientes de color
- Efectos de brillo
- Animaciones

### Agregar Funcionalidades
Las clases principales están en `/includes/`:
- `Usuario.php`: Gestión de usuarios
- `Transaccion.php`: Sistema de transacciones
- `Auth.php`: Autenticación

## 📝 Tipos de Transacciones

- **Depósito**: Agregar saldo
- **Retiro**: Retirar saldo
- **Compra**: Compras realizadas
- **Ajuste**: Ajustes administrativos

## 🌐 Despliegue

### Opción 1: Subdominio
```
https://gestion.cubanhacks.com
```

### Opción 2: Subdirectorio
```
https://cubanhacks.com/gestion
```

Configura `SISTEMA_URL` en `config/site_config.php` según tu elección.

## 🐛 Solución de Problemas

### Error de Conexión BD
- Verifica credenciales en `config/database.php`
- Asegúrate que MySQL esté corriendo
- Verifica que la base de datos exista

### Sesión no se mantiene
- Verifica permisos de carpeta de sesiones
- Revisa que las cookies estén habilitadas
- Verifica configuración PHP `session.save_path`

### Navbar no muestra correctamente
- Verifica que `config/site_config.php` exista
- Revisa que todas las URLs estén correctamente configuradas

## 📞 Soporte

- **WhatsApp**: [Soporte Cuban Hacks](https://wa.me/584128975265)
- **Issues**: [GitHub Issues](https://github.com/tu-usuario/cubanhacks-gestion/issues)
- **Sitio Principal**: [cubanhacks.com](https://cubanhacks.com)

## 📄 Licencia

Este proyecto es de uso libre para proyectos personales y comerciales.

## ✨ Créditos

Desarrollado por **Cuban Hacks Team**
- Diseño gaming/cyberpunk
- Integración perfecta con Cuban Hacks Store
- Sistema robusto y seguro

---

**⚡ Cuban Hacks - Ultimate Gaming Edition**

© 2026 CubanHacks Store. Todos los derechos reservados.
