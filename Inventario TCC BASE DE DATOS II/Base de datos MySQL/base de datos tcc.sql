-- Crear base de datos
CREATE DATABASE IF NOT EXISTS ferremas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ferremas;

-- TABLA roles
CREATE TABLE roles (
  id_rol INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL UNIQUE
);

-- TABLA usuarios
CREATE TABLE usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  clave VARCHAR(255) NOT NULL,
  id_rol INT NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
);

-- TABLA categorias
CREATE TABLE categorias (
  id_categoria INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE
);

-- TABLA proveedores
CREATE TABLE proveedores (
  id_proveedor INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  telefono VARCHAR(50),
  direccion VARCHAR(255)
);

-- TABLA productos
CREATE TABLE productos (
  id_producto INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(200) NOT NULL,
  descripcion TEXT,
  precio DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  id_categoria INT,
  id_proveedor INT,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria),
  FOREIGN KEY (id_proveedor) REFERENCES proveedores(id_proveedor)
);

-- TABLA clientes
CREATE TABLE clientes (
  id_cliente INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  telefono VARCHAR(50),
  direccion VARCHAR(255),
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABLA compras
CREATE TABLE compras (
  id_compra INT AUTO_INCREMENT PRIMARY KEY,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  id_usuario INT,
  id_proveedor INT,
  total DECIMAL(12,2) DEFAULT 0,
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
  FOREIGN KEY (id_proveedor) REFERENCES proveedores(id_proveedor)
);

-- TABLA detalle_compras
CREATE TABLE detalle_compras (
  id_detalle_compra INT AUTO_INCREMENT PRIMARY KEY,
  id_compra INT NOT NULL,
  id_producto INT NOT NULL,
  cantidad INT NOT NULL,
  precio_unit DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (id_compra) REFERENCES compras(id_compra) ON DELETE CASCADE,
  FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

-- TABLA ventas
CREATE TABLE ventas (
  id_venta INT AUTO_INCREMENT PRIMARY KEY,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  id_usuario INT,
  id_cliente INT,
  total DECIMAL(12,2) DEFAULT 0,
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
  FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente)
);

-- TABLA detalle_ventas
CREATE TABLE detalle_ventas (
  id_detalle_venta INT AUTO_INCREMENT PRIMARY KEY,
  id_venta INT NOT NULL,
  id_producto INT NOT NULL,
  cantidad INT NOT NULL,
  precio_unit DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (id_venta) REFERENCES ventas(id_venta) ON DELETE CASCADE,
  FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

-- Insertar datos de prueba
INSERT INTO roles (nombre) VALUES ('Administrador'), ('Consulta');

INSERT INTO usuarios (nombre, usuario, clave, id_rol) VALUES
('Admin Ferremas', 'admin', 'admin123', 1),
('Consulta Ferremas', 'consulta', 'consulta123', 2);

INSERT INTO categorias (nombre) VALUES 
('Herramientas'), 
('Ferretería General'), 
('Eléctrico'), 
('Fontanería');

INSERT INTO proveedores (nombre, telefono, direccion) VALUES
('Proveeduría Central', '(1) 555-0101', 'Calle 1 # 2-34'),
('Suministros Norte', '(1) 555-0202', 'Calle 5 # 6-78');

INSERT INTO productos (nombre, descripcion, precio, stock, id_categoria, id_proveedor) VALUES
('Taladro Eléctrico', 'Taladro 500W', 150.00, 10, 1, 1),
('Tornillo 3/8 x 2', 'Tornillo galvanizado', 0.10, 1000, 2, 2),
('Cinta Aislante', 'Cinta 20m', 2.50, 50, 3, 2),
('Llave Ajustable', 'Llave 10\"', 25.00, 15, 1, 1);

INSERT INTO clientes (nombre, telefono, direccion) VALUES
('Constructora ABC', '(1) 311-0000', 'Av. Industrial 12'),
('Cliente Particular', '(1) 300-1111', 'Barrio Centro');