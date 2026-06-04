<?php
include "db.php";
include "utils.php";

$correo = $_POST['correo'] ?? '';
$clave = $_POST['clave'] ?? '';

if(!$correo || !$clave){
    errorResponse("DATOS_INCOMPLETOS");
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo=?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows === 0){
    errorResponse("USUARIO_NO_EXISTE");
}

$user = $res->fetch_assoc();

if(!password_verify($clave, $user['clave'])){
    errorResponse("CREDENCIALES_INCORRECTAS");
}

session_regenerate_id(true);

$_SESSION['user'] = [
    "id" => $user['id'],
    "correo" => $user['correo'],
    "rol" => $user['rol'],
    "nombre" => $user['nombre'] ?? ''
];

if(empty($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}

jsonResponse(["status" => "OK", "user" => $_SESSION['user']]);
?>
