CREATE DATABASE IF NOT EXISTS catalogo_biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catalogo_biblioteca;

-- Tabla de Usuarios (CRUD 1 + Login/Registro)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('Admin', 'Bibliotecario') DEFAULT 'Bibliotecario',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Categorías (CRUD 2 - Dominio Biblioteca)
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion VARCHAR(255)
);

-- Tabla de Libros (CRUD 3 - Dominio Biblioteca)
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(120) NOT NULL,
    anio_publicacion INT NOT NULL,
    disponibles INT NOT NULL DEFAULT 1,
    categoria_id INT NOT NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT
);

-- Usuario inicial de prueba:
-- Correo: admin@upemor.edu.mx
-- Contraseña: password
INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Administrador Biblioteca', 'admin@upemor.edu.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin');

-- Categorías iniciales
INSERT INTO categorias (nombre, descripcion) VALUES 
('Ingeniería y Tecnología', 'Libros de programación, redes, bases de datos y arquitectura de software.'),
('Literatura Clásica', 'Obras literarias universales y novelas históricas.'),
('Ciencias Exactas', 'Matemáticas, física, cálculo y estadística.');

-- Libros iniciales
INSERT INTO libros (isbn, titulo, autor, anio_publicacion, disponibles, categoria_id) VALUES 
('978-0132350884', 'Clean Code', 'Robert C. Martin', 2008, 4, 1),
('978-0201633610', 'Design Patterns', 'Erich Gamma et al.', 1994, 2, 1),
('978-8437604947', 'Cien años de soledad', 'Gabriel García Márquez', 1967, 5, 2);