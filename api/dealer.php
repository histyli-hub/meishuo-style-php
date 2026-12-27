<?php
/**
 * 4-step Dealer Application submission API -> storage/dealers.jsonl.
 */
require_once __DIR__ . '/../config/content.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed.']);
    exit;
}

if (!empty($_POST['website'])) {
    echo json_encode(['ok' => true, 'message' => 'Application submitted.']);
    exit;
}

$record = [
    'timestamp'  => gmdate('c'),
    'company'    => trim((string)($_POST['company'] ?? '')),
    'country'    => trim((string)($_POST['country'] ?? '')),
    'city'       => trim((string)($_POST['city'] ?? '')),
    'website_url'=> trim((string)($_POST['company_site'] ?? '')),
    'contact'    => trim((string)($_POST['contact_name'] ?? '')),
    'position'   => trim((string)($_POST['position'] ?? '')),
    'phone'      => trim((string)($_POST['phone'] ?? '')),
    'email'      => trim((string)($_POST['email'] ?? '')),
    'region'     => trim((string)($_POST['region'] ?? '')),
    'experience' => trim((string)($_POST['experience'] ?? '')),
    'service'    => trim((string)($_POST['service_cap'] ?? '')),
    'notes'      => trim((string)($_POST['notes'] ?? '')),
];

if ($record['company'] === '' || $record['country'] === '' || $record['city'] === '' || $record['contact'] === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please complete required company and contact fields.']);
    exit;
}

ensure_storage();
$saved = file_put_contents(
    STORAGE_DIR . '/dealers.jsonl',
    json_encode($record, JSON_UNESCAPED_UNICODE) . PHP_EOL,
    FILE_APPEND | LOCK_EX
);

echo json_encode([
    'ok'      => $saved !== false,
    'message' => $saved !== false
        ? 'Your dealer application has been received. Our channel manager will contact you shortly.'
        : 'Failed to save application.',
]);
