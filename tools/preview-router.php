<?php
/** Local development router. No email or database writes are allowed here. */
$root = getenv('SYSARC_PREVIEW_ROOT') ?: dirname(__DIR__);
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($path === '/blog.php') {
    require $root . '/blog.php';
    return;
}
if ($path === '/blog-detail.php') {
    require $root . '/blog-detail.php';
    return;
}
if ($path === '/blog-post.php') {
    require $root . '/blog-post.php';
    return;
}
if ($path === '/api/admin-auth' || $path === '/api/admin-auth.php') {
    require $root . '/api/admin-auth.php';
    return;
}
if ($path === '/api/admin-blogs' || $path === '/api/admin-blogs.php') {
    require $root . '/api/admin-blogs.php';
    return;
}
if ($path === '/blog-post.php' || preg_match('~^/blog-post/([a-zA-Z0-9_-]+)/?$~', $path, $blogMatch)) {
    if (!empty($blogMatch[1]) && empty($_GET['slug'])) {
        $_GET['slug'] = $blogMatch[1];
    }
    require $root . '/blog-post.php';
    return;
}
if ($path === '/data/admin-users.json') {
    http_response_code(403);
    echo 'Forbidden';
    return;
}
if ($path === '/admin' || $path === '/admin/') {
    $path = '/admin/index.html';
} elseif ($path === '/admin/addNewBlog' || $path === '/admin/addNewBlog/') {
    $path = '/admin/addNewBlog.html';
}
if ($path === '/mailer.php') {
    header('Content-Type: application/json');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
        return;
    }
    // Validate the real payload without sending email or storing a business lead.
    $required = ['first_name', 'email', 'phone', 'company'];
    if (($_POST['form_type'] ?? '') === 'webinar') {
        $required = ['first_name', 'email'];
    }
    if (($_POST['form_type'] ?? '') === 'career') {
        $required = ['first_name', 'email', 'phone'];
    }
    if (in_array($_POST['form_type'] ?? '', ['quote', 'demo'], true)) {
        $required[] = 'last_name';
    }
    if (in_array($_POST['form_type'] ?? '', ['contact', 'demo'], true)) {
        $required[] = 'message';
    }
    $invalid = [];
    foreach ($required as $name) {
        if (trim((string) ($_POST[$name] ?? '')) === '') {
            $invalid[] = $name;
        }
    }
    if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
        $invalid[] = 'email';
    }
    if (($_POST['form_type'] ?? '') === 'career' && ($_FILES['resume']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $invalid[] = 'resume';
    }
    if ($invalid) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Please complete all required fields.', 'fields' => array_values(array_unique($invalid))]);
        return;
    }
    header('X-Sysarc-Preview: dry-run');
    echo json_encode(['success' => true, 'preview' => true, 'message' => 'Local preview: no email sent or lead stored.']);
    return;
}
// Never expose local configuration, repository files, source tools or PHP admin pages.
if (preg_match('~(^|/)(\.|scratch|tools|PHPMailer|contact_leads\.sql|db_|view-leads|mailer__|mail\.log$)~i', $path)) {
    http_response_code(404);
    echo 'Not found';
    return;
}
$aliases = [
    '/about-us/company' => '/company.html', '/about-us' => '/company.html',
    '/about-us/customers-partners' => '/customers-partners.html',
    '/career' => '/careers.html', '/register' => '/contact-us.html',
    '/ews' => '/early-warning-system-ews.html',
    '/digital_lending_platform--Online' => '/online-solution.html',
    '/loan_monitoring_solutions--credit-monitoring' => '/npa-and-credit-monitoring.html',
    '/standard--loan-management-system' => '/loan-management-system.html',
    '/lendperfect los corporate msme' => '/lendperfect-los-corporate-msme.html',
    '/lendperfect-los-corporate-msme-2' => '/lendperfect-los-corporate-msme.html',
    '/qa-testing' => '/qa_testing.html', '/services-channel-sales' => '/services_channel_sales.html',
];
$normalized = rtrim($path, '/');
$aliasKey = preg_replace('/\.html$/i', '', $normalized);
if (isset($aliases[$aliasKey])) {
    header('Location: ' . $aliases[$aliasKey], true, 301);
    return;
}
if (preg_match('~^/blog/page/([0-9]+)/?$~', $path, $match)) {
    header('Location: https://sysarcinfomatix.com/blog/page/' . $match[1] . '/', true, 301);
    return;
}
if (preg_match('~^/blog/([a-zA-Z0-9_-]+)/?$~', $path, $match)) {
    $slug = $match[1];
    $localArticles = ['the-neo-kids-in-town', 'the-world-of-apis', 'safe-case-study'];
    $destination = in_array($slug, $localArticles, true)
        ? '/' . $slug
        : 'https://sysarcinfomatix.com/' . $slug . '/';
    header('Location: ' . $destination, true, 301);
    return;
}
if (preg_match('~^/blog(?:\.html|/.*)?$~', $path) || $path === '/blog-detail.html') {
    header('Location: https://sysarcinfomatix.com/blog/', true, 301);
    return;
}
if ($path === '/') {
    $path = '/index.html';
}
$file = realpath($root . $path);
if (!$file && is_file($root . $normalized . '.html')) {
    $file = realpath($root . $normalized . '.html');
}
if (!$file || !str_starts_with($file, $root . DIRECTORY_SEPARATOR) || !is_file($file)) {
    http_response_code(404);
    echo 'Not found';
    return;
}
if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'php') {
    http_response_code(404);
    echo 'Not found';
    return;
}
$mime = ['html'=>'text/html; charset=utf-8', 'css'=>'text/css', 'js'=>'application/javascript',
         'svg'=>'image/svg+xml', 'png'=>'image/png', 'jpg'=>'image/jpeg', 'jpeg'=>'image/jpeg',
         'gif'=>'image/gif', 'webp'=>'image/webp', 'ico'=>'image/x-icon', 'woff'=>'font/woff',
         'woff2'=>'font/woff2', 'ttf'=>'font/ttf', 'mp4'=>'video/mp4', 'pdf'=>'application/pdf'];
$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
header('Content-Type: ' . ($mime[$ext] ?? 'application/octet-stream'));
readfile($file);
