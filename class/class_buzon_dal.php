<?php
include_once("class_db.php");

class class_buzon_dal extends class_db
{
    function __construct()
    {
        parent::__construct();
    }

    function __destruct()
    {
        parent::__destruct();
    }

    function create_mensaje($nombre_remitente, $email_remitente, $asunto, $mensaje)
    {
        $sql = "INSERT INTO buzon_contacto (
                    nombre_remitente,
                    email_remitente,
                    asunto,
                    mensaje
                    ) VALUES (?, ?, ?, ?)";

        $this->set_sql($sql);

        $params = [
            $nombre_remitente,
            $email_remitente,
            $asunto,
            $mensaje
        ];

        $json_result = $this->ejecutar_query($params);
        $result = json_decode($json_result, true);


        if (!$result['bool']) {
            error_log("Error DB: " . ($result['error'] ?? 'Desconocido')); 
        }

        return (is_array($result) && isset($result['bool']) && $result['bool'] === true) ? 1 : 0;

    }

    function read_mensajes()
    {
        $sql = "SELECT * FROM buzon_contacto";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query(), true);
  
        return ($result['bool'] && !empty($result['data'])) ? $result['data'] : [];
    }

}