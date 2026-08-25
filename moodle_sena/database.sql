CREATE DATABASE IF NOT EXISTS senamoodle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE senamoodle;

-- Tabla de Roles
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

INSERT INTO roles (id, nombre) VALUES (1, 'Administrador'), (2, 'Aprendiz')
ON DUPLICATE KEY UPDATE nombre=VALUES(nombre);

-- Tabla de Instituciones
CREATE TABLE IF NOT EXISTS instituciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL
);

-- Tabla de Grupos
CREATE TABLE IF NOT EXISTS grupos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_grupo VARCHAR(100) NOT NULL,
    institucion_id INT,
    FOREIGN KEY (institucion_id) REFERENCES instituciones(id) ON DELETE SET NULL
);

-- Tabla de Usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol_id INT DEFAULT 2,
    grupo_id INT NULL,
    FOREIGN KEY (rol_id) REFERENCES roles(id),
    FOREIGN KEY (grupo_id) REFERENCES grupos(id) ON DELETE SET NULL
);

-- Tabla de Lecciones
CREATE TABLE IF NOT EXISTS lecciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fase VARCHAR(100),
    titulo VARCHAR(255),
    contenido TEXT
);

-- Tabla de Recursos de Módulos (Imágenes/Archivos)
CREATE TABLE IF NOT EXISTS modulo_recursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    leccion_id INT NOT NULL,
    ruta_recurso VARCHAR(255) NOT NULL,
    tipo VARCHAR(50) DEFAULT 'imagen',
    FOREIGN KEY (leccion_id) REFERENCES lecciones(id) ON DELETE CASCADE
);

-- Tabla de Preguntas (Juegos)
CREATE TABLE IF NOT EXISTS preguntas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    leccion_id INT NOT NULL,
    pregunta TEXT NOT NULL,
    opcion_a VARCHAR(255) NOT NULL,
    opcion_b VARCHAR(255) NOT NULL,
    opcion_c VARCHAR(255) NOT NULL,
    respuesta_correcta CHAR(1) NOT NULL,
    FOREIGN KEY (leccion_id) REFERENCES lecciones(id) ON DELETE CASCADE
);

-- Tabla de Entregas / Tareas
CREATE TABLE IF NOT EXISTS entregas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    leccion_id INT NOT NULL,
    archivo_path VARCHAR(255) NOT NULL,
    calificacion DECIMAL(3,1) NULL,
    comentario TEXT NULL,
    fecha_entrega DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (leccion_id) REFERENCES lecciones(id) ON DELETE CASCADE
);

-- Tabla Historial de Acceso
CREATE TABLE IF NOT EXISTS historial_acceso (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha_ingreso DATETIME NOT NULL,
    fecha_salida DATETIME NULL,
    duracion_segundos INT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Datos iniciales de Lecciones
INSERT INTO lecciones (fase, titulo, contenido) VALUES
('Reflexión Inicial', '¿Qué es un Sistema Informático?', 'Un sistema de información que basa el procesamiento en la computación. Compuesto por Hardware, Software y Personal.'),
('Apropiación', 'Clasificación de Software', 'El software se divide en: Sistema (Sistemas operativos), Programación (Compiladores) y Aplicación (Sistemas ofimáticos).'),
('Apropiación', 'Sistemas Operativos', 'Programa que gestiona recursos de la máquina. Ejemplos: Windows 10, Linux, macOS.');