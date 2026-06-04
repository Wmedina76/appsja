<?php
// Configuración central de la aplicación
// Usa variables de entorno cuando sea posible, o valores por defecto para localhost.

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'appsja');
define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8');

define('SESSION_SECURE_COOKIE', filter_var(getenv('SESSION_SECURE_COOKIE') ?: false, FILTER_VALIDATE_BOOLEAN));
define('SESSION_HTTPONLY_COOKIE', true);
define('SESSION_SAMESITE_COOKIE', getenv('SESSION_SAMESITE_COOKIE') ?: 'Lax');

define('MAIL_HOST', getenv('MAIL_HOST') ?: 'smtp.gmail.com');
define('MAIL_PORT', getenv('MAIL_PORT') ?: 587);
define('MAIL_USERNAME', getenv('MAIL_USERNAME') ?: 'tu-email@gmail.com');
define('MAIL_PASSWORD', getenv('MAIL_PASSWORD') ?: 'tu-app-password');
define('MAIL_SECURE', getenv('MAIL_SECURE') ?: 'tls');
define('MAIL_FROM', getenv('MAIL_FROM') ?: MAIL_USERNAME);
define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: 'AppSJA - ULEAM');
