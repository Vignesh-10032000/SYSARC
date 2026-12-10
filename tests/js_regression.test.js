'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const os = require('node:os');
const path = require('node:path');
const http = require('node:http');
const { createApp } = require('../server');

function makeTempRoot() {
  const tmp = fs.mkdtempSync(path.join(os.tmpdir(), 'sysarc-js-test-'));
  const realRoot = path.resolve(__dirname, '..');
  fs.mkdirSync(path.join(tmp, 'data'), { recursive: true });
  fs.mkdirSync(path.join(tmp, 'admin', 'css'), { recursive: true });
  fs.mkdirSync(path.join(tmp, 'images'), { recursive: true });
  for (const f of ['index.html', 'blogs.html', 'blog-article.html', 'view-leads.html', 'contact-us.html']) {
    if (fs.existsSync(path.join(realRoot, f))) {
      fs.copyFileSync(path.join(realRoot, f), path.join(tmp, f));
    }
  }
  for (const f of ['admin/index.html', 'admin/addNewBlog.html', 'admin/css/blog-admin.css', 'data/blog-posts.json']) {
    if (fs.existsSync(path.join(realRoot, f))) {
      fs.copyFileSync(path.join(realRoot, f), path.join(tmp, f));
    }
  }
  return tmp;
}

async function startTestServer(overrides = {}) {
  const { app } = createApp(overrides);
  const server = http.createServer(app);
  await new Promise((resolve) => server.listen(0, '127.0.0.1', resolve));
  const { port } = server.address();
  return {
    baseUrl: `http://127.0.0.1:${port}`,
    close: () => new Promise((resolve) => server.close(resolve)),
  };
}

test('Auth, Blog Publishing, Cover Upload & Public Blog Flow', async (t) => {
  const tmp = makeTempRoot();
  const srv = await startTestServer({ rootDir: tmp, previewMode: true });
  t.after(async () => {
    await srv.close();
    fs.rmSync(tmp, { recursive: true, force: true });
  });

  // Unauthenticated POST to /api/admin-blogs must fail with 401
  const unauthRes = await fetch(`${srv.baseUrl}/api/admin-blogs`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ blogHeading: 'Unauthorized' }),
  });
  assert.equal(unauthRes.status, 401);

  // Login with default credentials
  const loginRes = await fetch(`${srv.baseUrl}/api/admin-auth`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ username: 'seo@sysarcinfomatix.com', password: 'Sysarc@2026' }),
  });
  assert.equal(loginRes.status, 200);
  const loginJson = await loginRes.json();
  assert.equal(loginJson.success, true);
  const cookie = loginRes.headers.get('set-cookie').split(';')[0];

  // Verify GET /api/admin-auth returns authenticated: true
  const whoRes = await fetch(`${srv.baseUrl}/api/admin-auth`, { headers: { Cookie: cookie } });
  const whoJson = await whoRes.json();
  assert.equal(whoJson.authenticated, true);
  assert.equal(whoJson.username, 'seo@sysarcinfomatix.com');

  // Publish a blog post with a 1x1 PNG base64 cover image
  const png1x1 =
    'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';
  const pubRes = await fetch(`${srv.baseUrl}/api/admin-blogs`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Cookie: cookie },
    body: JSON.stringify({
      category: 'Digital Lending',
      blogSummary: 'Test summary',
      blogHeading: 'JS Stack Regression Post',
      blogDisplayName: 'JS Stack Post',
      pageTitle: 'JS Stack Post | SysArc',
      metaKeyword: 'js, nodejs',
      metaDescription: 'Regression check',
      imageAltTag: 'Test cover',
      imageTitle: 'Test cover',
      coverImageData: png1x1,
      contentHtml: '<p>Hello from Node.js</p>',
      status: 'published',
    }),
  });
  assert.equal(pubRes.status, 200);
  const pubJson = await pubRes.json();
  assert.equal(pubJson.success, true);
  assert.equal(pubJson.blog.slug, 'js-stack-regression-post');
  assert.ok(pubJson.blog.coverImageUrl.startsWith('/uploads/blogs/'));

  // Public /api/blogs returns the new post at the top + WordPress posts
  const listRes = await fetch(`${srv.baseUrl}/api/blogs`);
  assert.equal(listRes.status, 200);
  const listJson = await listRes.json();
  assert.equal(listJson.posts[0].slug, 'js-stack-regression-post');
  assert.ok(listJson.posts.length >= 51);

  // Public single post lookup works
  const oneRes = await fetch(`${srv.baseUrl}/api/blogs?slug=js-stack-regression-post`);
  assert.equal(oneRes.status, 200);
  const oneJson = await oneRes.json();
  assert.equal(oneJson.post.content, '<p>Hello from Node.js</p>');

  // Delete the post
  const delRes = await fetch(`${srv.baseUrl}/api/admin-blogs?id=${encodeURIComponent(pubJson.blog.id)}`, {
    method: 'DELETE',
    headers: { Cookie: cookie },
  });
  assert.equal(delRes.status, 200);
});

test('Mailer Validation, Preview Dry-Run & Offline SMTP Failure Paths', async (t) => {
  const tmp = makeTempRoot();
  const srv = await startTestServer({
    rootDir: tmp,
    previewMode: false,
    smtp: { host: '127.0.0.1', port: 9, user: 'test@example.test', pass: 'x', recipientEmail: 'r@example.test', careersRecipientEmail: 'hr@example.test' },
    db: { host: '127.0.0.1', port: 3306, name: '', user: '', pass: '', tableLeads: 'contact_leads' },
  });
  t.after(async () => {
    await srv.close();
    fs.rmSync(tmp, { recursive: true, force: true });
  });

  // Invalid form submission returns 422
  const invRes = await fetch(`${srv.baseUrl}/mailer.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    body: JSON.stringify({}),
  });
  assert.equal(invRes.status, 422);

  // Offline SMTP failure returns 500 for AJAX, 503 for non-AJAX
  const validPayload = {
    first_name: 'Parity',
    email: 'audit@example.test',
    phone: '9999999999',
    company: 'Local Test',
    message: 'Offline SMTP failure test',
    form_type: 'contact',
  };
  const ajaxFail = await fetch(`${srv.baseUrl}/mailer.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    body: JSON.stringify(validPayload),
  });
  assert.equal(ajaxFail.status, 500);

  const nonAjaxFail = await fetch(`${srv.baseUrl}/api/mailer`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(validPayload),
  });
  assert.equal(nonAjaxFail.status, 503);
});

test('Leads Viewer Auth & Private File Protection', async (t) => {
  const tmp = makeTempRoot();
  const srv = await startTestServer({ rootDir: tmp, previewMode: true });
  t.after(async () => {
    await srv.close();
    fs.rmSync(tmp, { recursive: true, force: true });
  });

  // Unauthenticated CSV export must return 401
  const csvUnauth = await fetch(`${srv.baseUrl}/api/leads/export.csv`);
  assert.equal(csvUnauth.status, 401);

  // Wrong passcode returns 401
  const badLogin = await fetch(`${srv.baseUrl}/api/leads`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ passcode: 'wrong' }),
  });
  assert.equal(badLogin.status, 401);

  // Valid passcode unlocks leads
  const okLogin = await fetch(`${srv.baseUrl}/api/leads`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ passcode: 'Sysarc@2026' }),
  });
  assert.equal(okLogin.status, 200);

  // Server source & private configs must return 404
  for (const priv of ['/server.js', '/package.json', '/lib/config.js', '/config.sample.js', '/data/admin-users.json']) {
    const r = await fetch(`${srv.baseUrl}${priv}`);
    assert.equal(r.status, 404, `Expected 404 for ${priv}`);
  }

  // Public JS pages render HTTP 200
  for (const pub of ['/blogs.html', '/blog-article.html', '/view-leads.html', '/admin/', '/admin/addNewBlog.html']) {
    const r = await fetch(`${srv.baseUrl}${pub}`);
    assert.equal(r.status, 200, `Expected 200 for ${pub}`);
  }
});
