<?php
/**
 * Live Blog Post Renderer for SysArc Blog Admin Published Posts
 * Serves published articles from data/admin-blogs.json with full SEO & Schema.
 */
declare(strict_types=1);

$slug = trim((string) ($_GET['slug'] ?? ''));
$storeFile = __DIR__ . '/data/admin-blogs.json';
$post = null;

if ($slug !== '' && is_file($storeFile)) {
    $items = json_decode((string) file_get_contents($storeFile), true);
    if (is_array($items)) {
        foreach ($items as $item) {
            if (
                is_array($item)
                && ($item['status'] ?? '') === 'published'
                && ($item['slug'] ?? '') === $slug
            ) {
                $post = $item;
                break;
            }
        }
    }
}

if ($post === null) {
    http_response_code(404);
    ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Post Not Found | SysArc Infomatix</title>
  <link rel="stylesheet" href="/admin/css/blog-admin.css">
</head>
<body style="background:#f8fafc;padding:60px 20px;text-align:center;">
  <div style="max-width:520px;margin:0 auto;background:#fff;padding:40px;border-radius:12px;border:1px solid #e2e8f0;">
    <img src="/images/sysarcnewlogo.jpg" alt="SysArc Infomatix" style="height:40px;margin:0 auto 20px;">
    <h1 style="margin:0 0 10px;color:#0f172a;font-size:22px;">Blog Post Not Found</h1>
    <p style="color:#475569;margin:0 0 24px;">This article may have been unpublished or moved.</p>
    <a href="/blog.html" class="btn btn-primary btn-pill" style="text-decoration:none;">Go to SysArc Blog</a>
  </div>
</body>
</html>
    <?php
    exit;
}

$e = static function ($v): string {
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$sanitizeHtml = static function (string $html): string {
    $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html) ?? '';
    $html = preg_replace('/\son\w+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/is', '', $html) ?? '';
    return $html;
};

$title = (string) ($post['pageTitle'] ?: $post['blogHeading'] . ' | SysArc Infomatix');
$heading = (string) ($post['blogHeading'] ?? 'SysArc Blog');
$category = (string) ($post['category'] ?? 'Banking Trends');
$summary = (string) ($post['blogSummary'] ?? '');
$metaDesc = (string) ($post['metaDescription'] ?: $summary);
$metaKw = (string) ($post['metaKeyword'] ?? '');
$cover = (string) ($post['coverImageUrl'] ?? $post['coverImageData'] ?? '');
$imgAlt = (string) ($post['imageAltTag'] ?: $heading);
$imgTitle = (string) ($post['imageTitle'] ?: $heading);
$updatedAt = (string) ($post['updatedAt'] ?? '');
$displayDate = $updatedAt !== '' ? date('F j, Y', strtotime($updatedAt)) : date('F j, Y');
$author = (string) ($post['author'] ?? 'SysArc Infomatix');
$contentHtml = $sanitizeHtml((string) ($post['contentHtml'] ?? ''));

$schemaJson = trim((string) ($post['blogSchema'] ?? ''));
if ($schemaJson === '') {
    $schemaObj = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $heading,
        'description' => $metaDesc,
        'articleSection' => $category,
        'dateModified' => $updatedAt ?: gmdate('c'),
        'author' => ['@type' => 'Person', 'name' => $author],
        'publisher' => ['@type' => 'Organization', 'name' => 'SysArc Infomatix'],
    ];
    if ($cover !== '') {
        $schemaObj['image'] = $cover;
    }
    $schemaJson = json_encode($schemaObj, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo $e($title); ?></title>
  <meta name="description" content="<?php echo $e($metaDesc); ?>">
  <?php if ($metaKw !== ''): ?>
  <meta name="keywords" content="<?php echo $e($metaKw); ?>">
  <?php endif; ?>
  <meta property="og:type" content="article">
  <meta property="og:title" content="<?php echo $e($title); ?>">
  <meta property="og:description" content="<?php echo $e($metaDesc); ?>">
  <?php if ($cover !== ''): ?>
  <meta property="og:image" content="<?php echo $e($cover); ?>">
  <?php endif; ?>
  <script type="application/ld+json"><?php echo $schemaJson; ?></script>
  <style>
    :root { --navy: #0f3d68; --maroon: #5e1d46; --slate: #334155; --ink: #0f172a; --muted: #64748b; --border: #e2e8f0; }
    * { box-sizing: border-box; }
    body { margin: 0; font-family: "Segoe UI", system-ui, -apple-system, sans-serif; color: var(--ink); background: #f8fafc; line-height: 1.7; }
    .site-bar { background: #fff; border-bottom: 1px solid var(--border); padding: 14px 24px; position: sticky; top: 0; z-index: 50; }
    .site-bar-inner { max-width: 1120px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
    .site-bar img { height: 38px; display: block; }
    .site-nav { display: flex; align-items: center; gap: 20px; font-size: 14.5px; }
    .site-nav a { color: var(--slate); text-decoration: none; font-weight: 500; }
    .site-nav a:hover { color: var(--maroon); }
    .connect-pill { background: linear-gradient(90deg, #0f3d68 0%, #5b264c 100%); color: #fff !important; padding: 8px 18px; border-radius: 999px; font-size: 13.5px; }
    .hero-band { background: linear-gradient(120deg, #0a2442 0%, #0f3d68 55%, #5b264c 100%); color: #fff; padding: 48px 24px 56px; }
    .hero-inner { max-width: 860px; margin: 0 auto; }
    .cat-pill { display: inline-block; background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.3); color: #fff; font-size: 12.5px; font-weight: 600; padding: 4px 12px; border-radius: 999px; margin-bottom: 14px; }
    .hero-inner h1 { margin: 0 0 12px; font-size: clamp(26px, 3.6vw, 38px); line-height: 1.2; font-weight: 600; }
    .meta-line { font-size: 13.5px; color: #cbd5e1; }
    .article-wrap { max-width: 860px; margin: -28px auto 60px; background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 34px 36px; box-shadow: 0 10px 30px -15px rgba(15, 23, 42, 0.18); }
    .cover-img { width: 100%; max-height: 420px; object-fit: cover; border-radius: 10px; margin-bottom: 24px; }
    .summary-box { background: #f8fafc; border-left: 4px solid var(--maroon); padding: 14px 18px; border-radius: 0 8px 8px 0; color: var(--slate); font-size: 15.5px; margin-bottom: 24px; }
    .article-body h2, .article-body h3 { color: var(--navy); margin-top: 26px; margin-bottom: 10px; line-height: 1.3; }
    .article-body p { margin: 0 0 16px; color: #1e293b; font-size: 16px; }
    .article-body ul, .article-body ol { margin: 0 0 18px; padding-left: 24px; }
    .article-body blockquote { margin: 18px 0; padding: 12px 18px; border-left: 3px solid var(--navy); background: #f1f5f9; color: var(--slate); }
    .article-body img { max-width: 100%; height: auto; border-radius: 8px; }
    .article-foot { margin-top: 34px; padding-top: 20px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
    .back-link { color: var(--navy); text-decoration: none; font-weight: 600; font-size: 14px; }
    .site-footer { background: #071a31; color: #94a3b8; text-align: center; padding: 24px; font-size: 13px; }
    @media (max-width: 640px) { .article-wrap { padding: 22px 18px; margin: -20px 12px 40px; } }
  </style>
</head>
<body>
  <header class="site-bar">
    <div class="site-bar-inner">
      <a href="/index.html"><img src="/images/sysarcnewlogo.jpg" alt="SysArc Infomatix"></a>
      <nav class="site-nav">
        <a href="/index.html">Home</a>
        <a href="/blog.html">Blog</a>
        <a href="/contact-us.html" class="connect-pill">Let's Connect</a>
      </nav>
    </div>
  </header>

  <section class="hero-band">
    <div class="hero-inner">
      <span class="cat-pill"><?php echo $e($category); ?></span>
      <h1><?php echo $e($heading); ?></h1>
      <div class="meta-line">By <?php echo $e($author); ?> &bull; Updated <?php echo $e($displayDate); ?></div>
    </div>
  </section>

  <main class="article-wrap">
    <?php if ($cover !== ''): ?>
      <img class="cover-img" src="<?php echo $e($cover); ?>" alt="<?php echo $e($imgAlt); ?>" title="<?php echo $e($imgTitle); ?>">
    <?php endif; ?>

    <?php if ($summary !== ''): ?>
      <div class="summary-box"><?php echo $e($summary); ?></div>
    <?php endif; ?>

    <article class="article-body">
      <?php echo $contentHtml; ?>
    </article>

    <div class="article-foot">
      <a href="/blog.html" class="back-link">&larr; Back to All Blogs</a>
      <a href="/contact-us.html" class="connect-pill" style="text-decoration:none;">Request a Demo</a>
    </div>
  </main>

  <footer class="site-footer">
    &copy; <?php echo date('Y'); ?> SysArc Infomatix. All rights reserved.
  </footer>
</body>
</html>
