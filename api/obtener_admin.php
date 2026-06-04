<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    echo json_encode([]);
    exit;
}

if($_SESSION['user']['rol'] !== 'administrativo'){
    echo json_encode([]);
    exit;
}

$sql = "SELECT 
s.id,
s.cedula,
c.nombre AS carrera,
s.asignatura AS asignatura,
s.docente AS docente,
e.correo AS estudiante,
s.estado_admin,
s.estado_docente,
s.archivo,
s.fecha_creacion
FROM solicitudes s
JOIN carreras c ON s.carrera_id = c.id
JOIN usuarios e ON s.estudiante_id = e.id
ORDER BY s.fecha_creacion DESC";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>