<?php
/**
 * Production Blog Publishing API for SysArc Blog Admin
 * Supports GET (list/filter), POST (create/update + safe cover image upload), and DELETE.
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
$storeFile = $root . '/data/admin-blogs.json';
$uploadDir = $root . '/uploads/blogs';

$readStore = static function () use ($storeFile): array {
    if (!is_file($storeFile)) {
        return [];
    }
    $decoded = json_decode((string) file_get_contents($storeFile), true);
    return is_array($decoded) ? $decoded : [];
};

$writeStore = static function (array $items) use ($storeFile): void {
    if (!is_dir(dirname($storeFile))) {
        mkdir(dirname($storeFile), 0755, true);
    }
    file_put_contents($storeFile, json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
};

$sanitizeSlug = static function (string $value): string {
    $slug = strtolower(trim($value));
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug) ?? '';
    $slug = preg_replace('/[\s-]+/', '-', $slug) ?? '';
    $slug = trim($slug, '-');
    return $slug !== '' ? $slug : ('post-' . time());
};

$saveCoverImage = static function (string $dataUri, string $slug) use ($uploadDir): ?string {
    if (!preg_match('/^data:image\/(png|jpeg|jpg|webp|gif);base64,(.+)$/is', $dataUri, $matches)) {
        return null;
    }
    $ext = strtolower($matches[1]);
    if ($ext === 'jpeg') {
        $ext = 'jpg';
    }
    $binary = base64_decode($matches[2], true);
    if ($binary === false || strlen($binary) > 5 * 1024 * 1024) {
        return null;
    }
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $safeName = $slug . '-' . substr(sha1((string) microtime(true) . random_bytes(4)), 0, 8) . '.' . $ext;
    $targetPath = $uploadDir . '/' . basename($safeName);
    if (file_put_contents($targetPath, $binary) === false) {
        return null;
    }
    return '/uploads/blogs/' . basename($safeName);
};

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $blogs = $readStore();
    if (isset($_GET['published']) && $_GET['published'] === '1') {
        $blogs = array_values(array_filter($blogs, static function ($b): bool {
            return is_array($b) && (($b['status'] ?? '') === 'published');
        }));
    }
    echo json_encode(['success' => true, 'blogs' => $blogs]);
    exit;
}

// Write operations require an authenticated admin session
$currentUser = $_SESSION['sysarc_admin_user'] ?? '';
if (!is_string($currentUser) || $currentUser === '') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Authentication required. Please log in again.']);
    exit;
}

if ($method === 'POST') {
    $payload = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($payload) || empty($payload['blogHeading'])) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Invalid blog payload.']);
        exit;
    }

    $items = $readStore();
    $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($payload['id'] ?? ('blog_' . time())));
    if ($id === '') {
        $id = 'blog_' . time();
    }
    $payload['id'] = $id;
    $payload['slug'] = $sanitizeSlug((string) ($payload['slug'] ?? $payload['blogHeading']));
    $payload['status'] = (($payload['status'] ?? 'draft') === 'published') ? 'published' : 'draft';
    $payload['author'] = $currentUser;
    $payload['updatedAt'] = gmdate('c');

    // Persist base64 cover image to /uploads/blogs/ on disk for fast live serving
    $coverData = (string) ($payload['coverImageData'] ?? '');
    if (str_starts_with($coverData, 'data:image/')) {
        $savedPath = $saveCoverImage($coverData, $payload['slug']);
        if ($savedPath !== null) {
            $payload['coverImageData'] = $savedPath;
            $payload['coverImageUrl'] = $savedPath;
        }
    } elseif ($coverData !== '') {
        $payload['coverImageUrl'] = $coverData;
    }

    $payload['liveUrl'] = '/blog-article.html?slug=' . rawurlencode($payload['slug']);

    $updated = false;
    foreach ($items as $idx => $item) {
        if (($item['id'] ?? '') === $id) {
            $items[$idx] = $payload;
            $updated = true;
            break;
        }
    }
    if (!$updated) {
        array_unshift($items, $payload);
    }

    $writeStore($items);
    echo json_encode([
        'success' => true,
        'blog' => $payload,
        'blogs' => $items,
    ]);
    exit;
}

if ($method === 'DELETE') {
    $id = (string) ($_GET['id'] ?? '');
    if ($id === '') {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Missing blog id.']);
        exit;
    }
    $items = array_values(array_filter($readStore(), static function ($item) use ($id): bool {
        return ($item['id'] ?? '') !== $id;
    }));
    $writeStore($items);
    echo json_encode(['success' => true, 'blogs' => $items]);
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
