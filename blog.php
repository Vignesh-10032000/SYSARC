<?php
$root = __DIR__;

// 1. Load newly published admin blogs
$adminPosts = [];
$adminFile = $root . '/data/admin-blogs.json';
if (is_file($adminFile)) {
    $decoded = json_decode((string) file_get_contents($adminFile), true);
    if (is_array($decoded)) {
        foreach ($decoded as $p) {
            if (($p['status'] ?? '') !== 'published') {
                continue;
            }
            $adminPosts[] = [
                'slug' => (string) ($p['slug'] ?? ''),
                'title' => (string) ($p['blogHeading'] ?? 'Untitled'),
                'summary' => (string) ($p['blogSummary'] ?? ''),
                'category' => (string) ($p['category'] ?? 'Banking Trends'),
                'date' => substr((string) ($p['updatedAt'] ?? ''), 0, 10),
                'image' => (string) ($p['coverImageUrl'] ?? ($p['coverImageData'] ?? '')),
                'alt' => (string) ($p['imageAltTag'] ?? $p['blogHeading'] ?? ''),
                'isNew' => true,
            ];
        }
    }
}

// 2. Load existing full-fledged WordPress blog posts from data/blog-posts.json
$wpPosts = [];
$wpFile = $root . '/data/blog-posts.json';
if (is_file($wpFile)) {
    $wpData = json_decode((string) file_get_contents($wpFile), true);
    foreach (($wpData['posts'] ?? []) as $p) {
        if (($p['status'] ?? '') !== 'publish') {
            continue;
        }
        $catName = 'Banking Trends';
        if (!empty($p['_embedded']['wp:term'][0][0]['name'])) {
            $catName = html_entity_decode((string) $p['_embedded']['wp:term'][0][0]['name'], ENT_QUOTES, 'UTF-8');
        }
        $imgUrl = '';
        if (!empty($p['_embedded']['wp:featuredmedia'][0]['source_url'])) {
            $imgUrl = (string) $p['_embedded']['wp:featuredmedia'][0]['source_url'];
        }
        $excerpt = trim(strip_tags(html_entity_decode((string) ($p['excerpt']['rendered'] ?? ''), ENT_QUOTES, 'UTF-8')));
        if (strlen($excerpt) > 155) {
            $excerpt = substr($excerpt, 0, 152) . '...';
        }
        $wpPosts[] = [
            'slug' => (string) ($p['slug'] ?? ''),
            'title' => html_entity_decode((string) ($p['title']['rendered'] ?? 'Untitled'), ENT_QUOTES, 'UTF-8'),
            'summary' => $excerpt,
            'category' => $catName,
            'date' => substr((string) ($p['date'] ?? ''), 0, 10),
            'image' => $imgUrl,
            'alt' => html_entity_decode((string) ($p['title']['rendered'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'isNew' => false,
        ];
    }
}

$allPosts = array_merge($adminPosts, $wpPosts);
$categories = array_values(array_unique(array_filter(array_map(static fn($x) => $x['category'], $allPosts))));
sort($categories);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blog | SysArc Infomatix - Digital Lending Insights</title>
  <meta name="description" content="Explore insights on digital lending, loan origination, NPA management, gold loans, and fintech APIs from SysArc Infomatix." />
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
      max-width: 1240px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      flex-wrap: wrap;
    }
    .site-nav {
      display: flex;
      align-items: center;
      gap: 22px;
      flex-wrap: wrap;
    }
    .site-nav a {
      color: #1a2540;
      font-size: 14px;
      font-weight: 500;
    }
    .site-nav a:hover, .site-nav a.active {
      color: #5e1d46;
      font-weight: 600;
    }
    .blog-hero {
      background: linear-gradient(90deg, rgb(15, 61, 104) 0%, rgb(91, 38, 76) 100%);
      color: #ffffff;
      padding: 52px 28px;
      text-align: center;
    }
    .blog-hero h1 {
      margin: 0 0 10px;
      font-size: 34px;
      font-weight: 700;
    }
    .blog-hero p {
      margin: 0 auto;
      max-width: 680px;
      color: rgba(255, 255, 255, 0.9);
      font-size: 15px;
    }
    .blog-container {
      max-width: 1240px;
      margin: 0 auto;
      padding: 32px 28px 64px;
    }
    .blog-filter-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 28px;
      flex-wrap: wrap;
    }
    .cat-pills {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }
    .cat-pill {
      padding: 6px 14px;
      border-radius: 999px;
      border: 1px solid #d5dce6;
      background: #ffffff;
      color: #3B4A5C;
      font-family: var(--sysarc-font);
      font-size: 12.5px;
      font-weight: 500;
      cursor: pointer;
    }
    .cat-pill.active, .cat-pill:hover {
      background: #0E456E;
      border-color: #0E456E;
      color: #ffffff;
    }
    .blog-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 24px;
    }
    .blog-post-card {
      background: #ffffff;
      border: 1px solid #e5e9f2;
      border-radius: 10px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      box-shadow: 0 4px 16px rgba(13, 27, 62, 0.04);
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .blog-post-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 28px rgba(13, 27, 62, 0.1);
    }
    .blog-card-thumb {
      width: 100%;
      height: 190px;
      object-fit: cover;
      background: linear-gradient(135deg, rgba(15, 61, 104, 0.12), rgba(91, 38, 76, 0.12));
      display: block;
    }
    .blog-card-content {
      padding: 18px 20px 20px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }
    .blog-card-meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 10px;
      font-size: 11.5px;
      color: #6b7a99;
    }
    .blog-cat-badge {
      background: #fae1f1;
      color: #5e1d46;
      border: 1px solid #c47caa;
      padding: 2px 10px;
      border-radius: 999px;
      font-weight: 600;
      font-size: 11px;
    }
    .blog-card-title {
      margin: 0 0 10px;
      font-size: 16.5px;
      font-weight: 700;
      color: #1a2540;
      line-height: 1.38;
    }
    .blog-card-summary {
      margin: 0 0 16px;
      font-size: 13px;
      color: #3B4A5C;
      line-height: 1.55;
      flex: 1;
    }
    .blog-read-more {
      font-size: 13px;
      font-weight: 600;
      color: #0E456E;
    }
    .blog-read-more:hover {
      color: #5e1d46;
    }
    .site-footer {
      background: #0d1b3e;
      color: rgba(255, 255, 255, 0.8);
      text-align: center;
      padding: 24px;
      font-size: 13px;
    }
    @media (max-width: 960px) {
      .blog-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
      .blog-grid { grid-template-columns: 1fr; }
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
        <a href="/case-studies.html">Case Studies</a>
        <a href="/blog.php" class="active">Blog</a>
        <a href="/contact-us.html" class="btn btn-primary btn-pill" style="height:36px;padding:0 18px;font-size:13px;">Let's Connect</a>
      </nav>
    </div>
  </header>

  <section class="blog-hero">
    <h1>SysArc Infomatix Blog</h1>
    <p>Insights on Digital Lending, Loan Origination, Credit Monitoring, Gold Loans &amp; Banking Transformation</p>
  </section>

  <main class="blog-container">
    <div class="blog-filter-bar">
      <div class="cat-pills" id="catPills">
        <button type="button" class="cat-pill active" data-cat="all">All (<?php echo count($allPosts); ?>)</button>
        <?php foreach ($categories as $cat): ?>
          <button type="button" class="cat-pill" data-cat="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>
          </button>
        <?php endforeach; ?>
      </div>
      <input type="search" id="blogSearchInput" class="form-control" style="max-width:280px;" placeholder="Search articles..." />
    </div>

    <div class="blog-grid" id="blogGrid">
      <?php foreach ($allPosts as $post): ?>
        <article class="blog-post-card" data-cat="<?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?>" data-title="<?php echo htmlspecialchars(strtolower($post['title'] . ' ' . $post['summary']), ENT_QUOTES, 'UTF-8'); ?>">
          <?php if ($post['image'] !== ''): ?>
            <a href="/blog-detail.php?slug=<?php echo urlencode($post['slug']); ?>">
              <img class="blog-card-thumb" src="<?php echo htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($post['alt'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" />
            </a>
          <?php else: ?>
            <a href="/blog-detail.php?slug=<?php echo urlencode($post['slug']); ?>" class="blog-card-thumb"></a>
          <?php endif; ?>
          <div class="blog-card-content">
            <div class="blog-card-meta">
              <span class="blog-cat-badge"><?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></span>
              <span><?php echo htmlspecialchars($post['date'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <h2 class="blog-card-title">
              <a href="/blog-detail.php?slug=<?php echo urlencode($post['slug']); ?>" style="color:inherit;">
                <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>
              </a>
            </h2>
            <p class="blog-card-summary"><?php echo htmlspecialchars($post['summary'], ENT_QUOTES, 'UTF-8'); ?></p>
            <a class="blog-read-more" href="/blog-detail.php?slug=<?php echo urlencode($post['slug']); ?>">Read Article &#8594;</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </main>

  <footer class="site-footer">
    &copy; <?php echo date('Y'); ?> SysArc Infomatix Pvt. Ltd. All rights reserved.
  </footer>

  <script>
    (function () {
      const cards = Array.from(document.querySelectorAll('.blog-post-card'));
      const searchEl = document.getElementById('blogSearchInput');
      let activeCat = 'all';

      function applyFilter() {
        const q = searchEl.value.trim().toLowerCase();
        cards.forEach((c) => {
          const catOk = activeCat === 'all' || c.dataset.cat === activeCat;
          const qOk = !q || c.dataset.title.includes(q);
          c.style.display = catOk && qOk ? 'flex' : 'none';
        });
      }

      document.querySelectorAll('.cat-pill').forEach((btn) => {
        btn.addEventListener('click', function () {
          document.querySelectorAll('.cat-pill').forEach((b) => b.classList.remove('active'));
          this.classList.add('active');
          activeCat = this.dataset.cat;
          applyFilter();
        });
      });

      searchEl.addEventListener('input', applyFilter);
    })();
  </script>
</body>
</html>
