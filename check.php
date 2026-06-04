<?php
// Verificar que todo esté correctamente instalado

echo "<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<style>
body { font-family: Arial; margin: 20px; }
.ok { background: #efe; padding: 10px; margin: 5px 0; border-left: 4px solid #3c3; }
.error { background: #fee; padding: 10px; margin: 5px 0; border-left: 4px solid #c33; }
h2 { color: #333; }
</style>
</head>
<body>
<h1>✓ Verificación de la Instalación</h1>";

$errores = 0;

// 1. Verificar PHP version
$version = phpversion();
echo "<h2>PHP</h2>";
if(version_compare($version, '7.0.0') >= 0){
    echo "<div class='ok'>✓ PHP $version (Versión compatible)</div>";
} else {
    echo "<div class='error'>✗ PHP $version (Se requiere 7.0+)</div>";
    $errores++;
}

// 2. Verificar extensiones
echo "<h2>Extensiones PHP</h2>";

$ext_requeridas = ['mysqli', 'json', 'fileinfo'];
foreach($ext_requeridas as $ext){
    if(extension_loaded($ext)){
        echo "<div class='ok'>✓ $ext habilitado</div>";
    } else {
        echo "<div class='error'>✗ $ext NO habilitado</div>";
        $errores++;
    }
}

// 3. Verificar conexión BD
echo "<h2>Base de Datos</h2>";
$conn = new mysqli("localhost", "root", "");
if($conn->connect_error){
    echo "<div class='error'>✗ MySQL no responde: " . $conn->connect_error . "</div>";
    $errores++;
} else {
    echo "<div class='ok'>✓ MySQL conectado</div>";
    
    // Verificar si BD existe
    $result = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = 'appsja'");
    if($result->num_rows > 0){
        echo "<div class='ok'>✓ Base de datos 'appsja' creada</div>";
    } else {
        echo "<div class='error'>✗ Base de datos 'appsja' NO existe</div>";
        echo "<div style='background:#ffd; padding:10px; margin:10px 0;'>";
        echo "⚠️ <b>Solución:</b> Acceda a <a href='init.php'><b>init.php</b></a> para crear la BD";
        echo "</div>";
        $errores++;
    }
}

// 4. Verificar carpetas
echo "<h2>Carpetas</h2>";

$carpetas = array(
    'api' => 'API',
    'uploads' => 'Almacén de PDFs',
    'vendor' => 'Librerías'
);

foreach($carpetas as $ruta => $nombre){
    if(is_dir($ruta)){
        echo "<div class='ok'>✓ Carpeta '$ruta' existe</div>";
    } else {
        echo "<div class='error'>✗ Carpeta '$ruta' NO existe</div>";
        if($ruta === 'uploads'){
            @mkdir($ruta);
            echo "   (Se intentó crear automáticamente)";
        }
        $errores++;
    }
}

// 5. Verificar archivos críticos
echo "<h2>Archivos</h2>";

$archivos = array(
    'index.html' => 'Interfaz principal',
    'api/db.php' => 'Conexión BD',
    'api/login.php' => 'Login',
    'api/registro.php' => 'Registro',
    'api/carreras.php' => 'Carreras',
    'appsja.sql' => 'SQL para crear BD'
);

foreach($archivos as $ruta => $nombre){
    if(file_exists($ruta)){
        echo "<div class='ok'>✓ $ruta</div>";
    } else {
        echo "<div class='error'>✗ $ruta NO existe</div>";
        $errores++;
    }
}

// Resumen final
echo "<h2>Resumen</h2>";

if($errores === 0){
    echo "<div style='background:#efe; padding:15px; border:2px solid #3c3; border-radius:5px;'>";
    echo "<h3 style='color:#3c3; margin-top:0;'>✓ ¡SISTEMA LISTO!</h3>";
    echo "Todo está correctamente configurado. ";
    echo "<a href='index.html' style='color:#0066cc; font-weight:bold;'>→ Ir a la aplicación</a>";
    echo "</div>";
} else {
    echo "<div style='background:#fee; padding:15px; border:2px solid #c33; border-radius:5px;'>";
    echo "<h3 style='color:#c33; margin-top:0;'>✗ Se encontraron $errores problemas</h3>";
    echo "Por favor resuelva los errores marcados arriba.";
    echo "</div>";
}

echo "
<hr>
<p><small>Si necesita ayuda, consulte <a href='README.md'>README.md</a></small></p>
</body>
</html>";
?>
