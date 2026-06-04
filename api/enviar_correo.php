<?php
// ⚠️ CONFIGURACIÓN DE EMAIL OPCIONAL
// Este archivo es opcional. Solo se usa si quieres enviar notificaciones por email.
// REEMPLAZA LAS CREDENCIALES EN api/config.php ANTES DE USAR

include "db.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if(!file_exists(__DIR__ . '/../vendor/autoload.php')){
    echo json_encode(["status" => "PHPMAILER_NO_INSTALADO"]);
    exit;
}

require __DIR__ . '/../vendor/autoload.php';

function enviarCorreo($destino, $asunto, $cuerpo){
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USERNAME;
        $mail->Password = MAIL_PASSWORD;
        $mail->SMTPSecure = MAIL_SECURE;
        $mail->Port = MAIL_PORT;

        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($destino);

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body = $cuerpo;
        $mail->AltBody = strip_tags($cuerpo);

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Error al enviar correo: " . $mail->ErrorInfo);
        return false;
    }
}

// Endpoint para enviar correo al cambiar estado
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
    if(!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'administrativo'){
        echo json_encode(["error" => "No autorizado"]);
        exit;
    }

    $id = intval($_POST['id'] ?? 0);
    $estado = $_POST['estado'] ?? '';

    if($id <= 0 || empty($estado)){
        echo json_encode(["error" => "Datos inválidos"]);
        exit;
    }

    // Obtener datos de la solicitud y estudiante
    $sql = "SELECT e.correo, s.asignatura as asignatura, s.estado_admin 
            FROM solicitudes s
            JOIN usuarios e ON s.estudiante_id = e.id
            WHERE s.id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 0){
        echo json_encode(["error" => "Solicitud no encontrada"]);
        exit;
    }

    $row = $result->fetch_assoc();
    $correo = $row['correo'];
    $asignatura = $row['asignatura'];

    // Preparar mensaje según el estado
    $mensaje = "";
    $titulo = "Notificación - Sistema de Justificaciones";

    if($estado === 'aprobado'){
        $mensaje = "<p style='color:green;font-weight:bold;'>Tu solicitud de justificación ha sido <b>APROBADA</b></p>";
    } elseif($estado === 'rechazado'){
        $mensaje = "<p style='color:red;font-weight:bold;'>Tu solicitud de justificación ha sido <b>RECHAZADA</b></p>";
    }

    $cuerpo = "
    <h2>$titulo</h2>
    <p>Hola,</p>
    <p>Queremos informarte sobre el estado de tu solicitud de justificación.</p>
    <p><b>Asignatura:</b> $asignatura</p>
    $mensaje
    <p>Para ver más detalles, inicia sesión en el sistema: <a href='http://localhost/appsja/'>AppSJA</a></p>
    <hr>
    <p><small>Este es un mensaje automático. No responder a este correo.</small></p>
    ";

    // Intentar enviar (falla silenciosamente si no está configurado)
    enviarCorreo($correo, $titulo, $cuerpo);

    echo json_encode(["status" => "notificacion enviada"]);
}
?>
