# 📤 Instrucciones para Subir a GitHub

## Pasos para Subir el Proyecto

### 1. Preparar el Repositorio Local

```bash
cd cubanhacks-gestion
git init
```

### 2. Configurar Archivos Sensibles

Asegúrate de que estos archivos **NO** estén en el repositorio:
- `config/database.php`
- `config/site_config.php`
- `install.php` (después de usarlo)

Ya están configurados en `.gitignore`

### 3. Crear Archivos de Configuración

Los archivos de ejemplo ya están incluidos:
- ✅ `config/database.example.php`
- ✅ `config/site_config.example.php`

### 4. Preparar para Primer Commit

```bash
git add .
git commit -m "🚀 Initial commit - Cuban Hacks Sistema de Gestión"
```

### 5. Crear Repositorio en GitHub

1. Ve a [github.com](https://github.com)
2. Click en "New repository"
3. Nombre sugerido: `cubanhacks-gestion`
4. Descripción: "Sistema de gestión de usuarios integrado con CubanHacks.com"
5. **NO** inicializar con README (ya lo tienes)
6. Click "Create repository"

### 6. Vincular y Subir

```bash
git remote add origin https://github.com/TU-USUARIO/cubanhacks-gestion.git
git branch -M main
git push -u origin main
```

## 📋 Checklist Pre-Commit

Antes de hacer commit, verifica:

- [  ] `.gitignore` está configurado
- [  ] `database.example.php` existe
- [  ] `site_config.example.php` existe
- [  ] `database.php` NO está en el repo
- [  ] `site_config.php` NO está en el repo
- [  ] README.md está actualizado
- [  ] Credenciales por defecto están documentadas

## 🔐 Seguridad GitHub

### Secretos que NUNCA deben estar en GitHub:

❌ Contraseñas de base de datos
❌ Tokens de API
❌ Claves privadas
❌ Información de producción

✅ Archivos `.example` con placeholders
✅ Documentación de configuración
✅ Código fuente sin credenciales

## 📝 README de GitHub

El archivo `README.md` ya incluye:
- ✅ Descripción del proyecto
- ✅ Instalación paso a paso
- ✅ Configuración requerida
- ✅ Estructura del proyecto
- ✅ Credenciales por defecto
- ✅ Guía de uso
- ✅ Solución de problemas

## 🌟 Badges Sugeridos

Agrega estos badges al principio del README.md:

```markdown
![Cuban Hacks](https://img.shields.io/badge/Cuban-Hacks-00ffff?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=for-the-badge&logo=mysql)
![License](https://img.shields.io/badge/License-Free-green?style=for-the-badge)
```

## 📸 Screenshots (Opcional)

Considera agregar screenshots en una carpeta `/screenshots`:
- Login page
- Dashboard usuario
- Dashboard admin
- Gestión de transacciones

## 🏷️ Tags Sugeridos

Cuando hagas el primer release:

```bash
git tag -a v1.0.0 -m "Primera versión estable"
git push origin v1.0.0
```

## 📄 Licencia

Crea un archivo `LICENSE` si quieres especificar términos:

```
MIT License

Copyright (c) 2026 Cuban Hacks

Permission is hereby granted, free of charge, to any person obtaining a copy...
```

## 🔄 Workflow de Desarrollo

### Branching Strategy

```bash
# Desarrollo
git checkout -b develop

# Features nuevas
git checkout -b feature/nombre-feature

# Fixes
git checkout -b fix/nombre-fix

# Merge a develop
git checkout develop
git merge feature/nombre-feature

# Release a main
git checkout main
git merge develop
git tag -a v1.1.0 -m "Nueva versión"
```

## 📊 GitHub Projects

Considera usar GitHub Projects para:
- Roadmap de features
- Bug tracking
- Mejoras planificadas

## 🤝 Contribuciones

Si quieres aceptar contribuciones, crea `CONTRIBUTING.md`:

```markdown
# Contribuir a Cuban Hacks Gestión

1. Fork el proyecto
2. Crea tu branch (`git checkout -b feature/AmazingFeature`)
3. Commit cambios (`git commit -m 'Add AmazingFeature'`)
4. Push al branch (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request
```

## 🔗 Enlaces Importantes

- **Repositorio**: `https://github.com/TU-USUARIO/cubanhacks-gestion`
- **Sitio Principal**: `https://cubanhacks.com`
- **Demo**: `https://gestion.cubanhacks.com` (si tienes)

## ✅ Post-Push Checklist

Después de subir a GitHub:

- [  ] Verificar que `.gitignore` funcionó
- [  ] Revisar que no hay credenciales expuestas
- [  ] Actualizar descripción del repo
- [  ] Agregar topics/tags relevantes
- [  ] Configurar GitHub Pages (opcional)
- [  ] Agregar colaboradores si es necesario

## 🎯 GitHub Topics Sugeridos

Agrega estos topics a tu repositorio:
- `php`
- `mysql`
- `user-management`
- `admin-panel`
- `gaming`
- `cubanhacks`
- `transaction-system`
- `authentication`

## 📱 Social Preview

Configura la imagen de preview del repositorio:
1. Settings → Social preview
2. Upload una imagen 1280x640px
3. Sugerencia: Logo de Cuban Hacks con diseño gaming

---

**¡Listo para GitHub! 🚀**
