<?php
/**
 * Production Authentication API for SysArc Blog Admin
 * Uses PHP sessions (HttpOnly, SameSite=Lax) and password_hash/password_verify.
 */
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

$root = dirname(__DIR__);
$usersFile = $root . '/data/admin-users.json';

$loadUsers = static function () use ($usersFile): array {
    if (!is_file($usersFile)) {
        if (!is_dir(dirname($usersFile))) {
            mkdir(dirname($usersFile), 0755, true);
        }
        $defaultUsers = [
            [
                'username' => 'seo@sysarcinfomatix.com',
                'password_hash' => password_hash('Sysarc@2026', PASSWORD_DEFAULT),
                'role' => 'admin',
            ],
            [
                'username' => 'admin@sysarcinfomatix.com',
                'password_hash' => password_hash('Sysarc@2026', PASSWORD_DEFAULT),
                'role' => 'admin',
            ],
        ];
        file_put_contents($usersFile, json_encode($defaultUsers, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return $defaultUsers;
    }
    $decoded = json_decode((string) file_get_contents($usersFile), true);
    return is_array($decoded) ? $decoded : [];
};

$saveUsers = static function (array $users) use ($usersFile): void {
    file_put_contents($usersFile, json_encode(array_values($users), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
};

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $user = $_SESSION['sysarc_admin_user'] ?? null;
    echo json_encode([
        'authenticated' => is_string($user) && $user !== '',
        'username' => is_string($user) ? $user : null,
    ]);
    exit;
}

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$payload = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$action = (string) ($payload['action'] ?? 'login');

if ($action === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'change_password') {
    $currentUser = $_SESSION['sysarc_admin_user'] ?? '';
    if ($currentUser === '') {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Authentication required.']);
        exit;
    }

    $currentPw = (string) ($payload['current_password'] ?? '');
    $newPw = (string) ($payload['new_password'] ?? '');

    if (strlen($newPw) < 6) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'New password must be at least 6 characters.']);
        exit;
    }

    $users = $loadUsers();
    $found = false;
    foreach ($users as &$u) {
        if (strcasecmp((string) ($u['username'] ?? ''), $currentUser) === 0) {
            if (!password_verify($currentPw, (string) ($u['password_hash'] ?? ''))) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Current password is incorrect.']);
                exit;
            }
            $u['password_hash'] = password_hash($newPw, PASSWORD_DEFAULT);
            $found = true;
            break;
        }
    }
    unset($u);

    if (!$found) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'User account not found.']);
        exit;
    }

    $saveUsers($users);
    echo json_encode(['success' => true, 'message' => 'Password updated successfully.']);
    exit;
}

// Default action: login
$username = trim((string) ($payload['username'] ?? ''));
$password = (string) ($payload['password'] ?? '');

if ($username === '' || $password === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter both Username and Password.']);
    exit;
}

$users = $loadUsers();
foreach ($users as $u) {
    if (strcasecmp((string) ($u['username'] ?? ''), $username) === 0) {
        if (password_verify($password, (string) ($u['password_hash'] ?? ''))) {
            session_regenerate_id(true);
            $_SESSION['sysarc_admin_user'] = (string) $u['username'];
            echo json_encode([
                'success' => true,
                'username' => (string) $u['username'],
            ]);
            exit;
        }
    }
}

http_response_code(401);
echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
