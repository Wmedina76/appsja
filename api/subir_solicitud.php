<?php
include "db.php";
include "utils.php";

requireSession();

$cedula       = trim($_POST['cedula'] ?? '');
$carrera_id   = intval($_POST['carrera'] ?? 0);
$asignatura_nombre = trim($_POST['asignatura'] ?? '');
$docente_nombre = trim($_POST['docente'] ?? '');
$motivo       = trim($_POST['motivo'] ?? '');

if(empty($cedula) || $carrera_id <= 0 || empty($asignatura_nombre) || empty($docente_nombre) || empty($motivo)){
    errorResponse("DATOS_INCOMPLETOS");
}

if(strlen($asignatura_nombre) < 3){
    errorResponse("ASIGNATURA_INVALIDA");
}

if(strlen($docente_nombre) < 3){
    errorResponse("DOCENTE_INVALIDO");
}

if(strlen($motivo) < 10){
    errorResponse("MOTIVO_MUY_CORTO");
}

if(!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK){
    errorResponse("NO_FILE");
}

$fileType = $_FILES['archivo']['type'];
$fileName = $_FILES['archivo']['name'];

if($fileType !== 'application/pdf'){
    errorResponse("ARCHIVO_NO_PDF");
}

if($_FILES['archivo']['size'] > 5 * 1024 * 1024){
    errorResponse("ARCHIVO_MUY_GRANDE");
}

$docente_id = null;
$docente_busqueda = trim($docente_nombre);
$search_doc = $conn->prepare(
  "SELECT id FROM usuarios 
   WHERE rol='docente' AND (
     LOWER(correo) = LOWER(?) OR LOWER(nombre) = LOWER(?) OR LOWER(correo) LIKE LOWER(?) OR LOWER(nombre) LIKE LOWER(?)
   )
   LIMIT 1"
);
$search_pattern = "%" . $docente_busqueda . "%";
$search_doc->bind_param("ssss", $docente_busqueda, $docente_busqueda, $search_pattern, $search_pattern);
$search_doc->execute();
$result_doc = $search_doc->get_result();

if($result_doc->num_rows > 0){
    $row_doc = $result_doc->fetch_assoc();
    $docente_id = intval($row_doc['id']);
}

$tmp = $_FILES['archivo']['tmp_name'];
$nombreArchivo = time() . "_" . sanitizeFileName($fileName);
$ruta = __DIR__ . "/../uploads/" . $nombreArchivo;

if(!is_dir(__DIR__ . "/../uploads")){
    mkdir(__DIR__ . "/../uploads", 0777, true);
}

if(!move_uploaded_file($tmp, $ruta)){
    errorResponse("ERROR_UPLOAD", "No se pudo guardar el archivo");
}

$estudiante_id = $_SESSION['user']['id'];
$sql = "INSERT INTO solicitudes 
(cedula, carrera_id, asignatura, docente, docente_id, motivo, archivo, estudiante_id)
VALUES (?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sississi",
    $cedula,
    $carrera_id,
    $asignatura_nombre,
    $docente_nombre,
    $docente_id,
    $motivo,
    $nombreArchivo,
    $estudiante_id
);

if($stmt->execute()){
    jsonResponse(["status" => "OK"]);
}else{
    errorResponse("ERROR_DB", "Error en la base de datos");
}
?>