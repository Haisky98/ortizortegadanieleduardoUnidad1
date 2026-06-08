<?php
session_start();
header('Content-Type: application/json');
require_once('../class/class_usuarios_dal.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

$email = trim($_POST['email']);
$password = $_POST['password'];

$dal = new class_usuarios_dal();

$usuario = $dal->get_usuario_by_email($email);

if ($usuario && password_verify($password, $usuario['password'])) {

    $_SESSION['id_usuario'] = $usuario['id_usuario'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['email'] = $usuario['email'];
    
    echo json_encode(["status" => "success", "message" => "Acceso concedido."]);

} else {
    echo json_encode(["status" => "error", "message" => "Correo o contraseña incorrectos."]);
}
?>