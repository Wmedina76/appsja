<?php
include "db.php";
include "utils.php";

$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$clave  = $_POST['clave'] ?? '';
$rol    = $_POST['rol'] ?? '';
$carrera_id = !empty($_POST['carrera']) ? intval($_POST['carrera']) : NULL;

if($rol !== 'estudiante'){
    $carrera_id = NULL;
}

if(empty($nombre)){
    $nombre = $correo;
}

if(empty($correo) || empty($clave) || empty($rol)){
    errorResponse("DATOS_INCOMPLETOS");
}

if(!in_array($rol, ['estudiante', 'docente', 'administrativo'])){
    errorResponse("ROL_INVALIDO");
}

if($rol === 'estudiante' && !preg_match('/@live\.uleam\.edu\.ec$/', $correo)){
    errorResponse("CORREO_INVALIDO");
}

if($rol === 'estudiante' && empty($carrera_id)){
    errorResponse("CARRERA_REQUERIDA");
}

if(strlen($clave) < 6){
    errorResponse("CLAVE_MUY_CORTA");
}

$check = $conn->prepare("SELECT id FROM usuarios WHERE correo=?");
$check->bind_param("s", $correo);
$check->execute();
$check->store_result();

if($check->num_rows > 0){
    errorResponse("EMAIL_EXISTE");
}

$clave_hash = password_hash($clave, PASSWORD_DEFAULT);
$sql = "INSERT INTO usuarios (correo, clave, rol, carrera_id, nombre) VALUES (?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssis", $correo, $clave_hash, $rol, $carrera_id, $nombre);

if($stmt->execute()){
    jsonResponse(["status" => "OK"]);
}else{
    errorResponse("ERROR_DB", "Error en la base de datos");
}
?>
