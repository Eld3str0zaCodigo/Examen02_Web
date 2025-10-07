CREATE DATABASE IF NOT EXISTS catalogo_peliculas DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catalogo_peliculas;
CREATE TABLE IF NOT EXISTS generos (
  id_genero INT(11) NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(50) NOT NULL,
  PRIMARY KEY (id_genero)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS peliculas (
  id_pelicula INT(11) NOT NULL AUTO_INCREMENT,
  titulo VARCHAR(100) NOT NULL,
  sinopsis TEXT NOT NULL,
  cartel VARCHAR(255) NOT NULL,
  anio YEAR NOT NULL,
  id_genero INT(11) NOT NULL,
  PRIMARY KEY (id_pelicula),
  KEY fk_genero_idx (id_genero),
  CONSTRAINT fk_genero FOREIGN KEY (id_genero) REFERENCES generos (id_genero) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO generos (nombre) VALUES ('Acción'),('Comedia'),('Drama'),('Ciencia Ficción'),('Terror'),('Animación');
