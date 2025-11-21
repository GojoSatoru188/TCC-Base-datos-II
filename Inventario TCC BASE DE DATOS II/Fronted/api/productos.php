<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$database = new Database();
$db = $database->getConnection();

// GET - Obtener productos
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'] ?? null;
    
    try {
        if ($id) {
            // Obtener un producto específico usando la vista
            $query = "SELECT * FROM vw_productos_stock WHERE id_producto = :id";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            if ($stmt->rowCount() === 1) {
                $producto = $stmt->fetch();
                echo json_encode(['success' => true, 'producto' => $producto]);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
            }
        } else {
            // Obtener todos los productos usando la vista
            $query = "SELECT * FROM vw_productos_stock ORDER BY nombre";
            
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            $productos = $stmt->fetchAll();
            
            echo json_encode(['success' => true, 'productos' => $productos]);
        }
        
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Error obteniendo productos: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error al obtener productos']);
    }
}

// POST - Crear o actualizar producto
else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST;
    
    $id_producto = $input['id_producto'] ?? null;
    $nombre = $input['nombre'] ?? '';
    $descripcion = $input['descripcion'] ?? '';
    $precio = $input['precio'] ?? 0;
    $stock = $input['stock'] ?? 0;
    $id_categoria = $input['id_categoria'] ?? null;
    $id_proveedor = $input['id_proveedor'] ?? null;
    
    // Validaciones básicas
    if (empty($nombre) || $precio < 0 || $stock < 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        exit;
    }
    
    try {
        if ($id_producto) {
            // Actualizar producto existente
            $query = "UPDATE productos 
                      SET nombre = :nombre, descripcion = :descripcion, 
                          precio = :precio, stock = :stock, 
                          id_categoria = :id_categoria, id_proveedor = :id_proveedor 
                      WHERE id_producto = :id";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id_producto, PDO::PARAM_INT);
        } else {
            // Crear nuevo producto
            $query = "INSERT INTO productos (nombre, descripcion, precio, stock, id_categoria, id_proveedor) 
                      VALUES (:nombre, :descripcion, :precio, :stock, :id_categoria, :id_proveedor)";
            
            $stmt = $db->prepare($query);
        }
        
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
        $stmt->bindParam(':id_categoria', $id_categoria, PDO::PARAM_INT);
        $stmt->bindParam(':id_proveedor', $id_proveedor, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al guardar el producto']);
        }
        
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Error guardando producto: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
    }
}

// DELETE - Eliminar producto
else if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    $id_producto = $input['id_producto'] ?? null;
    
    if (!$id_producto) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID de producto requerido']);
        exit;
    }
    
    try {
        // Verificar si el producto existe
        $check_query = "SELECT id_producto FROM productos WHERE id_producto = :id";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':id', $id_producto, PDO::PARAM_INT);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
            exit;
        }
        
        // Eliminar el producto
        $query = "DELETE FROM productos WHERE id_producto = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id_producto, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al eliminar el producto']);
        }
        
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Error eliminando producto: " . $e->getMessage());
        
        // Verificar si es error de clave foránea
        if (strpos($e->getMessage(), 'foreign key constraint') !== false) {
            echo json_encode(['success' => false, 'message' => 'No se puede eliminar el producto porque está siendo usado en ventas o compras']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
        }
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
?>