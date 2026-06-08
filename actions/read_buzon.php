<?php
require_once('../class/class_buzon_dal.php');

$dal = new class_buzon_dal();
$mensajes = $dal->read_mensajes();

echo json_encode([
    "status" => "success", 
    "data" => $mensajes
]);