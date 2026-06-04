<?php
// Archivo para EJECUTAR UNA SOLA VEZ para inicializar la BD
// Acceda a: http://localhost/appsja/init.php

$host = "localhost";
$user = "root";
$pass = "";

// Conectar sin especificar BD
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Leer el archivo SQL
$sql = file_get_contents("appsja.sql");

// Ejecutar múltiples consultas
if ($conn->multi_query($sql)) {
    $errorSql = null;
    
    // Consumir todos los resultados
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
        if ($conn->more_results() && !$conn->next_result()) {
            $errorSql = $conn->error;
            break;
        }
    } while ($conn->more_results());

    if ($errorSql !== null) {
        echo "âŒ Error SQL: " . $errorSql;
        $conn->close();
        exit;
    }
    
    echo "✅ Base de datos creada exitosamente<br>";
    
    // Crear datos de prueba
    $conn->select_db("appsja");
    
    // Insertar docentes de prueba
    $docente1_email = "docente1@uleam.edu.ec";
    $docente1_pass = password_hash("123456", PASSWORD_DEFAULT);
    $conn->query("INSERT INTO usuarios (nombre, correo, clave, rol) VALUES ('Docente 1', '$docente1_email', '$docente1_pass', 'docente')");
    $docente1_id = $conn->insert_id;
    
    $docente2_email = "docente2@uleam.edu.ec";
    $docente2_pass = password_hash("123456", PASSWORD_DEFAULT);
    $conn->query("INSERT INTO usuarios (nombre, correo, clave, rol) VALUES ('Docente 2', '$docente2_email', '$docente2_pass', 'docente')");
    $docente2_id = $conn->insert_id;
    
    // Insertar admin de prueba
    $admin_email = "admin@uleam.edu.ec";
    $admin_pass = password_hash("123456", PASSWORD_DEFAULT);
    $conn->query("INSERT INTO usuarios (nombre, correo, clave, rol) VALUES ('Administrador', '$admin_email', '$admin_pass', 'administrativo')");
    
    echo "✅ Datos de prueba creados<br><br>";
    
    echo "<h3>Credenciales de prueba:</h3>";
    echo "<strong>Administrador:</strong> admin@uleam.edu.ec / 123456<br>";
    echo "<strong>Docente 1:</strong> docente1@uleam.edu.ec / 123456<br>";
    echo "<strong>Docente 2:</strong> docente2@uleam.edu.ec / 123456<br><br>";
    
    echo "<a href='index.html'>→ Ir al inicio</a>";
    
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>
