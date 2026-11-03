#!/usr/bin/env node

import fs from 'node:fs';
import path from 'node:path';
import { Command } from 'commander';
import { compareHtmlSources } from '../lib/htmlDiffer.js';
import { runVisualRegression } from '../lib/visualDiffer.js';
import { comparePages } from '../lib/crawler.js';

const program = new Command();

program
  .name('site-diff')
  .description('AI-Driven Multi-Pillar Website Comparison Toolkit')
  .version('1.0.0');

// Subcommand 1: HTML & SEO Diff
program
  .command('html')
  .description('Compare HTML structure, SEO metadata, headings, and clean content parity using html-differ & jsdom')
  .argument('<sourceA>', 'Reference URL or local HTML/PHP file')
  .argument('<sourceB>', 'Target URL or local HTML/PHP file')
  .option('-j, --json <path>', 'Save output report to JSON file')
  .option('-m, --markdown <path>', 'Save output report to Markdown file')
  .action(async (sourceA, sourceB, options) => {
    try {
      console.log(`\n======================================================`);
      console.log(`  HTML & SEO Structural Parity Audit`);
      console.log(`  Reference (A): ${sourceA}`);
      console.log(`  Target    (B): ${sourceB}`);
      console.log(`======================================================\n`);

      const res = await compareHtmlSources(sourceA, sourceB);

      console.log(`--- SEO & Metadata Checks ---`);
      console.log(`[${res.checks.titleMatch ? 'PASS' : 'FAIL'}] Title Match:`);
      console.log(`    A: "${res.metaA.seo.title}"`);
      console.log(`    B: "${res.metaB.seo.title}"`);

      console.log(`[${res.checks.descriptionMatch ? 'PASS' : 'FAIL'}] Meta Description:`);
      console.log(`    A: "${res.metaA.seo.description}"`);
      console.log(`    B: "${res.metaB.seo.description}"`);

      console.log(`[${res.checks.canonicalMatch ? 'PASS' : 'WARN'}] Canonical URL:`);
      console.log(`    A: "${res.metaA.seo.canonical}"`);
      console.log(`    B: "${res.metaB.seo.canonical}"`);

      console.log(`\n--- Semantic Headings Hierarchy ---`);
      console.log(`[${res.checks.h1Match ? 'PASS' : 'WARN'}] Primary H1 Match:`);
      console.log(`    A (${res.metaA.headings.h1Count}): [${res.metaA.headings.h1Texts.join(', ')}]`);
      console.log(`    B (${res.metaB.headings.h1Count}): [${res.metaB.headings.h1Texts.join(', ')}]`);
      console.log(`    Total Headings: A=${res.metaA.headings.total} | B=${res.metaB.headings.total}`);

      console.log(`\n--- Content Parity (Stripped Noise) ---`);
      console.log(`    Word Count Delta: ${res.checks.wordCountDelta} words (A=${res.metaA.content.wordCount}, B=${res.metaB.content.wordCount})`);
      console.log(`    Structural Identity: ${res.checks.structuralIdentity ? 'Identical DOM structure' : 'DOM structural variations detected'}`);
      console.log(`    Line Diff: +${res.diffSummary.addedLines} added, -${res.diffSummary.removedLines} removed (Total changes: ${res.diffSummary.totalChanges})`);

      if (options.json) {
        fs.writeFileSync(options.json, JSON.stringify(res, null, 2), 'utf8');
        console.log(`\n[Saved JSON Report]: ${path.resolve(options.json)}`);
      }

      if (options.markdown) {
        const md = [
          `# Website Parity Audit Report`,
          `**Reference (A)**: \`${sourceA}\`  `,
          `**Target (B)**: \`${sourceB}\`  `,
          `**Timestamp**: ${new Date().toISOString()}`,
          ``,
          `## SEO & Metadata`,
          `| Check | Status | Reference (A) | Target (B) |`,
          `| :--- | :--- | :--- | :--- |`,
          `| Title | ${res.checks.titleMatch ? '✅ MATCH' : '❌ DIFF'} | \`${res.metaA.seo.title}\` | \`${res.metaB.seo.title}\` |`,
          `| Description | ${res.checks.descriptionMatch ? '✅ MATCH' : '❌ DIFF'} | \`${res.metaA.seo.description}\` | \`${res.metaB.seo.description}\` |`,
          `| Canonical | ${res.checks.canonicalMatch ? '✅ MATCH' : '⚠️ DIFF'} | \`${res.metaA.seo.canonical}\` | \`${res.metaB.seo.canonical}\` |`,
          ``,
          `## Heading Structure`,
          `- **H1 Reference**: ${res.metaA.headings.h1Texts.join(' | ') || 'None'}`,
          `- **H1 Target**: ${res.metaB.headings.h1Texts.join(' | ') || 'None'}`,
          `- **Total Headings Count**: A=${res.metaA.headings.total} vs B=${res.metaB.headings.total}`,
          ``,
          `## Content Metrics`,
          `- **Word Count**: A=${res.metaA.content.wordCount} vs B=${res.metaB.content.wordCount} (Delta: ${res.checks.wordCountDelta})`,
          `- **Structural Identity**: ${res.checks.structuralIdentity ? '100% Identical' : 'Structural differences present'}`
        ].join('\n');

        fs.writeFileSync(options.markdown, md, 'utf8');
        console.log(`\n[Saved Markdown Report]: ${path.resolve(options.markdown)}`);
      }

    } catch (err) {
      console.error(`\nError executing HTML diff: ${err.message}`);
      process.exit(1);
    }
  });

// Subcommand 2: Visual Regression with BackstopJS
program
  .command('visual')
  .description('Run automated pixel-by-pixel visual regression between two sites using BackstopJS')
  .argument('<referenceUrl>', 'Baseline URL (e.g. production site)')
  .argument('<testUrl>', 'Test URL (e.g. local web server or staging)')
  .option('-p, --paths <routes>', 'Comma-separated routes to test (e.g. /,/about,/contact)', '/')
  .option('-o, --open', 'Open the interactive visual comparison report in browser', false)
  .action(async (referenceUrl, testUrl, options) => {
    try {
      console.log(`\n======================================================`);
      console.log(`  BackstopJS Visual Regression`);
      console.log(`  Reference (Baseline): ${referenceUrl}`);
      console.log(`  Test (Staging/Local): ${testUrl}`);
      console.log(`======================================================\n`);

      const paths = options.paths.split(',').map(p => p.trim());
      const result = await runVisualRegression({
        referenceUrl,
        testUrl,
        paths,
        openReport: options.open
      });

      console.log(`\n[Result]: ${result.message}`);
      console.log(`[HTML Report]: ${result.reportPath}`);
    } catch (err) {
      console.error(`\nError executing visual regression: ${err.message}`);
      process.exit(1);
    }
  });

// Subcommand 3: Multi-Viewport Crawler & Console Audit
program
  .command('crawl')
  .description('Audit layout rendering, console errors, and status codes across viewports using Puppeteer / Playwright')
  .argument('<urlA>', 'Reference URL')
  .argument('<urlB>', 'Target URL')
  .option('-o, --out <dir>', 'Output directory for screenshots and logs', './audit-artifacts')
  .action(async (urlA, urlB, options) => {
    try {
      console.log(`\n======================================================`);
      console.log(`  Multi-Viewport Layout & Console Audit`);
      console.log(`  Reference: ${urlA}`);
      console.log(`  Target:    ${urlB}`);
      console.log(`======================================================\n`);

      const auditResults = await comparePages(urlA, urlB, { outputDir: options.out });

      console.log(`\nAudit Summary:`);
      auditResults.forEach(r => {
        console.log(`  Viewport: ${r.viewport.toUpperCase()} (${r.dimensions})`);
        console.log(`    Status Match: ${r.statusMatch ? 'PASS' : 'FAIL'} (Ref: ${r.ref.statusCode}, Target: ${r.target.statusCode})`);
        console.log(`    Ref Errors: ${r.ref.errors.length} | Target Errors: ${r.target.errors.length}`);
        console.log(`    Screenshots:`);
        console.log(`      Ref:    ${r.ref.screenshotPath}`);
        console.log(`      Target: ${r.target.screenshotPath}`);
      });
    } catch (err) {
      console.error(`\nError executing page crawl: ${err.message}`);
      process.exit(1);
    }
  });

program.parse(process.argv);
