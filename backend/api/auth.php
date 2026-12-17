<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

require_once __DIR__ . '/../config/database.php';

function respond(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function inputData(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '{}', true);
    return is_array($data) ? $data : [];
}
function publicUser(array $user): array {
    return ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'GET' && ($_GET['action'] ?? '') === 'me') {
    if (empty($_SESSION['user_id'])) respond(401, ['message' => 'Debes iniciar sesión.']);
    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ? AND status = "active"');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user) { session_destroy(); respond(401, ['message' => 'La sesión ya no es válida.']); }
    respond(200, ['user' => publicUser($user)]);
}
if ($method !== 'POST') respond(405, ['message' => 'Método no permitido.']);

$data = inputData();
$action = $data['action'] ?? '';

if ($action === 'register') {
    $name = trim((string)($data['name'] ?? ''));
    $email = strtolower(trim((string)($data['email'] ?? '')));
    $phone = trim((string)($data['phone'] ?? ''));
    $password = (string)($data['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || strlen($password) < 8) {
        respond(422, ['message' => 'Completa los campos y utiliza una contraseña de al menos 8 caracteres.']);
    }
    $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $check->execute([$email]);
    if ($check->fetch()) respond(409, ['message' => 'Ya existe una cuenta con ese correo.']);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare('INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, "guardian")');
    try { $insert->execute([$name, $email, $phone, $hash]); }
    catch (PDOException $e) { respond(500, ['message' => 'No se pudo crear la cuenta.']); }
    respond(201, ['message' => 'Cuenta creada correctamente.']);
}
if ($action === 'login') {
    $email = strtolower(trim((string)($data['email'] ?? '')));
    $password = (string)($data['password'] ?? '');
    $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? AND status = "active"');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password_hash'])) respond(401, ['message' => 'Correo o contraseña incorrectos.']);
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    respond(200, ['message' => 'Sesión iniciada.', 'user' => publicUser($user)]);
}
if ($action === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    respond(200, ['message' => 'Sesión cerrada.']);
}
respond(400, ['message' => 'Acción no reconocida.']);
