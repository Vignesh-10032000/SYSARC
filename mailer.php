<?php

/**
 * mailer.php
 * Contact form + Database Lead Storage + PHPMailer SMTP
 * Sysarc Infomatix
 */

header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


/*
|--------------------------------------------------------------------------
| Load PHPMailer & Database Handler
|--------------------------------------------------------------------------
*/

require __DIR__ . '/PHPMailer/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';
require_once __DIR__ . '/db_handler.php';
if (is_file(__DIR__ . '/smtp_config.php')) {
    require_once __DIR__ . '/smtp_config.php';
}


/*
|--------------------------------------------------------------------------
| SMTP Configuration
|--------------------------------------------------------------------------
*/

$smtpHost = defined('SMTP_HOST') ? SMTP_HOST : (getenv('SMTP_HOST') ?: 'smtp.office365.com');
$smtpPort = defined('SMTP_PORT') ? (int)SMTP_PORT : (int)(getenv('SMTP_PORT') ?: 587);
$smtpUser = defined('SMTP_USER') ? SMTP_USER : (getenv('SMTP_USER') ?: 'vinothkumar.baskar@sysarcinfomatix.com');
$smtpPass = defined('SMTP_PASS') ? SMTP_PASS : (getenv('SMTP_PASS') ?: '');

// Where you want to receive contact form emails
$recipientEmail = defined('CONTACT_RECIPIENT_EMAIL') ? CONTACT_RECIPIENT_EMAIL : (getenv('CONTACT_RECIPIENT_EMAIL') ?: 'vinothkumar.baskar@sysarcinfomatix.com');
$recipientName = 'Website Contact Form';
$siteName = 'Sysarc Infomatix';


/*
|--------------------------------------------------------------------------
| Only allow POST
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.'
    ]);
    exit;
}

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);


/*
|--------------------------------------------------------------------------
| Honeypot Check (Anti-Spam)
|--------------------------------------------------------------------------
*/

if (!empty($_POST['website'])) {
    // Silently succeed for bots
    if ($isAjax) {
        echo json_encode([
            'success' => true,
            'message' => 'Thanks! Your message has been sent.'
        ]);
    } else {
        header('Location: form-submission-success-page.html');
    }
    exit;
}


/*
|--------------------------------------------------------------------------
| Clean function
|--------------------------------------------------------------------------
*/

function clean($value)
{
    return trim(strip_tags((string)($value ?? '')));
}


/*
|--------------------------------------------------------------------------
| Collect form data
|--------------------------------------------------------------------------
*/

$firstName = clean($_POST['first_name'] ?? '');
$lastName  = clean($_POST['last_name'] ?? '');
$email     = clean($_POST['email'] ?? '');
$phone     = clean($_POST['phone'] ?? '');
$company   = clean($_POST['company'] ?? '');
$message   = clean($_POST['message'] ?? '');
$formType = clean($_POST['form_type'] ?? 'contact');
$providedMessage = $message;
$isCareerRequest = $formType === 'career';
$isWebinarRequest = $formType === 'webinar';
if ($isCareerRequest) {
    $recipientEmail = getenv('CAREERS_RECIPIENT_EMAIL') ?: 'hr@sysarcinfomatix.com';
    $message = 'Job application: ' . clean($_POST['job_title'] ?? '')
        . "\nDate of birth: " . clean($_POST['date_of_birth'] ?? '');
}
if ($isWebinarRequest) {
    $message = 'Webinar registration: ' . clean($_POST['webinar_title'] ?? '');
}

// Collect checkbox selections (from Get Quote modal)
$lendperfect = isset($_POST['lendperfect']) ? (is_array($_POST['lendperfect']) ? array_map('clean', $_POST['lendperfect']) : [clean($_POST['lendperfect'])]) : [];
$otherProducts = isset($_POST['other_products']) ? (is_array($_POST['other_products']) ? array_map('clean', $_POST['other_products']) : [clean($_POST['other_products'])]) : [];
$services = isset($_POST['services']) ? (is_array($_POST['services']) ? array_map('clean', $_POST['services']) : [clean($_POST['services'])]) : [];

$selectedInterests = [];
if (!empty($lendperfect)) {
    $selectedInterests[] = "LENDperfect: " . implode(', ', array_filter($lendperfect));
}
if (!empty($otherProducts)) {
    $selectedInterests[] = "Other Products: " . implode(', ', array_filter($otherProducts));
}
if (!empty($services)) {
    $selectedInterests[] = "Services: " . implode(', ', array_filter($services));
}

$isQuoteRequest = !empty($selectedInterests) || in_array($formType, ['quote', 'demo'], true);

if ($message === '') {
    if (!empty($selectedInterests)) {
        $message = "Get Quote Request:\n" . implode("\n", $selectedInterests);
    } else {
        $message = "Get Quote Request (General Inquiry / Product Demo)";
    }
} elseif (!empty($selectedInterests)) {
    $message = "Selected Products/Services:\n" . implode("\n", $selectedInterests) . "\n\nClient Requirements:\n" . $message;
}


/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/

$errors = [];
if (in_array($formType, ['contact', 'demo'], true) && $providedMessage === '') {
    $errors[] = 'A message is required.';
}

if ($firstName === '' || strlen($firstName) > 200) {
    $errors[] = 'A valid first name is required.';
}

if (strlen($lastName) > 200 || (in_array($formType, ['quote', 'demo'], true) && $lastName === '')) {
    $errors[] = 'A valid last name is required.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}

if (!$isWebinarRequest && ($phone === '' || !preg_match('/^[+]?[\d\s\-().]{7,20}$/', $phone))) {
    $errors[] = 'A valid phone number is required.';
}

if (!$isCareerRequest && !$isWebinarRequest && ($company === '' || strlen($company) < 2)) {
    $errors[] = 'Company name is required.';
}
if ($isCareerRequest) {
    $resume = $_FILES['resume'] ?? [];
    $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif', 'mp3', 'mp4', 'wav'];
    if (($resume['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
        || !is_uploaded_file($resume['tmp_name'] ?? '')
        || ($resume['size'] ?? 0) > 2097152
        || !in_array(strtolower(pathinfo($resume['name'] ?? '', PATHINFO_EXTENSION)), $allowedExtensions, true)) {
        $errors[] = 'Please attach a supported resume file smaller than 2 MB.';
    }
}


/*
|--------------------------------------------------------------------------
| Validation Error Response
|--------------------------------------------------------------------------
*/

if (!empty($errors)) {
    if ($isAjax) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => implode(' ', $errors)
        ]);
    } else {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    }
    exit;
}


/*
|--------------------------------------------------------------------------
| Database Storage (Save Lead First)
|--------------------------------------------------------------------------
| Guarantees lead is recorded in MySQL even if SMTP has a temporary glitch.
*/

$pdo = null;
$dbError = null;
$leadId = null;

try {
    $pdo = getDatabaseConnection($dbError);
    if ($pdo) {
        $leadId = saveLead($pdo, [
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'email'      => $email,
            'phone'      => $phone,
            'company'    => $company,
            'message'    => $message
        ]);

        if ($leadId) {
            file_put_contents(
                __DIR__ . '/mail.log',
                date('Y-m-d H:i:s') . " | DB SUCCESS | Lead ID={$leadId} stored for {$email}" . PHP_EOL,
                FILE_APPEND
            );
        }
    } elseif ($dbError) {
        file_put_contents(
            __DIR__ . '/mail.log',
            date('Y-m-d H:i:s') . " | DB NOTICE | " . $dbError . PHP_EOL,
            FILE_APPEND
        );
    }
} catch (\Throwable $t) {
    file_put_contents(
        __DIR__ . '/mail.log',
        date('Y-m-d H:i:s') . " | DB ERROR | " . $t->getMessage() . PHP_EOL,
        FILE_APPEND
    );
}


/*
|--------------------------------------------------------------------------
| File Backup (Save Lead When The Database Is Unavailable)
|--------------------------------------------------------------------------
| If MySQL is not configured or the insert failed, keep the lead in a protected
| file so a temporary SMTP problem can never lose a submission.
*/

$leadBackup = null;

if (!$leadId) {
    $leadBackup = saveLeadToFile([
        'first_name' => $firstName,
        'last_name'  => $lastName,
        'email'      => $email,
        'phone'      => $phone,
        'company'    => $company,
        'message'    => $message
    ]);

    file_put_contents(
        __DIR__ . '/mail.log',
        date('Y-m-d H:i:s') . ($leadBackup
            ? " | LEAD BACKUP | Stored in {$leadBackup} for {$email}"
            : " | LEAD BACKUP ERROR | Could not store lead for {$email}") . PHP_EOL,
        FILE_APPEND
    );
}

// True when the submission is safely recorded somewhere (database or backup file).
$leadRecorded = ($leadId || $leadBackup);


/*
|--------------------------------------------------------------------------
| Build email
|--------------------------------------------------------------------------
*/

$fullName = trim($firstName . ' ' . $lastName);
$subjectPrefix = $isQuoteRequest ? "New Quote Request" : "New contact form message";
if ($isCareerRequest) $subjectPrefix = 'New job application';
if ($isWebinarRequest) $subjectPrefix = 'New webinar registration';
$subject = "{$subjectPrefix} from {$fullName} ({$company}) - {$siteName}";

$body  = $isQuoteRequest ? "You received a new GET QUOTE request from your website.\n\n" : "You received a new message from your website contact form.\n\n";
$body .= "Name:       {$fullName}\n";
$body .= "Email:      {$email}\n";
$body .= "Phone:      {$phone}\n";
$body .= "Company:    {$company}\n";
$body .= "Date:       " . date('Y-m-d H:i:s') . "\n";
if ($leadId) {
    $body .= "Lead ID:    #{$leadId} (Saved in Database)\n";
}
$body .= "\nMessage:\n";
$body .= $message . "\n";


/*
|--------------------------------------------------------------------------
| Send using SMTP (PHPMailer)
|--------------------------------------------------------------------------
*/

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = $smtpHost;
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUser;
    $mail->Password   = $smtpPass;
    $mail->SMTPSecure = ($smtpPort === 465) ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $smtpPort;
    $mail->Timeout    = 15;

    // From & To
    $mail->setFrom($smtpUser, $siteName);
    $mail->addAddress($recipientEmail, $recipientName);
    $mail->addReplyTo($email, $fullName);

    // Email content
    $mail->isHTML(false);
    $mail->Subject = $subject;
    $mail->Body    = $body;
    if ($isCareerRequest) {
        $mail->addAttachment($_FILES['resume']['tmp_name'], basename($_FILES['resume']['name']));
    }

    $mail->send();

    // Update lead in DB to 'sent'
    if ($pdo && $leadId) {
        updateLeadMailStatus($pdo, $leadId, 'sent');
    }

    // Log success
    file_put_contents(
        __DIR__ . '/mail.log',
        date('Y-m-d H:i:s') . " | SMTP SUCCESS | To={$recipientEmail} | Sender={$email}" . PHP_EOL,
        FILE_APPEND
    );

    // Send automatic confirmation / acknowledgement to submitter
    try {
        $confirmMail = new PHPMailer(true);
        $confirmMail->isSMTP();
        $confirmMail->Host       = $smtpHost;
        $confirmMail->SMTPAuth   = true;
        $confirmMail->Username   = $smtpUser;
        $confirmMail->Password   = $smtpPass;
        $confirmMail->SMTPSecure = ($smtpPort === 465) ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $confirmMail->Port       = $smtpPort;
        $confirmMail->Timeout    = 15;

        $confirmMail->setFrom($smtpUser, $siteName);
        $confirmMail->addAddress($email, $fullName);
        $confirmMail->isHTML(false);
        $confirmMail->Subject = "Thank you for contacting Sysarc Infomatix";
        $confirmMail->Body    = "Dear {$firstName},\n\nThank you for reaching out to Sysarc Infomatix.\n\nWe have received your submission with the following details:\n"
            . "Company: {$company}\n"
            . "Phone: {$phone}\n\n"
            . "Our team will review your inquiry and get in touch with you shortly.\n\n"
            . "Best regards,\n"
            . "Sysarc Infomatix Team\n"
            . "https://sysarcinfomatix.com\n";

        $confirmMail->send();

        file_put_contents(
            __DIR__ . '/mail.log',
            date('Y-m-d H:i:s') . " | SMTP ACK SUCCESS | Sent confirmation to {$email}" . PHP_EOL,
            FILE_APPEND
        );
    } catch (\Throwable $t) {
        file_put_contents(
            __DIR__ . '/mail.log',
            date('Y-m-d H:i:s') . " | SMTP ACK NOTICE | " . $t->getMessage() . PHP_EOL,
            FILE_APPEND
        );
    }

    // Success response
    if ($isAjax) {
        echo json_encode([
            'success' => true,
            'message' => "Thanks {$firstName}! Your message has been sent successfully."
        ]);
    } else {
        header('Location: form-submission-success-page.html');
    }
    exit;

} catch (Exception $e) {
    $errorMsg = $mail->ErrorInfo ?: $e->getMessage();

    // Update lead in DB to 'failed'
    if ($pdo && $leadId) {
        updateLeadMailStatus($pdo, $leadId, 'failed', $errorMsg);
    }

    // Log error
    file_put_contents(
        __DIR__ . '/mail.log',
        date('Y-m-d H:i:s') . " | SMTP ERROR | " . $errorMsg
            . ($smtpPass === '' ? ' | SMTP_PASS is empty: create smtp_config.php (see smtp_config.sample.php) or set the SMTP_PASS environment variable' : '')
            . PHP_EOL,
        FILE_APPEND
    );

    error_log('PHPMailer Error: ' . $errorMsg);

    // If the lead was recorded (database or backup file), assure the user their message was received
    if ($leadRecorded) {
        if ($isAjax) {
            echo json_encode([
                'success' => true,
                'message' => "Thanks {$firstName}! Your message has been received. Our team will reach out to you shortly."
            ]);
        } else {
            header('Location: form-submission-success-page.html');
        }
    } else {
        if ($isAjax) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Sorry, the message could not be sent. Please try again later.'
            ]);
        } else {
            http_response_code(503);
            echo json_encode(['success' => false, 'message' => 'Sorry, the message could not be sent. Please try again later.']);
        }
    }
    exit;
}
