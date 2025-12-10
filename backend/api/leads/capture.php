<?php
require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$name = $input['name'] ?? '';
$email = $input['email'] ?? '';
$interest = $input['interest'] ?? '';

if (empty($name) || empty($email) || empty($interest)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Nome, email e interesse são obrigatórios']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email inválido']);
    exit;
}

$result = Auth::captureLead($name, $email, $interest);
http_response_code($result['success'] ? 201 : 400);
echo json_encode($result);
?>
