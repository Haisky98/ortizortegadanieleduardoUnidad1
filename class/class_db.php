<?php
if (class_exists('class_db') != true) {
    class class_db
    {
        private $db_conn;
        private $db_query;

        public function __construct()
        {
            $host = "db"; 
            $user = "root";
            $passwd = "password";
            $db = "sh1_u1_dwp";
            $port = 3306;

            $this->set_db($host, $user, $passwd, $db, $port);
        }

        public function __destruct()
        {
            $this->close_db();
        }

        private function set_db($host, $user, $passwd, $db, $port)
        {
            $this->db_conn = mysqli_connect($host, $user, $passwd, $db, $port);

            if (!$this->db_conn) {
                throw new Exception("Error en la conexión a la BD: " . mysqli_connect_error());
            }

            mysqli_set_charset($this->db_conn, "utf8mb4");
        }

        public function close_db()
        {
            if ($this->db_conn) {
                mysqli_close($this->db_conn);
            }
        }

        public function set_sql($sql)
        {
            $this->db_query = $sql;
        }
 
        public function ejecutar_query($params = [])
        {
            if (!$this->db_conn) {
                return json_encode(["bool" => false, "error" => "No hay conexión."]);
            }

            $stmt = $this->db_conn->prepare($this->db_query);
            if ($stmt === false) {
                return json_encode(["bool" => false, "error" => "Error en preparación: " . $this->db_conn->error]);
            }

            if (!empty($params)) {
                $tipos = str_repeat("s", count($params));
                $stmt->bind_param($tipos, ...$params);
            }

            if (!$stmt->execute()) {
                return json_encode(["bool" => false, "error" => "Error al ejecutar: " . $stmt->error]);
            }
        
            if (preg_match('/^\s*INSERT\s/i', $this->db_query)) {
                return json_encode(["bool" => true, "id_insertado" => $this->db_conn->insert_id]);
            }

            if (preg_match('/^\s*(UPDATE|DELETE)\s/i', $this->db_query)) {
                return json_encode(["bool" => true, "filas_afectadas" => $stmt->affected_rows]);
            }

            if (preg_match('/^\s*(CREATE|ALTER)\s/i', $this->db_query)) {
                return json_encode(["bool" => true]);
            }

            if (preg_match('/^\s*(SELECT|SHOW|DESCRIBE|EXPLAIN)\s/i', $this->db_query)) {
                $result = $stmt->get_result();
                $data = $result->fetch_all(MYSQLI_ASSOC);
                return json_encode(["bool" => true, "data" => $data], JSON_UNESCAPED_UNICODE);
            }

            return json_encode(["bool" => true]);
        }
    }
}
