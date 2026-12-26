
DROP TABLE IF EXISTS cliente_tipo_documento;
CREATE TABLE cliente_tipo_documento (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,   -- códigos SUNAT
  nombre  VARCHAR(50) NOT NULL,
  sigla  VARCHAR(15) NOT NULL,
  UNIQUE KEY uq_codigo (sigla)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;


DROP TABLE IF EXISTS ubigeos;
CREATE TABLE ubigeos (
    id int UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo CHAR(6) NOT NULL,
    departamento VARCHAR(100) NOT NULL,
    provincia VARCHAR(100) NOT NULL,
    distrito VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uk_ubi_codigo(codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;



DROP TABLE IF EXISTS clientes;
CREATE TABLE clientes (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `tipo_documento` char(30) NOT NULL,
  `numero_documento` char(20) NOT NULL DEFAULT 'DNI',
  `nombres` varchar(50) NOT NULL,
  `ape_paterno` varchar(50) NOT NULL,
  `ape_materno` varchar(50) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `ubigeo` INT UNSIGNED NOT NULL,
  `telefono` char(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;