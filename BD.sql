CREATE DATABASE ecogrid;
USE ecogrid;

CREATE TABLE usuario (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100),
  rol VARCHAR(20)
);

CREATE TABLE oferta (
  id_oferta INT AUTO_INCREMENT PRIMARY KEY,
  kwh DECIMAL(6,2),
  precio DECIMAL(6,2),
  horario VARCHAR(50),
  id_usuario INT,
  FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
);

CREATE TABLE transaccion (
  id_transaccion INT AUTO_INCREMENT PRIMARY KEY,
  fecha DATE,
  total DECIMAL(8,2),
  id_oferta INT,
  FOREIGN KEY (id_oferta) REFERENCES oferta(id_oferta)
);

CREATE TABLE calificacion (
  id_calificacion INT AUTO_INCREMENT PRIMARY KEY,
  estrellas INT,
  id_transaccion INT,
  FOREIGN KEY (id_transaccion) REFERENCES transaccion(id_transaccion)
);
