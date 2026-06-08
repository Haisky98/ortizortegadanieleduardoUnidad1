<?php
session_start();
header('Content-Type: application/json');

require_once('../class/class_chat_dal.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit(json_encode(['status' => 'error', 'message' => 'Método no permitido.']));
}

if (!isset($_SESSION['id_usuario'])) {
    exit(json_encode(['status' => 'error', 'message' => 'Sesión expirada.']));
}

$texto = trim($_POST['texto'] ?? '');

if ($texto === '') {
    exit(json_encode(['status' => 'error', 'message' => 'Escribe un mensaje antes de enviar.']));
}

if (mb_strlen($texto) > 1000) {
    exit(json_encode(['status' => 'error', 'message' => 'El mensaje no debe superar 1000 caracteres.']));
}

$dal = new class_chat_dal();
$guardado = $dal->create_mensaje($_SESSION['id_usuario'], $texto);

if (!$guardado) {
    exit(json_encode(['status' => 'error', 'message' => 'No se pudo guardar el mensaje.']));
}

$respuesta_bot = null;

if (mb_strtolower($texto) === 'ayuda') {
    $respuesta_bot = 'Hola, soy el Chatbot de prueba. Puedes usar el menú lateral para entrar a Perfil, Ayuda, Buzón o Chat. Si necesitas soporte, envía un mensaje desde Contacto / Buzón en tu perfil.';
    $dal->create_mensaje_sistema('Chatbot de prueba', $respuesta_bot);
}

echo json_encode([
    'status' => 'success',
    'message' => 'Mensaje enviado.',
    'respuesta_bot' => $respuesta_bot
]);
?>
