<?php
// Подключать до HTML. Другие страницы не должны повторять session_start().
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'path' => '/',
]);
session_start();

require_once __DIR__ . '/config.php';

function auth_e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function auth_field(array $data, string $key): string {
    return is_string($data[$key] ?? null) ? $data[$key] : '';
}

function auth_csrf(): string {
    if (!isset($_SESSION['auth_csrf']) || !is_string($_SESSION['auth_csrf'])) {
        $_SESSION['auth_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['auth_csrf'];
}

function auth_valid_csrf($token): bool {
    return is_string($token) && hash_equals(auth_csrf(), $token);
}

function auth_check_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Используйте форму с методом POST.');
    }
    if (!auth_valid_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Токен формы устарел. Вернитесь на страницу, обновите её и повторите действие.');
    }
}
function auth_user(): ?array {
    global $pdo;
    $id = $_SESSION['user_id'] ?? null;
    if (!is_int($id) || $id < 1) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        unset($_SESSION['user_id']);
        return null;
    }
    return $user;
}

function auth_require_user(): array {
    $user = auth_user();
    if ($user === null) {
        header('Location: login.php', true, 303);
        exit;
    }
    return $user;
}
function auth_require_admin(): array {
    $user = auth_require_user();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('Доступ запрещён.');
    }
    return $user;
}

function api_json(int $code, array $data): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function api_check_admin(): array {
    $user = auth_user();
    if ($user === null) {
        api_json(401, ['error' => 'Требуется вход.']);
    }
    if ($user['role'] !== 'admin') {
        api_json(403, ['error' => 'Доступ запрещён.']);
    }
    return $user;
}

function api_check_csrf(): void {
    $sent = $_POST['csrf'] ?? null;
    if (!is_string($sent)) {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw ?: '', true);
        $sent = is_array($data) ? ($data['csrf'] ?? null) : null;
    }
    if (!is_string($sent) || $sent === '' || !hash_equals(auth_csrf(), $sent)) {
        api_json(403, ['error' => 'Неверный CSRF-токен.']);
    }
}
