<?php
require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../includes/auth.php';

$result = Auth::logout();
http_response_code(200);
echo json_encode($result);
?>
