<?php
/**
 * Flat-file JSON CMS helper library (zero database required).
 */

define('STORAGE_DIR', dirname(__DIR__) . '/storage');
define('CONTENT_FILE', STORAGE_DIR . '/content.json');
define('AUTH_FILE', STORAGE_DIR . '/auth.json');
define('INQUIRIES_FILE', STORAGE_DIR . '/inquiries.jsonl');
define('UPLOAD_DIR', dirname(__DIR__) . '/assets/images/uploads');

function ensure_storage(): void {
    if (!is_dir(STORAGE_DIR)) {
        mkdir(STORAGE_DIR, 0755, true);
    }
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
}

function load_content(): array {
    ensure_storage();
    if (!is_file(CONTENT_FILE)) {
        return default_content();
    }
    $raw = file_get_contents(CONTENT_FILE);
    $data = json_decode((string)$raw, true);
    if (!is_array($data)) {
        return default_content();
    }
    return array_replace_recursive(default_content(), $data);
}

function save_content(array $data): bool {
    ensure_storage();
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }
    return file_put_contents(CONTENT_FILE, $json . PHP_EOL, LOCK_EX) !== false;
}

function load_auth(): array {
    ensure_storage();
    if (is_file(AUTH_FILE)) {
        $data = json_decode((string)file_get_contents(AUTH_FILE), true);
        if (is_array($data) && !empty($data['username']) && !empty($data['password_hash'])) {
            return $data;
        }
    }
    // Default credentials: admin / Meishuo2026! (change immediately after first login)
    $default = [
        'username'      => 'admin',
        'password_hash' => password_hash('Meishuo2026!', PASSWORD_DEFAULT),
    ];
    file_put_contents(AUTH_FILE, json_encode($default, JSON_PRETTY_PRINT), LOCK_EX);
    return $default;
}

function save_auth(string $username, string $newPassword): bool {
    ensure_storage();
    $auth = [
        'username'      => trim($username) ?: 'admin',
        'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
    ];
    return file_put_contents(AUTH_FILE, json_encode($auth, JSON_PRETTY_PRINT), LOCK_EX) !== false;
}

function load_inquiries(): array {
    if (!is_file(INQUIRIES_FILE)) {
        return [];
    }
    $lines = file(INQUIRIES_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $rows = [];
    foreach ($lines ?: [] as $line) {
        $row = json_decode($line, true);
        if (is_array($row)) {
            $rows[] = $row;
        }
    }
    return array_reverse($rows);
}

function csrf_token(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(string $token): bool {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function is_admin_logged_in(): bool {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return !empty($_SESSION['meishuo_admin_user']);
}

function list_project_images(): array {
    $base = dirname(__DIR__) . '/assets/images';
    $out = [];
    foreach ([$base, $base . '/site/hero', $base . '/site/products', $base . '/site/news', UPLOAD_DIR] as $dir) {
        if (is_dir($dir)) {
            foreach (glob($dir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [] as $f) {
                $rel = str_replace('\\', '/', substr($f, strlen(dirname(__DIR__)) + 1));
                $out[] = $rel;
            }
        }
    }
    sort($out);
    return array_values(array_unique($out));
}

function default_content(): array {
    return [
        'site' => [
            'brand'       => 'MEISHUO',
            'legal_name'  => 'MEISHUO Engineering Machinery and Equipment Co. Ltd',
            'tagline'     => 'Innovative crushing and screening technologies',
            'description' => 'Manufacturer of professional mobile and modular crushing, screening, washing, and conveying plants for mining, aggregates, and recycling.',
            'hero_title'  => 'Innovative crushing and screening technologies',
            'hero_copy'   => 'Professional mobile, wheeled, and modular plants engineered for high-output mining, aggregates, and recycling operations.',
            'hero_cta'    => 'Explore product range',
            'hero_image'  => 'assets/images/hero-quarry.jpg',
            'cta_title'   => 'Planning a crushing or screening line?',
            'cta_copy'    => 'Send your feed material, target capacity, and site requirements to receive a tailored equipment layout.',
            'contact'     => [
                'address'     => 'Sishui Industrial Park, Zhengzhou, Henan, China',
                'phone'       => '+86-371-87010006',
                'phone_hr'    => '+8637187010006',
                'mobile'      => '+86 13140063311',
                'mobile_hr'   => '+8613140063311',
                'whatsapp'    => '+86 13838302606',
                'whatsapp_hr' => '8613838302606',
                'email'       => 'zhangmenglin1890@gmail.com',
                'telegram'    => '',
            ],
        ],
        'about' => [
            'heading'    => 'Manufacturing built for demanding quarries',
            'paragraph1' => 'Located in Sishui Industrial Park, Zhengzhou, Henan, China, our manufacturing base covers steel fabrication, CNC machining, hydraulic integration, and full factory load testing before shipment.',
            'paragraph2' => 'We supply aggregate producers, mining contractors, and recycling operators with turnkey mobile and modular lines supported by regional spare parts hubs.',
            'certs'      => [
                'Factory acceptance inspection reports',
                'Operator, safety, and maintenance manuals',
                'Electrical and hydraulic schematic packages',
                'Spare parts catalogues with serial tracking',
            ],
        ],
        'categories' => [
            'all'     => 'All equipment',
            'crawler' => 'Mobile crushing and screening plants on crawler chassis',
            'wheeled' => 'Mobile crushing and screening plants on a wheeled chassis',
            'modular' => 'Modular crushing and screening plants',
            'washing' => 'Washing equipment',
            'dust'    => 'Dust extraction equipment',
            'special' => 'Special equipment',
        ],
        'products' => [],
        'news'     => [],
        'strengths'=> [],
        'stats'    => [],
        'trusted_photos' => [],
        'clients'  => [],
        'partners' => [],
        'rect_bg'  => 'assets/images/site/hero/bg-rectangle-29.webp',
        'icon_bg'  => 'assets/images/site/hero/badge-fon-osnovnoj.png',
    ];
}
