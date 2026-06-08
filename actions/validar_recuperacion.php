<?php
require_once('../class/class_usuarios_dal.php');
$dal = new class_usuarios_dal();
$usuario = $dal->get_usuario_por_email_para_recuperar($_POST['email_confirmado']);

if ($usuario && password_verify(strtolower($_POST['respuesta']), $usuario['respuesta_seguridad'])) {
    $token = bin2hex(random_bytes(16));
    echo json_encode(["status" => "success", "token" => $token]);
} else {
    echo json_encode(["status" => "error", "message" => "Respuesta incorrecta"]);
}