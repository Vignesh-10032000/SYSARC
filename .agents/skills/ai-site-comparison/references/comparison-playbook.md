# AI-Driven Site Comparison Playbook

Comprehensive runbook for AI agents comparing two websites (e.g., Local/Staging vs Production, Old PHP/HTML vs New CMS/WordPress, or Pre-deploy vs Live).

---

## 1. The 4-Pillar Comparison Matrix

| Pillar | Primary Tool | Type | Core Responsibility | Key Metrics / Artifacts |
| :--- | :--- | :--- | :--- | :--- |
| **Pillar 1: Visual Inspection & Layout** | `@modelcontextprotocol/server-puppeteer` & `chrome-devtools` | MCP Server | Interactive browsing, full-page screenshots, console errors, viewport checks | Screenshots, viewport rendering, console errors |
| **Pillar 2: Structural DOM & Interaction** | `playwright` (MCP or Script) | MCP Tool / Custom Script | Multi-page crawling, link clicking, DOM tree snapshot, form verification | Full DOM snapshot, network requests, interaction responses |
| **Pillar 3: Automated Visual Regression** | `BackstopJS` | CLI / Engine | Pixel-by-pixel diffing with threshold overlays across responsive viewports | Difference image overlay (magenta diffs), HTML regression report |
| **Pillar 4: Semantic Content & SEO Differ** | `html-differ` & `jsdom` | Node.js Libraries | High-speed DOM parsing, noise stripping (ignoring dynamic scripts/tokens), SEO comparison | Metadata diff (title, meta description, OG tags, canonical), heading hierarchy (H1-H6), content parity |

---

## 2. Pillar-by-Pillar Execution Guide

### Pillar 1: Visual Inspection with Puppeteer MCP
- **MCP Server Name**: `puppeteer`
- **When to Use**: When needing instant visual verification of a page, capturing desktop vs mobile layouts, or checking if CSS/JS failed to load.
- **Workflow**:
  1. Launch headless page to Reference URL (e.g. `http://localhost:8000/index.php`).
  2. Capture full-page screenshot (`screenshot`).
  3. Inspect console logs to ensure no missing font, CSS 404, or unhandled JS exception.
  4. Repeat for Target URL (e.g. `https://example.com/index.php`).

### Pillar 2: Deep DOM & Interaction Testing with Playwright MCP
- **MCP Server Name**: `playwright`
- **When to Use**: Deep structural analysis, simulating user journeys, validating navigation menus, contact forms, modals, and responsive drawers.
- **Workflow**:
  1. `browser_navigate`: Navigate to URL A and URL B.
  2. `browser_snapshot`: Capture accessibility and DOM hierarchy snapshots.
  3. `browser_click` / `browser_fill_form`: Test interactive components (e.g. search bars, dropdown menus, pagination) to verify identical behavior.
  4. `browser_network_requests`: Detect API call discrepancies or broken 3rd-party asset endpoints.

### Pillar 3: Visual Regression with BackstopJS
- **CLI Commands**:
  ```bash
  # Initialize reference screenshots on baseline/production:
  npx backstop reference --configPath=backstop.json

  # Run regression test on staging/local:
  npx backstop test --configPath=backstop.json

  # Approve new reference if visual changes are intentional:
  npx backstop approve --configPath=backstop.json
  ```
- **Responsive Viewport Profiles**:
  - `phone`: 375x812 (iPhone/Android standard)
  - `tablet`: 768x1024 (iPad portrait)
  - `desktop`: 1920x1080 (Full HD standard)
- **MisMatch Threshold**: `0.1%` default for pixel-perfect migrations.

### Pillar 4: Semantic HTML & SEO Differ (html-differ + jsdom)
- **When to Use**: Finding missing SEO tags, stripped meta descriptions, changed OpenGraph tags, dropped schema markup (`application/ld+json`), or heading level changes (e.g., H1 demoted to H2).
- **Noise Stripping Rules**:
  - Strip all `<script>` tags (Google Tag Manager, analytics, dynamically inserted trackers).
  - Strip dynamic tokens (WordPress nonces, CSRF inputs, cache-busting query strings like `?ver=6.4`).
  - Strip HTML comments (`<!-- ... -->`).
  - Normalize whitespace and attribute ordering before diffing.
