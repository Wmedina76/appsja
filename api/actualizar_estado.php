<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    echo "NO_SESSION";
    exit;
}

if($_SESSION['user']['rol'] !== 'administrativo'){
    echo "NO_PERMISSION";
    exit;
}

$id = intval($_POST['id'] ?? 0);
$estado = $_POST['estado'] ?? '';

if($id <= 0 || empty($estado)){
    echo "ERROR";
    exit;
}

if(!in_array($estado, ['pendiente', 'aprobado', 'rechazado'])){
    echo "ESTADO_INVALIDO";
    exit;
}

$stmt = $conn->prepare("UPDATE solicitudes SET estado_admin=? WHERE id=?");
$stmt->bind_param("si", $estado, $id);

if($stmt->execute()){
    echo "OK";
}else{
    echo "ERROR_DB";
}
?>