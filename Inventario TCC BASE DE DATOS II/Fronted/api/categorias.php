<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $query = "SELECT * FROM categorias ORDER BY nombre";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $categorias = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'categorias' => $categorias
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Error obteniendo categorías: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener categorías'
        ]);
    }
}

// POST - Crear nueva categoría
else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $nombre = $input['nombre'] ?? '';
    
    if (empty($nombre)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre de categoría requerido']);
        exit;
    }
    
    try {
        $query = "INSERT INTO categorias (nombre) VALUES (:nombre)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'id' => $db->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al crear categoría']);
        }
        
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Error creando categoría: " . $e->getMessage());
        
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
            echo json_encode(['success' => false, 'message' => 'La categoría ya existe']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error de base de datos']);
        }
    }
}
?>