/**
 * blog-engine.js
 * Headless WordPress blog engine for SysArc Infomatix
 * Vanilla JS, no frameworks, no build tools required.
 */

(function () {
  'use strict';

  // ─── Configuration ────────────────────────────────────────────────────────
  const CONFIG = {
    localDataPath: 'data/blog-posts.json',
    wpApiUrl:
      'https://sysarcinfomatix.com/wp-json/wp/v2/posts?_embed&per_page=10&orderby=date&order=desc',
    fallbackImage: 'images/blog_section_img1.jpg',
    postsPerPage: 10,
    homePostCount: 3,
  };

  // ─── Pagination state ─────────────────────────────────────────────────────
  let currentPage = 0; // 0-indexed pages
  let allPosts = [];

  // ─── Utility: format ISO date to "Month DD, YYYY" ─────────────────────────
  function formatDate(isoString) {
    if (!isoString) return '';
    const date = new Date(isoString);
    if (isNaN(date.getTime())) return '';
    return date.toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'long',
      day: '2-digit',
    });
  }

  // ─── Utility: get featured image URL ─────────────────────────────────────
  function getFeaturedImage(post) {
    try {
      const media = post._embedded &&
        post._embedded['wp:featuredmedia'] &&
        post._embedded['wp:featuredmedia'][0];
      if (media && media.source_url) return media.source_url;
    } catch (_) {}
    // Fallback: check featured_image (from local JSON cache)
    if (post.featured_image) return post.featured_image;
    if (post.featured_image_url) return post.featured_image_url;
    return CONFIG.fallbackImage;
  }

  // ─── Utility: get post category label ────────────────────────────────────
  function getCategoryLabel(post) {
    try {
      const terms = post._embedded && post._embedded['wp:term'];
      if (terms && terms.length > 0) {
        const categories = terms[0];
        if (categories && categories.length > 0) return categories[0].name;
      }
    } catch (_) {}
    if (post.category) return post.category;
    return 'General';
  }

  // ─── Utility: get post slug safely ───────────────────────────────────────
  function getSlug(post) {
    return post.slug || String(post.id || '');
  }

  // ─── Utility: decode HTML entities from WP titles ────────────────────────
  function decodeEntities(str) {
    if (!str) return '';
    const txt = document.createElement('textarea');
    txt.innerHTML = str;
    return txt.value;
  }

  // ─── Utility: get title string ───────────────────────────────────────────
  function getTitle(post) {
    if (post.title && typeof post.title === 'object') {
      return decodeEntities(post.title.rendered || '');
    }
    if (typeof post.title === 'string') return decodeEntities(post.title);
    return 'Untitled';
  }

  // ─── Utility: get content HTML string ────────────────────────────────────
  function getContent(post) {
    if (post.content && typeof post.content === 'object') {
      return post.content.rendered || '';
    }
    if (typeof post.content === 'string') return post.content;
    return '';
  }

  // ─── Utility: read URL query param ───────────────────────────────────────
  function getQueryParam(name) {
    const params = new URLSearchParams(window.location.search);
    return params.get(name);
  }

  // ─── Data loading: cache-first ────────────────────────────────────────────
  async function loadPosts() {
    // 1. Try local JSON first (fast)
    try {
      const response = await fetch(CONFIG.localDataPath);
      if (response.ok) {
        const data = await response.json();
        // Local JSON may be { posts: [...], tags: [...] } or just an array
        if (Array.isArray(data)) return { posts: data, tags: [] };
        if (data.posts) return data;
        return { posts: data, tags: [] };
      }
    } catch (_) {
      // Local file not available, fall through
    }

    // 2. Fall back to live WP REST API
    const response = await fetch(CONFIG.wpApiUrl);
    if (!response.ok) throw new Error('Failed to fetch posts from WP REST API');
    const posts = await response.json();

    // Extract tags from embedded terms
    const tagSet = new Map();
    posts.forEach((post) => {
      try {
        const terms = post._embedded && post._embedded['wp:term'];
        if (terms && terms.length > 1) {
          terms[1].forEach((tag) => {
            if (tag && tag.id && tag.name) {
              tagSet.set(tag.id, { id: tag.id, name: tag.name, slug: tag.slug });
            }
          });
        }
      } catch (_) {}
    });

    return { posts, tags: Array.from(tagSet.values()) };
  }

  // ─── Renderer: Homepage blog cards ───────────────────────────────────────
  function renderHomeBlogCards(posts, count) {
    const container = document.getElementById('blog-cards-container');
    if (!container) return;

    // Find or create .row.g-4 inside the container
    let row = container.querySelector('.row.g-4');
    if (!row) {
      row = document.createElement('div');
      row.className = 'row g-4';
      container.appendChild(row);
    }

    const slice = posts.slice(0, count);
    const fragment = document.createDocumentFragment();

    slice.forEach((post) => {
      const slug = getSlug(post);
      const title = getTitle(post);
      const image = getFeaturedImage(post);
      const date = formatDate(post.date);
      const detailUrl = `blog-detail.html?slug=${encodeURIComponent(slug)}`;

      const col = document.createElement('div');
      col.className = 'col-sm-6 col-md-6 col-lg-4 col-xl-4';

      // Outer anchor
      const outerLink = document.createElement('a');
      outerLink.href = detailUrl;

      // Card
      const card = document.createElement('div');
      card.className = 'blog-card';

      // Image
      const img = document.createElement('img');
      img.src = image;
      img.alt = title;
      img.loading = 'lazy';
      img.onerror = function () { this.src = CONFIG.fallbackImage; };

      // Meta container
      const meta = document.createElement('div');
      meta.className = 'blog-meta';

      // d-flex row for author + date
      const flexRow = document.createElement('div');
      flexRow.className = 'd-flex align-items-center gap-3 mb-1';

      const authorSpan = document.createElement('span');
      authorSpan.className = 'tag';
      authorSpan.innerHTML =
        '<svg width="15px" height="15px" viewBox="0 0 24 24" fill="none">' +
        '<path d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21' +
        'M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086' +
        ' 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="#6b7280" stroke-width="2"/>' +
        '</svg> By sysarcinfomatix';

      const dateSpan = document.createElement('span');
      dateSpan.className = 'date';
      const calIcon = document.createElement('i');
      calIcon.className = 'bi bi-calendar3';
      dateSpan.appendChild(calIcon);
      dateSpan.append(' ' + date);

      flexRow.appendChild(authorSpan);
      flexRow.appendChild(dateSpan);

      const h6 = document.createElement('h6');
      h6.textContent = title;

      const learnMore = document.createElement('a');
      learnMore.href = detailUrl;
      learnMore.textContent = 'Learn More →';

      meta.appendChild(flexRow);
      meta.appendChild(h6);
      meta.appendChild(learnMore);

      card.appendChild(img);
      card.appendChild(meta);
      outerLink.appendChild(card);
      col.appendChild(outerLink);
      fragment.appendChild(col);
    });

    row.innerHTML = '';
    row.appendChild(fragment);
  }

  // ─── Renderer: Blog listing page ─────────────────────────────────────────
  function renderBlogListing(posts) {
    const grid = document.getElementById('blog-posts-grid');
    if (!grid) return;

    allPosts = posts;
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

    const fragment = document.createDocumentFragment();

    slice.forEach((post) => {
      const slug = getSlug(post);
      const title = getTitle(post);
      const image = getFeaturedImage(post);
      const date = formatDate(post.date);
      const detailUrl = `blog-detail.html?slug=${encodeURIComponent(slug)}`;

      const li = document.createElement('li');

      const anchor = document.createElement('a');
      anchor.href = detailUrl;

      // Image section
      const imgWrapper = document.createElement('div');
      imgWrapper.className = 'blog_section_image';

      const img = document.createElement('img');
      img.src = image;
      img.alt = title;
      img.loading = 'lazy';
      img.onerror = function () { this.src = CONFIG.fallbackImage; };

      const authorSpan = document.createElement('span');
      authorSpan.innerHTML =
        '<svg width="15px" height="15px" viewBox="0 0 24 24" fill="none"' +
        ' xmlns="http://www.w3.org/2000/svg" stroke="#6b7280">' +
        '<g id="SVGRepo_bgCarrier" stroke-width="0"></g>' +
        '<g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>' +
        '<g id="SVGRepo_iconCarrier">' +
        '<path d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21' +
        'M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086' +
        ' 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z"' +
        ' stroke="#6b7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' +
        '</path></g></svg> By sysarcinfomatix';

      imgWrapper.appendChild(img);
      imgWrapper.appendChild(authorSpan);

      // Content section
      const contentDiv = document.createElement('div');
      contentDiv.className = 'blog_section_content';

      const dateDiv = document.createElement('div');
      dateDiv.className = 'blog_section_content_date';

      const dateIconSpan = document.createElement('span');
      dateDiv.appendChild(dateIconSpan);
      dateDiv.append(date);

      const h3 = document.createElement('h3');
      h3.textContent = title;

      contentDiv.appendChild(dateDiv);
      contentDiv.appendChild(h3);

      anchor.appendChild(imgWrapper);
      anchor.appendChild(contentDiv);
      li.appendChild(anchor);
      fragment.appendChild(li);
    });

    grid.innerHTML = '';
    grid.appendChild(fragment);
  }

  function renderPagination() {
    const paginationContainer = document.getElementById('blog-pagination');
    if (!paginationContainer) return;

    const totalPages = Math.ceil(allPosts.length / CONFIG.postsPerPage);

    const nav = document.createElement('nav');
    nav.className = 'blog-pagination-nav';

    const newerBtn = document.createElement('button');
    newerBtn.className = 'btn-newer-posts';
    newerBtn.textContent = '« Newer Posts';

    const olderBtn = document.createElement('button');
    olderBtn.className = 'btn-older-posts';
    olderBtn.textContent = 'Older Posts »';

    // Newer = previous page (lower index = more recent)
    newerBtn.addEventListener('click', function () {
      if (currentPage > 0) {
        currentPage--;
        renderListingPage();
        updatePaginationVisibility(nav, totalPages);
        scrollToGrid();
      }
    });

    // Older = next page (higher index = older posts)
    olderBtn.addEventListener('click', function () {
      if (currentPage < totalPages - 1) {
        currentPage++;
        renderListingPage();
        updatePaginationVisibility(nav, totalPages);
        scrollToGrid();
      }
    });

    nav.appendChild(newerBtn);
    nav.appendChild(olderBtn);
    paginationContainer.innerHTML = '';
    paginationContainer.appendChild(nav);

    updatePaginationVisibility(nav, totalPages);
  }

  function updatePaginationVisibility(nav, totalPages) {
    const newerBtn = nav.querySelector('.btn-newer-posts');
    const olderBtn = nav.querySelector('.btn-older-posts');
    if (!newerBtn || !olderBtn) return;

    // Hide "Newer Posts" on first page
    newerBtn.style.display = currentPage === 0 ? 'none' : '';
    // Hide "Older Posts" on last page
    olderBtn.style.display = currentPage >= totalPages - 1 ? 'none' : '';
  }

  function scrollToGrid() {
    const grid = document.getElementById('blog-posts-grid');
    if (grid) {
      grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  // ─── Renderer: Tag cloud ──────────────────────────────────────────────────
  function renderTagCloud(data, extraTarget) {
    const tags = (data && data.tags) ? data.tags : [];

    function buildTagCloudHTML(tags) {
      const wrapper = document.createElement('div');

      const tagCloud = document.createElement('div');
      tagCloud.className = 'tagcloud mb-4';

      const h4Tags = document.createElement('h4');
      h4Tags.textContent = 'Tags';
      tagCloud.appendChild(h4Tags);

      const ul = document.createElement('ul');
      tags.forEach(function (tag) {
        const name = tag.name || tag;
        const slug = tag.slug || (typeof tag === 'string' ? tag.toLowerCase().replace(/\s+/g, '-') : '');
        const li = document.createElement('li');
        const a = document.createElement('a');
        a.href = `blog.html?tag=${encodeURIComponent(slug)}`;
        a.textContent = name;
        li.appendChild(a);
        ul.appendChild(li);
      });
      tagCloud.appendChild(ul);
      wrapper.appendChild(tagCloud);

      // Subscribe form
      const subscribeDiv = document.createElement('div');
      subscribeDiv.className = 'post_subscribe';

      const h4Sub = document.createElement('h4');
      h4Sub.textContent = 'Subscribe to our Blog';

      const pSub = document.createElement('p');
      pSub.textContent =
        'Subscribe to our mailing list and get interesting stuff and updates to your email inbox.';

      const form = document.createElement('form');
      form.onsubmit = function () { return false; };

      // Name field
      const nameGroup = document.createElement('div');
      nameGroup.className = 'form-group';
      const nameInput = document.createElement('input');
      nameInput.type = 'text';
      nameInput.className = 'form-control';
      nameInput.placeholder = 'Enter your name here';
      nameGroup.appendChild(nameInput);

      // Email field
      const emailGroup = document.createElement('div');
      emailGroup.className = 'form-group';
      const emailInput = document.createElement('input');
      emailInput.type = 'email';
      emailInput.className = 'form-control';
      emailInput.placeholder = 'Enter your email here';
      emailGroup.appendChild(emailInput);

      // GDPR checkbox
      const gdprGroup = document.createElement('div');
      gdprGroup.className = 'form-group';
      const checkFlex = document.createElement('div');
      checkFlex.className = 'form-check-flex';
      const checkbox = document.createElement('input');
      checkbox.type = 'checkbox';
      checkbox.id = 'gdpr-consent';
      const label = document.createElement('label');
      label.htmlFor = 'gdpr-consent';
      label.textContent = 'I consent to my submitted data being collected via this form*';
      checkFlex.appendChild(checkbox);
      checkFlex.appendChild(label);
      gdprGroup.appendChild(checkFlex);

      // Submit button
      const btnGroup = document.createElement('div');
      const submitBtn = document.createElement('button');
      submitBtn.className = 'btn btn-primary btn-post_subscribe';
      submitBtn.type = 'submit';
      submitBtn.textContent = 'Sign Up';
      btnGroup.appendChild(submitBtn);

      // Privacy note
      const privacyNote = document.createElement('p');
      privacyNote.className = 'mt-2';
      privacyNote.style.fontSize = '0.75rem';
      privacyNote.style.color = '#888';
      privacyNote.textContent = 'We respect your privacy and take protecting it seriously.';

      form.appendChild(nameGroup);
      form.appendChild(emailGroup);
      form.appendChild(gdprGroup);
      form.appendChild(btnGroup);
      form.appendChild(privacyNote);

      subscribeDiv.appendChild(h4Sub);
      subscribeDiv.appendChild(pSub);
      subscribeDiv.appendChild(form);
      wrapper.appendChild(subscribeDiv);

      return wrapper;
    }

    // Render into [data-role="tag-cloud"] elements
    const tagCloudEls = document.querySelectorAll('[data-role="tag-cloud"]');
    tagCloudEls.forEach(function (el) {
      el.innerHTML = '';
      el.appendChild(buildTagCloudHTML(tags));
    });

    // Also render into an extra target (e.g. #blog-detail-sidebar)
    if (extraTarget) {
      const target = typeof extraTarget === 'string'
        ? document.getElementById(extraTarget.replace(/^#/, ''))
        : extraTarget;
      if (target) {
        target.innerHTML = '';
        target.appendChild(buildTagCloudHTML(tags));
      }
    }
  }

  // ─── Renderer: Blog detail page ───────────────────────────────────────────
  function renderBlogDetail(posts, data) {
    const container = document.getElementById('blog-detail-content');
    if (!container) return;

    // Slug is only used as a lookup key — never injected as HTML
    const rawSlug = getQueryParam('slug');
    if (!rawSlug) {
      container.textContent = 'No post specified.';
      return;
    }

    // Look up post by slug (safe key comparison only)
    const post = posts.find(function (p) { return getSlug(p) === rawSlug; });

    if (!post) {
      container.textContent = 'Post not found.';
      return;
    }

    const title = getTitle(post);
    const image = getFeaturedImage(post);
    const date = formatDate(post.date);
    const category = getCategoryLabel(post);
    // Content from trusted WordPress source — rendered as HTML
    const contentHTML = getContent(post);

    // Update page title
    document.title = title + ' | SysArc Infomatix';

    // ── Hero row ──
    const heroRow = document.createElement('div');
    heroRow.className = 'blog-detail-hero row align-items-center mb-5';

    const heroTextCol = document.createElement('div');
    heroTextCol.className = 'col-md-7';

    const metaDiv = document.createElement('div');
    metaDiv.className = 'blog-detail-meta mb-2';
    metaDiv.innerHTML = 'By sysarcinfomatix &mdash; ' + date;

    const h1 = document.createElement('h1');
    h1.className = 'blog-detail-title';
    h1.textContent = title;

    const categoryBadge = document.createElement('span');
    categoryBadge.className = 'blog-detail-category badge';
    categoryBadge.textContent = category;

    heroTextCol.appendChild(metaDiv);
    heroTextCol.appendChild(h1);
    heroTextCol.appendChild(categoryBadge);

    const heroImgCol = document.createElement('div');
    heroImgCol.className = 'col-md-5';

    const featuredImg = document.createElement('img');
    featuredImg.src = image;
    featuredImg.className = 'blog-detail-featured-img';
    featuredImg.alt = title;
    featuredImg.onerror = function () { this.src = CONFIG.fallbackImage; };

    heroImgCol.appendChild(featuredImg);
    heroRow.appendChild(heroTextCol);
    heroRow.appendChild(heroImgCol);

    // ── Content row ──
    const contentRow = document.createElement('div');
    contentRow.className = 'row';

    const bodyCol = document.createElement('div');
    bodyCol.className = 'col-lg-8 col-md-12';

    const bodyDiv = document.createElement('div');
    bodyDiv.className = 'blog-detail-body fl-post-content-beside';
    // Content is from trusted WP source — safe to set as innerHTML
    bodyDiv.innerHTML = contentHTML;

    bodyCol.appendChild(bodyDiv);

    const sidebarCol = document.createElement('div');
    sidebarCol.className = 'col-lg-4 col-md-12';

    const sidebarDiv = document.createElement('div');
    sidebarDiv.className = 'blog-detail-sidebar';
    sidebarDiv.id = 'blog-detail-sidebar';

    sidebarCol.appendChild(sidebarDiv);
    contentRow.appendChild(bodyCol);
    contentRow.appendChild(sidebarCol);

    container.innerHTML = '';
    container.appendChild(heroRow);
    container.appendChild(contentRow);

    // Render tag cloud into sidebar
    renderTagCloud(data, 'blog-detail-sidebar');
  }

  // ─── Bootstrap: auto-detect page and initialize ───────────────────────────
  document.addEventListener('DOMContentLoaded', async function () {
    let data = { posts: [], tags: [] };

    try {
      data = await loadPosts();
    } catch (err) {
      console.error('[blog-engine] Failed to load posts:', err);
    }

    const posts = data.posts || [];

    if (document.getElementById('blog-cards-container')) {
      renderHomeBlogCards(posts, CONFIG.homePostCount);
      // Also render tag cloud into any [data-role="tag-cloud"] on homepage
      renderTagCloud(data);
    } else if (document.getElementById('blog-posts-grid')) {
      renderBlogListing(posts);
      renderTagCloud(data);
    } else if (document.getElementById('blog-detail-content')) {
      renderBlogDetail(posts, data);
    }
  });
})();
