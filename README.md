CREATE DATABASE IF NOT EXISTS `libreria_db`;
USE `libreria_db`;

CREATE TABLE `categorias` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Ficción', 'Obras literarias basadas en hechos imaginarios.', NOW(), NOW()),
(2, 'No Ficción', 'Obras literarias basadas en hechos reales.', NOW(), NOW()),
(3, 'Ciencia', 'Libros sobre descubrimientos y teorías científicas.', NOW(), NOW()),
(4, 'Historia', 'Libros que narran y analizan eventos del pasado.', NOW(), NOW()),
(5, 'Tecnología', 'Libros sobre informática, programación y avances tecnológicos.', NOW(), NOW()),
(6, 'Novela', 'Obras literarias narrativas de cierta extensión.', NOW(), NOW());

CREATE TABLE `libros` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `autor` varchar(255) NOT NULL,
  `editorial` varchar(255) NOT NULL,
  `edicion` varchar(255) NOT NULL,
  `fecha_lanzamiento` date NOT NULL,
  `imagen_portada` varchar(255) DEFAULT NULL,
  `categoria_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `libros_categoria_id_foreign` (`categoria_id`),
  CONSTRAINT `libros_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


