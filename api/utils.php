<?php
function jsonResponse(array $payload, int $statusCode = 200){
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function errorResponse(string $error, string $message = null, int $statusCode = 400){
    $response = ['status' => 'ERROR', 'error' => $error];
    if($message !== null){
        $response['message'] = $message;
    }
    jsonResponse($response, $statusCode);
}

function requireSession(){
    if(empty($_SESSION['user'])){
        errorResponse('NO_SESSION', 'No hay sesión activa', 401);
    }
}

function sanitizeFileName(string $name): string {
    return preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($name));
}
