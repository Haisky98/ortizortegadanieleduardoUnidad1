<?php
require_once('../system/class_buzon_dal.php');

$dal = new class_seccion_dal();
$secciones = $dal->read_secciones();

echo json_encode([
    "status" => "success", 
    "data" => $secciones
]);