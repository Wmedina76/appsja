<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    echo json_encode([
        "total_no_leidas" => 0,
        "notificaciones" => []
    ]);
    exit;
}

$user_id = $_SESSION['user']['id'];

$q = $conn->prepare("
  SELECT id, mensaje, leido, fecha 
  FROM notificaciones 
  WHERE usuario_id=? 
  ORDER BY fecha DESC 
  LIMIT 20
");

$q->bind_param("i", $user_id);
$q->execute();

$result = $q->get_result();

$notificaciones = [];
$no_leidas = 0;

while($row = $result->fetch_assoc()){
    $notificaciones[] = $row;
    if($row['leido'] == 0){
        $no_leidas++;
    }
}

echo json_encode([
    "total_no_leidas" => $no_leidas,
    "notificaciones" => $notificaciones
]);
?>

while($row = $res->fetch_assoc()){
    if((int)$row['leido'] === 0){
        $noLeidas++;
    }
    $data[] = $row;
}

echo json_encode([
    "total_no_leidas" => $noLeidas,
    "notificaciones" => $data
]);
?>