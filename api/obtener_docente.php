<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    echo json_encode([]);
    exit;
}

$user = $_SESSION['user']['id'];
$userEmail = $_SESSION['user']['correo'];
$userNombre = $_SESSION['user']['nombre'] ?? '';

$q = $conn->prepare("
SELECT 
  s.id,
  c.nombre as carrera,
  s.asignatura as asignatura,
  e.correo as estudiante,
  e.id as estudiante_id,
  s.cedula,
  s.motivo,
  s.archivo,
  s.estado_admin,
  s.estado_docente,
  s.fecha_creacion
FROM solicitudes s
JOIN carreras c ON s.carrera_id=c.id
JOIN usuarios e ON s.estudiante_id=e.id
WHERE s.docente_id=? OR LOWER(s.docente) = LOWER(?) OR LOWER(s.docente) LIKE LOWER(?) OR LOWER(s.docente) LIKE LOWER(?)
ORDER BY s.fecha_creacion DESC
");

$search_email_pattern = "%" . $userEmail . "%";
$search_name_pattern = "%" . ($userNombre !== '' ? $userNombre : $userEmail) . "%";
$q->bind_param("isss", $user, $userEmail, $search_email_pattern, $search_name_pattern);
$q->execute();

$data = [];
$result = $q->get_result();

while($r=$result->fetch_assoc()){
    $data[] = $r;
}

echo json_encode($data);
?>