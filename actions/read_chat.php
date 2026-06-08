<?php
session_start();
header('Content-Type: application/json');

require_once('../class/class_chat_dal.php');

if (!isset($_SESSION['id_usuario'])) {
    exit(json_encode(['status' => 'error', 'message' => 'Sesión expirada.']));
}

$dal = new class_chat_dal();
$mensajes = $dal->read_mensajes();

echo json_encode([
    'status' => 'success',
    'data' => $mensajes
]);
?>
