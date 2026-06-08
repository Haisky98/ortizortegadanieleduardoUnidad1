<?php
require_once('../class/class_usuarios_dal.php');
$dal = new class_usuarios_dal();
$usuario = $dal->get_usuario_por_email_para_recuperar($_POST['email']);

if ($usuario) {
    echo json_encode(["status" => "success", "pregunta" => $usuario['pregunta_seguridad']]);
} else {
    echo json_encode(["status" => "error", "message" => "Email no encontrado"]);
}