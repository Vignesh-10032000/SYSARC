'use strict';

const fs = require('fs');
const path = require('path');
const crypto = require('crypto');
const { getSessionUser } = require('./auth');

function sanitizeSlug(value) {
  const slug = String(value || '')
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9\s-]/g, '')
    .replace(/[\s-]+/g, '-')
    .replace(/^-+|-+$/g, '');
  return slug || `post-${Math.floor(Date.now() / 1000)}`;
}

function readAdminBlogs(rootDir) {
  const storeFile = path.join(rootDir, 'data', 'admin-blogs.json');
  if (!fs.existsSync(storeFile)) return [];
  try {
    const parsed = JSON.parse(fs.readFileSync(storeFile, 'utf8'));
    return Array.isArray(parsed) ? parsed : [];
  } catch (_) {
    return [];
  }
}

function writeAdminBlogs(rootDir, items) {
  const storeFile = path.join(rootDir, 'data', 'admin-blogs.json');
  fs.mkdirSync(path.dirname(storeFile), { recursive: true });
  fs.writeFileSync(storeFile, JSON.stringify(items, null, 2), 'utf8');
}

function saveCoverImage(rootDir, dataUri, slug) {
  const match = String(dataUri || '').match(
    /^data:image\/(png|jpeg|jpg|webp|gif);base64,(.+)$/is
  );
  if (!match) return null;
  const ext = match[1].toLowerCase() === 'jpeg' ? 'jpg' : match[1].toLowerCase();
  const binary = Buffer.from(match[2], 'base64');
  if (!binary.length || binary.length > 5 * 1024 * 1024) return null;

  const uploadDir = path.join(rootDir, 'uploads', 'blogs');
  fs.mkdirSync(uploadDir, { recursive: true });
  const hash = crypto.randomBytes(4).toString('hex');
  const fileName = `${slug}-${hash}.${ext}`;
  fs.writeFileSync(path.join(uploadDir, fileName), binary);
  return `/uploads/blogs/${fileName}`;
}

function decodeHtmlEntities(str) {
  return String(str || '')
    .replace(/&#(\d+);/g, (_, num) => String.fromCharCode(Number(num)))
    .replace(/&amp;/g, '&')
    .replace(/&lt;/g, '<')
    .replace(/&gt;/g, '>')
    .replace(/&quot;/g, '"')
    .replace(/&#039;/g, "'")
    .replace(/&hellip;/g, '...')
    .replace(/&nbsp;/g, ' ');
}

function stripTags(html) {
  return String(html || '').replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
}

function getAllPublicBlogs(rootDir) {
  const adminPosts = readAdminBlogs(rootDir)
    .filter((p) => p && p.status === 'published')
    .map((p) => ({
      slug: String(p.slug || ''),
      title: String(p.blogHeading || 'Untitled'),
      pageTitle: String(p.pageTitle || p.blogHeading || 'SysArc Blog'),
      summary: String(p.blogSummary || ''),
      metaDescription: String(p.metaDescription || p.blogSummary || ''),
      metaKeyword: String(p.metaKeyword || ''),
      blogSchema: String(p.blogSchema || ''),
      category: String(p.category || 'Banking Trends'),
      date: String(p.updatedAt || '').slice(0, 10),
      author: String(p.author || 'SysArc Infomatix'),
      image: String(p.coverImageUrl || p.coverImageData || ''),
      imageAlt: String(p.imageAltTag || p.blogHeading || ''),
      imageTitle: String(p.imageTitle || p.blogHeading || ''),
      content: String(p.contentHtml || ''),
      isNew: true,
    }));

  const wpFile = path.join(rootDir, 'data', 'blog-posts.json');
  const wpPosts = [];
  if (fs.existsSync(wpFile)) {
    try {
      const wpData = JSON.parse(fs.readFileSync(wpFile, 'utf8'));
      for (const p of wpData.posts || []) {
        if (!p || p.status !== 'publish') continue;
        const catName =
          (p._embedded &&
            p._embedded['wp:term'] &&
            p._embedded['wp:term'][0] &&
            p._embedded['wp:term'][0][0] &&
            decodeHtmlEntities(p._embedded['wp:term'][0][0].name)) ||
          'Banking Trends';
        const imgUrl =
          (p._embedded &&
            p._embedded['wp:featuredmedia'] &&
            p._embedded['wp:featuredmedia'][0] &&
            p._embedded['wp:featuredmedia'][0].source_url) ||
          '';
        const title = decodeHtmlEntities((p.title && p.title.rendered) || 'Untitled');
        let excerpt = stripTags(decodeHtmlEntities((p.excerpt && p.excerpt.rendered) || ''));
        if (excerpt.length > 155) excerpt = `${excerpt.slice(0, 152)}...`;
        wpPosts.push({
          slug: String(p.slug || ''),
          title,
          pageTitle: `${title} | SysArc Infomatix`,
          summary: excerpt,
          metaDescription: excerpt,
          metaKeyword: '',
          blogSchema: '',
          category: catName,
          date: String(p.date || '').slice(0, 10),
          author: 'SysArc Infomatix',
          image: String(imgUrl),
          imageAlt: title,
          imageTitle: title,
          content: String((p.content && p.content.rendered) || ''),
          isNew: false,
        });
      }
    } catch (_) {
      // ignore malformed wp snapshot
    }
  }

  return [...adminPosts, ...wpPosts];
}

function createAdminBlogsRouter(express, cfg) {
  const router = express.Router();

  router.get('/', (req, res) => {
    let blogs = readAdminBlogs(cfg.rootDir);
    if (req.query.published === '1') {
      blogs = blogs.filter((b) => b && b.status === 'published');
    }
    res.json({ success: true, blogs });
  });

  router.post('/', (req, res) => {
    const currentUser = getSessionUser(req, cfg);
    if (!currentUser) {
      return res.status(401).json({
        success: false,
        message: 'Authentication required. Please log in again.',
      });
    }

    const payload = req.body;
    if (!payload || typeof payload !== 'object' || !payload.blogHeading) {
      return res.status(422).json({ success: false, message: 'Invalid blog payload.' });
    }

    const items = readAdminBlogs(cfg.rootDir);
    let id = String(payload.id || `blog_${Date.now()}`).replace(/[^a-zA-Z0-9_-]/g, '');
    if (!id) id = `blog_${Date.now()}`;

    const slug = sanitizeSlug(payload.slug || payload.blogHeading);
    const savedPost = {
      ...payload,
      id,
      slug,
      status: payload.status === 'published' ? 'published' : 'draft',
      author: currentUser,
      updatedAt: new Date().toISOString(),
    };

    const coverData = String(savedPost.coverImageData || '');
    if (coverData.startsWith('data:image/')) {
      const savedPath = saveCoverImage(cfg.rootDir, coverData, slug);
      if (savedPath) {
        savedPost.coverImageData = savedPath;
        savedPost.coverImageUrl = savedPath;
      }
    } else if (coverData) {
      savedPost.coverImageUrl = coverData;
    }

    savedPost.liveUrl = `/blog-article.html?slug=${encodeURIComponent(slug)}`;

    const idx = items.findIndex((item) => item && item.id === id);
    if (idx >= 0) {
      items[idx] = savedPost;
    } else {
      items.unshift(savedPost);
    }

    writeAdminBlogs(cfg.rootDir, items);
    return res.json({ success: true, blog: savedPost, blogs: items });
  });

  router.delete('/', (req, res) => {
    const currentUser = getSessionUser(req, cfg);
    if (!currentUser) {
      return res.status(401).json({
        success: false,
        message: 'Authentication required. Please log in again.',
      });
    }

    const id = String(req.query.id || '');
    if (!id) {
      return res.status(422).json({ success: false, message: 'Missing blog id.' });
    }
    const items = readAdminBlogs(cfg.rootDir).filter((item) => item && item.id !== id);
    writeAdminBlogs(cfg.rootDir, items);
    return res.json({ success: true, blogs: items });
  });

  router.all('/', (_req, res) => {
    res.status(405).json({ success: false, message: 'Method not allowed.' });
  });

  return router;
}

function createPublicBlogsRouter(express, cfg) {
  const router = express.Router();

  router.get('/', (req, res) => {
    const all = getAllPublicBlogs(cfg.rootDir);
    if (req.query.slug) {
      const slug = String(req.query.slug).trim();
      const post = all.find((p) => p.slug === slug);
      if (!post) {
        return res.status(404).json({ success: false, message: 'Article not found.' });
      }
      return res.json({ success: true, post });
    }
    const summaries = all.map(({ content, ...rest }) => rest);
    return res.json({ success: true, posts: summaries });
  });

  return router;
}

module.exports = {
  sanitizeSlug,
  readAdminBlogs,
  writeAdminBlogs,
  saveCoverImage,
  getAllPublicBlogs,
  createAdminBlogsRouter,
  createPublicBlogsRouter,
};
