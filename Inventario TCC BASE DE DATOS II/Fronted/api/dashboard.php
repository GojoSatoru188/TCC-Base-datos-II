<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // 1. Total de productos
        $query1 = "SELECT COUNT(*) as total FROM productos";
        $stmt1 = $db->query($query1);
        $totalProductos = $stmt1->fetchColumn();
        
        // 2. Productos con stock bajo (menos de 20 unidades)
        $query2 = "SELECT COUNT(*) as total FROM productos WHERE stock < 20";
        $stmt2 = $db->query($query2);
        $stockBajo = $stmt2->fetchColumn();
        
        // 3. Ventas de hoy
        $query3 = "SELECT COUNT(*) as total FROM ventas WHERE DATE(fecha) = CURDATE()";
        $stmt3 = $db->query($query3);
        $ventasHoy = $stmt3->fetchColumn();
        
        // 4. Valor total del inventario
        $query4 = "SELECT SUM(precio * stock) as total FROM productos";
        $stmt4 = $db->query($query4);
        $valorInventario = $stmt4->fetchColumn() ?? 0;
        
        // 5. Productos con stock bajo (detalles) - usando la vista
        $query5 = "SELECT * FROM vw_productos_stock WHERE stock < 20 ORDER BY stock ASC LIMIT 10";
        $stmt5 = $db->query($query5);
        $productosStockBajo = $stmt5->fetchAll();
        
        echo json_encode([
            'success' => true,
            'totalProductos' => (int)$totalProductos,
            'stockBajo' => (int)$stockBajo,
            'ventasHoy' => (int)$ventasHoy,
            'valorInventario' => number_format($valorInventario, 2),
            'productosStockBajo' => $productosStockBajo
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Error en dashboard: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Error al cargar datos del dashboard'
        ]);
    }
}
?>