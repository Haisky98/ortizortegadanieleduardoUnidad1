-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS sh1_u1_dwp;
USE sh1_u1_dwp;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    token_recuperacion VARCHAR(100),
    foto_perfil VARCHAR(255),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de mensajes de contacto
CREATE TABLE IF NOT EXISTS buzon_contacto (
    id_mensaje INT AUTO_INCREMENT PRIMARY KEY,
    nombre_remitente VARCHAR(100) NOT NULL,
    email_remitente VARCHAR(150) NOT NULL,
    asunto VARCHAR(200),
    mensaje TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de mensajes para chat interno
CREATE TABLE IF NOT EXISTS mensajes_chat (
    id_mensaje INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario_remitente INT NULL,
    remitente_sistema VARCHAR(100),
    texto TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario_remitente) REFERENCES usuarios(id_usuario)
);

-- Tabla de secciones para el mapa del sitio
CREATE TABLE IF NOT EXISTS secciones (
    id_seccion INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    url VARCHAR(100) NOT NULL,
    es_secundaria BOOLEAN DEFAULT FALSE
);

-- Tabla de logs de búsqueda
CREATE TABLE IF NOT EXISTS logs_busquedas (
    id_busqueda INT AUTO_INCREMENT PRIMARY KEY,
    termino VARCHAR(100) NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO secciones (id_seccion, nombre, url, es_secundaria) VALUES
(1, 'Home', 'system/home.php', FALSE),
(2, 'Perfil de Usuario', 'system/perfil.php', FALSE),
(3, 'Registro', 'system/registro.php', FALSE),
(4, 'Lista de Usuarios', 'system/lista_usuarios.php', FALSE),
(5, 'Buzón', 'system/buzon.php', FALSE),
(6, 'Ayuda', 'system/ayuda.php', FALSE),
(7, 'Chat', 'system/chat.php', FALSE);
