<?php
// config.php
$archivo = __DIR__ . '/.env';
if (file_exists($archivo)) {
    $lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lineas as $linea) {
        if (strpos(trim($linea), '#') === 0) continue;

        $pos = strpos($linea, '=');
        if ($pos !== false) {
            $nombre = trim(substr($linea, 0, $pos));
            $valor = trim(substr($linea, $pos + 1));
            $_ENV[$nombre] = $valor;
        }
    }
}
?>