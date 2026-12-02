<?php
$root = __DIR__;
$slug = trim((string) ($_GET['slug'] ?? ''));

$post = null;

// 1. Check newly published admin blogs first
$adminFile = $root . '/data/admin-blogs.json';
if ($slug !== '' && is_file($adminFile)) {
    $decoded = json_decode((string) file_get_contents($adminFile), true);
    if (is_array($decoded)) {
        foreach ($decoded as $p) {
            if (($p['slug'] ?? '') === $slug && ($p['status'] ?? '') === 'published') {
                $post = [
                    'title' => (string) ($p['blogHeading'] ?? 'Untitled'),
                    'pageTitle' => (string) ($p['pageTitle'] ?? $p['blogHeading'] ?? 'SysArc Blog'),
                    'metaDescription' => (string) ($p['metaDescription'] ?? $p['blogSummary'] ?? ''),
                    'metaKeyword' => (string) ($p['metaKeyword'] ?? ''),
                    'blogSchema' => (string) ($p['blogSchema'] ?? ''),
                    'category' => (string) ($p['category'] ?? 'Banking Trends'),
                    'date' => substr((string) ($p['updatedAt'] ?? ''), 0, 10),
                    'author' => (string) ($p['author'] ?? 'SysArc Infomatix'),
                    'image' => (string) ($p['coverImageUrl'] ?? ($p['coverImageData'] ?? '')),
                    'imageAlt' => (string) ($p['imageAltTag'] ?? $p['blogHeading'] ?? ''),
                    'imageTitle' => (string) ($p['imageTitle'] ?? $p['blogHeading'] ?? ''),
                    'content' => (string) ($p['contentHtml'] ?? ''),
                ];
                break;
            }
        }
    }
}

// 2. Fall back to existing WordPress posts in data/blog-posts.json
if ($post === null && $slug !== '') {
    $wpFile = $root . '/data/blog-posts.json';
    if (is_file($wpFile)) {
        $wpData = json_decode((string) file_get_contents($wpFile), true);
        foreach (($wpData['posts'] ?? []) as $p) {
            if (($p['slug'] ?? '') === $slug && ($p['status'] ?? '') === 'publish') {
                $catName = 'Banking Trends';
                if (!empty($p['_embedded']['wp:term'][0][0]['name'])) {
                    $catName = html_entity_decode((string) $p['_embedded']['wp:term'][0][0]['name'], ENT_QUOTES, 'UTF-8');
                }
                $imgUrl = '';
                if (!empty($p['_embedded']['wp:featuredmedia'][0]['source_url'])) {
                    $imgUrl = (string) $p['_embedded']['wp:featuredmedia'][0]['source_url'];
                }
                $title = html_entity_decode((string) ($p['title']['rendered'] ?? 'Untitled'), ENT_QUOTES, 'UTF-8');
                $excerpt = trim(strip_tags(html_entity_decode((string) ($p['excerpt']['rendered'] ?? ''), ENT_QUOTES, 'UTF-8')));
                $post = [
                    'title' => $title,
                    'pageTitle' => $title . ' | SysArc Infomatix',
                    'metaDescription' => $excerpt,
                    'metaKeyword' => '',
                    'blogSchema' => '',
                    'category' => $catName,
                    'date' => substr((string) ($p['date'] ?? ''), 0, 10),
                    'author' => 'SysArc Infomatix',
                    'image' => $imgUrl,
                    'imageAlt' => $title,
                    'imageTitle' => $title,
                    'content' => (string) ($p['content']['rendered'] ?? ''),
                ];
                break;
            }
        }
    }
}

if ($post === null) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($post ? $post['pageTitle'] : 'Article Not Found | SysArc Infomatix', ENT_QUOTES, 'UTF-8'); ?></title>
  <?php if ($post && $post['metaDescription'] !== ''): ?>
    <meta name="description" content="<?php echo htmlspecialchars($post['metaDescription'], ENT_QUOTES, 'UTF-8'); ?>" />
  <?php endif; ?>
  <?php if ($post && $post['metaKeyword'] !== ''): ?>
    <meta name="keywords" content="<?php echo htmlspecialchars($post['metaKeyword'], ENT_QUOTES, 'UTF-8'); ?>" />
  <?php endif; ?>
  <?php if ($post && $post['blogSchema'] !== ''): ?>
    <script type="application/ld+json"><?php echo $post['blogSchema']; ?></script>
  <?php endif; ?>
  <link rel="stylesheet" href="/admin/css/blog-admin.css" />
  <style>
    .site-header {
      background: #ffffff;
      border-bottom: 1px solid #e6ebf2;
      padding: 12px 28px;
      position: sticky;
      top: 0;
      z-index: 40;
    }
    .site-header-inner {
      max-width: 1180px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      flex-wrap: wrap;
    }
    .site-nav { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
    .site-nav a { color: #1a2540; font-size: 14px; font-weight: 500; }
    .site-nav a:hover { color: #5e1d46; }
    .article-wrap {
      max-width: 880px;
      margin: 34px auto 64px;
      padding: 0 24px;
    }
    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 600;
      color: #0E456E;
      margin-bottom: 18px;
    }
    .article-cat {
      display: inline-block;
      background: #fae1f1;
      color: #5e1d46;
      border: 1px solid #c47caa;
      padding: 3px 12px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      margin-bottom: 12px;
    }
    .article-h1 {
      margin: 0 0 12px;
      font-size: 32px;
      line-height: 1.28;
      font-weight: 700;
      color: #1a2540;
    }
    .article-meta {
      font-size: 13px;
      color: #6b7a99;
      margin-bottom: 24px;
    }
    .article-cover {
      width: 100%;
      max-height: 440px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 28px;
      box-shadow: 0 8px 24px rgba(13, 27, 62, 0.08);
    }
    .article-body {
      font-size: 15.5px;
      line-height: 1.8;
      color: #2c384a;
    }
    .article-body h2, .article-body h3 {
      color: #0E456E;
      margin-top: 28px;
      margin-bottom: 10px;
    }
    .article-body img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
    }
    .article-body table {
      width: 100%;
      border-collapse: collapse;
      margin: 18px 0;
    }
    .article-body td, .article-body th {
      border: 1px solid #d8dde8;
      padding: 10px 12px;
    }
    .article-cta {
      margin-top: 44px;
      padding: 28px;
      border-radius: 12px;
      background: linear-gradient(90deg, rgb(15, 61, 104) 0%, rgb(91, 38, 76) 100%);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      flex-wrap: wrap;
    }
    .site-footer {
      background: #0d1b3e;
      color: rgba(255, 255, 255, 0.8);
      text-align: center;
      padding: 24px;
      font-size: 13px;
    }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="site-header-inner">
      <a href="/index.html"><img src="/images/sysarcnewlogo.jpg" alt="SysArc Infomatix" style="height:40px;" /></a>
      <nav class="site-nav">
        <a href="/index.html">Home</a>
        <a href="/lendperfect-suite.html">Products</a>
        <a href="/company.html">About Us</a>
        <a href="/blog.php">Blog</a>
        <a href="/contact-us.html" class="btn btn-primary btn-pill" style="height:36px;padding:0 18px;font-size:13px;">Let's Connect</a>
      </nav>
    </div>
  </header>

  <main class="article-wrap">
    <a href="/blog.php" class="back-link">&#8592; Back to All Blogs</a>

    <?php if ($post): ?>
      <span class="article-cat"><?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></span>
      <h1 class="article-h1"><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
      <div class="article-meta">
        Published on <strong><?php echo htmlspecialchars($post['date'], ENT_QUOTES, 'UTF-8'); ?></strong> &bull;
        By <strong><?php echo htmlspecialchars($post['author'], ENT_QUOTES, 'UTF-8'); ?></strong>
      </div>

      <?php if ($post['image'] !== ''): ?>
        <img
          class="article-cover"
          src="<?php echo htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8'); ?>"
          alt="<?php echo htmlspecialchars($post['imageAlt'], ENT_QUOTES, 'UTF-8'); ?>"
          title="<?php echo htmlspecialchars($post['imageTitle'], ENT_QUOTES, 'UTF-8'); ?>"
        />
      <?php endif; ?>

      <div class="article-body">
        <?php echo $post['content']; ?>
      </div>

      <div class="article-cta">
        <div>
          <h3 style="margin:0 0 6px;font-size:20px;">Ready to Transform Your Lending Operations?</h3>
          <p style="margin:0;color:rgba(255,255,255,0.88);font-size:13.5px;">See how LENDperfect automates loan origination, underwriting, and monitoring.</p>
        </div>
        <a href="/contact-us.html" class="btn btn-pill" style="background:#ffffff;color:#5e1d46;">Request a Demo</a>
      </div>
    <?php else: ?>
      <div style="padding:48px 24px;text-align:center;border:1px solid #e5e9f2;border-radius:12px;">
        <h1 style="margin:0 0 10px;">Article Not Found</h1>
        <p style="color:#6b7a99;margin:0 0 20px;">The requested blog post could not be found.</p>
        <a href="/blog.php" class="btn btn-primary btn-pill">Browse All Blogs</a>
      </div>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    &copy; <?php echo date('Y'); ?> SysArc Infomatix Pvt. Ltd. All rights reserved.
  </footer>
</body>
</html>
