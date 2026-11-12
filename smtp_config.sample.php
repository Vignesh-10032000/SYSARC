<?php
// Copy to smtp_config.php on the production server, or set these environment variables.
// smtp_config.php is excluded from Git. Local preview never sends email.
define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.office365.com');
define('SMTP_PORT', (int) (getenv('SMTP_PORT') ?: 587));
define('SMTP_USER', getenv('SMTP_USER') ?: '');
define('SMTP_PASS', getenv('SMTP_PASS') ?: '');
define('CONTACT_RECIPIENT_EMAIL', getenv('CONTACT_RECIPIENT_EMAIL') ?: 'sales@sysarcinfomatix.com');
