<?php
require_once __DIR__ . '/config.php';

function start_secure_session(){
    if(session_status() === PHP_SESSION_NONE){
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => SESSION_SECURE_COOKIE,
            'httponly' => SESSION_HTTPONLY_COOKIE,
            'samesite' => SESSION_SAMESITE_COOKIE,
        ]);
        session_start();
    }

    if(!isset($_SESSION['created'])){
        $_SESSION['created'] = time();
    } elseif(time() - $_SESSION['created'] > 1800){
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}

start_secure_session();

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode([
        'status' => 'ERROR',
        'error' => 'DB_CONNECTION',
        'message' => 'Error al conectar la base de datos'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$conn->set_charset(DB_CHARSET);
?>