"""Build a standalone static preview from the approved public reference snapshots.

No WordPress server, admin access, database or WordPress form API is used at runtime.
Frontend asset licenses and source comments are retained. Run audit_parity.py first.
"""
import argparse
import copy
import html
import hashlib
import json
import re
import shutil
import threading
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path
from urllib.parse import urljoin, urlparse, unquote

import requests
import tinycss2
from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parents[1]
CACHE = ROOT / 'scratch/parity'
ORIGIN = 'https://sysarcinfomatix.com/'
CSS_URL = re.compile(r'url\(\s*([\'"]?)([^)\'"\s]+)\1\s*\)')
SCRIPT_ASSET = re.compile(r'https?://sysarcinfomatix\.com/(?:wp-content|wp-includes)/[^"\'\s<>\)]+?\.(?:png|jpe?g|gif|svg|webp|woff2?|ttf|mp4|pdf)(?:\?[^"\'\s<>\)]*)?')
SKIP_IDS = ('nf-', 'tmpl-nf-', 'backbone-', 'underscore-', 'contact-form-7-', 'swv-', 'wp-i18n-', 'wp-hooks-')


def versioned_asset(path):
    digest = hashlib.sha256((ROOT / path).read_bytes()).hexdigest()[:12]
    return f'/{path}?v={digest}'


class Exporter:
    def __init__(self, output, refresh_css=False):
        self.output = output
        self.refresh_css = refresh_css
        self.urls = {}
        self.lock = threading.RLock()
        self.failures = []
        form_source = ROOT / 'data/form-templates.json'
        if not form_source.exists():
            form_source = CACHE / 'reference-forms.json'
        self.forms = json.loads(form_source.read_text(encoding='utf-8'))
        inventory = json.loads((CACHE / 'inventory.json').read_text(encoding='utf-8'))
        self.pages = [r for r in inventory if r.get('status') == 200]
        self.routes = {'/': 'index.html'}
        self.routes.update({urlparse(r['remote']).path: r['file'] for r in self.pages})
        self.routes['/safe-case-study/'] = 'safe-case-study.html'
        policy = ROOT / 'data/client-logo-policy.json'
        self.logo_policy = json.loads(policy.read_text(encoding='utf-8')) if policy.exists() else {}

    def preserve_client_logos(self, soup, filename):
        """Keep the approved logos in each customer or partner gallery."""
        def replace_items(container, selector, images):
            items = container.select(selector)
            if not items:
                return
            template = copy.deepcopy(items[0])
            parent = items[0].parent
            for item in items:
                item.decompose()
            for image in images:
                item = copy.deepcopy(template)
                img = item.select_one('img')
                img['src'], img['alt'] = image['src'], image['alt']
                if img.has_attr('title'):
                    img['title'] = image['alt']
                for attribute in ('srcset', 'sizes', 'width', 'height'):
                    img.attrs.pop(attribute, None)
                parent.append(item)

        if filename == 'index.html' and self.logo_policy:
            groups = soup.select('.logo-carousel-free-area')
            if len(groups) >= 2:
                replace_items(groups[0], '.swiper-slide', self.logo_policy['home_ticker'])
                replace_items(groups[1], '.swiper-slide', self.logo_policy['home_clients'] * 2)
        elif filename == 'customers-partners.html' and self.logo_policy:
            galleries = (
                ('[role="tabpanel"][data-index="0"] [data-post-id="334"] .fl-gallery', '.fl-gallery-item'),
                ('[role="tabpanel"][data-index="0"] [data-post-id="6045"] .fl-gallery', '.fl-gallery-item'),
                ('[role="tabpanel"][data-index="1"] [data-post-id="339"] .fl-gallery', '.fl-gallery-item'),
                ('#channel_partner_logos .fl-mosaicflow-content', '.fl-mosaicflow-item'),
            )
            for (gallery_selector, item_selector), images in zip(galleries, self.logo_policy['customer_groups'], strict=True):
                gallery = soup.select_one(gallery_selector)
                if gallery is not None:
                    items = {
                        '/assets/reference' + urlparse(item.img['src']).path: item
                        for item in gallery.select(item_selector) if item.img
                    }
                    if all(image['src'] in items for image in images):
                        for item in gallery.select(item_selector):
                            item.extract()
                        for image in images:
                            gallery.append(items[image['src']])
                    else:
                        replace_items(gallery, item_selector, images)

    def css_url(self, raw, base):
        if raw.startswith(('data:', '#', '%23')):
            return raw
        return self.asset(urljoin(base, raw))

    def rewrite_css(self, source, base):
        """Parse URL tokens so nested SVG paint URLs in data URIs stay intact."""
        tokens = tinycss2.parse_component_value_list(source)

        def walk(values):
            for token in values:
                if token.type == 'url':
                    result = self.css_url(token.value, base)
                    token.value = result
                    token.representation = 'url(' + json.dumps(result) + ')'
                elif token.type == 'function' and token.lower_name == 'url':
                    args = [arg for arg in token.arguments if arg.type not in ('whitespace', 'comment')]
                    if len(args) == 1 and args[0].type == 'string':
                        result = self.css_url(args[0].value, base)
                        args[0].value = result
                        args[0].representation = json.dumps(result)
                else:
                    walk(getattr(token, 'content', []) or getattr(token, 'arguments', []))
        walk(tokens)
        return tinycss2.serialize(tokens)

    def script_assets(self, source):
        for url in set(SCRIPT_ASSET.findall(source.replace('\\/', '/'))):
            self.asset(url)

    def asset(self, url):
        if not url or url.startswith(('data:', '#', 'blob:')):
            return url
        for asset_directory in ('images', 'assets/reference'):
            if not url.startswith('/' + asset_directory + '/'):
                continue
            source = (ROOT / url.lstrip('/')).resolve()
            if source.is_file() and source.is_relative_to(ROOT / asset_directory):
                target = self.output / url.lstrip('/')
                if target.resolve() != source and not target.exists():
                    target.parent.mkdir(parents=True, exist_ok=True)
                    shutil.copyfile(source, target)
                return url
        url = urljoin(ORIGIN, url)
        parsed = urlparse(url)
        if parsed.scheme not in ('http', 'https'):
            return url
        with self.lock:
            if url in self.urls:
                return self.urls[url]
            path = unquote(parsed.path).lstrip('/')
            if '..' in Path(path).parts or not path:
                return url
            relative = 'assets/reference/' + ('' if parsed.netloc == 'sysarcinfomatix.com' else 'external/' + parsed.netloc + '/') + path
            # Cache dynamic CSS endpoints separately by query, avoiding collisions.
            if parsed.query and not Path(path).suffix:
                relative += '-' + hashlib.sha256(parsed.query.encode()).hexdigest()[:10] + '.css'
            self.urls[url] = '/' + relative
        dest = self.output / relative
        if dest.exists() and not (self.refresh_css and path.endswith('.css')):
            if path.endswith('.js'):
                source = dest.read_text(encoding='utf-8-sig')
                self.script_assets(source.replace('/assets/reference/wp-content/', 'https://sysarcinfomatix.com/wp-content/'))
                if path.endswith('/bb-theme-child/custom.js') and 'if (!modalElement) return;' not in source:
                    source = source.replace('const modal = new bootstrap.Modal(modalElement);', 'if (!modalElement) return;\n  const modal = new bootstrap.Modal(modalElement);')
                    dest.write_text(source, encoding='utf-8')
            return '/' + relative
        try:
            response = requests.get(url, timeout=60)
            response.raise_for_status()
            data = response.content
            content_type = response.headers.get('Content-Type', '')
            if 'text/html' in content_type:
                raise ValueError('Received HTML for an asset')
            if path.endswith('.css') or 'text/css' in content_type:
                source = data.decode('utf-8-sig')
                data = self.rewrite_css(source, url).encode('utf-8')
            elif path.endswith('.js'):
                self.script_assets(data.decode('utf-8-sig'))
                if path.endswith('/bb-theme-child/custom.js'):
                    data = data.replace(b"const modal = new bootstrap.Modal(modalElement);", b"if (!modalElement) return;\n  const modal = new bootstrap.Modal(modalElement);")
                # Localize asset roots in slideshow/layout runtime configuration.
                data = data.replace(b'https://sysarcinfomatix.com/wp-content/', b'/assets/reference/wp-content/')
                data = data.replace(b'https:\\/\\/sysarcinfomatix.com\\/wp-content\\/', b'/assets/reference/wp-content/')
            dest.parent.mkdir(parents=True, exist_ok=True)
            dest.write_bytes(data)
            return '/' + relative
        except (requests.RequestException, ValueError) as exc:
            with self.lock:
                self.failures.append({'url': url, 'error': str(exc)})
                self.urls[url] = url
            return url

    def link(self, href):
        if not href or href.startswith(('#', 'javascript:', 'mailto:', 'tel:')):
            return href
        url = urlparse(urljoin(ORIGIN, href))
        if url.netloc not in ('sysarcinfomatix.com', 'www.sysarcinfomatix.com'):
            return href
        route = url.path.rstrip('/') + '/' if url.path != '/' else '/'
        if route in self.routes:
            return '/' + self.routes[route] + ('?' + url.query if url.query else '') + ('#' + url.fragment if url.fragment else '')
        # Articles and downloads retain their published destination.
        return url.geturl()

    def static_form(self, container):
        container_id = container.get('id', '')
        template_id = re.sub(r'_\d+(?=-cont$)', '', container_id)
        template = self.forms.get(template_id)
        if not template:
            return
        replacement = BeautifulSoup(template, 'html.parser').select_one('.nf-form-cont')
        suffix = container_id.removesuffix('-cont').removeprefix(template_id.removesuffix('-cont'))
        if suffix:
            # Match Ninja Forms' instance IDs so labels and popup scripts target this copy.
            instance_id = re.compile(r'^(nf-(?:form-(?:title-|errors-)?|(?:label-)?field-(?:hp-)?|error-))(\d+)(?=-|$)')
            for element in [replacement, *replacement.find_all()]:
                for attr in ('id', 'for', 'aria-labelledby', 'aria-describedby'):
                    if attr in element.attrs:
                        element[attr] = ' '.join(instance_id.sub(r'\g<1>\g<2>' + suffix, token)
                                                  for token in element[attr].split())
                if element.has_attr('data-field-id'):
                    element['data-field-id'] += suffix
        form = replacement.select_one('form')
        form['action'], form['method'], form['data-static-form'] = '/mailer.php', 'post', ''
        form['data-form-type'] = {'nf-form-5-cont':'contact', 'nf-form-3-cont':'demo'}.get(template_id, 'quote')
        for field in form.select('input,textarea,select'):
            label = field.find_parent(class_='nf-field-container')
            label = label.select_one('.nf-field-label') if label else None
            label = label.get_text(' ', strip=True).lower() if label else ''
            old = field.get('name', '')
            if 'hp-' in field.get('id', ''):
                name = 'website'
            elif field.get('type') == 'submit':
                continue
            elif field.get('type') == 'checkbox':
                name = {'nf-field-10':'lendperfect[]', 'nf-field-12':'other_products[]', 'nf-field-15':'services[]'}.get(old, old)
            elif 'first name' in label:
                name = 'first_name'
            elif 'last name' in label:
                name = 'last_name'
            elif 'email' in label:
                name = 'email'
            elif 'phone' in label:
                name = 'phone'
            elif 'company' in label:
                name = 'company'
            elif 'message' in label or 'comment' in label:
                name = 'message'
            else:
                name = old
            field['name'] = name
        status = BeautifulSoup('<div class="static-form-status" role="status" aria-live="polite"></div>', 'html.parser').div
        form.append(status)
        container.replace_with(replacement)

    def page(self, row):
        filename = row['file']
        # Match Chromium's HTML5 repair of nested paragraphs and malformed legacy markup.
        soup = BeautifulSoup((CACHE / (Path(filename).stem + '.html')).read_text(encoding='utf-8'), 'html5lib')
        self.preserve_client_logos(soup, filename)
        if filename == 'case-studies.html':
            for card in soup.select('.listing-item:has(a[href*="/safe-case-study"])'):
                listing = card.parent
                card.decompose()
                if not listing.select_one('.listing-item'):
                    module = listing.find_parent(class_='caseStudyGrp')
                    heading = module.find_previous_sibling(class_='fl-node-6870c65f609b1')
                    if heading:
                        heading.decompose()
                    module.decompose()
        for el in soup.select('link[rel="https://api.w.org/"],link[rel=EditURI],link[rel=shortlink],meta[name=generator]'):
            el.decompose()
        for el in list(soup.select('script')):
            sid, src = el.get('id', ''), el.get('src', '')
            body = el.string or el.get_text()
            if sid.startswith(SKIP_IDS) or any(x in src for x in ('lemlist.com', 'googletagmanager.com', 'google-analytics.com')) or any(x in body for x in ('nfForms', 'nfFrontEnd', 'gtag(', 'gtm.start', 'wpcf7 =')):
                el.decompose()
        for el in list(soup.select('noscript iframe[src*="googletagmanager"]')):
            el.decompose()
        for container in list(soup.select('.nf-form-cont')):
            self.static_form(container)
        for form in soup.select('form.wpcf7-form'):
            form['action'], form['method'], form['data-static-form'] = '/mailer.php', 'post', ''
            form['data-form-type'], form['data-success-action'] = 'career', 'message'
            names = {'your-name':'first_name', 'your-email':'email', 'contact-no':'phone',
                     'job-title':'job_title', 'date-568':'date_of_birth', 'file':'resume'}
            for field in list(form.select('input,textarea,select')):
                name = field.get('name', '')
                if name.startswith('_wpcf7'):
                    field.decompose()
                    continue
                if name in names:
                    field['name'] = names[name]
                if 'wpcf7-validates-as-required' in field.get('class', []):
                    field['required'] = ''
            form.append(BeautifulSoup('<div class="static-form-status" role="status" aria-live="polite"></div>', 'html.parser').div)
        for el in soup.select('a[href]'):
            el['href'] = self.link(el['href'])
        for el in soup.select('img[src=""]'):
            # Empty profile-modal placeholders must not request the current HTML page as an image.
            el['src'] = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="1" height="1"/%3E'
        for el in soup.select('link[rel=canonical]'):
            el['href'] = '/' + filename
        tasks = []
        for el in soup.select('script[src],link[href],img[src],source[src],video[poster],iframe[src]'):
            attr = 'href' if el.name == 'link' else 'poster' if el.name == 'video' else 'src'
            url = el.get(attr, '')
            if el.name == 'iframe' or (el.name == 'script' and ('zohopublic' in url or 'zohocdn' in url)):
                continue
            if el.name == 'link' and not set(el.get('rel', [])).intersection({'stylesheet', 'icon', 'apple-touch-icon', 'preload'}):
                continue
            if el.name == 'link' and el.get('as') not in (None, 'font', 'style', 'image', 'script'):
                continue
            tasks.append((el, attr, url))
        for el in soup.select('video[src]'):
            tasks.append((el, 'src', el['src']))
        # Download independent assets concurrently; nested stylesheet dependencies are resolved recursively.
        with ThreadPoolExecutor(max_workers=4) as pool:
            results = list(pool.map(lambda t: self.asset(t[2]), tasks))
        for (el, attr, _), url in zip(tasks, results):
            el[attr] = url
            if el.has_attr('integrity'):
                del el['integrity']
        subscribe = {}
        for source_script in soup.select('script[src*="layout.js"]'):
            source_file = self.output / source_script['src'].lstrip('/')
            if source_file.exists():
                source = source_file.read_text(encoding='utf-8-sig')
                for node, action, redirect in re.findall(r"new FLBuilderSubscribeForm\(\{id:'([^']+)',successAction:'([^']*)',successUrl:'([^']*)'", source):
                    subscribe[node] = (action, html.unescape(redirect))
        for form in soup.select('.fl-subscribe-form'):
            module = form.find_parent(class_='fl-module')
            action, redirect = subscribe.get(module.get('data-node'), ('message', ''))
            form.name = 'form'
            form['data-static-form'], form['data-form-type'] = '', 'webinar'
            form['action'], form['method'] = '/mailer.php', 'post'
            form['data-success-action'], form['data-redirect'] = action, redirect
            for field in form.select('input'):
                field['required'] = ''
                field['name'] = 'email' if field.get('type') == 'email' else 'first_name'
            form.append(BeautifulSoup('<div class="static-form-status" role="status" aria-live="polite"></div>', 'html.parser').div)
        for el in soup.select('[srcset]'):
            sources = []
            for value in el['srcset'].split(','):
                parts = value.strip().split()
                if parts:
                    parts[0] = self.asset(parts[0])
                    sources.append(' '.join(parts))
            el['srcset'] = ', '.join(sources)
        for el in soup.select('[style]'):
            el['style'] = self.rewrite_css(el['style'], ORIGIN)
        for el in soup.select('style'):
            # html5lib exposes stylesheet content through .string, not .get_text().
            el.string = self.rewrite_css(str(el.string or ''), ORIGIN)
        for el in soup.select('script:not([src])'):
            body = el.string or el.get_text()
            self.script_assets(body)
            body = body.replace('https://sysarcinfomatix.com/wp-content/', '/assets/reference/wp-content/')
            body = body.replace('https:\\/\\/sysarcinfomatix.com\\/wp-content\\/', '/assets/reference/wp-content/')
            el.string = body
        # Profile photos, gallery full-size images and video sources are also carried in data attributes.
        for el in soup.select('*'):
            for attr, value in list(el.attrs.items()):
                if not attr.startswith('data-') or not isinstance(value, str):
                    continue
                for url in set(SCRIPT_ASSET.findall(value.replace('\\/', '/'))):
                    target = self.asset(url)
                    value = value.replace(url, target).replace(url.replace('/', '\\/'), target)
                el[attr] = value
        script = soup.new_tag('script', src=versioned_asset('js/static-site.js'))
        soup.body.append(script)
        soup.head.append(soup.new_tag('link', rel='stylesheet', href=versioned_asset('css/static-site.css')))
        # The Responsive Menu plugin defaults must come *before* the theme's header.css (as on the
        # WordPress site) so the theme's mobile menu styles win. Importing them from static-site.css
        # put them last in the cascade and overrode the theme.
        header_css = soup.select_one('link#header-styles-css')
        if header_css and not soup.select_one('link#responsive-menu-local-css'):
            header_css.insert_before(soup.new_tag('link', rel='stylesheet', id='responsive-menu-local-css',
                                                  media='all', href=versioned_asset('css/responsive-menu-local.css')))
        serialized = '\n'.join(line.rstrip() for line in str(soup).splitlines()) + '\n'
        (self.output / filename).write_text(serialized, encoding='utf-8')
        print('Built', filename, flush=True)

    def run(self, names=None):
        self.output.mkdir(parents=True, exist_ok=True)
        pages = self.pages if not names else [r for r in self.pages if Path(r['file']).stem in names]
        for row in pages:
            self.page(row)
        (CACHE / 'export-assets.json').write_text(json.dumps(self.urls, indent=2), encoding='utf-8')
        (CACHE / 'export-errors.json').write_text(json.dumps(self.failures, indent=2), encoding='utf-8')
        print('Assets:', len(self.urls), 'Failures:', len(self.failures), flush=True)


if __name__ == '__main__':
    parser = argparse.ArgumentParser()
    parser.add_argument('--output', type=Path, required=True)
    parser.add_argument('--pages', nargs='*')
    parser.add_argument('--refresh-css', action='store_true')
    args = parser.parse_args()
    Exporter(args.output.resolve(), args.refresh_css).run(args.pages)
