"""Keep HTML5 parsing from erasing the reference's inline styles."""
import json
import tempfile
import unittest
from pathlib import Path
from unittest.mock import patch

from bs4 import BeautifulSoup
from tools.export_reference import Exporter, ROOT


class InlineStylesTests(unittest.TestCase):
    def test_html5_export_retains_inline_layout_css(self):
        fixture_root = ROOT / 'scratch/parity/export-fixtures'
        fixture_root.mkdir(parents=True, exist_ok=True)
        with tempfile.TemporaryDirectory(dir=fixture_root) as folder:
            folder = Path(folder)
            (folder / 'fixture.html').write_text(
                '<!doctype html><html><head><style id="layout">'
                '.wp-block-columns{display:flex;gap:24px}'
                '</style></head><body><main>Fixture</main></body></html>', encoding='utf-8')
            exporter = Exporter.__new__(Exporter)
            exporter.output = folder / 'output'
            exporter.output.mkdir()
            exporter.logo_policy = {}
            with patch('tools.export_reference.CACHE', folder):
                exporter.page({'file': 'fixture.html'})
            result = BeautifulSoup((exporter.output / 'fixture.html').read_text(encoding='utf-8'), 'html.parser')
            self.assertIn('display:flex', result.select_one('#layout').string)
            self.assertIn('gap:24px', result.select_one('#layout').string)


class StaticFormTests(unittest.TestCase):
    def test_duplicate_demo_form_uses_distinct_ids_and_demo_submission(self):
        exporter = Exporter.__new__(Exporter)
        exporter.forms = json.loads((ROOT / 'data/form-templates.json').read_text(encoding='utf-8'))
        soup = BeautifulSoup('<div id="nf-form-3-cont"></div><div id="nf-form-3_1-cont"></div>',
                             'html.parser')
        for container in soup.find_all('div'):
            exporter.static_form(container)

        ids = [element['id'] for element in soup.select('[id]')]
        self.assertEqual(len(ids), len(set(ids)))
        lightbox = soup.select_one('#nf-form-3_1-cont')
        self.assertEqual(lightbox.form['action'], '/mailer.php')
        self.assertEqual(lightbox.form['data-form-type'], 'demo')
        for name in ('first_name', 'last_name', 'email', 'phone', 'company', 'message'):
            with self.subTest(field=name):
                field = lightbox.select_one(f'[name="{name}"][required]')
                self.assertIsNotNone(field)
                self.assertTrue(field['id'].endswith('_1'))
                self.assertIsNotNone(lightbox.select_one(f'label[for="{field["id"]}"]'))
                self.assertIsNotNone(lightbox.find(id=field['aria-describedby']))


if __name__ == '__main__':
    unittest.main()
