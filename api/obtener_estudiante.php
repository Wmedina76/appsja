<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    echo json_encode([]);
    exit;
}

if($_SESSION['user']['rol'] !== 'estudiante'){
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user']['id'];

$sql = "SELECT 
  s.id,
  c.nombre as carrera,
  s.asignatura as asignatura,
  s.docente as docente,
  s.cedula,
  s.motivo,
  s.archivo,
  s.estado_admin,
  s.fecha_creacion
FROM solicitudes s
JOIN carreras c ON s.carrera_id=c.id
WHERE s.estudiante_id=?
ORDER BY s.fecha_creacion DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$res = $stmt->get_result();

$data = [];

while($row = $res->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>