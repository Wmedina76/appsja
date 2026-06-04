<?php
include "db.php";

$res = $conn->query("SELECT id, nombre FROM carreras");

$data = [];
while($row = $res->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>