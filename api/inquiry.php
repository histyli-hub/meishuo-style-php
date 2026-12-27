<?php
/**
 * Lightweight JSON endpoint for quote / callback / dealer inquiries.
 * Saves leads locally to storage/inquiries.jsonl (replace with mail() / CRM webhook in production).
 */

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed.']);
    exit;
}

// Honeypot check
if (!empty($_POST['website'])) {
    echo json_encode(['ok' => true, 'message' => 'Your request has been received.']);
    exit;
}

$allowedTypes = ['quote', 'callback', 'dealer'];
$type    = in_array($_POST['type'] ?? '', $allowedTypes, true) ? $_POST['type'] : 'quote';
$name    = trim((string)($_POST['name'] ?? ''));
$phone   = trim((string)($_POST['phone'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || $phone === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please enter your name and phone number.']);
    exit;
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please enter a valid email address.']);
    exit;
}

$record = [
    'timestamp' => gmdate('c'),
    'type'      => $type,
    'name'      => mb_substr($name, 0, 120),
    'phone'     => mb_substr($phone, 0, 60),
    'email'     => mb_substr($email, 0, 120),
    'message'   => mb_substr($message, 0, 1500),
    'ip'        => $_SERVER['REMOTE_ADDR'] ?? '',
];

$storageDir = __DIR__ . '/../storage';
if (!is_dir($storageDir)) {
    mkdir($storageDir, 0755, true);
}

$saved = file_put_contents(
    $storageDir . '/inquiries.jsonl',
    json_encode($record, JSON_UNESCAPED_UNICODE) . PHP_EOL,
    FILE_APPEND | LOCK_EX
);

if ($saved === false) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not save your request. Please try again.']);
    exit;
}

echo json_encode([
    'ok'      => true,
    'message' => 'Your request has been received. Our engineering team will contact you shortly.',
]);
