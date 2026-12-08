-- Base de datos de Petabyte.
-- La disene en tercera forma normal para evitar datos repetidos y dependencias
-- que no dependan directamente de la llave primaria de cada tabla.
-- Las tres entidades relacionadas son productos, categorias y proveedores.
-- La tabla usuarios se usa para el inicio de sesion y los permisos.

CREATE DATABASE IF NOT EXISTS petabyte_tienda
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE petabyte_tienda;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS proveedores;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE categorias (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(80) NOT NULL,
  descripcion VARCHAR(220) NOT NULL,
  departamento ENUM('Computo', 'Movil', 'Audio', 'Accesorios', 'Almacenamiento', 'Hogar') NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categorias_nombre (nombre),
  KEY idx_categorias_departamento (departamento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE proveedores (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(120) NOT NULL,
  contacto VARCHAR(100) NOT NULL,
  correo VARCHAR(120) NOT NULL,
  telefono VARCHAR(30) NOT NULL,
  pais VARCHAR(60) NOT NULL,
  ciudad VARCHAR(80) NOT NULL,
  sitio_web VARCHAR(180) DEFAULT NULL,
  tiempo_entrega_dias TINYINT UNSIGNED NOT NULL,
  calificacion DECIMAL(2,1) NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  registrado_en DATE NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_proveedores_nombre (nombre),
  UNIQUE KEY uq_proveedores_correo (correo),
  CONSTRAINT chk_proveedores_calificacion CHECK (calificacion >= 1 AND calificacion <= 5),
  CONSTRAINT chk_proveedores_entrega CHECK (tiempo_entrega_dias >= 1 AND tiempo_entrega_dias <= 60)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE productos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(140) NOT NULL,
  descripcion VARCHAR(400) NOT NULL,
  marca VARCHAR(60) NOT NULL,
  modelo VARCHAR(80) NOT NULL,
  sku VARCHAR(30) NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  existencias SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  garantia_meses TINYINT UNSIGNED NOT NULL DEFAULT 12,
  estado ENUM('Nuevo', 'Reacondicionado', 'Usado') NOT NULL DEFAULT 'Nuevo',
  categoria_id INT UNSIGNED NOT NULL,
  proveedor_id INT UNSIGNED NOT NULL,
  imagen VARCHAR(220) NOT NULL,
  destacado TINYINT(1) NOT NULL DEFAULT 0,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_productos_sku (sku),
  KEY idx_productos_categoria (categoria_id),
  KEY idx_productos_proveedor (proveedor_id),
  KEY idx_productos_estado (estado),
  KEY idx_productos_precio (precio),
  KEY idx_productos_existencias (existencias),
  CONSTRAINT fk_productos_categoria FOREIGN KEY (categoria_id)
    REFERENCES categorias (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_productos_proveedor FOREIGN KEY (proveedor_id)
    REFERENCES proveedores (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_productos_precio CHECK (precio > 0),
  CONSTRAINT chk_productos_garantia CHECK (garantia_meses <= 60)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE usuarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  usuario VARCHAR(40) NOT NULL,
  correo VARCHAR(120) NOT NULL,
  contrasena VARCHAR(255) NOT NULL,
  rol ENUM('administrador', 'usuario') NOT NULL DEFAULT 'usuario',
  foto VARCHAR(300) DEFAULT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  ultimo_acceso DATETIME DEFAULT NULL,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_usuario (usuario),
  UNIQUE KEY uq_usuarios_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
