"""Read-only WordPress/local parity inventory. Never submits forms."""
import concurrent.futures
import json
import re
from pathlib import Path
from urllib.parse import urljoin, urlparse

import requests
from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parents[1]
CACHE = ROOT / 'scratch' / 'parity'
WP = 'https://sysarcinfomatix.com/'
REMOTE_SLUGS = {'qa_testing': 'qa-testing', 'services_channel_sales': 'services-channel-sales'}
SKIP = {'blog.html', 'blog-detail.html', 'coming-soon.html', 'safe_page_full.html',
        'the-neo-kids-in-town.html', 'the-world-of-apis.html', 'safe-case-study.html',
        'digital_lending_platform--Online.html', 'loan_monitoring_solutions--credit-monitoring.html',
        'standard--loan-management-system.html', 'lendperfect los corporate msme.html'}


def text(el):
    return re.sub(r'\s+', ' ', el.get_text(' ', strip=True)).strip()


def inventory(html, url):
    soup = BeautifulSoup(html, 'html.parser')
    for el in soup.select('script,style,noscript'):
        el.decompose()
    links = []
    for el in soup.select('a[href],button'):
        label = text(el) or el.get('aria-label') or (el.img.get('alt', '') if el.img else '')
        links.append({'label': label, 'href': urljoin(url, el.get('href', '')),
                      'raw': el.get('href'), 'target': el.get('target'),
                      'modal': el.get('data-bs-target'), 'tag': el.name})
    return {
        'title': text(soup.title) if soup.title else '',
        'headings': [{'level': el.name, 'text': text(el)} for el in soup.select('h1,h2,h3')],
        'links': links,
        'images': [{'src': urljoin(url, el.get('src', '')), 'alt': el.get('alt', '')}
                   for el in soup.select('img[src]')],
        'forms': [{'id': f.get('id'), 'action': urljoin(url, f.get('action', '')),
                   'fields': [{'name': e.get('name'), 'type': e.get('type'),
                               'required': e.has_attr('required')} for e in f.select('input,select,textarea')]}
                  for f in soup.select('form')],
        'text': text(soup),
    }


def fetch_page(path):
    remote = WP if path.name == 'index.html' else urljoin(WP, REMOTE_SLUGS.get(path.stem, path.stem) + '/')
    dest = CACHE / (path.stem + '.html')
    try:
        if dest.exists():
            html, status, final = dest.read_text(encoding='utf-8'), 200, remote
        else:
            response = requests.get(remote, timeout=60)
            html, status, final = response.text, response.status_code, response.url
            if response.ok:
                dest.write_text(html, encoding='utf-8')
        result = {'file': path.name, 'remote': remote, 'status': status, 'final': final,
                  'local': inventory(path.read_text(encoding='utf-8'), 'http://localhost:8000/' + path.name)}
        if status == 200:
            result['wordpress'] = inventory(html, final)
        return result
    except requests.RequestException as exc:
        return {'file': path.name, 'remote': remote, 'error': str(exc)}


def main():
    CACHE.mkdir(parents=True, exist_ok=True)
    pages = [p for p in ROOT.glob('*.html') if p.name not in SKIP]
    results = []
    with concurrent.futures.ThreadPoolExecutor(max_workers=3) as pool:
        for result in pool.map(fetch_page, pages):
            results.append(result)
            print(result['file'], result.get('status', result.get('error')), flush=True)
    (CACHE / 'inventory.json').write_text(json.dumps(results, indent=2, ensure_ascii=False), encoding='utf-8')
    print('Saved', len(results), 'page comparisons to', CACHE / 'inventory.json')


if __name__ == '__main__':
    main()
