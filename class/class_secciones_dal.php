<?php
include_once("class_db.php");

class class_seccion_dal extends class_db
{
    function __construct()
    {
        parent::__construct();
    }

    function __destruct()
    {
        parent::__destruct();
    }

    function read_secciones()
    {
        $sql = "SELECT * FROM secciones";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query(), true);
  
        return ($result['bool'] && !empty($result['data'])) ? $result['data'] : [];
    }

}