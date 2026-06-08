<?php
include_once("class_db.php");

class class_usuarios_dal extends class_db
{
    function __construct()
    {
        parent::__construct();
    }

    function __destruct()
    {
        parent::__destruct();
    }

    function create_usuario($nombre, $email, $password, $token_recuperacion, $pregunta, $respuesta)
    {
        $sql = "INSERT INTO usuarios (
                    nombre,
                    email,
                    password,
                    token_recuperacion,
                    pregunta_seguridad,
                    respuesta_seguridad
                ) VALUES (?, ?, ?, ?, ?, ?)";

        $this->set_sql($sql);

        $params = [
            $nombre,
            $email,
            $password,
            $token_recuperacion,
            $pregunta,
            $respuesta
        ];

        $json_result = $this->ejecutar_query($params);
        $result = json_decode($json_result, true);


        if (!$result['bool']) {
            error_log("Error DB: " . ($result['error'] ?? 'Desconocido')); 
        }

        return (is_array($result) && isset($result['bool']) && $result['bool'] === true) ? 1 : 0;
    }

    public function get_usuario_por_email_para_recuperar($email) {
        $sql = "SELECT id_usuario, email, pregunta_seguridad, respuesta_seguridad FROM usuarios WHERE email = ?";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query([$email]), true);
        return ($result['bool'] && !empty($result['data'])) ? $result['data'][0] : null;
    }
    
    function read_usuario($id_usuario)
    {
        $sql = "SELECT * FROM usuarios WHERE id_usuario = ?";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query([$id_usuario]), true);
        return ($result['bool'] && !empty($result['data'])) ? $result['data'][0] : null;
    }

    function ensure_foto_perfil_column()
    {
        $sql = "SHOW COLUMNS FROM usuarios LIKE 'foto_perfil'";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query(), true);

        if ($result['bool'] && !empty($result['data'])) {
            return true;
        }

        $sql = "ALTER TABLE usuarios ADD COLUMN foto_perfil VARCHAR(255) NULL AFTER token_recuperacion";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query(), true);

        return isset($result['bool']) && $result['bool'] === true;
    }

    function read_usuarios()
    {
        $sql = "SELECT * FROM usuarios";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query(), true);
  
        return ($result['bool'] && !empty($result['data'])) ? $result['data'] : [];
    }
    public function update_password($id, $password) {
        $sql = "UPDATE usuarios SET password = ? WHERE id_usuario = ?";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query([$password, $id]), true);
        return ($result['bool']) ? true : false;
    }

    public function update_usuario($id, $nombre, $email, $password) {
        if (!empty($password)) {
            $sql = "UPDATE usuarios SET nombre = ?, email = ?, password = ? WHERE id_usuario = ?";
            $params = [$nombre, $email, $password, $id];
        } else {
            $sql = "UPDATE usuarios SET nombre = ?, email = ? WHERE id_usuario = ?";
            $params = [$nombre, $email, $id];
        }

        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query($params), true);
        return ($result['bool']) ? $result['filas_afectadas'] : 0;
    }

    public function update_perfil($id, $nombre, $email, $foto_perfil = null, $password = null)
    {
        $this->ensure_foto_perfil_column();

        $campos = "nombre = ?, email = ?";
        $params = [$nombre, $email];
      
        if (!empty($foto_perfil)) {
            $campos .= ", foto_perfil = ?";
            $params[] = $foto_perfil;
        }
        
        if (!empty($password)) {
            $campos .= ", password = ?";
            $params[] = $password;
        }

        $sql = "UPDATE usuarios SET $campos WHERE id_usuario = ?";
        $params[] = $id;

        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query($params), true);
        
        return isset($result['bool']) && $result['bool'] === true;
    }

    function delete_usuario($id_usuario)
    {
        $sql = "DELETE FROM usuarios WHERE id_usuario = ?";
        $this->set_sql($sql);
        $result = json_decode($this->ejecutar_query([$id_usuario]), true);
        return ($result['bool']) ? $result['filas_afectadas'] : 0;
    }

    public function get_usuario_by_email($email) {
        $this->ensure_foto_perfil_column();
        $sql = "SELECT id_usuario, nombre, email, password, foto_perfil FROM usuarios WHERE email = ?";
        $this->set_sql($sql);
      
        $result = json_decode($this->ejecutar_query([$email]), true);
      
        if ($result['bool'] && !empty($result['data'])) {
            // Retornamos el primer registro encontrado
            return $result['data'][0];
        }
        
        return false;
    }

    public function update_password_por_email($email, $password) {
        $sql = "UPDATE usuarios SET password = ? WHERE email = ?";
        $this->set_sql($sql);

        $result = json_decode($this->ejecutar_query([$password, $email]), true);
 
        return isset($result['bool']) && $result['bool'] === true;
    }


    
}
