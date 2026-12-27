<?php
/**
 * Protected JSON API for the MEISHUO CMS admin panel.
 */
require_once __DIR__ . '/../config/content.php';

session_start();
header('Content-Type: application/json; charset=utf-8');

if (!is_admin_logged_in()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => '请先登录后台']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'export') {
    header('Content-Disposition: attachment; filename="meishuo-content-backup-' . date('Ymd-His') . '.json"');
    echo json_encode(load_content(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => '不支持的请求方式']);
    exit;
}

$action = $_POST['action'] ?? '';
$token  = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
if (!verify_csrf((string)$token)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => '安全校验失败，请刷新页面重试']);
    exit;
}

$content = load_content();

switch ($action) {
    case 'save_site':
        $content['site']['brand']       = trim((string)($_POST['brand'] ?? 'MEISHUO'));
        $content['site']['legal_name']  = trim((string)($_POST['legal_name'] ?? ''));
        $content['site']['tagline']     = trim((string)($_POST['tagline'] ?? ''));
        $content['site']['description'] = trim((string)($_POST['description'] ?? ''));
        $content['site']['hero_title']  = trim((string)($_POST['hero_title'] ?? ''));
        $content['site']['hero_copy']   = trim((string)($_POST['hero_copy'] ?? ''));
        $content['site']['hero_cta']    = trim((string)($_POST['hero_cta'] ?? ''));
        $content['site']['hero_image']  = trim((string)($_POST['hero_image'] ?? 'assets/images/hero-quarry.jpg'));
        $content['site']['cta_title']   = trim((string)($_POST['cta_title'] ?? ''));
        $content['site']['cta_copy']    = trim((string)($_POST['cta_copy'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $content['site']['contact'] = [
            'address'  => trim((string)($_POST['address'] ?? '')),
            'phone'    => $phone,
            'phone_hr' => preg_replace('/[^+\d]/', '', $phone),
            'email'    => trim((string)($_POST['email'] ?? '')),
            'telegram' => trim((string)($_POST['telegram'] ?? '')),
        ];
        $ok = save_content($content);
        echo json_encode(['ok' => $ok, 'message' => $ok ? '站点与首屏信息已保存' : '保存失败，请检查 storage/ 写入权限']);
        break;

    case 'save_product':
        $id = trim((string)($_POST['id'] ?? ''));
        if ($id === '') {
            $id = 'prod-' . time();
        }
        $item = [
            'id'       => preg_replace('/[^a-zA-Z0-9_-]/', '', $id),
            'cat'      => trim((string)($_POST['cat'] ?? 'crawler')),
            'series'   => trim((string)($_POST['series'] ?? '')),
            'title'    => trim((string)($_POST['title'] ?? '')),
            'capacity' => trim((string)($_POST['capacity'] ?? '')),
            'summary'  => trim((string)($_POST['summary'] ?? '')),
            'image'    => trim((string)($_POST['image'] ?? 'assets/images/jaw-crusher.jpg')),
            'icon'     => trim((string)($_POST['icon'] ?? 'complex')),
        ];
        if ($item['title'] === '') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => '产品名称不能为空']);
            exit;
        }
        $found = false;
        foreach ($content['products'] as $i => $p) {
            if (($p['id'] ?? '') === $item['id']) {
                $content['products'][$i] = $item;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $content['products'][] = $item;
        }
        $ok = save_content($content);
        echo json_encode(['ok' => $ok, 'message' => $found ? '产品已更新' : '新产品已添加', 'product' => $item]);
        break;

    case 'delete_product':
        $id = trim((string)($_POST['id'] ?? ''));
        $content['products'] = array_values(array_filter(
            $content['products'],
            fn($p) => ($p['id'] ?? '') !== $id
        ));
        $ok = save_content($content);
        echo json_encode(['ok' => $ok, 'message' => $ok ? '产品已删除' : '删除失败']);
        break;

    case 'save_news':
        $index = isset($_POST['index']) && $_POST['index'] !== '' ? (int)$_POST['index'] : -1;
        $item = [
            'date'    => trim((string)($_POST['date'] ?? date('F Y'))),
            'title'   => trim((string)($_POST['title'] ?? '')),
            'excerpt' => trim((string)($_POST['excerpt'] ?? '')),
        ];
        if ($item['title'] === '') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => '新闻标题不能为空']);
            exit;
        }
        if ($index >= 0 && isset($content['news'][$index])) {
            $content['news'][$index] = $item;
        } else {
            array_unshift($content['news'], $item);
        }
        $ok = save_content($content);
        echo json_encode(['ok' => $ok, 'message' => $ok ? '新闻已保存' : '保存失败']);
        break;

    case 'delete_news':
        $index = (int)($_POST['index'] ?? -1);
        if (isset($content['news'][$index])) {
            array_splice($content['news'], $index, 1);
        }
        $ok = save_content($content);
        echo json_encode(['ok' => $ok, 'message' => $ok ? '新闻已删除' : '删除失败']);
        break;

    case 'save_about':
        $content['about']['heading']    = trim((string)($_POST['heading'] ?? ''));
        $content['about']['paragraph1'] = trim((string)($_POST['paragraph1'] ?? ''));
        $content['about']['paragraph2'] = trim((string)($_POST['paragraph2'] ?? ''));
        $certsRaw = (string)($_POST['certs'] ?? '');
        $content['about']['certs'] = array_values(array_filter(
            array_map('trim', preg_split('/\r?\n/', $certsRaw) ?: [])
        ));
        $strengthsJson = json_decode((string)($_POST['strengths_json'] ?? '[]'), true);
        if (is_array($strengthsJson)) {
            $content['strengths'] = array_values(array_filter($strengthsJson, fn($s) => !empty($s['title'])));
        }
        $ok = save_content($content);
        echo json_encode(['ok' => $ok, 'message' => $ok ? '关于页面与核心优势已保存' : '保存失败']);
        break;

    case 'upload_image':
        ensure_storage();
        if (empty($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => '请选择有效的图片文件']);
            exit;
        }
        $file = $_FILES['image'];
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => '仅支持 JPG / PNG / WebP 格式']);
            exit;
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => '图片大小不能超过 5MB']);
            exit;
        }
        $safeName = date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = UPLOAD_DIR . '/' . $safeName;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => '上传失败，请检查 assets/images/uploads 权限']);
            exit;
        }
        echo json_encode([
            'ok'   => true,
            'path' => 'assets/images/uploads/' . $safeName,
            'message' => '图片上传成功',
        ]);
        break;

    case 'change_password':
        $newUser = trim((string)($_POST['username'] ?? 'admin'));
        $newPass = (string)($_POST['new_password'] ?? '');
        if (strlen($newPass) < 6) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => '新密码至少需要 6 位字符']);
            exit;
        }
        $ok = save_auth($newUser, $newPass);
        if ($ok) {
            $_SESSION['meishuo_admin_user'] = $newUser;
        }
        echo json_encode(['ok' => $ok, 'message' => $ok ? '账号密码已更新' : '更新失败']);
        break;

    case 'clear_inquiries':
        $ok = !is_file(INQUIRIES_FILE) || unlink(INQUIRIES_FILE);
        echo json_encode(['ok' => $ok, 'message' => $ok ? '询盘记录已清空' : '清空失败']);
        break;

    default:
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => '未知操作']);
}
