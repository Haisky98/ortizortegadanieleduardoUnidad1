<?php
include_once("class_db.php");

class class_chat_dal extends class_db
{
    function __construct()
    {
        parent::__construct();
        $this->ensure_chat_table();
    }

    function __destruct()
    {
        parent::__destruct();
    }

    function ensure_chat_table()
    {
        $sql = "CREATE TABLE IF NOT EXISTS mensajes_chat (
                    id_mensaje INT AUTO_INCREMENT PRIMARY KEY,
                    id_usuario_remitente INT NULL,
                    remitente_sistema VARCHAR(100) NULL,
                    texto TEXT NOT NULL,
                    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )";

        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query(), true);

        $this->ensure_remitente_sistema_column();

        return isset($result['bool']) && $result['bool'] === true;
    }

    function ensure_remitente_sistema_column()
    {
        $sql = "SHOW COLUMNS FROM mensajes_chat LIKE 'remitente_sistema'";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query(), true);

        if ($result['bool'] && !empty($result['data'])) {
            return true;
        }

        $sql = "ALTER TABLE mensajes_chat ADD COLUMN remitente_sistema VARCHAR(100) NULL AFTER id_usuario_remitente";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query(), true);

        return isset($result['bool']) && $result['bool'] === true;
    }

    function create_mensaje($id_usuario_remitente, $texto)
    {
        $sql = "INSERT INTO mensajes_chat (
                    id_usuario_remitente,
                    texto
                ) VALUES (?, ?)";

        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query([$id_usuario_remitente, $texto]), true);

        return isset($result['bool']) && $result['bool'] === true;
    }

    function create_mensaje_sistema($remitente_sistema, $texto)
    {
        $sql = "INSERT INTO mensajes_chat (
                    id_usuario_remitente,
                    remitente_sistema,
                    texto
                ) VALUES (NULL, ?, ?)";

        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query([$remitente_sistema, $texto]), true);

        return isset($result['bool']) && $result['bool'] === true;
    }

    function read_mensajes()
    {
        $sql = "SELECT 
                    mc.id_mensaje,
                    mc.id_usuario_remitente,
                    COALESCE(u.nombre, mc.remitente_sistema, 'Sistema') AS nombre,
                    mc.texto,
                    mc.fecha
                FROM mensajes_chat mc
                LEFT JOIN usuarios u ON u.id_usuario = mc.id_usuario_remitente
                ORDER BY mc.fecha ASC";

        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query(), true);

        return ($result['bool'] && !empty($result['data'])) ? $result['data'] : [];
    }
}
?>
