<?php
include "db.php";
include "utils.php";

if(empty($_SESSION['user'])){
    jsonResponse(["status" => "NO_SESSION"]);
}

if(empty($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}

jsonResponse([
    "status" => "OK",
    "user" => $_SESSION['user'],
    "csrf_token" => $_SESSION['csrf_token']
]);
?>