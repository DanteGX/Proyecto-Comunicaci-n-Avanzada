CREATE DATABASE IF NOT EXISTS novatech_portal
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE novatech_portal;

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    cedula VARCHAR(20) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    telefono VARCHAR(20) NULL,
    empresa VARCHAR(150) NULL,
    servicio_interes VARCHAR(100) NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_clientes_correo ON clientes(correo);
CREATE INDEX idx_clientes_fecha ON clientes(fecha_registro);
