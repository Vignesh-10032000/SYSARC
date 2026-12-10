'use strict';

const fs = require('fs');
const path = require('path');
const express = require('express');
const { loadConfig } = require('./lib/config');
const { createAuthRouter } = require('./lib/auth');
const { createAdminBlogsRouter, createPublicBlogsRouter } = require('./lib/blogs');
const { createMailerRouter } = require('./lib/mailer');
const { createLeadsRouter } = require('./lib/leads');

function createApp(overrides = {}) {
  const cfg = { ...loadConfig(), ...overrides };
  const root = cfg.rootDir;
  const app = express();

  app.disable('x-powered-by');
  app.use(express.json({ limit: '10mb' }));
  app.use(express.urlencoded({ extended: true, limit: '10mb' }));

  // 1. Block private/internal/config/source paths (returns 404)
  app.use((req, res, next) => {
    let reqPath;
    try {
      reqPath = decodeURIComponent(req.path);
    } catch (_) {
      return res.status(400).send('Bad request');
    }
    if (
      /(^|\/)(\.|scratch|tools|lib|node_modules|PHPMailer|contact_leads\.sql|db_|smtp_|config\.|package(-lock)?\.json|server\.js|view-leads\.php|mailer__|mail\.log$|data\/admin-users\.json)/i.test(
        reqPath
      )
    ) {
      return res.status(404).send('Not found');
    }
    return next();
  });

  // 2. JavaScript API Routes (+ legacy /mailer.php alias for static HTML forms)
  app.use('/api/admin-auth', createAuthRouter(express, cfg));
  app.use('/api/admin-auth.php', createAuthRouter(express, cfg));
  app.use('/api/admin-blogs', createAdminBlogsRouter(express, cfg));
  app.use('/api/admin-blogs.php', createAdminBlogsRouter(express, cfg));
  app.use('/api/blogs', createPublicBlogsRouter(express, cfg));
  app.use('/api/leads', createLeadsRouter(express, cfg));
  app.use('/api/mailer', createMailerRouter(express, cfg));
  app.use('/mailer.php', createMailerRouter(express, cfg));

  // 3. Public JS Blog & Admin friendly routes
  app.get(['/admin', '/admin/'], (_req, res) => {
    res.sendFile(path.join(root, 'admin', 'index.html'));
  });
  app.get(['/admin/addNewBlog', '/admin/addNewBlog/'], (_req, res) => {
    res.sendFile(path.join(root, 'admin', 'addNewBlog.html'));
  });
  app.get(['/blogs', '/blogs/', '/blog.php'], (_req, res) => {
    res.sendFile(path.join(root, 'blogs.html'));
  });
  app.get(['/blog-detail.php', '/blog-post.php'], (_req, res) => {
    res.sendFile(path.join(root, 'blog-article.html'));
  });
  app.get(['/leads', '/leads/'], (_req, res) => {
    res.sendFile(path.join(root, 'view-leads.html'));
  });

  // 4. Legacy URL aliases (301 redirects)
  const aliases = {
    '/about-us/company': '/company.html',
    '/about-us': '/company.html',
    '/about-us/customers-partners': '/customers-partners.html',
    '/career': '/careers.html',
    '/register': '/contact-us.html',
    '/ews': '/early-warning-system-ews.html',
    '/digital_lending_platform--Online': '/online-solution.html',
    '/loan_monitoring_solutions--credit-monitoring': '/npa-and-credit-monitoring.html',
    '/standard--loan-management-system': '/loan-management-system.html',
    '/lendperfect los corporate msme': '/lendperfect-los-corporate-msme.html',
    '/lendperfect-los-corporate-msme-2': '/lendperfect-los-corporate-msme.html',
    '/qa-testing': '/qa_testing.html',
    '/services-channel-sales': '/services_channel_sales.html',
  };

  app.use((req, res, next) => {
    if (req.method !== 'GET' && req.method !== 'HEAD') return next();
    const reqPath = req.path;
    const normalized = reqPath.length > 1 ? reqPath.replace(/\/+$/, '') : reqPath;
    const aliasKey = normalized.replace(/\.html$/i, '');
    if (Object.prototype.hasOwnProperty.call(aliases, aliasKey)) {
      return res.redirect(301, aliases[aliasKey]);
    }

    // Legacy WordPress blog redirects (preserved for existing parity tests)
    const pageMatch = reqPath.match(/^\/blog\/page\/([0-9]+)\/?$/);
    if (pageMatch) {
      return res.redirect(301, `https://sysarcinfomatix.com/blog/page/${pageMatch[1]}/`);
    }
    const slugMatch = reqPath.match(/^\/blog\/([a-zA-Z0-9_-]+)\/?$/);
    if (slugMatch) {
      const slug = slugMatch[1];
      const localArticles = ['the-neo-kids-in-town', 'the-world-of-apis', 'safe-case-study'];
      const dest = localArticles.includes(slug)
        ? `/${slug}`
        : `https://sysarcinfomatix.com/${slug}/`;
      return res.redirect(301, dest);
    }
    if (/^\/blog(?:\.html|\/.*)?$/.test(reqPath) || reqPath === '/blog-detail.html') {
      return res.redirect(301, 'https://sysarcinfomatix.com/blog/');
    }

    return next();
  });

  // 5. Static assets & clean extensionless HTML fallback (with path-traversal guard)
  app.get('/', (_req, res) => {
    res.sendFile(path.join(root, 'index.html'));
  });

  app.use(express.static(root, { extensions: ['html'] }));

  app.use((req, res) => {
    const cleanRel = req.path.replace(/\/+$/, '').replace(/^\/+/, '');
    if (cleanRel) {
      const candidate = path.resolve(root, `${cleanRel}.html`);
      if (candidate.startsWith(root + path.sep) && fs.existsSync(candidate) && fs.statSync(candidate).isFile()) {
        return res.sendFile(candidate);
      }
    }
    return res.status(404).send('Not found');
  });

  return { app, cfg };
}

if (require.main === module) {
  const { app, cfg } = createApp();
  const host = process.env.HOST || '127.0.0.1';
  const server = app.listen(cfg.port, host, () => {
    console.log(`SysArc Node.js server listening on http://${host}:${cfg.port} (previewMode=${cfg.previewMode})`);
  });
  process.on('SIGTERM', () => server.close());
}

module.exports = { createApp };
