<?php
header('Content-Type: application/json');
require_once('../class/class_busquedas_dal.php');

$dal = new class_busquedas_dal();
$busquedas = $dal->read_busquedas();

echo json_encode([
    "status" => "success",
    "data" => $busquedas
]);
