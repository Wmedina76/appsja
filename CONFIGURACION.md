# Configuración de seguridad para XAMPP

## 1. Habilitar extensiones PHP necesarias

En `xampp/php/php.ini`, asegurar que están habilitadas:
```
extension=mysqli
extension=curl
```

## 2. Crear carpeta de uploads con permisos

```bash
mkdir uploads
chmod 755 uploads
```

## 3. Proteger archivos PHP sensibles con .htaccess

Crear archivo en `api/.htaccess`:
```apache
<FilesMatch "\.php$">
    Order Allow,Deny
    Allow from localhost
    Deny from all
</FilesMatch>
```

## 4. Proteger uploads para que solo se descarguen

Crear archivo en `uploads/.htaccess`:
```apache
<FilesMatch "\.php$">
    Deny from all
</FilesMatch>

AddType application/octet-stream .pdf
```

## 5. Configuración recomendada en php.ini

```ini
upload_max_filesize = 5M
post_max_size = 5M
max_execution_time = 30
session.cookie_httponly = 1
session.use_strict_mode = 1
display_errors = 0
error_reporting = E_ALL
log_errors = 1
```

## 6. Iniciar XAMPP

```
xampp_start.exe
```

Luego acceder a: `http://localhost/appsja/`

## 7. Primera ejecución

- Ir a: `http://localhost/appsja/init.php`
- Se creará la BD y datos de prueba automáticamente

