<?php
session_start();
require_once("../class/class_usuarios_dal.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit(json_encode(['status' => 'error', 'message' => 'Método no permitido']));
}

$dal = new class_usuarios_dal();

$id       = $_POST['id'];
$nombre   = trim($_POST['username']);
$email    = trim($_POST['email']);
$password = $_POST['password'];

$password_hash = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;

$afectadas = $dal->update_usuario($id, $nombre, $email, $password_hash);

if ($afectadas > 0) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'success', 'message' => 'No hubo cambios.']);
}