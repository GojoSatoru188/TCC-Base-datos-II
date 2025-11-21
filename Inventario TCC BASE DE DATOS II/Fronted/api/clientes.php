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
        $query = "SELECT * FROM clientes ORDER BY nombre";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $clientes = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'clientes' => $clientes
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Error obteniendo clientes: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener clientes'
        ]);
    }
}
?>