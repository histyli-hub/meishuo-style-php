<?php
/**
 * Client Member Auth API (register, login, update_profile, logout).
 * Zero-database flat-file storage in storage/users.json with password_hash().
 */
require_once __DIR__ . '/../config/content.php';

session_start();
header('Content-Type: application/json; charset=utf-8');

define('USERS_FILE', STORAGE_DIR . '/users.json');

function load_users(): array {
    ensure_storage();
    if (!is_file(USERS_FILE)) return [];
    $data = json_decode((string)file_get_contents(USERS_FILE), true);
    return is_array($data) ? $data : [];
}

function save_users(array $users): bool {
    ensure_storage();
    return file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL, LOCK_EX) !== false;
}

$action = $_POST['action'] ?? '';

if ($action === 'logout') {
    unset($_SESSION['meishuo_member_email']);
    echo json_encode(['ok' => true, 'message' => 'Signed out.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed.']);
    exit;
}

$users = load_users();

switch ($action) {
    case 'register':
        $name    = trim((string)($_POST['name'] ?? ''));
        $company = trim((string)($_POST['company'] ?? ''));
        $country = trim((string)($_POST['country'] ?? ''));
        $phone   = trim((string)($_POST['phone'] ?? ''));
        $email   = strtolower(trim((string)($_POST['email'] ?? '')));
        $pass    = (string)($_POST['password'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => 'Please enter name, valid email, and password (6+ chars).']);
            exit;
        }
        if (isset($users[$email])) {
            http_response_code(409);
            echo json_encode(['ok' => false, 'error' => 'An account with this email already exists.']);
            exit;
        }
        $users[$email] = [
            'email'         => $email,
            'name'          => $name,
            'company'       => $company,
            'country'       => $country,
            'phone'         => $phone,
            'password_hash' => password_hash($pass, PASSWORD_DEFAULT),
            'created_at'    => gmdate('c'),
        ];
        save_users($users);
        session_regenerate_id(true);
        $_SESSION['meishuo_member_email'] = $email;
        echo json_encode(['ok' => true, 'message' => 'Registration complete. Welcome!']);
        break;

    case 'login':
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $pass  = (string)($_POST['password'] ?? '');
        if (!isset($users[$email]) || !password_verify($pass, $users[$email]['password_hash'])) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'error' => 'Invalid email or password.']);
            exit;
        }
        session_regenerate_id(true);
        $_SESSION['meishuo_member_email'] = $email;
        echo json_encode(['ok' => true, 'message' => 'Signed in successfully.']);
        break;

    case 'update_profile':
        $email = $_SESSION['meishuo_member_email'] ?? '';
        if ($email === '' || !isset($users[$email])) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'error' => 'Please sign in first.']);
            exit;
        }
        $users[$email]['name']    = trim((string)($_POST['name'] ?? $users[$email]['name']));
        $users[$email]['company'] = trim((string)($_POST['company'] ?? ''));
        $users[$email]['country'] = trim((string)($_POST['country'] ?? ''));
        $users[$email]['phone']   = trim((string)($_POST['phone'] ?? ''));
        save_users($users);
        echo json_encode(['ok' => true, 'message' => 'Profile updated.']);
        break;

    default:
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Unknown action.']);
}
