<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    echo "NO_SESSION";
    exit;
}

$id = $_POST['id'];

$q = $conn->prepare("UPDATE notificaciones SET leido=1 WHERE id=?");
$q->bind_param("i", $id);
$q->execute();

echo "OK";
?>