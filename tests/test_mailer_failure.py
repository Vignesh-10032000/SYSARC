"""Exercise production validation/failure paths with an isolated, offline SMTP target."""
import json
import os
import shutil
import subprocess
import tempfile
import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
PHP = shutil.which('php') or str(ROOT / 'scratch/runtime/php/php.exe')

CONTACT = {'first_name': 'Parity', 'email': 'audit@example.test', 'phone': '9999999999',
           'company': 'Local Test', 'message': 'Offline SMTP failure test', 'form_type': 'contact'}
# Mirrors what the "Get Quote" popup posts (see the reported Nirmal Raj / Chennai submission).
QUOTE = {'first_name': 'Nirmal', 'last_name': 'Raj', 'email': 'testing@example.test',
         'phone': '+918998794574', 'company': 'Chennai', 'form_type': 'quote',
         'lendperfect': ['los'], 'other_products': ['fundperfect', 'ccps'], 'services': ['channel-sales']}


@unittest.skipUnless(Path(PHP).is_file(), 'PHP executable unavailable')
class MailerFailureTests(unittest.TestCase):
    def run_mailer(self, data, ajax, unwritable_backup=False, smtp_pass='synthetic-test-value'):
        """Run mailer.php against an unreachable SMTP server and no database.

        Returns (json payload or None, HTTP status, {relative file name: contents} the run wrote).
        """
        fixture_root = ROOT / 'scratch/parity/mailer-fixtures'
        fixture_root.mkdir(parents=True, exist_ok=True)
        with tempfile.TemporaryDirectory(dir=fixture_root) as folder:
            folder = Path(folder)
            for name in ('mailer.php', 'db_handler.php'):
                shutil.copyfile(ROOT / name, folder / name)
            shutil.copytree(ROOT / 'PHPMailer', folder / 'PHPMailer')
            script = "$_SERVER['REQUEST_METHOD']='POST';"
            if ajax:
                script += "$_SERVER['HTTP_X_REQUESTED_WITH']='XMLHttpRequest';"
            script += "$_POST=json_decode(" + json.dumps(json.dumps(data)) + ",true);"
            script += "register_shutdown_function(function(){fwrite(STDOUT,' STATUS:'.http_response_code());});require 'mailer.php';"
            env = dict(os.environ, SMTP_HOST='127.0.0.1', SMTP_PORT='9',
                       SMTP_USER='preview@example.test', SMTP_PASS=smtp_pass, DB_NAME='', DB_USER='')
            # A directory "inside" an existing file can never be created.
            env['LEADS_BACKUP_DIR'] = str(folder / ('mailer.php/lead-backups' if unwritable_backup else 'lead-backups'))
            result = subprocess.run([PHP, '-r', script], cwd=folder, env=env, capture_output=True,
                                    text=True, timeout=25)
            payload, status = result.stdout.rsplit(' STATUS:', 1)
            written = {str(p.relative_to(folder)).replace('\\', '/'): p.read_text(encoding='utf-8')
                       for p in folder.rglob('*')
                       if p.is_file() and (p.parent.name == 'lead-backups' or p.name == 'mail.log')}
            # php-cli reports a default (never explicitly set) response code as false => 200.
            return (json.loads(payload) if payload.strip() else None), int(status or 200), written

    @staticmethod
    def stored_leads(written):
        files = [text for name, text in written.items() if name.startswith('lead-backups/leads-')]
        return files[0].splitlines() if files else []

    def test_invalid_submission_is_not_success(self):
        result, status, written = self.run_mailer({}, True)
        self.assertEqual(status, 422)
        self.assertFalse(result['success'])
        self.assertEqual(self.stored_leads(written), [], 'an invalid submission must not be stored as a lead')

    def test_smtp_failure_with_nothing_recorded_is_an_error(self):
        # No database and no writable backup location: the visitor must be told it failed.
        for ajax, expected in ((True, 500), (False, 503)):
            with self.subTest(ajax=ajax):
                result, status, written = self.run_mailer(CONTACT, ajax, unwritable_backup=True)
                self.assertEqual(status, expected)
                self.assertFalse(result['success'])
                self.assertIn('LEAD BACKUP ERROR', written['mail.log'])

    def test_smtp_failure_keeps_get_quote_lead_instead_of_could_not_be_sent(self):
        # Regression: Get Quote showed "Sorry, the message could not be sent" and lost the lead
        # whenever SMTP failed and MySQL was not configured (the state of the dev server).
        result, status, written = self.run_mailer(QUOTE, True)
        self.assertEqual(status, 200)
        self.assertTrue(result['success'])
        self.assertNotIn('could not be sent', result['message'])
        self.assertIn('Nirmal', result['message'])
        lines = self.stored_leads(written)
        # The first line makes the file inert if it is ever requested over HTTP.
        self.assertEqual(lines[0], '<?php http_response_code(404); exit; ?>')
        lead = json.loads(lines[1])
        self.assertEqual((lead['first_name'], lead['last_name'], lead['company']), ('Nirmal', 'Raj', 'Chennai'))
        self.assertEqual(lead['email'], 'testing@example.test')
        self.assertEqual(lead['phone'], '+918998794574')
        self.assertIn('LENDperfect: los', lead['message'])
        self.assertIn('Other Products: fundperfect, ccps', lead['message'])
        self.assertIn('Services: channel-sales', lead['message'])
        self.assertIn('Require all denied', written['lead-backups/.htaccess'])
        self.assertIn('LEAD BACKUP |', written['mail.log'])
        self.assertIn('RESPONSE SENT', written['mail.log'],
                      'visitor must get the success response before SMTP finishes')
        self.assertIn('SMTP ERROR', written['mail.log'])
        self.assertLess(
            written['mail.log'].index('RESPONSE SENT'),
            written['mail.log'].index('SMTP ERROR'),
            'HTTP response must be finished before the slow SMTP attempt')

    def test_non_ajax_smtp_failure_with_backup_redirects_instead_of_erroring(self):
        result, status, written = self.run_mailer(CONTACT, False)
        self.assertIsNone(result, 'the non-AJAX path redirects and emits no JSON body')
        self.assertNotIn(status, (500, 503))
        self.assertEqual(len(self.stored_leads(written)), 2)  # inert header line + one lead

    def test_empty_smtp_password_is_called_out_in_the_log(self):
        # Root cause on the dev server: smtp_config.php / SMTP_PASS missing => every send failed.
        _, _, written = self.run_mailer(QUOTE, True, smtp_pass='')
        self.assertIn('SMTP_PASS is empty', written['mail.log'])

    def test_configured_smtp_password_is_not_reported_as_empty(self):
        _, _, written = self.run_mailer(QUOTE, True)
        self.assertNotIn('SMTP_PASS is empty', written['mail.log'])


if __name__ == '__main__':
    unittest.main()
