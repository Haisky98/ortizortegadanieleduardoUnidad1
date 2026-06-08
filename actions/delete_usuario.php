<?php
require_once("../class/class_usuarios_dal.php");

if (isset($_POST['id'])) {
    $dal = new class_usuarios_dal();

    $resultado = $dal->delete_usuario($_POST['id']);

    if ($resultado) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No se pudo eliminar el usuario.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'ID no proporcionado.']);
}
?>