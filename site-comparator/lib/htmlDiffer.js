import fs from 'node:fs';
import path from 'node:path';
import { JSDOM } from 'jsdom';
import * as jsdiff from 'diff';
import htmlDifferPkg from 'html-differ';

const { HtmlDiffer } = htmlDifferPkg;

/**
 * Fetch HTML content from either a remote URL (http/https) or local file path
 */
export async function getHtmlContent(source) {
  if (source.startsWith('http://') || source.startsWith('https://')) {
    const response = await fetch(source, {
      headers: {
        'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
      }
    });
    if (!response.ok) {
      throw new Error(`Failed to fetch ${source}: ${response.status} ${response.statusText}`);
    }
    return await response.text();
  }

  // Treat as local file
  const resolvedPath = path.resolve(source);
  if (!fs.existsSync(resolvedPath)) {
    throw new Error(`File not found: ${resolvedPath}`);
  }
  return fs.readFileSync(resolvedPath, 'utf8');
}

/**
 * Extracts key SEO, headings, and semantic structure from an HTML string using JSDOM
 */
export function extractMetadataAndSemantics(html, sourceLabel = '') {
  const dom = new JSDOM(html);
  const doc = dom.window.document;

  // Title
  const title = doc.querySelector('title')?.textContent?.trim() || '';

  // Meta description & robots
  const description = doc.querySelector('meta[name="description"]')?.getAttribute('content')?.trim() || '';
  const robots = doc.querySelector('meta[name="robots"]')?.getAttribute('content')?.trim() || '';
  const canonical = doc.querySelector('link[rel="canonical"]')?.getAttribute('href')?.trim() || '';

  // Open Graph
  const ogTitle = doc.querySelector('meta[property="og:title"]')?.getAttribute('content')?.trim() || '';
  const ogDesc = doc.querySelector('meta[property="og:description"]')?.getAttribute('content')?.trim() || '';
  const ogImage = doc.querySelector('meta[property="og:image"]')?.getAttribute('content')?.trim() || '';
  const ogUrl = doc.querySelector('meta[property="og:url"]')?.getAttribute('content')?.trim() || '';

  // Twitter
  const twitterCard = doc.querySelector('meta[name="twitter:card"]')?.getAttribute('content')?.trim() || '';

  // Structured Data (JSON-LD)
  const jsonLdElements = Array.from(doc.querySelectorAll('script[type="application/ld+json"]'));
  const jsonLdCount = jsonLdElements.length;
  const jsonLdSchemas = jsonLdElements.map(el => {
    try {
      const data = JSON.parse(el.textContent || '{}');
      return data['@type'] || 'Custom JSON-LD';
    } catch {
      return 'Malformed JSON-LD';
    }
  });

  // Headings hierarchy
  const headings = Array.from(doc.querySelectorAll('h1, h2, h3, h4, h5, h6')).map(h => ({
    tag: h.tagName.toLowerCase(),
    text: h.textContent?.replace(/\s+/g, ' ').trim() || ''
  }));

  const h1Elements = headings.filter(h => h.tag === 'h1');
  const h2Elements = headings.filter(h => h.tag === 'h2');
  const h3Elements = headings.filter(h => h.tag === 'h3');

  // Links
  const anchors = Array.from(doc.querySelectorAll('a[href]'));
  const links = anchors.map(a => a.getAttribute('href')?.trim()).filter(Boolean);
  const internalLinks = links.filter(l => l.startsWith('/') || l.startsWith('#') || !l.startsWith('http'));
  const externalLinks = links.filter(l => l.startsWith('http'));

  // Images
  const images = Array.from(doc.querySelectorAll('img'));
  const missingAlt = images.filter(img => !img.hasAttribute('alt') || !img.getAttribute('alt')?.trim());

  // Clean body text (strip scripts, styles, noscript, svg, comments)
  const bodyClone = doc.body ? doc.body.cloneNode(true) : doc.createElement('body');
  const noiseSelectors = ['script', 'style', 'noscript', 'svg', 'iframe', 'template'];
  noiseSelectors.forEach(sel => {
    bodyClone.querySelectorAll(sel).forEach(el => el.remove());
  });

  const rawText = bodyClone.textContent?.replace(/\s+/g, ' ').trim() || '';
  const words = rawText ? rawText.split(/\s+/).length : 0;
  const characters = rawText.length;

  return {
    source: sourceLabel,
    seo: {
      title,
      description,
      robots,
      canonical,
      ogTitle,
      ogDesc,
      ogImage,
      ogUrl,
      twitterCard,
      jsonLdCount,
      jsonLdSchemas
    },
    headings: {
      total: headings.length,
      h1Count: h1Elements.length,
      h1Texts: h1Elements.map(h => h.text),
      h2Count: h2Elements.length,
      h3Count: h3Elements.length,
      hierarchy: headings.slice(0, 15)
    },
    links: {
      total: links.length,
      internalCount: internalLinks.length,
      externalCount: externalLinks.length
    },
    images: {
      total: images.length,
      missingAltCount: missingAlt.length
    },
    content: {
      wordCount: words,
      charCount: characters,
      textSample: rawText.slice(0, 300)
    }
  };
}

/**
 * Strips dynamic noise from HTML (script tags, dynamic cache queries, WP nonces) for structural diff
 */
export function sanitizeHtmlForDiff(html) {
  const dom = new JSDOM(html);
  const doc = dom.window.document;

  // Remove dynamic elements and analytics noise
  const noise = ['script', 'style', 'noscript', 'meta[name="generator"]', 'input[type="hidden"]', 'svg'];
  noise.forEach(selector => {
    doc.querySelectorAll(selector).forEach(el => el.remove());
  });

  // Strip dynamic query strings from asset urls (e.g. ?ver=6.4, ?t=173000000)
  doc.querySelectorAll('[src], [href]').forEach(el => {
    ['src', 'href'].forEach(attr => {
      const val = el.getAttribute(attr);
      if (val && val.includes('?')) {
        el.setAttribute(attr, val.split('?')[0]);
      }
    });
  });

  return doc.documentElement.outerHTML;
}

/**
 * Compare two HTML sources and generate comparison metrics and diff
 */
export async function compareHtmlSources(sourceA, sourceB, options = {}) {
  const [htmlA, htmlB] = await Promise.all([
    getHtmlContent(sourceA),
    getHtmlContent(sourceB)
  ]);

  const metaA = extractMetadataAndSemantics(htmlA, sourceA);
  const metaB = extractMetadataAndSemantics(htmlB, sourceB);

  // Structural Diff
  const sanitizedA = sanitizeHtmlForDiff(htmlA);
  const sanitizedB = sanitizeHtmlForDiff(htmlB);

  // Fast line diff via Myers algorithm (jsdiff)
  const lineDiff = jsdiff.diffLines(sanitizedA, sanitizedB);
  const addedLines = lineDiff.filter(p => p.added).reduce((acc, p) => acc + (p.count || 0), 0);
  const removedLines = lineDiff.filter(p => p.removed).reduce((acc, p) => acc + (p.count || 0), 0);
  const isIdenticalStructure = addedLines === 0 && removedLines === 0;

  // Calculate Parity Flags
  const checks = {
    titleMatch: metaA.seo.title === metaB.seo.title,
    descriptionMatch: metaA.seo.description === metaB.seo.description,
    canonicalMatch: metaA.seo.canonical === metaB.seo.canonical,
    h1Match: JSON.stringify(metaA.headings.h1Texts) === JSON.stringify(metaB.headings.h1Texts),
    structuralIdentity: isIdenticalStructure,
    wordCountDelta: Math.abs(metaA.content.wordCount - metaB.content.wordCount),
    linesAdded: addedLines,
    linesRemoved: removedLines
  };

  return {
    sourceA,
    sourceB,
    checks,
    metaA,
    metaB,
    diffSummary: {
      addedLines,
      removedLines,
      totalChanges: addedLines + removedLines
    }
  };
}
