<?php
session_start();
header('Content-Type: application/json');

require_once('../class/class_usuarios_dal.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit(json_encode(['status' => 'error', 'message' => 'Acceso denegado']));
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    exit(json_encode(['status' => 'error', 'message' => 'Datos incompletos']));
}

$hash_password = password_hash($password, PASSWORD_DEFAULT);

$dal = new class_usuarios_dal();

$resultado = $dal->update_password_por_email($email, $hash_password);

if ($resultado) {
    unset($_SESSION['email_recuperacion']); 
    echo json_encode(['status' => 'success', 'message' => 'Contraseña actualizada con éxito']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo actualizar la contraseña']);
}
?>