CREATE DATABASE IF NOT EXISTS catalogo_biblioteca;
USE catalogo_biblioteca;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('Admin', 'Bibliotecario') DEFAULT 'Bibliotecario',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion VARCHAR(255)
);

CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(120) NOT NULL,
    anio_publicacion INT NOT NULL,
    disponibles INT NOT NULL DEFAULT 1,
    categoria_id INT NOT NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

CREATE TABLE editoriales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    pais VARCHAR(80) NOT NULL,
    sitio_web VARCHAR(150)
);

CREATE TABLE prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libro_id INT NOT NULL,
    nombre_alumno VARCHAR(120) NOT NULL,
    matricula VARCHAR(30) NOT NULL,
    fecha_prestamo DATE NOT NULL,
    estado ENUM('Activo', 'Devuelto') DEFAULT 'Activo',
    FOREIGN KEY (libro_id) REFERENCES libros(id)
);

INSERT INTO editoriales (nombre, pais, sitio_web) VALUES 
('McGraw-Hill', 'Mexico', 'https://www.mheducation.com.mx'),
('Pearson', 'Estados Unidos', 'https://www.pearson.com'),
('Planeta', 'Espana', 'https://www.planetadelibros.com');

INSERT INTO prestamos (libro_id, nombre_alumno, matricula, fecha_prestamo, estado) VALUES 
(1, 'Carlos Ramirez Perez', '20240015', '2026-12-01', 'Activo'),
(2, 'Ana Sofia Torres', '20240089', '2026-11-28', 'Devuelto');

-- Usuario inicial de prueba:
-- Correo: admin@upemor.edu.mx
-- Contraseña: admin2026
INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Administrador Biblioteca', 'admin@upemor.edu.mx', '$2y$12$QBicPnkF.xTgxI487CzmQOnRwcfsyKBJaB1DmCY2KrreVf0SvSGOG', 'Admin');

INSERT INTO categorias (nombre, descripcion) VALUES 
('Programacion', 'Libros de desarrollo web, bases de datos y lenguajes.'),
('Literatura', 'Novelas y lecturas generales.'),
('Matematicas', 'Calculo, algebra y estadistica.');

INSERT INTO libros (isbn, titulo, autor, anio_publicacion, disponibles, categoria_id) VALUES 
('978-6071508096', 'Fundamentos de Programacion', 'Luis Joyanes Aguilar', 2013, 4, 1),
('978-6073238021', 'Calculo de una variable', 'James Stewart', 2018, 3, 3),
('978-8497592208', 'El principito', 'Antoine de Saint-Exupery', 2001, 5, 2);