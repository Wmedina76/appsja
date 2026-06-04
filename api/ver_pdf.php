<?php
include "db.php";

if(!isset($_SESSION['user'])){
    die("No autorizado");
}

$file = basename($_GET['file'] ?? '');

if(empty($file) || strpos($file, '..') !== false){
    die("Archivo inválido");
}

$ruta = __DIR__ . "/../uploads/" . $file;

if(!file_exists($ruta) || !is_file($ruta)){
    die("Archivo no encontrado");
}

// VERIFICAR QUE EL USUARIO TENGA ACCESO
$stmt = $conn->prepare(" 
  WHERE archivo=? AND (estudiante_id=? OR docente_id=? OR ?='administrativo')
  LIMIT 1
");
$user_id = $_SESSION['user']['id'];
$role = $_SESSION['user']['rol'];
$stmt->bind_param("siss", $file, $user_id, $user_id, $role);
$stmt->execute();

if($stmt->get_result()->num_rows === 0 && $role !== 'administrativo'){
    die("No tienes permiso para ver este archivo");
}

header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=\"" . basename($file) . "\"");
header("Content-Length: " . filesize($ruta));
readfile($ruta);
?>