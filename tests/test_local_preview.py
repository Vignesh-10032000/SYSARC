"""Regression checks against the PHP dry-run preview, never production mail."""
import os
import json
import unittest
from pathlib import Path
from urllib.parse import unquote, urlsplit

import requests
from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parents[1]
BASE = os.environ.get('SYSARC_PREVIEW_URL', 'http://127.0.0.1:8000').rstrip('/')


class PreviewTests(unittest.TestCase):
    def test_client_logo_membership_stays_with_original_local_selection(self):
        policy = json.loads((ROOT / 'data/client-logo-policy.json').read_text(encoding='utf-8'))
        home = BeautifulSoup((ROOT / 'index.html').read_text(encoding='utf-8'), 'html.parser')
        groups = home.select('.logo-carousel-free-area')
        for container, expected in zip(groups, [policy['home_ticker'], policy['home_clients'] * 2]):
            self.assertEqual([e['src'] for e in container.select('.sp-lc-logo img')], [e['src'] for e in expected])
        customers = BeautifulSoup((ROOT / 'customers-partners.html').read_text(encoding='utf-8'), 'html.parser')
        indian, global_customers = customers.select('.fl-tabs-panel-content[role="tabpanel"]')
        public, private = indian.select('.fl-gallery')
        self.assertEqual([heading.get_text(' ', strip=True) for heading in indian.select('h3')],
                         ['Public Sector Customers', 'Private Sector Customers'])
        global_gallery, = global_customers.select('.fl-gallery')
        partners = customers.select_one('#channel_partner_logos .channelPartnerLogos')
        self.assertIsNone(partners.find_parent(class_='fl-tabs-panel-content'))
        for gallery, expected in zip((public, private, global_gallery, partners),
                                     policy['customer_groups'], strict=True):
            self.assertEqual([e['src'] for e in gallery.select('img')], [e['src'] for e in expected])

    def test_routes_and_aliases(self):
        for path in ['/', '/contact-us', '/contact-us/', '/lendperfect-los-retail.html',
                     '/qa-testing', '/services-channel-sales', '/standard--loan-management-system.html']:
            with self.subTest(path=path):
                response = requests.get(BASE + path, timeout=10)
                self.assertEqual(response.status_code, 200)
                self.assertIn('<html', response.text)

    def test_blog_routes_remain_on_wordpress(self):
        cases = {'/blog.html': 'https://sysarcinfomatix.com/blog/',
                 '/blog-detail.html': 'https://sysarcinfomatix.com/blog/',
                 '/blog/page/2': 'https://sysarcinfomatix.com/blog/page/2/',
                 '/blog/rbi-gold-loan-rules-lender-system-checklist': 'https://sysarcinfomatix.com/rbi-gold-loan-rules-lender-system-checklist/'}
        for path, target in cases.items():
            with self.subTest(path=path):
                response = requests.get(BASE + path, allow_redirects=False, timeout=10)
                self.assertEqual(response.status_code, 301)
                self.assertEqual(response.headers['Location'], target)

    def test_anonymized_articles_are_available_locally(self):
        for slug in ('the-neo-kids-in-town', 'the-world-of-apis'):
            with self.subTest(slug=slug):
                response = requests.get(f'{BASE}/blog/{slug}/', timeout=10)
                self.assertEqual(response.status_code, 200)
                self.assertEqual(response.url, f'{BASE}/{slug}')
                article = BeautifulSoup(response.text, 'html.parser').select_one('main article')
                self.assertIsNotNone(article)
                text = article.get_text(' ', strip=True).lower()
                self.assertNotIn('yes bank', text)
                self.assertEqual(text.count('leading private bank'), 2)

    def test_safe_product_card_opens_local_case_study(self):
        product = requests.get(BASE + '/safe.html', timeout=10)
        self.assertEqual(product.status_code, 200)
        card = BeautifulSoup(product.text, 'html.parser').select_one('.case-study-footer .listing-item')
        self.assertIsNotNone(card)
        for selector in ('a.image', 'a.title'):
            self.assertEqual(card.select_one(selector)['href'], '/safe-case-study.html')
        for path in ('/safe-case-study.html', '/safe-case-study/', '/blog/safe-case-study/'):
            with self.subTest(path=path):
                response = requests.get(BASE + path, timeout=10)
                self.assertEqual(response.status_code, 200)
                self.assertEqual(urlsplit(response.url).netloc, urlsplit(BASE).netloc)
                article = BeautifulSoup(response.text, 'html.parser').select_one('main article')
                self.assertIsNotNone(article)
                self.assertIn('locker management process', article.h2.get_text(' ', strip=True))

    def test_removed_logo_and_case_study_listing(self):
        self.assertEqual(requests.get(BASE + '/images/logos/yesbank.png', timeout=10).status_code, 404)
        for path in ('case-studies.html', 'safe_page_full.html'):
            with self.subTest(path=path):
                html = (ROOT / path).read_text(encoding='utf-8')
                soup = BeautifulSoup(html, 'html.parser')
                self.assertIsNone(soup.select_one('a[href*="/safe-case-study"]'))

    def test_private_files_are_not_served(self):
        for path in ['/.git/config', '/smtp_config.php', '/db_config.php',
                     '/tools/export_reference.py', '/scratch/parity/inventory.json',
                     '/view-leads.php', '/PHPMailer/SMTP.php', '/mail.log']:
            with self.subTest(path=path):
                self.assertEqual(requests.get(BASE + path, timeout=10).status_code, 404)

    def test_form_validation_and_dry_run(self):
        invalid = requests.post(BASE + '/mailer.php', data={}, timeout=10)
        self.assertEqual(invalid.status_code, 422)
        self.assertFalse(invalid.json()['success'])
        data = {'first_name': 'Parity Audit', 'email': 'audit@example.test',
                'phone': '9999999999', 'company': 'Local Preview', 'form_type': 'contact', 'message': 'Local dry-run check'}
        valid = requests.post(BASE + '/mailer.php', data=data, timeout=10)
        self.assertEqual(valid.status_code, 200)
        self.assertEqual(valid.headers.get('X-Sysarc-Preview'), 'dry-run')
        self.assertTrue(valid.json()['preview'])
        self.assertEqual(requests.get(BASE + '/mailer.php', timeout=10).status_code, 405)

    def test_quote_and_webinar_requirements(self):
        data = {'first_name': 'Parity', 'email': 'audit@example.test', 'phone': '9999999999',
                'company': 'Local Preview', 'form_type': 'quote'}
        self.assertEqual(requests.post(BASE + '/mailer.php', data=data, timeout=10).status_code, 422)
        data['last_name'] = 'Audit'
        self.assertEqual(requests.post(BASE + '/mailer.php', data=data, timeout=10).status_code, 200)
        webinar = {'first_name': 'Parity', 'email': 'audit@example.test', 'form_type': 'webinar'}
        self.assertTrue(requests.post(BASE + '/mailer.php', data=webinar, timeout=10).json()['preview'])

    def test_internal_assets_and_destinations_exist(self):
        for path in ROOT.glob('*.html'):
            if path.name.startswith('live_'):
                continue
            soup = BeautifulSoup(path.read_text(encoding='utf-8'), 'html.parser')
            for el in soup.select('a[href],img[src],script[src],link[rel=stylesheet]'):
                value = el.get('src') if el.name in ('img', 'script') else el.get('href')
                if not value or value.startswith(('#', 'data:', 'javascript:', 'mailto:', 'tel:')):
                    continue
                url = urlsplit(value)
                if url.scheme or url.netloc or not url.path:
                    continue
                target = ROOT / unquote(url.path.lstrip('/'))
                with self.subTest(page=path.name, target=value):
                    self.assertTrue(target.is_file(), 'Missing internal asset or navigation destination')


if __name__ == '__main__':
    unittest.main()
