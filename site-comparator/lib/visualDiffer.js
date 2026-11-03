import fs from 'node:fs';
import path from 'node:path';
import backstop from 'backstopjs';

/**
 * Creates standard BackstopJS configuration object for comparing referenceUrl and testUrl
 */
export function createBackstopConfig({
  id = 'site_comparison',
  referenceUrl,
  testUrl,
  paths = ['/'],
  viewports = [
    { label: 'phone', width: 375, height: 812 },
    { label: 'tablet', width: 768, height: 1024 },
    { label: 'desktop', width: 1920, height: 1080 }
  ],
  delay = 1500,
  misMatchThreshold = 0.1,
  hideSelectors = ['#cookie-banner', '.floating-chat', '.wp-block-audio'],
  removeSelectors = []
}) {
  const scenarios = paths.map(route => {
    const cleanRoute = route.startsWith('/') ? route : `/${route}`;
    const cleanRef = referenceUrl.replace(/\/$/, '') + cleanRoute;
    const cleanTest = testUrl.replace(/\/$/, '') + cleanRoute;

    return {
      label: `Route: ${cleanRoute}`,
      referenceUrl: cleanRef,
      url: cleanTest,
      readyEvent: '',
      readySelector: '',
      delay,
      hideSelectors,
      removeSelectors,
      hoverSelector: '',
      clickSelector: '',
      postInteractionWait: 0,
      selectors: ['document'],
      selectorExpansion: true,
      expect: 0,
      misMatchThreshold,
      requireSameDimensions: true
    };
  });

  return {
    id,
    viewports,
    onBeforeScript: 'puppet/onBefore.js',
    onReadyScript: 'puppet/onReady.js',
    scenarios,
    paths: {
      bitmaps_reference: 'backstop_data/bitmaps_reference',
      bitmaps_test: 'backstop_data/bitmaps_test',
      engine_scripts: 'backstop_data/engine_scripts',
      html_report: 'backstop_data/html_report',
      ci_report: 'backstop_data/ci_report'
    },
    report: ['browser'],
    engine: 'puppeteer',
    engineOptions: {
      args: ['--no-sandbox', '--disable-setuid-sandbox', '--ignore-certificate-errors']
    },
    asyncCaptureLimit: 2,
    asyncCompareLimit: 50,
    debug: false,
    debugWindow: false
  };
}

/**
 * Executes visual regression test using BackstopJS
 */
export async function runVisualRegression({
  referenceUrl,
  testUrl,
  paths = ['/'],
  workDir = process.cwd(),
  openReport = false
}) {
  const config = createBackstopConfig({ referenceUrl, testUrl, paths });
  if (!openReport) {
    config.report = ['CI']; // Don't auto-launch browser window if headless / CI
  }

  const configPath = path.join(workDir, 'backstop.json');
  fs.writeFileSync(configPath, JSON.stringify(config, null, 2), 'utf8');

  console.log(`Generated Backstop configuration at: ${configPath}`);
  console.log(`Taking baseline screenshots from Reference URL: ${referenceUrl}`);

  // Step 1: Capture reference baseline
  await backstop('reference', { config });

  console.log(`Testing Visual Parity against Test URL: ${testUrl}`);
  // Step 2: Capture test and compare
  try {
    await backstop('test', { config });
    return {
      success: true,
      message: 'Visual regression passed with 0 visual shifts above threshold!',
      reportPath: path.join(workDir, 'backstop_data', 'html_report', 'index.html')
    };
  } catch (testError) {
    return {
      success: false,
      message: 'Visual differences detected between sites.',
      reportPath: path.join(workDir, 'backstop_data', 'html_report', 'index.html'),
      error: testError
    };
  }
}
