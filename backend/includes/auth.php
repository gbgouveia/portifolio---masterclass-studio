<?php
/**
 * Classe de Autenticação
 * MasterClass Studio
 */

require_once __DIR__ . '/../config/database.php';

class Auth {
    private static $sessionKey = 'masterclass_user';
    private static $tokenKey = 'masterclass_token';

    public static function register($email, $password, $name, $interest = '') {
        try {
            $db = Database::getInstance();
            
            // Verificar se email já existe
            $existing = $db->fetchOne("SELECT id FROM users WHERE email = ?", [$email], 's');
            if ($existing) {
                return ['success' => false, 'message' => 'Email já cadastrado'];
            }
            
            // Hash da senha
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            // Inserir usuário
            $userId = $db->insert('users', [
                'email' => $email,
                'password' => $hashedPassword,
                'name' => $name,
                'interest' => $interest,
                'role' => 'user',
                'is_vip' => false
            ]);
            
            return ['success' => true, 'message' => 'Usuário registrado com sucesso', 'user_id' => $userId];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Erro ao registrar: ' . $e->getMessage()];
        }
    }

    public static function login($email, $password) {
        try {
            $db = Database::getInstance();
            
            $user = $db->fetchOne("SELECT * FROM users WHERE email = ?", [$email], 's');
            
            if (!$user || !password_verify($password, $user['password'])) {
                return ['success' => false, 'message' => 'Email ou senha inválidos'];
            }
            
            // Gerar token
            $token = self::generateToken($user['id']);
            
            // Armazenar sessão
            $_SESSION[self::$sessionKey] = $user['id'];
            $_SESSION[self::$tokenKey] = $token;
            
            return [
                'success' => true,
                'message' => 'Login realizado com sucesso',
                'token' => $token,
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'is_vip' => $user['is_vip']
                ]
            ];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Erro ao fazer login: ' . $e->getMessage()];
        }
    }

    public static function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Logout realizado com sucesso'];
    }

    public static function isAuthenticated() {
        return isset($_SESSION[self::$sessionKey]);
    }

    public static function getCurrentUser() {
        if (!self::isAuthenticated()) {
            return null;
        }
        
        try {
            $db = Database::getInstance();
            $userId = $_SESSION[self::$sessionKey];
            return $db->fetchOne("SELECT id, name, email, role, is_vip FROM users WHERE id = ?", [$userId], 'i');
        } catch (Exception $e) {
            return null;
        }
    }

    public static function requireAuth() {
        if (!self::isAuthenticated()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Não autenticado']);
            exit;
        }
    }

    public static function requireAdmin() {
        self::requireAuth();
        $user = self::getCurrentUser();
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Acesso negado']);
            exit;
        }
    }

    public static function captureLead($name, $email, $interest) {
        try {
            $db = Database::getInstance();
            $db->insert('leads', [
                'name' => $name,
                'email' => $email,
                'interest' => $interest,
                'converted' => false
            ]);
            return ['success' => true, 'message' => 'Lead capturado com sucesso'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Erro ao capturar lead: ' . $e->getMessage()];
        }
    }

    private static function generateToken($userId) {
        $header = base64_encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
        $payload = base64_encode(json_encode(['user_id' => $userId, 'iat' => time()]));
        $signature = base64_encode(hash_hmac('sha256', "$header.$payload", 'secret_key', true));
        return "$header.$payload.$signature";
    }
}

session_start();
?>
