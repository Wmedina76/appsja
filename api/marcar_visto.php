<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    echo "NO_SESSION";
    exit;
}

if($_SESSION['user']['rol'] !== 'docente'){
    echo "NO_PERMISSION";
    exit;
}

$id = intval($_POST['id'] ?? 0);
if($id <= 0){
    echo "ERROR";
    exit;
}

$docente_id = $_SESSION['user']['id'];
$docente_email = $_SESSION['user']['correo'];
$docente_nombre = $_SESSION['user']['nombre'] ?? '';

$stmt = $conn->prepare("UPDATE solicitudes SET estado_docente='visto' WHERE id=? AND (docente_id=? OR docente=? OR docente=? )");
$stmt->bind_param("iiss", $id, $docente_id, $docente_email, $docente_nombre);

if($stmt->execute()){
    if($stmt->affected_rows > 0){
        echo "OK";
    }else{
        echo "NO_PERMISSION";
    }
}else{
    echo "ERROR_DB";
}
?>