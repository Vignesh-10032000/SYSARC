"""Browser regression tests for the issues in SysArc-website-Issues.odp.

Run (needs `pip install playwright`; uses Edge/Chrome already on the machine):

    python -m pytest tests/test_site_issues_regression.py -v

A throw-away PHP preview server (tools/preview-router.php, dry-run mail) is started automatically.
Set SYSARC_PREVIEW_URL to test an already running server instead, and SYSARC_BROWSER_CHANNEL
(default "msedge"; use "chrome" or "" for Playwright's bundled Chromium) to pick the browser.

Issues covered
  1. Contact form: validation messages unstyled / misaligned
  2. Get Quote: "message could not be sent" (UI of the error + request payload; the server side
     is covered by tests/test_mailer_failure.py)
  3. Responsive: mobile menu alignment and toggle button
  4. "Back to top" button not working properly
"""
import json
import os
import re
import shutil
import socket
import subprocess
import time
import unittest
from pathlib import Path

try:
    from playwright.sync_api import sync_playwright
except ImportError:  # pragma: no cover
    sync_playwright = None

ROOT = Path(__file__).resolve().parents[1]
PHP = shutil.which('php') or str(ROOT / 'scratch/runtime/php/php.exe')

RED = 'rgb(161, 25, 25)'
CONTACT_FORM = 'form[data-static-form][data-form-type=contact]'
QUOTE_FORM = '#pum-806 form[data-static-form]'
HEADER_STYLE = 'header-styles-css'
MENU_STYLE = 'responsive-menu-local-css'

_server = None
_playwright = None
_browser = None
BASE = None


def _free_port():
    with socket.socket() as sock:
        sock.bind(('127.0.0.1', 0))
        return sock.getsockname()[1]


def setUpModule():
    global _server, _playwright, _browser, BASE
    if sync_playwright is None:
        raise unittest.SkipTest('playwright is not installed')
    configured = os.environ.get('SYSARC_PREVIEW_URL')
    if configured:
        BASE = configured.rstrip('/')
    else:
        if not Path(PHP).is_file():
            raise unittest.SkipTest('PHP executable unavailable')
        port = _free_port()
        _server = subprocess.Popen([PHP, '-S', f'127.0.0.1:{port}', '-t', str(ROOT), str(ROOT / 'tools/preview-router.php')],
                                   cwd=ROOT, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
        BASE = f'http://127.0.0.1:{port}'
        for _ in range(50):
            try:
                socket.create_connection(('127.0.0.1', port), timeout=0.2).close()
                break
            except OSError:
                time.sleep(0.1)
    _playwright = sync_playwright().start()
    channel = os.environ.get('SYSARC_BROWSER_CHANNEL', 'msedge') or None
    try:
        _browser = _playwright.chromium.launch(channel=channel, headless=True)
    except Exception:
        _browser = _playwright.chromium.launch(headless=True)


def tearDownModule():
    if _browser:
        _browser.close()
    if _playwright:
        _playwright.stop()
    if _server:
        _server.terminate()


class BrowserCase(unittest.TestCase):
    def open(self, path, width=1280, height=800, **context_options):
        context = _browser.new_context(viewport={'width': width, 'height': height}, **context_options)
        self.addCleanup(context.close)
        page = context.new_page()
        self.errors = []
        page.on('pageerror', lambda error: self.errors.append(str(error)))
        page.goto(BASE + path, wait_until='load')
        # The preloader curtain covers the page for a moment.
        try:
            page.wait_for_function("document.body.classList.contains('loaded')", timeout=8000)
        except Exception:
            page.wait_for_timeout(3000)
        page.wait_for_timeout(500)
        # The cookie banner overlaps the bottom of the viewport.
        page.evaluate("document.querySelectorAll('#cookie-law-info-bar,.cli-modal-backdrop').forEach(e => e.remove())")
        return page


# --------------------------------------------------------------------------------------------
# 1. Contact form validation messages
# --------------------------------------------------------------------------------------------
class ContactFormStyleTests(BrowserCase):
    def submit_empty(self, page):
        page.evaluate(f"document.querySelector('{CONTACT_FORM}').requestSubmit()")
        page.wait_for_timeout(900)  # inputs have a 0.5s colour/shadow transition

    def test_empty_error_slots_take_no_space_before_submit(self):
        page = self.open('/contact-us.html')
        hidden = page.evaluate(f"""() => [...document.querySelectorAll('{CONTACT_FORM} .nf-error-wrap')]
            .map(e => getComputedStyle(e).display)""")
        self.assertGreaterEqual(len(hidden), 5)
        self.assertEqual(set(hidden), {'none'})

    def test_validation_messages_are_red_small_left_aligned_and_under_their_field(self):
        for width in (1280, 768, 390):
            with self.subTest(width=width):
                page = self.open('/contact-us.html', width=width)
                self.submit_empty(page)
                rows = page.evaluate(f"""() => [...document.querySelectorAll('{CONTACT_FORM} .nf-field-container.nf-error')].map(c => {{
                    const input = c.querySelector('.ninja-forms-field'), error = c.querySelector('.nf-error-wrap');
                    const i = input.getBoundingClientRect(), e = error.getBoundingClientRect(), cs = getComputedStyle(error);
                    return {{name: input.name, text: error.textContent, color: cs.color, align: cs.textAlign,
                             size: cs.fontSize, display: cs.display, ring: getComputedStyle(input).boxShadow,
                             dx: Math.abs(e.left - i.left), below: e.top - i.bottom, textLeft: (() => {{
                                 const r = document.createRange(); r.selectNodeContents(error);
                                 return Math.abs(r.getBoundingClientRect().left - i.left); }})()}} }})""")
                self.assertEqual({r['name'] for r in rows}, {'first_name', 'email', 'phone', 'company', 'message'})
                for row in rows:
                    with self.subTest(field=row['name']):
                        self.assertEqual(row['text'], 'This is a required field.')
                        self.assertEqual(row['color'], RED)
                        self.assertEqual(row['align'], 'left')
                        self.assertEqual(row['size'], '13px')
                        self.assertNotEqual(row['display'], 'none')
                        self.assertLessEqual(row['dx'], 2, 'error box must start at the field edge')
                        self.assertLessEqual(row['textLeft'], 6, 'error text must start at the field edge')
                        self.assertTrue(0 <= row['below'] <= 12, f"error must sit directly under the field: {row['below']}")
                        self.assertRegex(row['ring'], r'rgba?\(161, 25, 25', 'invalid field must be flagged')
                self.assertFalse(page.evaluate("document.documentElement.scrollWidth > document.documentElement.clientWidth"))

    def test_form_level_message_is_red_and_centered_under_the_button(self):
        page = self.open('/contact-us.html')
        self.submit_empty(page)
        info = page.evaluate(f"""() => {{
            const form = document.querySelector('{CONTACT_FORM}'), s = form.querySelector('.static-form-status');
            const b = form.querySelector('input[type=submit],button[type=submit]').getBoundingClientRect();
            const r = document.createRange(); r.selectNodeContents(s); const t = r.getBoundingClientRect();
            const cs = getComputedStyle(s);
            return {{text: s.textContent, color: cs.color, align: cs.textAlign, top: s.getBoundingClientRect().top - b.bottom,
                     center: Math.abs((t.left + t.right) / 2 - (b.left + b.right) / 2)}} }}""")
        self.assertEqual(info['text'], 'Please correct the errors before submitting this form.')
        self.assertEqual(info['color'], RED)
        self.assertEqual(info['align'], 'center')
        self.assertGreater(info['top'], 0)
        self.assertLessEqual(info['center'], 6, 'message must be centred on the Send Message button')

    def test_fixing_a_field_clears_its_error(self):
        page = self.open('/contact-us.html')
        self.submit_empty(page)
        page.fill(f'{CONTACT_FORM} [name=first_name]', 'Asha')
        state = page.evaluate(f"""() => {{
            const c = document.querySelector('{CONTACT_FORM} [name=first_name]').closest('.nf-field-container');
            return {{text: c.querySelector('.nf-error-wrap').textContent, display: getComputedStyle(c.querySelector('.nf-error-wrap')).display,
                     cls: c.className}} }}""")
        self.assertEqual(state['text'], '')
        self.assertEqual(state['display'], 'none')
        self.assertNotIn('nf-error', state['cls'].split())


# --------------------------------------------------------------------------------------------
# 2. Get Quote popup
# --------------------------------------------------------------------------------------------
class GetQuoteTests(BrowserCase):
    def open_quote(self, width=1280, height=800):
        page = self.open('/contact-us.html', width=width, height=height)
        page.click('footer a:has-text("Get Quote")')
        page.wait_for_selector(QUOTE_FORM, state='visible')
        page.wait_for_timeout(400)
        return page

    def fill(self, page):
        form = page.locator(QUOTE_FORM)
        for name, value in (('first_name', 'Nirmal'), ('last_name', 'Raj'), ('email', 'testing@gmail.com'),
                            ('phone', '+918998794574'), ('company', 'Chennai')):
            form.locator(f'[name={name}]').fill(value)
        form.locator('[name="lendperfect[]"][value=los]').check(force=True)
        form.locator('[name="other_products[]"][value=safe]').check(force=True)
        form.locator('[name="services[]"][value=channel-sales]').check(force=True)

    def test_server_error_message_spans_the_form_below_the_button(self):
        for width in (1280, 390):
            with self.subTest(width=width):
                page = self.open_quote(width=width, height=900)
                page.route('**/mailer.php', lambda route: route.fulfill(
                    status=500, content_type='application/json',
                    body=json.dumps({'success': False, 'message': 'Sorry, the message could not be sent. Please try again later.'})))
                self.fill(page)
                page.evaluate(f"document.querySelector('{QUOTE_FORM}').requestSubmit()")
                page.wait_for_function(f"document.querySelector('{QUOTE_FORM} .static-form-status').textContent.includes('could not be sent')")
                info = page.evaluate(f"""() => {{
                    const form = document.querySelector('{QUOTE_FORM}'), s = form.querySelector('.static-form-status');
                    const button = form.querySelector('[type=submit]').getBoundingClientRect(), box = s.getBoundingClientRect();
                    const columns = [...form.querySelectorAll('.listcheckbox-wrap')].map(e => e.getBoundingClientRect().bottom);
                    const content = form.querySelector('.nf-form-content').getBoundingClientRect();
                    const r = document.createRange(); r.selectNodeContents(s); const t = r.getBoundingClientRect();
                    return {{clear: getComputedStyle(s).clear, top: box.top, buttonBottom: button.bottom,
                             lowestColumn: Math.max(...columns), width: box.width, contentWidth: content.width,
                             lines: Math.round(t.height / parseFloat(getComputedStyle(s).lineHeight)),
                             color: getComputedStyle(s).color, align: getComputedStyle(s).textAlign}} }}""")
                self.assertEqual(info['clear'], 'both')
                self.assertGreaterEqual(info['top'], info['buttonBottom'])
                self.assertGreaterEqual(info['top'], info['lowestColumn'])
                self.assertGreaterEqual(info['width'], info['contentWidth'] * 0.9,
                                        'message must use the full form width, not the narrow Services column')
                self.assertLessEqual(info['lines'], 2 if width > 500 else 3)
                self.assertEqual(info['color'], RED)
                self.assertEqual(info['align'], 'center')
                self.assertFalse(page.evaluate("document.documentElement.scrollWidth > document.documentElement.clientWidth"))

    def test_submission_posts_the_quote_payload_and_goes_to_the_success_page(self):
        page = self.open_quote()
        seen = {}

        def respond(route):
            seen['body'] = route.request.post_data or ''
            seen['headers'] = route.request.headers
            route.fulfill(status=200, content_type='application/json',
                          body=json.dumps({'success': True, 'message': 'Thanks Nirmal! Your message has been received.'}))
        page.route('**/mailer.php', respond)
        self.fill(page)
        with page.expect_navigation(url=re.compile(r'form-submission-success-page')):
            page.evaluate(f"document.querySelector('{QUOTE_FORM}').requestSubmit()")
        body = seen['body']
        for fragment in ('name="first_name"\r\n\r\nNirmal', 'name="last_name"\r\n\r\nRaj', 'name="email"\r\n\r\ntesting@gmail.com',
                         'name="phone"\r\n\r\n+918998794574', 'name="company"\r\n\r\nChennai', 'name="form_type"\r\n\r\nquote',
                         'name="lendperfect[]"\r\n\r\nlos', 'name="other_products[]"\r\n\r\nsafe', 'name="services[]"\r\n\r\nchannel-sales'):
            self.assertIn(fragment, body)
        self.assertEqual(seen['headers'].get('x-requested-with'), 'XMLHttpRequest')

    def test_required_fields_block_submission_without_calling_the_server(self):
        page = self.open_quote()
        calls = []
        page.route('**/mailer.php', lambda route: (calls.append(1), route.abort()))
        page.evaluate(f"document.querySelector('{QUOTE_FORM}').requestSubmit()")
        page.wait_for_timeout(500)
        self.assertEqual(calls, [])
        self.assertIn('Please correct the errors', page.inner_text(f'{QUOTE_FORM} .static-form-status'))


# --------------------------------------------------------------------------------------------
# 3. Mobile menu
# --------------------------------------------------------------------------------------------
class MobileMenuTests(BrowserCase):
    VIEWPORTS = (390, 424, 600, 768, 991)

    def open_menu(self, width, path='/index.html'):
        page = self.open(path, width=width, height=844)
        page.click('#rmp_menu_trigger-5147')
        page.wait_for_function("document.querySelector('#rmp-container-5147').classList.contains('rmp-menu-open')")
        page.wait_for_timeout(700)  # slide-in transition
        return page

    def test_stylesheet_order_lets_the_theme_override_plugin_defaults_on_every_page(self):
        pages = [p for p in ROOT.glob('*.html') if f'id="{HEADER_STYLE}"' in p.read_text(encoding='utf-8')]
        self.assertGreaterEqual(len(pages), 30)
        for path in pages:
            html = path.read_text(encoding='utf-8')
            with self.subTest(page=path.name):
                menu, header = html.find(f'id="{MENU_STYLE}"'), html.find(f'id="{HEADER_STYLE}"')
                self.assertNotEqual(menu, -1, 'plugin menu stylesheet missing')
                self.assertLess(menu, header, 'plugin defaults must load before the theme header.css')
        self.assertNotIn('@import', (ROOT / 'css/static-site.css').read_text(encoding='utf-8'))

    def test_toggle_is_a_transparent_hamburger_inside_the_header(self):
        for width in self.VIEWPORTS:
            with self.subTest(width=width):
                page = self.open('/index.html', width=width, height=844)
                closed = page.evaluate("""() => { const t = document.querySelector('#rmp_menu_trigger-5147'), cs = getComputedStyle(t);
                    const r = t.getBoundingClientRect(), h = document.querySelector('.custom-header .fl-page-header').getBoundingClientRect();
                    return {w: r.width, h: r.height, bg: cs.backgroundColor, top: r.top, bottom: r.bottom, headerBottom: h.bottom, right: innerWidth - r.right} }""")
                self.assertEqual((closed['w'], closed['h']), (40, 40))
                self.assertEqual(closed['bg'], 'rgba(0, 0, 0, 0)')
                self.assertGreaterEqual(closed['top'], 0)
                self.assertLessEqual(closed['bottom'], closed['headerBottom'], 'toggle must not hang below the header')
                self.assertGreaterEqual(closed['right'], 10)
                page.click('#rmp_menu_trigger-5147')
                page.wait_for_timeout(700)
                opened = page.evaluate("""() => { const t = document.querySelector('#rmp_menu_trigger-5147'), cs = getComputedStyle(t), r = t.getBoundingClientRect();
                    return {bg: cs.backgroundColor, w: r.width, h: r.height, top: r.top,
                            headerBottom: document.querySelector('.custom-header .fl-page-header').getBoundingClientRect().bottom, bottom: r.bottom,
                            active: t.classList.contains('is-active')} }""")
                self.assertTrue(opened['active'])
                self.assertEqual(opened['bg'], 'rgba(0, 0, 0, 0)', 'open toggle must not turn into a green block')
                self.assertEqual((opened['w'], opened['h']), (40, 40))
                self.assertLessEqual(opened['bottom'], opened['headerBottom'])

    def test_open_menu_is_a_clean_white_panel_with_no_dark_bands_and_a_fully_visible_cta(self):
        for width in self.VIEWPORTS:
            with self.subTest(width=width):
                page = self.open_menu(width)
                info = page.evaluate("""() => {
                    const q = s => document.querySelector(s), box = e => e.getBoundingClientRect();
                    const container = q('#rmp-container-5147'), menu = q('#rmp-menu-5147'), cta = q('#rmp-menu-5147 > li.headerConnectBtn > a');
                    const c = box(container), m = box(menu), a = box(cta), h = box(q('.custom-header .fl-page-header'));
                    const hit = document.elementFromPoint(a.left + a.width / 2, a.top + a.height / 2);
                    return {containerBg: getComputedStyle(container).backgroundColor, menuBg: getComputedStyle(menu).backgroundColor,
                            titleDisplay: getComputedStyle(q('#rmp-menu-title-5147')).display,
                            containerTop: c.top, headerBottom: h.bottom, menuTop: m.top, menuBottom: m.bottom,
                            ctaHeight: a.height, ctaWidth: a.width, ctaBottom: a.bottom, ctaHit: !!hit && (hit === cta || cta.contains(hit)),
                            ctaInsideMenu: a.bottom <= m.bottom + 1, viewportWidth: innerWidth, scrollWidth: document.documentElement.scrollWidth,
                            links: [...menu.querySelectorAll(':scope > li > a')].map(e => e.textContent.trim())} }""")
                self.assertEqual(info['containerBg'], 'rgb(255, 255, 255)')
                self.assertEqual(info['titleDisplay'], 'none', 'the empty dark title strip must stay hidden')
                self.assertAlmostEqual(info['menuTop'], info['headerBottom'], delta=2, msg='menu must start right under the header')
                self.assertGreaterEqual(info['ctaHeight'], 40, "Let's Connect must not be clipped")
                self.assertTrue(info['ctaInsideMenu'], "Let's Connect must be inside the menu panel")
                self.assertTrue(info['ctaHit'], "Let's Connect must be clickable (nothing on top of it)")
                self.assertLessEqual(info['ctaWidth'], info['viewportWidth'] - 40 + 1)
                self.assertEqual(info['scrollWidth'], info['viewportWidth'], 'menu must not cause horizontal scrolling')
                self.assertEqual(info['links'][:4], ['Home', 'Products', 'About Us', 'Resources'])

    def test_submenu_toggles_are_centred_in_their_rows_and_not_blue_blocks(self):
        for width in self.VIEWPORTS:
            with self.subTest(width=width):
                page = self.open_menu(width)
                rows = page.evaluate("""() => [...document.querySelectorAll('#rmp-menu-5147 > li.rmp-menu-item-has-children')].map(li => {
                    const a = li.querySelector(':scope > a').getBoundingClientRect(), b = li.querySelector(':scope > .rmp-menu-subarrow'),
                          r = b.getBoundingClientRect(), cs = getComputedStyle(b);
                    return {label: li.querySelector(':scope > a').textContent.trim(), dy: Math.abs((a.top + a.bottom) / 2 - (r.top + r.bottom) / 2),
                            heightDiff: Math.abs(a.height - r.height), width: r.width, bg: cs.backgroundColor, gapToEdge: innerWidth - r.right,
                            noOverlap: r.left >= a.right - 1, display: cs.display} })""")
                self.assertEqual([r['label'] for r in rows], ['Products', 'About Us', 'Resources'])
                for row in rows:
                    with self.subTest(row=row['label']):
                        self.assertLessEqual(row['dy'], 1, 'toggle must be vertically centred on its row')
                        self.assertLessEqual(row['heightDiff'], 1, 'toggle must be as tall as its row')
                        self.assertGreaterEqual(row['width'], 44, 'touch target')
                        self.assertNotEqual(row['bg'], 'rgb(0, 149, 217)', 'plugin default blue block must be gone')
                        self.assertEqual(row['bg'], 'rgb(255, 255, 255)')
                        self.assertTrue(row['noOverlap'])

    def test_submenus_expand_collapse_and_stay_aligned(self):
        page = self.open_menu(390)
        toggle = '#rmp-menu-item-880 > .rmp-menu-subarrow'
        self.assertEqual(page.get_attribute(toggle, 'aria-expanded'), 'false')
        page.click(toggle)
        page.wait_for_timeout(500)
        self.assertEqual(page.get_attribute(toggle, 'aria-expanded'), 'true')
        state = page.evaluate("""() => { const li = document.querySelector('#rmp-menu-item-880'), sub = li.querySelector(':scope > .rmp-submenu'),
            b = li.querySelector(':scope > .rmp-menu-subarrow'), a = li.querySelector(':scope > a').getBoundingClientRect(), r = b.getBoundingClientRect(),
            s = sub.getBoundingClientRect(), links = [...sub.querySelectorAll(':scope > li > a')].map(e => e.textContent.trim());
            return {subVisible: getComputedStyle(sub).display !== 'none', subTop: s.top, rowBottom: a.bottom, dy: Math.abs((a.top + a.bottom) / 2 - (r.top + r.bottom) / 2),
                    flipped: getComputedStyle(b).transform, links, subWidth: s.width, liWidth: li.getBoundingClientRect().width,
                    scrollWidth: document.documentElement.scrollWidth, innerWidth: innerWidth} }""")
        self.assertTrue(state['subVisible'])
        self.assertGreaterEqual(state['subTop'], state['rowBottom'] - 1, 'submenu opens below its parent row')
        self.assertLessEqual(state['dy'], 1, 'toggle stays centred on the parent row while open')
        self.assertEqual(state['flipped'], 'matrix(-1, 0, 0, -1, 0, 0)', 'arrow flips when open')
        self.assertAlmostEqual(state['subWidth'], state['liWidth'], delta=1, msg='submenu spans the full row')
        self.assertIn('Loan Origination Solutions', state['links'])
        self.assertEqual(state['scrollWidth'], state['innerWidth'])
        page.click(toggle)
        page.wait_for_timeout(500)
        self.assertEqual(page.get_attribute(toggle, 'aria-expanded'), 'false')

    def test_menu_closes_with_the_toggle_and_works_on_other_pages(self):
        for path in ('/contact-us.html', '/safe.html', '/careers.html'):
            with self.subTest(page=path):
                page = self.open_menu(390, path)
                self.assertTrue(page.is_visible('#rmp-menu-5147 > li.headerConnectBtn > a'))
                page.click('#rmp_menu_trigger-5147')
                page.wait_for_timeout(700)
                self.assertFalse(page.evaluate("document.querySelector('#rmp-container-5147').classList.contains('rmp-menu-open')"))

    def test_desktop_menu_is_not_affected(self):
        page = self.open('/index.html', width=1280)
        self.assertFalse(page.is_visible('#rmp_menu_trigger-5147'))
        self.assertTrue(page.is_visible('.custom-header .fl-page-header'))
        self.assertTrue(page.is_visible('a:has-text("Let\'s Connect") >> nth=0'))


# --------------------------------------------------------------------------------------------
# 4. Back to top
# --------------------------------------------------------------------------------------------
class BackToTopTests(BrowserCase):
    LONG_PAGES = ('/index.html', '/safe.html', '/lendperfect-los-retail.html', '/careers.html', '/fundperfect.html')
    SHORT_PAGES = ('/contact-us.html', '/company.html', '/webinars.html', '/management-team.html')

    def scroll_down(self, page, amount):
        page.mouse.wheel(0, amount)
        page.wait_for_function("window.scrollY > 200")
        page.wait_for_function("getComputedStyle(document.querySelector('#backTwoTop')).display !== 'none'")
        page.wait_for_timeout(500)  # let the fade-in finish and the wheel scroll settle

    def scroll_y(self, page):
        return page.evaluate('Math.round(window.scrollY)')

    def test_click_starts_scrolling_immediately_and_reaches_the_top(self):
        # Regression: jQuery's 2.5s animation fought `scroll-behavior: smooth`, so for ~2s nothing
        # moved (or it stalled part way) and the button looked dead.
        for path in self.LONG_PAGES + self.SHORT_PAGES:
            with self.subTest(page=path):
                page = self.open(path)
                self.scroll_down(page, 1500 if path in self.LONG_PAGES else 400)
                start = self.scroll_y(page)
                page.click('#backTwoTop')
                page.wait_for_timeout(350)
                moved = self.scroll_y(page)
                self.assertLess(moved, start - 40, f'page must start moving within 350ms (was {start}, now {moved})')
                page.wait_for_function('window.scrollY === 0', timeout=2500)
                self.assertEqual(self.errors, [])

    def test_button_hides_at_the_top_and_shows_when_scrolled(self):
        page = self.open('/index.html')
        self.assertEqual(page.evaluate("getComputedStyle(document.querySelector('#backTwoTop')).display"), 'none')
        self.scroll_down(page, 1200)
        page.wait_for_function("getComputedStyle(document.querySelector('#backTwoTop')).opacity === '1'", timeout=3000)
        page.click('#backTwoTop')
        page.wait_for_function('window.scrollY === 0', timeout=2500)
        page.wait_for_function("getComputedStyle(document.querySelector('#backTwoTop')).display === 'none'", timeout=3000)

    def test_second_click_while_scrolling_and_repeat_use_still_work(self):
        page = self.open('/lendperfect-los-retail.html')
        for _ in range(2):
            self.scroll_down(page, 1500)
            page.click('#backTwoTop')
            page.wait_for_timeout(150)
            if page.is_visible('#backTwoTop'):
                page.click('#backTwoTop')
            page.wait_for_function('window.scrollY === 0', timeout=3000)
            page.wait_for_timeout(600)

    def test_button_is_clickable_not_covered_and_accessible(self):
        page = self.open('/index.html')
        self.scroll_down(page, 1500)
        info = page.evaluate("""() => { const b = document.querySelector('#backTwoTop'), r = b.getBoundingClientRect(),
            hit = document.elementFromPoint(r.left + r.width / 2, r.top + r.height / 2);
            return {hit: hit === b, href: b.getAttribute('href'), role: b.getAttribute('role'), label: b.getAttribute('aria-label'),
                    inViewport: r.top >= 0 && r.bottom <= innerHeight && r.left >= 0 && r.right <= innerWidth,
                    w: r.width, h: r.height, pos: getComputedStyle(b).position} }""")
        self.assertTrue(info['hit'], 'nothing may cover the button')
        self.assertTrue(info['inViewport'])
        self.assertEqual(info['pos'], 'fixed')
        self.assertNotIn('javascript', info['href'])
        self.assertEqual(info['role'], 'button')
        self.assertEqual(info['label'], 'Back to top')
        self.assertGreaterEqual(min(info['w'], info['h']), 40)

    def test_keyboard_activation(self):
        page = self.open('/safe.html')
        self.scroll_down(page, 1500)
        page.focus('#backTwoTop')
        page.keyboard.press('Enter')
        page.wait_for_function('window.scrollY === 0', timeout=3000)
        self.assertNotIn('#top', page.url, 'activating the button must not change the URL')

    def test_mobile_viewport(self):
        page = self.open('/index.html', width=390, height=844)
        self.scroll_down(page, 1500)
        page.click('#backTwoTop')
        page.wait_for_function('window.scrollY === 0', timeout=3000)

    def test_reduced_motion_jumps_to_the_top_immediately(self):
        page = self.open('/index.html', reduced_motion='reduce')
        self.scroll_down(page, 1500)
        page.click('#backTwoTop')
        page.wait_for_timeout(250)
        self.assertEqual(self.scroll_y(page), 0)

    def test_every_page_with_the_button_loads_the_shared_handler(self):
        checked = 0
        for path in ROOT.glob('*.html'):
            html = path.read_text(encoding='utf-8')
            if 'id="backTwoTop"' in html:
                checked += 1
                with self.subTest(page=path.name):
                    self.assertRegex(html, r'/js/static-site\.js\?v=[0-9a-f]{12}')
        self.assertGreater(checked, 30)


if __name__ == '__main__':
    unittest.main()
