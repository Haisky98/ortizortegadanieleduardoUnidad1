<?php
session_start();
header('Content-Type: application/json');
require_once('../class/class_buzon_dal.php');


if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
$debug_msg = "Recibido: " . ($_POST['captcha'] ?? 'NADA') . " | Esperado: " . ($_SESSION['captcha_resultado'] ?? 'NADA');

if (!isset($_SESSION['captcha_resultado']) || !isset($_POST['captcha']) || (int) $_POST['captcha'] !== (int) $_SESSION['captcha_resultado']) {
    echo json_encode([
        "status" => "error", 
        "message" => "Captcha incorrecto.",
        "debug" => $debug_msg
    ]);
    exit;
}

$dal = new class_buzon_dal();

$nombre  = trim($_POST['nombre'] ?? '');
$email   = trim($_POST['email'] ?? '');
$asunto  = trim($_POST['asunto'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

if ($nombre === '' || $email === '' || $asunto === '' || $mensaje === '') {
    echo json_encode(["status" => "error", "message" => "Todos los campos son obligatorios."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Formato de email inválido."]);
    exit;
}

$resultado = $dal->create_mensaje($nombre, $email, $asunto, $mensaje);

if ($resultado) {
    echo json_encode(["status" => "success", "message" => "¡Mensaje enviado correctamente!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Hubo un error al guardar el mensaje."]);
}
