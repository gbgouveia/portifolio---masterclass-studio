<?php
require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

try {
    $db = Database::getInstance();
    $courses = $db->fetchAll("SELECT * FROM courses ORDER BY created_at DESC");
    
    http_response_code(200);
    echo json_encode(['success' => true, 'data' => $courses, 'total' => count($courses)]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao listar cursos: ' . $e->getMessage()]);
}
?>
