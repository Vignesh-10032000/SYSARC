/**
 * blog-engine.js
 * Headless WordPress blog engine for SysArc Infomatix
 * Pure vanilla JavaScript (ES6+), zero build tools, zero external dependencies.
 * 1:1 Parity with https://sysarcinfomatix.com/
 *
 * FEATURES:
 * 1. Embeds all 49 existing blogs from WordPress with full content, images, & exact authors.
 * 2. 1:1 2-column .post-grid and .post-card layout on blog.html matching the official site.
 * 3. 5-page pagination with "Older Posts →" and "← Newer Posts" buttons with URL sync (?page=X).
 * 4. In-site article reader (blog-detail.html) with full prose, subheadings, tables, and quotes.
 * 5. Instant 0ms cache-first rendering + silent background revalidation for future posts.
 */

(function () {
  'use strict';

  // --- Configuration ---
  const CONFIG = {
    localDataPath: 'data/blog-posts.json?v=20261111_v7',
    wpApiUrl:
      'https://sysarcinfomatix.com/wp-json/wp/v2/posts?_embed&per_page=100&orderby=date&order=desc',
    storageKey: 'sysarc_blog_cache_v7',
    fallbackImage: 'images/blog_section_img1.jpg',
    postsPerPage: 10,
    homePostCount: 3,
  };

  // --- Pagination & State ---
  let currentPage = 0; // 0-indexed (page 0 = Page 1)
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

  const KNOWN_AUTHORS = {
    "rbi-locker-rules-locker-management-system": "sysarcinfomatix",
    "why-api-integration-is-critical-for-lending-systems": "sysarcinfomatix",
    "fintech-reshaping-gold-loan-process": "sysarcinfomatix",
    "gold-loan-processing-time": "sysarcinfomatix",
    "traditional-vs-digital-lending": "sysarcinfomatix",
    "best-gold-loan-software-for-banks-nbfcs": "sysarcinfomatix",
    "top-7-gold-loan-software-challenges-solved": "Vinothkumar BASKAR",
    "uli-simplifying-lending-empowering-growth": "sysarcinfomatix",
    "vanakkam-subhecchao-namaste-the-language-paradigm-in-indias-financial-inclusion-journey": "Lakshmi",
    "ocen-and-digital-lending-a-revolution-waiting-on-the-anvil": "Raghavi",
    "indias-neobanks": "Raghavi",
    "millennials-and-finance": "Raghavi",
    "the-api-ecosystem": "Raghu SA",
    "together-is-better-when-banks-meet-fintechs": "Raghavi",
    "data-privacy-in-the-financial-sector": "Raghavi",
    "transforming-digital-lending-through-apis": "Raghu SA",
    "role-of-ai-in-lending": "Raghavi",
    "is-cryptolending-the-future": "Raghavi",
    "account-aggregators-not-quite-there-yet": "Raghu SA",
    "the-rise-of-embedded-finance": "Raghu SA",
    "banking-licenses-story-of-india": "sysarcinfomatix",
    "tech-companies-and-the-money-foray": "Raghavi",
    "the-upi-revolution": "Raghavi",
    "looking-into-loan-restructuring": "Raghavi",
    "central-banks-and-covid-19-part-2": "Raghavi",
    "central-banks-vs-covid-19-part-1": "Raghavi",
    "blended-finance-and-the-post-covid-economy-part-2": "Raghavi",
    "blended-finance-and-the-post-covid-economy-part-1": "Raghavi",
    "why-banks-must-warm-up-to-apis": "Raghu SA",
    "the-importance-of-ui-ux-in-the-lending-sector": "Raghavi",
    "digitization-of-the-banking-and-lending-sector-in-a-post-covid-world": "Raghavi",
    "will-the-ai-explain-itself": "Raghu SA",
    "decentralized-finance-and-the-banking-industry": "Raghavi",
    "banking-today-and-tomorrow": "Raghavi",
    "supply-chain-risks-in-banking": "Raghu SA",
    "agro-lending-and-covid": "Raghavi",
    "significant-lending-trends-to-look-for-post-covid": "Raghavi",
    "the-world-of-apis": "Raghu SA",
    "how-digital-lending-is-scaling-up-to-the-pandemic": "Raghu SA",
    "use-of-apis-across-various-industries": "Raghavi",
    "how-fintechs-are-rewriting-underwriting": "Raghu SA",
    "digital-lending-101": "Sadhana",
    "digital-mortgage-lending": "Raghu SA",
    "rbi-takes-the-digital-route-with-video-kyc": "Sadhana",
    "is-digital-lending-the-game-changer-in-the-financial-block": "Sadhana",
    "prioritizing-customer-centricity-for-a-better-marketing-sales-strategy": "Sadhana",
    "how-tech-innovations-reshape-banking-in-india-2": "sysarcinfomatix",
    "3-marketing-driven-strategies-retail-banks-can-adopt-to-enhance-their-value-chain-2": "sysarcinfomatix",
    "how-a-credit-card-processing-system-works-2": "sysarcinfomatix"
};

  // --- Utility: Get post author ---
  function getAuthor(post) {
    const knownAuthor = KNOWN_AUTHORS[getSlug(post)];
    if (typeof knownAuthor === 'string') return knownAuthor;

    // Raw WordPress posts store a numeric author ID; cached posts may store a name.
    const cachedName = typeof post.author === 'string' ? post.author.trim() : '';
    if (cachedName && cachedName !== 'sysarcinfomatix') return cachedName;

    const embeddedName = post._embedded?.author?.[0]?.name;
    return (typeof embeddedName === 'string' && embeddedName.trim()) || 'sysarcinfomatix';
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

  // --- Core Page Link Map for Rewriting WP URLs ---
  const CORE_PAGE_MAP = {
    '/': 'index.html',
    '/about-us/': 'company.html',
    '/about-us': 'company.html',
    '/company/': 'company.html',
    '/company': 'company.html',
    '/contact-us/': 'contact-us.html',
    '/contact-us': 'contact-us.html',
    '/careers/': 'careers.html',
    '/careers': 'careers.html',
    '/management-team/': 'management-team.html',
    '/management-team': 'management-team.html',
    '/case-studies/': 'case-studies.html',
    '/case-studies': 'case-studies.html',
    '/blog/': 'https://sysarcinfomatix.com/blog/',
    '/blog': 'https://sysarcinfomatix.com/blog/',
    '/lendperfect-suite/': 'lendperfect-suite.html',
    '/lendperfect-suite': 'lendperfect-suite.html',
    '/lendperfect-loan-origination-software/': 'lendperfect-loan-origination-software.html',
    '/lendperfect-loan-origination-software': 'lendperfect-loan-origination-software.html',
    '/lendperfect-los-agri/': 'lendperfect-los-agri.html',
    '/lendperfect-los-agri': 'lendperfect-los-agri.html',
    '/lendperfect-los-retail/': 'lendperfect-los-retail.html',
    '/lendperfect-los-retail': 'lendperfect-los-retail.html',
    '/lendperfect-los-msme/': 'lendperfect-los-msme.html',
    '/lendperfect-los-msme': 'lendperfect-los-msme.html',
    '/loan-management-system/': 'loan-management-system.html',
    '/loan-management-system': 'loan-management-system.html',
    '/fundperfect/': 'fundperfect.html',
    '/fundperfect': 'fundperfect.html',
    '/isoperfect/': 'isoperfect.html',
    '/isoperfect': 'isoperfect.html',
    '/safe/': 'safe.html',
    '/safe': 'safe.html',
    '/papl/': 'papl.html',
    '/papl': 'papl.html',
    '/online-solution/': 'online-solution.html',
    '/online-solution': 'online-solution.html',
    '/mobile-and-tab-solutions/': 'mobile-and-tab-solutions.html',
    '/mobile-and-tab-solutions': 'mobile-and-tab-solutions.html',
    '/npa-and-credit-monitoring/': 'npa-and-credit-monitoring.html',
    '/npa-and-credit-monitoring': 'npa-and-credit-monitoring.html',
    '/connectperfect/': 'https://connectperfect.io/',
    '/connectperfect': 'https://connectperfect.io/'
  };

  function sanitizeInternalLinks(html) {
    if (!html) return '';
    return html.replace(/href=["'](https?:\/\/sysarcinfomatix\.com[^\s"']*)["']/gi, function (match, fullUrl) {
      try {
        const u = new URL(fullUrl);
        const path = u.pathname;
        if (CORE_PAGE_MAP[path]) return `href="${CORE_PAGE_MAP[path]}"`;
        const pathNoSlash = path.replace(/\/+$/, '');
        if (CORE_PAGE_MAP[pathNoSlash]) return `href="${CORE_PAGE_MAP[pathNoSlash]}"`;
        if (path.includes('/category/')) {
          return `href="https://sysarcinfomatix.com${path}"`;
        }
        if (path.includes('/tag/')) {
          return `href="https://sysarcinfomatix.com${path}"`;
        }
        const slug = pathNoSlash.replace(/^\/+/, '');
        if (slug) {
          return `href="https://sysarcinfomatix.com/${encodeURIComponent(slug)}/"`;
        }
      } catch (e) {}
      return match;
    });
  }

  // --- Utility: Get content HTML string ---
  function getContent(post) {
    let raw = '';
    if (post.content && typeof post.content === 'object') {
      raw = post.content.rendered || '';
    } else if (typeof post.content === 'string') {
      raw = post.content;
    }
    return sanitizeInternalLinks(raw);
  }

  // --- Utility: Read URL query param ---
  function getQueryParam(name) {
    const params = new URLSearchParams(window.location.search);
    return params.get(name);
  }

  // --- Helper: HTML Escape ---
  function escapeHTML(str) {
    if (typeof str !== 'string') return '';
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
        if (!featuredImg) featuredImg = CONFIG.fallbackImage;

        let catName = 'Banking Trends';
        let catSlug = 'banking-trends';
        try {
          const cat = p._embedded['wp:term'][0][0];
          if (cat) {
            catName = cat.name;
            catSlug = cat.slug;
          }
        } catch (_) {}

        let authorName = KNOWN_AUTHORS[p.slug] || 'sysarcinfomatix';
        try {
          const a = p._embedded['author'][0];
          if (a && a.name) authorName = a.name;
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
          author: authorName,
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
        total_posts: cleanPosts.length,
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
      if (!featuredImg) featuredImg = CONFIG.fallbackImage;

      let catName = 'Banking Trends';
      let catSlug = 'banking-trends';
      try {
        const cat = p._embedded['wp:term'][0][0];
        if (cat) {
          catName = cat.name;
          catSlug = cat.slug;
        }
      } catch (_) {}

      let authorName = 'sysarcinfomatix';
      try {
        const a = p._embedded['author'][0];
        if (a && a.name) authorName = a.name;
      } catch (_) {}

      return {
        id: p.id,
        slug: p.slug,
        title: p.title ? p.title.rendered : '',
        excerpt: (p.excerpt && p.excerpt.rendered ? p.excerpt.rendered : '')
          .replace(/<[^>]+>/g, '')
          .trim(),
        date: p.date,
        author: authorName,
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
      const author = getAuthor(post);
      const date = formatDate(post.date);
      const detailUrl = `https://sysarcinfomatix.com/${encodeURIComponent(slug)}/`;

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
                By ${escapeHTML(author)}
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

    // Read page from URL (?page=2, 3...)
    const pageParam = parseInt(getQueryParam('page'), 10);
    const totalPages = Math.ceil(allPosts.length / CONFIG.postsPerPage);
    if (!isNaN(pageParam) && pageParam >= 1 && pageParam <= totalPages) {
      currentPage = pageParam - 1;
    } else {
      currentPage = 0;
    }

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
      const author = getAuthor(post);
      const date = formatDate(post.date);
      const detailUrl = `https://sysarcinfomatix.com/${encodeURIComponent(slug)}/`;

      const card = document.createElement('div');
      card.className = 'post-card';
      card.setAttribute('data-aos', 'fade-up');

      card.innerHTML = `
        <a href="${detailUrl}" class="post-thumbnail">
          <img width="768" height="514" src="${image}" alt="${escapeHTML(title)}" loading="lazy" onerror="this.src='${CONFIG.fallbackImage}'">
        </a>
        <div class="post-meta">
          <span class="author">
            <svg width="14px" height="14px" viewBox="0 0 24 24" fill="none" stroke="#6b7280" style="vertical-align:middle;margin-right:2px;"><path d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="#6b7280" stroke-width="2"/></svg>
            By ${escapeHTML(author)}
          </span>
          <span class="date">
            <i class="bi bi-calendar3"></i> ${date}
          </span>
        </div>
        <h5 class="post-title">
          <a href="${detailUrl}">${escapeHTML(title)}</a>
        </h5>
      `;

      fragment.appendChild(card);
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

    const hasPrev = currentPage > 0;
    const hasNext = currentPage < totalPages - 1;

    const prevPageNum = currentPage;
    const nextPageNum = currentPage + 2;
    const prevUrl = prevPageNum <= 1 ? 'blog.html' : `blog.html?page=${prevPageNum}`;
    const nextUrl = `blog.html?page=${nextPageNum}`;

    paginationContainer.innerHTML = `
      <div class="fl-post-navigation" data-aos="fade-up">
        <nav class="fl-archive-nav clearfix" role="navigation">
          <div class="fl-archive-nav-prev">
            ${
              hasPrev
                ? `<a href="${prevUrl}" class="btn-archive-prev" role="button" aria-label="Newer Posts">&laquo; Newer Posts</a>`
                : ''
            }
          </div>
          <div class="fl-archive-nav-next">
            ${
              hasNext
                ? `<a href="${nextUrl}" class="btn-archive-next" role="button" aria-label="Older Posts">Older Posts &raquo;</a>`
                : ''
            }
          </div>
        </nav>
      </div>
    `;

    const newerBtn = paginationContainer.querySelector('.btn-archive-prev');
    const olderBtn = paginationContainer.querySelector('.btn-archive-next');

    if (newerBtn) {
      newerBtn.addEventListener('click', function (e) {
        e.preventDefault();
        if (currentPage > 0) {
          currentPage--;
          updateUrlAndPage();
        }
      });
    }

    if (olderBtn) {
      olderBtn.addEventListener('click', function (e) {
        e.preventDefault();
        if (currentPage < totalPages - 1) {
          currentPage++;
          updateUrlAndPage();
        }
      });
    }
  }

  function updateUrlAndPage() {
    const pageNum = currentPage + 1;
    const newUrl = pageNum === 1 ? 'blog.html' : `blog.html?page=${pageNum}`;
    try {
      history.pushState({ page: currentPage }, '', newUrl);
    } catch (_) {}
    renderListingPage();
    renderPagination();
    scrollToGrid();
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
          <a href="https://sysarcinfomatix.com/blog/" class="btn btn-primary mt-2">View All Posts</a>
        </div>
      `;
      return;
    }

    // A. Check if post is in loaded list (all 49 posts)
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
          <a href="https://sysarcinfomatix.com/blog/" class="btn btn-primary mt-2">View All Posts</a>
        </div>
      `;
      return;
    }

    const title = getTitle(post);
    const image = getFeaturedImage(post);
    const author = getAuthor(post);
    const date = formatDate(post.date);
    const category = getCategoryLabel(post);
    const categorySlug = encodeURIComponent((category || '').toLowerCase().replace(/\s+/g, '-'));
    const contentHTML = getContent(post);

    // Update document title and breadcrumb
    document.title = `${title} | SysArc Infomatix`;
    const bc = document.getElementById('breadcrumb-title');
    if (bc) {
      bc.textContent = title.length > 55 ? title.substring(0, 52) + '...' : title;
    }

    container.innerHTML = `
      <!-- 1. Hero Banner Row (2 cols) matching official Beaver Builder theme -->
      <div class="blog-hero blog-details">
        <div class="container">
          <div class="fl-post">
            <div class="row align-items-center">
              <div class="col-lg-6">
                <header class="fl-post-header" role="banner" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
                  <div class="post-meta" data-aos="fade-up" data-aos-delay="0" data-aos-duration="1000">
                    <span class="author">By ${escapeHTML(author)}</span>
                    <span class="line"></span>
                    <span class="date">${date}</span>
                  </div>
                  <h1 class="fl-post-title" itemprop="headline" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
                    ${escapeHTML(title)}
                  </h1>
                  <div class="fl-post-meta fl-post-meta-bottom">
                    <div class="fl-post-cats-tags">
                      Posted in <a href="blog.html?category=${categorySlug}" rel="category tag">${escapeHTML(category)}</a>
                    </div>
                  </div>
                </header>
              </div>

              <div class="col-lg-6 blogDetailImgOrder" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
                <div class="fl-post-image-beside-wrap">
                  <div class="fl-post-image-beside p-0">
                    <div class="fl-post-thumb">
                      <img src="${image}" class="attachment-large size-large wp-post-image" alt="${escapeHTML(title)}" onerror="this.src='${CONFIG.fallbackImage}'" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. Main Article Content & Sidebar matching official 8-col / 4-col grid -->
      <div class="container blog_container">
        <div class="row">
          <!-- 8-column Article Reader -->
          <div class="fl-content fl-content-left col-md-8 col-md-12 col-lg-8">
            <div class="fl-post-content clearfix" itemprop="text">
              ${contentHTML}
            </div>
          </div>

          <!-- 4-column Official Sidebar -->
          <div class="fl-sidebar fl-sidebar-right fl-sidebar-display-desktop col-lg-4" itemscope="itemscope" itemtype="https://schema.org/WPSideBar">
            <!-- Widget 1: Official Subscribe Form -->
            <aside id="wp_subscribe-3" class="fl-widget wp_subscribe">
              <div id="wp-subscribe" class="wp-subscribe-wrap wp-subscribe wp-subscribe-1">
                <h4 class="title">Subscribe to our Blog</h4>
                <p class="text">Subscribe to our mailing list and get interesting stuff and updates to your email inbox.</p>
                <form action="#" method="post" class="wp-subscribe-form wp-subscribe-mailchimp" id="wp-subscribe-form-1" onsubmit="return false;">
                  <input class="regular-text name-field" type="text" name="name" placeholder="Enter your name here" title="Enter your name here" required>
                  <input class="regular-text email-field" type="email" name="email" placeholder="Enter your email here" title="Enter your email here" required>
                  <div class="wps-consent-wrapper">
                    <label for="consent-field">
                      <input class="consent-field" id="consent-field" type="checkbox" name="consent" required>
                      I consent to my submitted data being collected via this form*
                    </label>
                  </div>
                  <input class="submit" type="submit" name="submit" value="Sign Up Now">
                </form>
                <p class="footer-text">we respect your privacy and take protecting it seriously</p>
              </div>
            </aside>

            <!-- Widget 2: Official Tag Cloud -->
            <aside id="tag_cloud-2" class="fl-widget widget_tag_cloud">
              <h4 class="fl-widget-title">Tags</h4>
              <div class="tagcloud" data-role="tag-cloud"></div>
            </aside>
          </div>
        </div>
      </div>
    `;

    // Populate sidebar tag cloud
    renderTagCloud(data);
  }

  // --- Handle browser back/forward buttons for pagination ---
  window.addEventListener('popstate', function () {
    if (document.getElementById('blog-posts-grid')) {
      const pageParam = parseInt(getQueryParam('page'), 10);
      const totalPages = Math.ceil(allPosts.length / CONFIG.postsPerPage);
      if (!isNaN(pageParam) && pageParam >= 1 && pageParam <= totalPages) {
        currentPage = pageParam - 1;
      } else {
        currentPage = 0;
      }
      renderListingPage();
      renderPagination();
    }
  });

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
        liveData.posts.length !== posts.length ||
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
