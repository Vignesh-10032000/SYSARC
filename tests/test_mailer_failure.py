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


@unittest.skipUnless(Path(PHP).is_file(), 'PHP executable unavailable')
class MailerFailureTests(unittest.TestCase):
    def run_mailer(self, data, ajax):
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
                       SMTP_USER='preview@example.test', SMTP_PASS='synthetic-test-value', DB_NAME='', DB_USER='')
            result = subprocess.run([PHP, '-r', script], cwd=folder, env=env, capture_output=True,
                                    text=True, timeout=25)
            payload, status = result.stdout.rsplit(' STATUS:', 1)
            return json.loads(payload), int(status)

    def test_invalid_submission_is_not_success(self):
        result, status = self.run_mailer({}, True)
        self.assertEqual(status, 422)
        self.assertFalse(result['success'])

    def test_smtp_failure_does_not_redirect_to_success(self):
        data = {'first_name':'Parity', 'email':'audit@example.test', 'phone':'9999999999',
                'company':'Local Test', 'message':'Offline SMTP failure test', 'form_type':'contact'}
        for ajax, expected in ((True, 500), (False, 503)):
            with self.subTest(ajax=ajax):
                result, status = self.run_mailer(data, ajax)
                self.assertEqual(status, expected)
                self.assertFalse(result['success'])


if __name__ == '__main__':
    unittest.main()
