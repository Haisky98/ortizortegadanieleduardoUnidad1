<?php
session_start();
header('Content-Type: application/json');

include_once(__DIR__ . '/../config.php');
require_once('../class/class_usuarios_dal.php');

$recaptcha_response = $_POST['g-recaptcha-response'] ?? '';
$secret = $_ENV['clave_secreta'] ?? '';

$verify_url = "https://www.google.com/recaptcha/api/siteverify?secret={$secret}&response={$recaptcha_response}";
$response = json_decode(file_get_contents($verify_url), true);

if (!$response['success'] || $response['score'] < 0.5) {
    echo json_encode([
        "status" => "error", 
        "message" => "Error: Validación humana fallida. Intentos sospechosos detectados."
    ]);
    exit;
}

$dal = new class_usuarios_dal();

$nombre    = trim($_POST['nombre']);
$email     = trim($_POST['email']);
$password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
$token_rec = ""; 
$pregunta  = $_POST['pregunta'];
$respuesta = password_hash(strtolower(trim($_POST['respuesta'])), PASSWORD_DEFAULT);

$id = $dal->create_usuario($nombre, $email, $password, $token_rec, $pregunta, $respuesta);

if ($id > 0) {
    echo json_encode(["status" => "success", "message" => "¡Usuario registrado correctamente!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error al guardar en la base de datos."]);
}
exit;