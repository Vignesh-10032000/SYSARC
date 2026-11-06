/**
 * blog-engine.js
 * Headless WordPress blog engine for SysArc Infomatix
 * Pure vanilla JavaScript (ES6+), zero build tools, zero external dependencies.
 * 1:1 Parity with https://sysarcinfomatix.com/
 *
 * ARCHITECTURE:
 * 1. Cache-First (0ms Instant Paint): Loads pre-bundled data/blog-posts.json or localStorage.
 * 2. Background Revalidation (Auto-Sync): Silently checks live WordPress REST API in background.
 *    Any future posts published in WordPress automatically appear without touching code.
 * 3. On-Demand Single Post Fetch: If a new post is accessed directly by URL before local cache
 *    updates, it queries the live WP REST API dynamically by slug.
 */

(function () {
  'use strict';

  // --- Configuration ---
  const CONFIG = {
    localDataPath: 'data/blog-posts.json',
    wpApiUrl:
      'https://sysarcinfomatix.com/wp-json/wp/v2/posts?_embed&per_page=10&orderby=date&order=desc',
    storageKey: 'sysarc_blog_cache',
    fallbackImage: 'images/blog_section_img1.jpg',
    postsPerPage: 10,
    homePostCount: 3,
  };

  // --- Pagination & State ---
  let currentPage = 0;
  let allPosts = [];

  // --- Utility: Format ISO date to "Month DD, YYYY" ---
  function formatDate(isoString) {
    if (!isoString) return '';
    const date = new Date(isoString);
    if (isNaN(date.getTime())) return '';
    return date.toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'long',
      day: 'numeric',
    });
  }

  // --- Utility: Get featured image URL ---
  function getFeaturedImage(post) {
    if (post.featured_image) return post.featured_image;
    try {
      const media =
        post._embedded &&
        post._embedded['wp:featuredmedia'] &&
        post._embedded['wp:featuredmedia'][0];
      if (media && media.source_url) return media.source_url;
    } catch (_) {}
    if (post.featured_image_url) return post.featured_image_url;
    return CONFIG.fallbackImage;
  }

  // --- Utility: Get category label ---
  function getCategoryLabel(post) {
    if (post.category) return post.category;
    try {
      const terms = post._embedded && post._embedded['wp:term'];
      if (terms && terms.length > 0) {
        const categories = terms[0];
        if (categories && categories.length > 0) return categories[0].name;
      }
    } catch (_) {}
    return 'Banking Trends';
  }

  // --- Utility: Get post slug safely ---
  function getSlug(post) {
    return post.slug || String(post.id || '');
  }

  // --- Utility: Decode HTML entities from WP titles ---
  function decodeEntities(str) {
    if (!str) return '';
    const txt = document.createElement('textarea');
    txt.innerHTML = str;
    return txt.value;
  }

  // --- Utility: Get title string ---
  function getTitle(post) {
    if (post.title && typeof post.title === 'object') {
      return decodeEntities(post.title.rendered || '');
    }
    if (typeof post.title === 'string') return decodeEntities(post.title);
    return 'Untitled';
  }

  // --- Utility: Get content HTML string ---
  function getContent(post) {
    if (post.content && typeof post.content === 'object') {
      return post.content.rendered || '';
    }
    if (typeof post.content === 'string') return post.content;
    return '';
  }

  // --- Utility: Read URL query param ---
  function getQueryParam(name) {
    const params = new URLSearchParams(window.location.search);
    return params.get(name);
  }

  // --- Helper: HTML Escape ---
  function escapeHTML(str) {
    if (!str) return '';
    return str
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  // --- 1. Initial Data Loading: Cache-First (0ms Latency) ---
  async function loadInitialData() {
    // A. Check localStorage first (has previous background updates)
    try {
      const stored = localStorage.getItem(CONFIG.storageKey);
      if (stored) {
        const parsed = JSON.parse(stored);
        if (parsed && Array.isArray(parsed.posts) && parsed.posts.length > 0) {
          return parsed;
        }
      }
    } catch (_) {}

    // B. Fall back to bundled data/blog-posts.json
    try {
      const response = await fetch(CONFIG.localDataPath);
      if (response.ok) {
        const data = await response.json();
        if (Array.isArray(data)) return { posts: data, tags: [] };
        if (data.posts) return data;
        return { posts: data, tags: [] };
      }
    } catch (_) {}

    return { posts: [], tags: [] };
  }

  // --- 2. Live Background Revalidation from WordPress REST API ---
  async function fetchLiveFromWordPress() {
    try {
      const response = await fetch(CONFIG.wpApiUrl);
      if (!response.ok) return null;
      const wpPosts = await response.json();

      const tagSet = new Map();
      const cleanPosts = wpPosts.map((p) => {
        let featuredImg = '';
        try {
          featuredImg = p._embedded['wp:featuredmedia'][0].source_url;
        } catch (_) {}

        let catName = 'Banking Trends';
        let catSlug = 'banking-trends';
        try {
          const cat = p._embedded['wp:term'][0][0];
          if (cat) {
            catName = cat.name;
            catSlug = cat.slug;
          }
        } catch (_) {}

        try {
          const terms = p._embedded['wp:term'];
          if (terms && terms.length > 1) {
            terms[1].forEach((tag) => {
              if (tag && tag.id && tag.name) {
                tagSet.set(tag.id, {
                  id: tag.id,
                  name: tag.name,
                  slug: tag.slug,
                  count: 1,
                });
              }
            });
          }
        } catch (_) {}

        const rawExcerpt = (p.excerpt && p.excerpt.rendered ? p.excerpt.rendered : '')
          .replace(/<[^>]+>/g, '')
          .trim();

        return {
          id: p.id,
          slug: p.slug,
          title: p.title ? p.title.rendered : '',
          excerpt: rawExcerpt,
          date: p.date,
          author: 'sysarcinfomatix',
          category: catName,
          category_slug: catSlug,
          featured_image: featuredImg,
          link: p.link,
          content: p.content ? p.content.rendered : '',
        };
      });

      const result = {
        posts: cleanPosts,
        tags: Array.from(tagSet.values()),
        synced_at: new Date().toISOString(),
      };

      // Persist the freshest live posts to localStorage
      try {
        localStorage.setItem(CONFIG.storageKey, JSON.stringify(result));
      } catch (_) {}

      return result;
    } catch (err) {
      console.warn('[blog-engine] Background sync error:', err);
      return null;
    }
  }

  // --- 3. Live On-Demand Single Post Fetch by Slug ---
  async function fetchLiveSinglePost(slug) {
    try {
      const url = `https://sysarcinfomatix.com/wp-json/wp/v2/posts?slug=${encodeURIComponent(slug)}&_embed`;
      const response = await fetch(url);
      if (!response.ok) return null;
      const posts = await response.json();
      if (!posts || posts.length === 0) return null;

      const p = posts[0];
      let featuredImg = '';
      try {
        featuredImg = p._embedded['wp:featuredmedia'][0].source_url;
      } catch (_) {}

      let catName = 'Banking Trends';
      let catSlug = 'banking-trends';
      try {
        const cat = p._embedded['wp:term'][0][0];
        if (cat) {
          catName = cat.name;
          catSlug = cat.slug;
        }
      } catch (_) {}

      return {
        id: p.id,
        slug: p.slug,
        title: p.title ? p.title.rendered : '',
        excerpt: (p.excerpt && p.excerpt.rendered ? p.excerpt.rendered : '')
          .replace(/<[^>]+>/g, '')
          .trim(),
        date: p.date,
        author: 'sysarcinfomatix',
        category: catName,
        category_slug: catSlug,
        featured_image: featuredImg,
        link: p.link,
        content: p.content ? p.content.rendered : '',
      };
    } catch (err) {
      console.warn('[blog-engine] Fetch single post error:', err);
      return null;
    }
  }

  // --- 4. Homepage Blog Cards (index.html) ---
  function renderHomeBlogCards(posts, count) {
    const container = document.getElementById('blog-cards-container');
    if (!container) return;

    let row = container.querySelector('.row');
    if (!row) {
      row = document.createElement('div');
      row.className = 'row g-4';
      container.appendChild(row);
    }

    const slice = posts.slice(0, count || CONFIG.homePostCount);
    const fragment = document.createDocumentFragment();

    slice.forEach((post) => {
      const slug = getSlug(post);
      const title = getTitle(post);
      const image = getFeaturedImage(post);
      const date = formatDate(post.date);
      const detailUrl = `blog-detail.html?slug=${encodeURIComponent(slug)}`;

      const col = document.createElement('div');
      col.className = 'col-sm-6 col-md-6 col-lg-4 col-xl-4 fl-post-grid-post';

      col.innerHTML = `
        <div class="blog-card h-100">
          <div class="fl-post-grid-image">
            <a href="${detailUrl}" title="${escapeHTML(title)}">
              <img src="${image}" alt="${escapeHTML(title)}" loading="lazy" style="aspect-ratio:16/9;object-fit:cover;width:100%;height:220px;" onerror="this.src='${CONFIG.fallbackImage}'">
            </a>
          </div>
          <div class="blog-meta fl-post-grid-text">
            <div class="d-flex align-items-center gap-2 mb-2 fl-post-grid-meta">
              <span class="tag fl-post-grid-author">
                <svg width="15px" height="15px" viewBox="0 0 24 24" fill="none"><path d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="#6b7280" stroke-width="2"/></svg>
                By sysarcinfomatix
              </span>
              <span class="fl-sep text-muted" style="font-size:0.75rem;">|</span>
              <span class="date fl-post-grid-date"><i class="bi bi-calendar3"></i> ${date}</span>
            </div>
            <h5 class="fl-post-grid-title mb-2">
              <a href="${detailUrl}" title="${escapeHTML(title)}">${escapeHTML(title)}</a>
            </h5>
            <div class="fl-post-grid-content mt-2">
              <a href="${detailUrl}" class="fl-post-grid-more" title="${escapeHTML(title)}">Learn More &rarr;</a>
            </div>
          </div>
        </div>
      `;

      fragment.appendChild(col);
    });

    row.innerHTML = '';
    row.appendChild(fragment);
  }

  // --- 5. Blog Listing Page (blog.html) ---
  function renderBlogListing(posts) {
    const grid = document.getElementById('blog-posts-grid');
    if (!grid) return;

    // Optional tag filtering
    const tagFilter = getQueryParam('tag');
    if (tagFilter) {
      allPosts = posts.filter((p) => {
        const contentStr = (p.content && typeof p.content === 'object' ? p.content.rendered : p.content) || '';
        const titleStr = getTitle(p);
        const catStr = getCategoryLabel(p);
        const search = tagFilter.toLowerCase().replace(/-/g, ' ');
        return (
          titleStr.toLowerCase().includes(search) ||
          catStr.toLowerCase().includes(search) ||
          contentStr.toLowerCase().includes(search)
        );
      });
      if (allPosts.length === 0) allPosts = posts;
    } else {
      allPosts = posts;
    }

    currentPage = 0;
    renderListingPage();
    renderPagination();
  }

  function renderListingPage() {
    const grid = document.getElementById('blog-posts-grid');
    if (!grid) return;

    const start = currentPage * CONFIG.postsPerPage;
    const slice = allPosts.slice(start, start + CONFIG.postsPerPage);

    const fragment = document.createDocumentFragment();

    slice.forEach((post) => {
      const slug = getSlug(post);
      const title = getTitle(post);
      const image = getFeaturedImage(post);
      const date = formatDate(post.date);
      const detailUrl = `blog-detail.html?slug=${encodeURIComponent(slug)}`;

      const li = document.createElement('li');
      li.className = 'fl-post-grid-post';

      li.innerHTML = `
        <a href="${detailUrl}">
          <div class="blog_section_image fl-post-grid-image">
            <img src="${image}" alt="${escapeHTML(title)}" loading="lazy" style="aspect-ratio:16/9;object-fit:cover;" onerror="this.src='${CONFIG.fallbackImage}'">
            <span class="fl-post-grid-author">
              <svg width="15px" height="15px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#6b7280"><g stroke-width="0"></g><g stroke-linecap="round" stroke-linejoin="round"></g><g><path d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="#6b7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></g></svg>
              By sysarcinfomatix
            </span>
          </div>
          <div class="blog_section_content fl-post-grid-text">
            <div class="blog_section_content_date fl-post-grid-date">
              <span></span>
              ${date}
            </div>
            <h3 class="fl-post-grid-title">${escapeHTML(title)}</h3>
          </div>
        </a>
      `;

      fragment.appendChild(li);
    });

    grid.innerHTML = '';
    grid.appendChild(fragment);
  }

  function renderPagination() {
    const paginationContainer = document.getElementById('blog-pagination');
    if (!paginationContainer) return;

    const totalPages = Math.ceil(allPosts.length / CONFIG.postsPerPage);
    if (totalPages <= 1) {
      paginationContainer.innerHTML = '';
      return;
    }

    paginationContainer.innerHTML = `
      <div class="fl-post-navigation my-4">
        <nav class="fl-archive-nav blog-pagination-nav clearfix" role="navigation">
          <div class="fl-archive-nav-prev">
            <button type="button" class="btn-newer-posts" style="${currentPage === 0 ? 'display:none;' : ''}">&laquo; Newer Posts</button>
          </div>
          <div class="fl-archive-nav-next">
            <button type="button" class="btn-older-posts" style="${currentPage >= totalPages - 1 ? 'display:none;' : ''}">Older Posts &raquo;</button>
          </div>
        </nav>
      </div>
    `;

    const newerBtn = paginationContainer.querySelector('.btn-newer-posts');
    const olderBtn = paginationContainer.querySelector('.btn-older-posts');

    if (newerBtn) {
      newerBtn.addEventListener('click', function () {
        if (currentPage > 0) {
          currentPage--;
          renderListingPage();
          renderPagination();
          scrollToGrid();
        }
      });
    }

    if (olderBtn) {
      olderBtn.addEventListener('click', function () {
        if (currentPage < totalPages - 1) {
          currentPage++;
          renderListingPage();
          renderPagination();
          scrollToGrid();
        }
      });
    }
  }

  function scrollToGrid() {
    const grid = document.getElementById('blog-posts-grid');
    if (grid) {
      grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  // --- 6. Tag Cloud Renderer (Sidebars) ---
  function renderTagCloud(data) {
    const tags = data && data.tags && data.tags.length > 0 ? data.tags : [
      { name: 'Banking', slug: 'banking' },
      { name: 'API', slug: 'api' },
      { name: 'AI', slug: 'ai' },
      { name: 'BFSI', slug: 'bfsi' },
      { name: 'Gold Loan', slug: 'gold-loan' },
      { name: 'Lending', slug: 'lending' },
      { name: 'Fintech', slug: 'fintech' },
      { name: 'Compliance', slug: 'compliance' },
      { name: 'Digital', slug: 'digital' }
    ];

    const tagCloudContainers = document.querySelectorAll('[data-role="tag-cloud"]');
    tagCloudContainers.forEach((container) => {
      container.innerHTML = '';
      tags.forEach((tag) => {
        const a = document.createElement('a');
        a.href = `blog.html?tag=${encodeURIComponent(tag.slug || tag.name.toLowerCase().replace(/\\s+/g, '-'))}`;
        a.className = 'tag-cloud-link';
        a.textContent = tag.name;
        container.appendChild(a);
      });
    });
  }

  // --- 7. Single Post Article Reader (blog-detail.html) ---
  async function renderBlogDetail(posts, data) {
    const container = document.getElementById('blog-detail-content');
    if (!container) return;

    const rawSlug = getQueryParam('slug');
    if (!rawSlug) {
      container.innerHTML = `
        <div class="text-center py-5">
          <h3>No article specified</h3>
          <p class="text-muted">Please select an article from our blog.</p>
          <a href="blog.html" class="btn btn-primary mt-2">View All Posts</a>
        </div>
      `;
      return;
    }

    // A. Check if post is in current cached list
    let post = posts.find((p) => getSlug(p) === rawSlug);

    // B. If not in cache (e.g. newly published on WordPress), fetch live from WordPress API
    if (!post) {
      container.innerHTML = `
        <div class="blog-detail-loading text-center py-5">
          <div style="display:inline-block;width:36px;height:36px;border:4px solid #e0e0e0;border-top-color:#0E456E;border-radius:50%;animation:spin 0.8s linear infinite;"></div>
          <p class="text-muted mt-3">Fetching article directly from WordPress&hellip;</p>
        </div>
      `;
      post = await fetchLiveSinglePost(rawSlug);
    }

    if (!post) {
      container.innerHTML = `
        <div class="text-center py-5">
          <h3>Article Not Found</h3>
          <p class="text-muted">The requested article could not be located on the blog.</p>
          <a href="blog.html" class="btn btn-primary mt-2">View All Posts</a>
        </div>
      `;
      return;
    }

    const title = getTitle(post);
    const image = getFeaturedImage(post);
    const date = formatDate(post.date);
    const category = getCategoryLabel(post);
    const contentHTML = getContent(post);

    // Update document title and breadcrumb
    document.title = `${title} | SysArc Infomatix`;
    const bc = document.getElementById('breadcrumb-title');
    if (bc) {
      bc.textContent = title.length > 55 ? title.substring(0, 52) + '...' : title;
    }

    container.innerHTML = `
      <!-- Hero Split Header (2 cols) -->
      <div class="row align-items-center mb-5 blog-detail-hero">
        <div class="col-lg-7 col-md-12">
          <header class="fl-post-header">
            <div class="blog-detail-meta mb-2">
              <span class="author font-weight-bold">By sysarcinfomatix</span>
              <span class="mx-2 text-muted">&mdash;</span>
              <span class="date">${date}</span>
            </div>
            <h1 class="fl-post-title blog-detail-title mb-3">${escapeHTML(title)}</h1>
            <span class="blog-detail-category badge">${escapeHTML(category)}</span>
          </header>
        </div>
        <div class="col-lg-5 col-md-12 mt-4 mt-lg-0">
          <div class="fl-post-image text-center">
            <img src="${image}" class="blog-detail-featured-img img-fluid" alt="${escapeHTML(title)}" onerror="this.src='${CONFIG.fallbackImage}'">
          </div>
        </div>
      </div>

      <!-- Article Reader (8 cols) + Sticky Sidebar (4 cols) -->
      <div class="row">
        <!-- 8-column Reader -->
        <div class="col-lg-8 col-md-12">
          <article class="blog-detail-body fl-post-content fl-post-content-beside clearfix">
            ${contentHTML}
          </article>
        </div>

        <!-- 4-column Sidebar -->
        <div class="col-lg-4 col-md-12 mt-5 mt-lg-0">
          <div class="blog-detail-sidebar fl-sidebar fl-sidebar-right">
            <!-- Widget 1: Tag Cloud -->
            <aside id="tag_cloud-2" class="fl-widget widget_tag_cloud mb-4">
              <h4 class="fl-widget-title">Tags</h4>
              <div class="tagcloud" data-role="tag-cloud"></div>
            </aside>

            <!-- Widget 2: Subscribe -->
            <aside id="wp_subscribe-3" class="fl-widget wp_subscribe">
              <div id="wp-subscribe" class="wp-subscribe-wrap wp-subscribe wp-subscribe-1 post_subscribe">
                <h4 class="title">Subscribe to our Blog</h4>
                <p class="text">Subscribe to our mailing list and get interesting stuff and updates to your email inbox.</p>
                <form onsubmit="return false;" class="wp-subscribe-form" id="wp-subscribe-form-detail">
                  <div class="form-group mb-2">
                    <input class="form-control regular-text name-field" type="text" name="name" placeholder="Enter your name here" required>
                  </div>
                  <div class="form-group mb-2">
                    <input class="form-control regular-text email-field" type="email" name="email" placeholder="Enter your email here" required>
                  </div>
                  <div class="form-group mb-2">
                    <div class="form-check-flex d-flex align-items-center gap-2">
                      <input type="checkbox" id="gdpr-detail" required>
                      <label for="gdpr-detail" style="font-size:0.75rem;margin:0;">I consent to my submitted data being collected via this form*</label>
                    </div>
                  </div>
                  <div>
                    <button class="btn btn-primary btn-post_subscribe" type="submit">Sign Up</button>
                  </div>
                  <p style="font-size:0.75rem;color:#888;margin-top:8px;">We respect your privacy and take protecting it seriously.</p>
                </form>
              </div>
            </aside>
          </div>
        </div>
      </div>
    `;

    // Populate sidebar tag cloud
    renderTagCloud(data);
  }

  // --- Bootstrap: Auto-detect page on DOMContentLoaded & Revalidate ---
  document.addEventListener('DOMContentLoaded', async function () {
    // 1. Initial Instant Render (0ms from Cache)
    let data = await loadInitialData();
    let posts = data.posts || [];

    if (document.getElementById('blog-cards-container')) {
      renderHomeBlogCards(posts, CONFIG.homePostCount);
    }

    if (document.getElementById('blog-posts-grid')) {
      renderBlogListing(posts);
      renderTagCloud(data);
    }

    if (document.getElementById('blog-detail-content')) {
      renderBlogDetail(posts, data);
    }

    // 2. Seamless Background Revalidation from Live WordPress REST API
    // Automatically detects newly published WordPress posts in real time
    fetchLiveFromWordPress().then((liveData) => {
      if (!liveData || !liveData.posts || liveData.posts.length === 0) return;

      const hasNewPosts =
        posts.length === 0 ||
        liveData.posts[0].id !== posts[0].id ||
        liveData.posts[0].date !== posts[0].date;

      if (hasNewPosts) {
        if (document.getElementById('blog-cards-container')) {
          renderHomeBlogCards(liveData.posts, CONFIG.homePostCount);
        }
        if (document.getElementById('blog-posts-grid')) {
          renderBlogListing(liveData.posts);
          renderTagCloud(liveData);
        }
      }
    });
  });
})();
