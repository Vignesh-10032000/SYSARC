---
name: ai-site-comparison
description: Multi-engine site comparison skill combining Puppeteer MCP, Playwright, BackstopJS visual regression, and html-differ/jsdom. Use when comparing staging vs production, local web servers vs live sites, website redesigns/migrations (PHP, WordPress, static HTML), or auditing visual, structural, and SEO parity.
---

# AI-Driven Site Comparison Skill

This skill guides AI agents and engineers in performing comprehensive, multi-pillar website comparisons. It covers visual inspection, deep interactive DOM auditing, automated pixel-by-pixel visual regression, and noise-stripped SEO/HTML structural diffing.

---

## The 4 Tooling Pillars

```
+-----------------------------------------------------------------------------------+
|                           AI-DRIVEN SITE COMPARISON                               |
+-------------------------+-------------------------+-------------------------------+
| VISUAL & CONSOLE        | INTERACTIVE & DOM       | PIXEL REGRESSION              | SEMANTIC & SEO
| @modelcontextprotocol/  | playwright              | BackstopJS                    | html-differ & jsdom
| server-puppeteer (MCP)  | (MCP / Script)          | (CLI / Config)                | (Node.js Libs)
+-------------------------+-------------------------+-------------------------------+
| Screenshots, layout     | Deep DOM tree snapshot, | Automated visual regression,  | Noise-filtered HTML diff,
| checking, JS errors,    | clicking, scrolling,    | pixel shift detection with    | title, meta, OG tags,
| font/asset failures     | interaction testing     | interactive HTML diff report  | headings, broken links
+-------------------------+-------------------------+-------------------------------+
```

---

## 1. Quick Tool Selector

| Problem to Solve | Recommended Tool | Command / Action |
| :--- | :--- | :--- |
| Quick screenshot or check if CSS/images loaded | `puppeteer` MCP Server | Launch page, take screenshot, read console messages |
| Complex interactions, modals, navigation menus | `playwright` MCP Server | `browser_navigate`, `browser_snapshot`, `browser_click` |
| Automated pixel difference and visual shift detection | `BackstopJS` CLI | `node ./site-comparator/bin/cli.js visual <urlA> <urlB>` |
| Missing meta descriptions, stripped H1/H2, altered text | `html-differ` & `jsdom` CLI | `node ./site-comparator/bin/cli.js html <urlA> <urlB>` |
| Full crawl comparison across routes | Multi-crawler script | `node ./site-comparator/bin/cli.js crawl <urlA> <urlB>` |

---

## 2. Using the MCP Servers

### A. Puppeteer MCP Server (`puppeteer`)
The `@modelcontextprotocol/server-puppeteer` MCP server is registered in Antigravity's global configuration (`mcp_config.json`).
- **Capabilities**:
  - Headless Chrome browser control
  - Taking high-resolution viewport screenshots
  - Capturing JavaScript console logs and unhandled network errors
- **Standard Protocol**:
  1. Open reference URL and capture screenshot.
  2. Open test URL under identical viewport resolution (Desktop: 1920x1080, Tablet: 768x1024, Mobile: 375x812).
  3. Compare console warnings/errors to isolate missing assets or broken scripts.

### B. Playwright MCP Server (`playwright`)
The `@playwright/mcp` server enables interactive traversal of modern single-page applications (SPAs) and dynamic sites.
- **Capabilities**:
  - `browser_navigate`: Visit target URLs
  - `browser_snapshot`: Capture complete accessibility and DOM tree hierarchy
  - `browser_click` & `browser_fill_form`: Verify interactive parity (e.g. mobile hamburgers, accordions, search forms)
  - `browser_network_requests`: Inspect API payloads and resource status codes

---

## 3. Running Visual Regression with BackstopJS

BackstopJS generates reference screenshots of the baseline site, renders the test site, and outputs an interactive diff highlighting visual shifts in high-contrast magenta.

### CLI Execution:
```powershell
# Run visual comparison between two URLs (Reference vs Test):
node ./site-comparator/bin/cli.js visual http://localhost:8000 https://sysarcinfo.com

# Or run Backstop directly:
cd ./site-comparator
npx backstop test --configPath=backstop.json
```

### Key Configuration Settings (`backstop.json`):
- **Viewports**:
  - `phone`: 375x812
  - `tablet`: 768x1024
  - `desktop`: 1920x1080
- **`misMatchThreshold`**: `0.1%` (flags subtle CSS font-weight or line-height shifts)
- **`requireSameDimensions`**: `true` (catches layout truncation and clipping)

---

## 4. Running Semantic HTML & SEO Diffing (html-differ + jsdom)

Websites often have dynamic noise (WordPress nonces, session cookies, Google Analytics scripts, timestamped cache query parameters `?v=1.2.3`). `html-differ` with `jsdom` strips the noise and audits what actually matters.

### CLI Execution:
```powershell
# Compare two URLs or local HTML/PHP files:
node ./site-comparator/bin/cli.js html http://localhost:8000/index.php https://sysarcinfo.com/index.php

# Generate structured JSON comparison report:
node ./site-comparator/bin/cli.js html http://localhost:8000/index.php https://sysarcinfo.com/index.php --json report.json
```

### Audited Elements:
1. **SEO Meta Tags**: `<title>`, `<meta name="description">`, `<meta name="robots">`, `<link rel="canonical">`
2. **Social Graph**: `og:title`, `og:description`, `og:image`, `twitter:card`
3. **Heading Hierarchy**: H1 count & text, H2-H6 distribution and sequence
4. **Content Parity**: Normalized text comparison (excluding scripts, style tags, comments)
5. **Media & Hyperlinks**: Missing `<img>` alt tags, mismatched `href` links, broken protocol schemas

---

## 5. Verification Checklist

When comparing two versions of a site:
- [ ] **Status Codes**: Both endpoints return HTTP 200 OK.
- [ ] **SEO Parity**: Title and meta descriptions are identical or improved.
- [ ] **Heading Structure**: Primary H1 tag is intact; no missing sub-headings.
- [ ] **Visual Layout**: Zero layout shifts or unexpected overflow horizontal scrollbars on mobile.
- [ ] **Forms & CTAs**: Buttons, contact forms, and anchor links target valid routes.
- [ ] **Console Cleanliness**: Zero 404s on fonts, stylesheets, or core scripts.

For detailed scenario runbooks and scripts, see [comparison-playbook.md](./references/comparison-playbook.md).
