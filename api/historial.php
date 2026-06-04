<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    echo json_encode([]);
    exit;
}

$user = $_SESSION['user']['id'];

$q = $conn->prepare("
SELECT 
  s.id,
  s.asignatura,
  c.nombre as carrera,
  s.docente,
  s.estado_admin,
  s.estado_docente,
  s.archivo,
  s.fecha_creacion
FROM solicitudes s
JOIN carreras c ON s.carrera_id=c.id
WHERE s.estudiante_id=?
ORDER BY s.fecha_creacion DESC
");

$q->bind_param("i", $user);
$q->execute();

$data = [];
$result = $q->get_result();

while($r=$result->fetch_assoc()){
    $data[] = $r;
}

echo json_encode($data);
?>