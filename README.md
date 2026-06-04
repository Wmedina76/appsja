# AppSJA - Sistema de Justificaciones ULEAM

## ✅ Correcciones Realizadas

### 🗄️ Base de Datos (appsja.sql)
- ✅ Agregado campo `carrera_id` a tabla `usuarios` (para estudiantes)
- ✅ Mejorada integridad referencial con ON DELETE CASCADE
- ✅ Campo `estado_docente` en tabla `solicitudes`
- ✅ Campos NOT NULL donde corresponde
- ✅ Índices UNIQUE para evitar duplicados

### 🔐 API - Seguridad Mejorada

**api/login.php**
- ✅ Verificación de sesión
- ✅ Uso de prepared statements

**api/registro.php**
- ✅ Validación de email
- ✅ Validación de contraseña (mínimo 6 caracteres)
- ✅ Validación de rol
- ✅ Verificación si email ya existe
- ✅ Hash seguro de contraseña con PASSWORD_DEFAULT

**api/subir_solicitud.php**
- ✅ Validación de archivo (solo PDF)
- ✅ Límite de tamaño (5MB)
- ✅ Verificación que docente exista
- ✅ Verificación que asignatura pertenezca a carrera
- ✅ Sanitización de nombre de archivo
- ✅ Verificación de sesión

**api/actualizar_estado.php**
- ✅ Verificación de sesión
- ✅ Verificación que usuario sea administrativo
- ✅ Validación de estado permitido
- ✅ Prepared statements

**api/ver_pdf.php**
- ✅ Verificación de sesión
- ✅ Validación contra path traversal attacks
- ✅ Verificación de permisos (estudiante/docente/admin)

**api/historial.php**
- ✅ Eliminado SQL injection (prepared statements)
- ✅ Información completa de solicitudes

**api/obtener_admin.php**
- ✅ Verificación de rol administrativo
- ✅ Formato de datos mejorado

**api/obtener_docente.php**
- ✅ Datos detallados de solicitudes asignadas

**api/obtener_estudiante.php**
- ✅ Verificación de rol
- ✅ Datos históricos del estudiante

### 📝 Nuevos Archivos PHP

**api/asignaturas.php**
- Obtiene asignaturas por carrera

**api/docentes.php**
- Obtiene docentes disponibles por asignatura

**api/notificaciones.php**
- Sistema de notificaciones corregido
- Usa `usuario_id` en lugar de email

**init.php**
- Script para inicializar BD automáticamente
- Crea datos de prueba

### 🎨 Frontend (index.html)
- ✅ Interfaz mejorada con mejor UX
- ✅ Campos requeridos con validación
- ✅ Selects dinámicos (Carrera → Asignatura → Docente)
- ✅ Manejo completo de errores con mensajes claros
- ✅ Verificación de sesión al cargar
- ✅ Estados visuales (aprobado, rechazado, pendiente)
- ✅ Función cargarDocente() implementada
- ✅ Sistema de notificaciones en header

---

## 🚀 Instalación y Uso

### 1️⃣ Inicializar la Base de Datos
Acceda a: `http://localhost/appsja/init.php`

Esto creará:
- Todas las tablas
- Datos de prueba (admin, docentes)
- Asociaciones de docentes-asignaturas

### 2️⃣ Credenciales de Prueba

**Administrador:**
- Email: `admin@uleam.edu.ec`
- Contraseña: `123456`

**Docente 1:**
- Email: `docente1@uleam.edu.ec`
- Contraseña: `123456`

**Docente 2:**
- Email: `docente2@uleam.edu.ec`
- Contraseña: `123456`

### 3️⃣ Crear Nuevo Estudiante
- Ir a "Crear Cuenta"
- Rol: Estudiante
- Seleccionar carrera
- Ingresar email y contraseña

### 4️⃣ Flujo de la Aplicación

**Para Estudiantes:**
1. Iniciar sesión
2. Llenar formulario de solicitud
3. Seleccionar Carrera → Asignatura → Docente
4. Adjuntar PDF con justificante
5. Ver estado de solicitudes

**Para Docentes:**
1. Iniciar sesión
2. Ver solicitudes de sus asignaturas
3. Revisar PDFs

**Para Administrativos:**
1. Iniciar sesión
2. Ver todas las solicitudes
3. Aprobar o rechazar

---

## 📋 Estructura de Carpetas

```
appsja/
├── index.html              # Interfaz principal
├── init.php                # Script de inicialización
├── appsja.sql              # Base de datos
├── api/
│   ├── db.php              # Conexión BD
│   ├── login.php           # Login
│   ├── registro.php        # Registro
│   ├── session.php         # Verificar sesión
│   ├── logout.php          # Cerrar sesión
│   ├── historial.php       # Solicitudes del estudiante
│   ├── obtener_admin.php   # Solicitudes para admin
│   ├── obtener_docente.php # Solicitudes para docente
│   ├── obtener_estudiante.php
│   ├── subir_solicitud.php # Enviar nueva solicitud
│   ├── actualizar_estado.php # Cambiar estado
│   ├── ver_pdf.php         # Ver archivo PDF
│   ├── carreras.php        # Listar carreras
│   ├── asignaturas.php     # Listar asignaturas por carrera
│   ├── docentes.php        # Listar docentes por asignatura
│   ├── notificaciones.php  # Sistema de notificaciones
│   ├── marcar_leido.php    # Marcar notificación como leída
│   └── enviar_correo.php   # Envío de correos
├── uploads/                # Almacén de PDFs (se crea automáticamente)
└── vendor/                 # Dependencias Composer
```

---

## 🔧 Configuración

### Cambiar puerto o usuario BD
Editar `api/db.php`:
```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "appsja";
```

### Aumentar límite de archivo
En `api/subir_solicitud.php`, cambiar:
```php
if($_FILES['archivo']['size'] > 5 * 1024 * 1024){ // Cambiar 5 MB
```

---

## ✨ Features Principales

- ✅ Autenticación segura (hash de contraseñas)
- ✅ 3 Roles: Estudiante, Docente, Administrativo
- ✅ Carga de PDFs con validación
- ✅ Sistema de estados: Pendiente, Aprobado, Rechazado
- ✅ Historial de solicitudes
- ✅ Interfaz responsiva
- ✅ Protección contra SQL Injection
- ✅ Protección contra Path Traversal
- ✅ Validación de sesión en todos los endpoints

---

## 📞 Soporte

Para problemas:
1. Verificar que MySQL está corriendo
2. Ejecutar nuevamente `init.php`
3. Revisar la consola del navegador (F12) para errores de cliente
4. Revisar logs de PHP

