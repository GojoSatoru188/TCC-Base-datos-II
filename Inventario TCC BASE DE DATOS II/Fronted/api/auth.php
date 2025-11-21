<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $usuario = $input['usuario'] ?? '';
    $clave = $input['clave'] ?? '';
    
    if (empty($usuario) || empty($clave)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Usuario y contraseña son requeridos'
        ]);
        exit;
    }
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT u.id_usuario, u.nombre, u.usuario, u.id_rol, r.nombre as rol 
                  FROM usuarios u 
                  INNER JOIN roles r ON u.id_rol = r.id_rol 
                  WHERE u.usuario = :usuario AND u.clave = :clave";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->bindParam(':clave', $clave); // Clave en texto plano como en tus datos
        
        $stmt->execute();
        
        if ($stmt->rowCount() === 1) {
            $usuario_data = $stmt->fetch();
            
            echo json_encode([
                'success' => true,
                'message' => 'Login exitoso',
                'usuario' => $usuario_data
            ]);
        } else {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Credenciales incorrectas'
            ]);
        }
        
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Error en login: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Error del servidor'
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido'
    ]);
}
?>