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
        $query = "SELECT * FROM proveedores ORDER BY nombre";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $proveedores = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'proveedores' => $proveedores
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Error obteniendo proveedores: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener proveedores'
        ]);
    }
}

// POST - Crear nuevo proveedor
else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST;
    
    $nombre = $input['nombre'] ?? '';
    $telefono = $input['telefono'] ?? '';
    $direccion = $input['direccion'] ?? '';
    
    if (empty($nombre)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre de proveedor requerido']);
        exit;
    }
    
    try {
        $query = "INSERT INTO proveedores (nombre, telefono, direccion) VALUES (:nombre, :telefono, :direccion)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':direccion', $direccion);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'id' => $db->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al crear proveedor']);
        }
        
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Error creando proveedor: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error de base de datos']);
    }
}
?>