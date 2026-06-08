<?php
session_start();
header('Content-Type: application/json');

require_once('../class/class_busquedas_dal.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit(json_encode(["status" => "error", "message" => "Método no permitido."]));
}

$termino = trim($_POST['termino'] ?? '');

if ($termino === '') {
    exit(json_encode(["status" => "error", "message" => "Escribe un término de búsqueda."]));
}

$dal = new class_busquedas_dal();
$dal->create_busqueda($termino);

$resultados = $dal->buscar_secciones($termino);

$secciones_base = [
    ["nombre" => "Home", "url" => "system/home.php", "descripcion" => "Panel principal del sistema."],
    ["nombre" => "Perfil de Usuario", "url" => "system/perfil.php", "descripcion" => "Consulta y actualiza tu información personal."],
    ["nombre" => "Registro", "url" => "system/registro.php", "descripcion" => "Crea una nueva cuenta de usuario."],
    ["nombre" => "Lista de Usuarios", "url" => "system/lista_usuarios.php", "descripcion" => "Administra los usuarios registrados."],
    ["nombre" => "Buzón", "url" => "system/buzon.php", "descripcion" => "Revisa los mensajes de contacto recibidos."],
    ["nombre" => "Ayuda", "url" => "system/ayuda.php", "descripcion" => "Consulta preguntas frecuentes y guía rápida."],
    ["nombre" => "Chat", "url" => "system/chat.php", "descripcion" => "Envía mensajes internos de soporte."]
];

foreach ($secciones_base as $seccion) {
    if (
        stripos($seccion['nombre'], $termino) !== false ||
        stripos($seccion['url'], $termino) !== false
    ) {
        $resultados[] = $seccion;
    }
}

$resultados_unicos = [];
$urls = [];

foreach ($resultados as $resultado) {
    if (isset($urls[$resultado['url']])) {
        continue;
    }

    $urls[$resultado['url']] = true;
    $resultados_unicos[] = [
        "nombre" => $resultado['nombre'],
        "url" => $resultado['url'],
        "descripcion" => $resultado['descripcion'] ?? "Abrir sección del sistema."
    ];
}

echo json_encode([
    "status" => "success",
    "message" => "Búsqueda realizada.",
    "data" => $resultados_unicos
]);
?>
