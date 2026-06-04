<?php
// Script de prueba para verificar la nueva lógica de solicitudes manuales
include "api/db.php";

echo "<h1>🔍 PRUEBA DE CARRERAS Y DOCENTES</h1>";

echo "<h2>Carreras disponibles:</h2>";
$result = $conn->query("SELECT id, nombre FROM carreras ORDER BY nombre");
while($row = $result->fetch_assoc()){
    echo "ID: {$row['id']} - {$row['nombre']}<br>";
}

echo "<hr>";

echo "<h2>Docentes registrados:</h2>";
$docentes = $conn->query("SELECT id, correo FROM usuarios WHERE rol='docente' ORDER BY correo");
if($docentes->num_rows === 0){
    echo "<span style='color:red'>❌ No hay docentes registrados</span><br>";
} else {
    while($doc = $docentes->fetch_assoc()){
        echo "ID: {$doc['id']} - {$doc['correo']}<br>";
    }
}

echo "<hr>";

echo "<p>En este sistema las asignaturas y el nombre del docente se ingresan manualmente en cada solicitud.</p>";

echo "<br><a href='index.html'>← Volver a la aplicación</a>";
?>