"""Keep HTML5 parsing from erasing the reference's inline styles."""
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


if __name__ == '__main__':
    unittest.main()
