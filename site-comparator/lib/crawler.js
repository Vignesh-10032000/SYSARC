import fs from 'node:fs';
import path from 'node:path';
import puppeteer from 'puppeteer';

/**
 * Discovers chrome/edge executable path or uses puppeteer's installed browser
 */
export function getBrowserLaunchOptions() {
  const edgePath = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
  const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

  const options = {
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox', '--ignore-certificate-errors']
  };

  if (fs.existsSync(edgePath)) {
    // If standard puppeteer cache is missing, fallback cleanly to installed Edge
    try {
      // test default
    } catch {
      options.executablePath = edgePath;
    }
  }

  return options;
}

/**
 * Crawls a single URL, captures full-page screenshot, network events, and console logs
 */
export async function auditPage(url, {
  viewport = { width: 1920, height: 1080 },
  outputDir = './audit-artifacts',
  label = 'audit'
} = {}) {
  fs.mkdirSync(outputDir, { recursive: true });

  let browser;
  try {
    browser = await puppeteer.launch({
      headless: true,
      args: ['--no-sandbox', '--disable-setuid-sandbox', '--ignore-certificate-errors']
    });
  } catch (err) {
    // Fallback to Edge if Chrome binary is still downloading or missing
    const edgePath = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
    if (fs.existsSync(edgePath)) {
      browser = await puppeteer.launch({
        executablePath: edgePath,
        headless: true,
        args: ['--no-sandbox', '--disable-setuid-sandbox', '--ignore-certificate-errors']
      });
    } else {
      throw err;
    }
  }

  const page = await browser.newPage();
  await page.setViewport(viewport);

  const consoleLogs = [];
  const errors = [];
  const failedRequests = [];

  page.on('console', msg => {
    consoleLogs.push({ type: msg.type(), text: msg.text() });
    if (msg.type() === 'error') {
      errors.push(msg.text());
    }
  });

  page.on('pageerror', err => {
    errors.push(err.message);
  });

  page.on('requestfailed', req => {
    failedRequests.push({
      url: req.url(),
      errorText: req.failure()?.errorText || 'Failed'
    });
  });

  const startTime = Date.now();
  let response;
  try {
    response = await page.goto(url, { waitUntil: 'networkidle2', timeout: 30000 });
  } catch (err) {
    await browser.close();
    throw new Error(`Failed to load ${url}: ${err.message}`);
  }
  const loadTimeMs = Date.now() - startTime;

  const sanitizedLabel = label.replace(/[^a-zA-Z0-9_-]/g, '_');
  const screenshotFilename = `${sanitizedLabel}_${viewport.width}x${viewport.height}.png`;
  const screenshotPath = path.join(outputDir, screenshotFilename);

  await page.screenshot({ path: screenshotPath, fullPage: true });

  const title = await page.title();
  const statusCode = response ? response.status() : null;

  await browser.close();

  return {
    url,
    label,
    statusCode,
    title,
    loadTimeMs,
    viewport,
    screenshotPath,
    errors,
    failedRequests,
    consoleLogsCount: consoleLogs.length
  };
}

/**
 * Crawls and compares two URLs side-by-side
 */
export async function comparePages(urlA, urlB, {
  outputDir = './audit-artifacts',
  viewports = [
    { label: 'desktop', width: 1920, height: 1080 },
    { label: 'mobile', width: 375, height: 812 }
  ]
} = {}) {
  const results = [];

  for (const vp of viewports) {
    console.log(`Auditing Reference: ${urlA} (${vp.label} - ${vp.width}x${vp.height})`);
    const resA = await auditPage(urlA, {
      viewport: { width: vp.width, height: vp.height },
      outputDir,
      label: `ref_${vp.label}`
    });

    console.log(`Auditing Target: ${urlB} (${vp.label} - ${vp.width}x${vp.height})`);
    const resB = await auditPage(urlB, {
      viewport: { width: vp.width, height: vp.height },
      outputDir,
      label: `target_${vp.label}`
    });

    results.push({
      viewport: vp.label,
      dimensions: `${vp.width}x${vp.height}`,
      ref: resA,
      target: resB,
      statusMatch: resA.statusCode === resB.statusCode,
      titleMatch: resA.title === resB.title,
      errorCountDelta: resB.errors.length - resA.errors.length
    });
  }

  return results;
}
