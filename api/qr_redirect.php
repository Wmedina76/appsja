<?php
include "db.php";
include "utils.php";

// Valida token QR y devuelve qué vista abrir (Fase 1: bandeja general por rol)

header('Content-Type: application/json; charset=utf-8');

$token = $_GET['token'] ?? '';
$token = trim($token);

if ($token === '') {
  http_response_code(400);
  echo json_encode(["status" => "ERROR", "error" => "TOKEN_VACIO"], JSON_UNESCAPED_UNICODE);
  exit;
}

$stmt = $conn->prepare("SELECT rol, usado, expira_en FROM qr_tokens WHERE token=? LIMIT 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
  http_response_code(404);
  echo json_encode(["status" => "ERROR", "error" => "TOKEN_INVALIDO"], JSON_UNESCAPED_UNICODE);
  exit;
}

$row = $res->fetch_assoc();

if ((int)$row['usado'] === 1) {
  http_response_code(403);
  echo json_encode(["status" => "ERROR", "error" => "TOKEN_USADO"], JSON_UNESCAPED_UNICODE);
  exit;
}

if (!empty($row['expira_en'])) {
  $expira = strtotime($row['expira_en']);
  if ($expira !== false && time() > $expira) {
    http_response_code(403);
    echo json_encode(["status" => "ERROR", "error" => "TOKEN_EXPIRADO"], JSON_UNESCAPED_UNICODE);
    exit;
  }
}

// Responder rol esperado
echo json_encode([
  "status" => "OK",
  "rol" => $row['rol']
], JSON_UNESCAPED_UNICODE);
?>

