<?php
session_start();
header('Content-Type: application/json');

require_once("../class/class_usuarios_dal.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit(json_encode(['status' => 'error', 'message' => 'Método no permitido']));
}

if (!isset($_SESSION['id_usuario'])) {
    exit(json_encode(['status' => 'error', 'message' => 'Sesión expirada. Inicia sesión nuevamente.']));
}

$dal = new class_usuarios_dal();
$id = $_SESSION['id_usuario'];

$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$foto_perfil = null;

if ($nombre === '' || $email === '') {
    exit(json_encode(['status' => 'error', 'message' => 'Nombre y correo son obligatorios.']));
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit(json_encode(['status' => 'error', 'message' => 'El correo no tiene un formato válido.']));
}

if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        exit(json_encode(['status' => 'error', 'message' => 'No se pudo subir la foto.']));
    }

    if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        exit(json_encode(['status' => 'error', 'message' => 'La foto no debe superar 2 MB.']));
    }

    $tipos_permitidos = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $mime = mime_content_type($_FILES['foto']['tmp_name']);

    if (!isset($tipos_permitidos[$mime])) {
        exit(json_encode(['status' => 'error', 'message' => 'Solo se permiten imágenes JPG, PNG o WEBP.']));
    }

    $directorio = __DIR__ . '/../uploads/perfiles';
    if (!is_dir($directorio)) {
        mkdir($directorio, 0755, true);
    }

    $nombre_archivo = 'usuario_' . $id . '_' . time() . '.' . $tipos_permitidos[$mime];
    $ruta_destino = $directorio . '/' . $nombre_archivo;

    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
        exit(json_encode(['status' => 'error', 'message' => 'No se pudo guardar la foto.']));
    }

    $foto_perfil = 'uploads/perfiles/' . $nombre_archivo;
}

$hash_password = null;
if (!empty($password)) {
    $hash_password = password_hash($password, PASSWORD_DEFAULT);
}

$actualizado = $dal->update_perfil($id, $nombre, $email, $foto_perfil, $hash_password);

if (!$actualizado) {
    exit(json_encode(['status' => 'error', 'message' => 'No se pudo actualizar el perfil en la base de datos.']));
}

$_SESSION['nombre'] = $nombre;
$_SESSION['email'] = $email;
if (!empty($foto_perfil)) {
    $_SESSION['foto_perfil'] = $foto_perfil;
}

echo json_encode([
    'status' => 'success',
    'message' => 'Perfil actualizado correctamente.',
    'foto_perfil' => $_SESSION['foto_perfil'] ?? null
]);
?>