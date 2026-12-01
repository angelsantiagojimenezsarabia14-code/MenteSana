CREATE DATABASE IF NOT EXISTS mentesana_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mentesana_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'especialista', 'paciente') DEFAULT 'paciente',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS citas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nombre_paciente VARCHAR(100) NOT NULL,
    email_paciente VARCHAR(100) NOT NULL,
    motivo VARCHAR(100) NOT NULL,
    modalidad ENUM('Online', 'Presencial') NOT NULL,
    descripcion TEXT NOT NULL,
    estado ENUM('Pendiente', 'Confirmada', 'Cancelada') DEFAULT 'Pendiente',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS articulos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    autor_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    contenido LONGTEXT NOT NULL,
    imagen_ruta VARCHAR(255) DEFAULT NULL,
    pdf_ruta VARCHAR(255) DEFAULT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE CASCADE
);