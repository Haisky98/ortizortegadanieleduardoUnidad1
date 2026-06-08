<?php
include_once("class_db.php");

class class_busquedas_dal extends class_db
{
    function __construct()
    {
        parent::__construct();
    }

    function __destruct()
    {
        parent::__destruct();
    }

    function create_busqueda($termino)
    {
        $sql = "INSERT INTO logs_busquedas (
                    termino
                    ) VALUES (?)";

        $this->set_sql($sql);

        $params = [
            $termino
     
        ];

        $json_result = $this->ejecutar_query($params);
        $result = json_decode($json_result, true);


        if (!$result['bool']) {
            error_log("Error DB: " . ($result['error'] ?? 'Desconocido')); 
        }

        return (is_array($result) && isset($result['bool']) && $result['bool'] === true) ? 1 : 0;

    }

    function read_busquedas()
    {
        $sql = "SELECT * FROM logs_busquedas ORDER BY fecha DESC";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query(), true);
  
        return ($result['bool'] && !empty($result['data'])) ? $result['data'] : [];
    }

    function buscar_secciones($termino)
    {
        $sql = "SELECT * FROM secciones WHERE nombre LIKE ? OR url LIKE ? ORDER BY nombre ASC";
        $this->set_sql($sql);
        $busqueda = '%' . $termino . '%';
        $result = json_decode($this->ejecutar_query([$busqueda, $busqueda]), true);

        return ($result['bool'] && !empty($result['data'])) ? $result['data'] : [];
    }

}
