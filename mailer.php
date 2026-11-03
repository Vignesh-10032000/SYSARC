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


/*
|--------------------------------------------------------------------------
| SMTP Configuration
|--------------------------------------------------------------------------
*/

$smtpHost = defined('SMTP_HOST') ? SMTP_HOST : (getenv('SMTP_HOST') ?: 'smtp.office365.com');
$smtpPort = defined('SMTP_PORT') ? (int)SMTP_PORT : (int)(getenv('SMTP_PORT') ?: 587);
$smtpUser = defined('SMTP_USER') ? SMTP_USER : (getenv('SMTP_USER') ?: 'vinothkumar.baskar@sysarcinfomatix.com');
$smtpPass = defined('SMTP_PASS') ? SMTP_PASS : (getenv('SMTP_PASS') ?: 'kqlglcbytcvkxkjw');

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


/*
|--------------------------------------------------------------------------
| Honeypot Check (Anti-Spam)
|--------------------------------------------------------------------------
*/

if (!empty($_POST['website'])) {
    // Silently succeed for bots
    echo json_encode([
        'success' => true,
        'message' => 'Thanks! Your message has been sent.'
    ]);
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


/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/

$errors = [];

if ($firstName === '' || !preg_match("/^[a-zA-Z\s'\-]{2,50}$/", $firstName)) {
    $errors[] = 'A valid first name is required.';
}

if ($lastName !== '' && !preg_match("/^[a-zA-Z\s'\-]{2,50}$/", $lastName)) {
    $errors[] = 'Last name looks invalid.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}

if ($phone === '' || !preg_match('/^[+]?[\d\s\-().]{7,20}$/', $phone)) {
    $errors[] = 'A valid phone number is required.';
}

if ($company === '' || strlen($company) < 2) {
    $errors[] = 'Company name is required.';
}

if ($message === '' || strlen($message) < 10) {
    $errors[] = 'Message must be at least 10 characters.';
}


/*
|--------------------------------------------------------------------------
| Validation Error Response
|--------------------------------------------------------------------------
*/

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => implode(' ', $errors)
    ]);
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
| Build email
|--------------------------------------------------------------------------
*/

$fullName = trim($firstName . ' ' . $lastName);
$subject = "New contact form message from {$fullName} - {$siteName}";

$body  = "You received a new message from your website contact form.\n\n";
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

    // JSON success
    echo json_encode([
        'success' => true,
        'message' => "Thanks {$firstName}! Your message has been sent successfully."
    ]);

} catch (Exception $e) {
    $errorMsg = $mail->ErrorInfo ?: $e->getMessage();

    // Update lead in DB to 'failed'
    if ($pdo && $leadId) {
        updateLeadMailStatus($pdo, $leadId, 'failed', $errorMsg);
    }

    // Log error
    file_put_contents(
        __DIR__ . '/mail.log',
        date('Y-m-d H:i:s') . " | SMTP ERROR | " . $errorMsg . PHP_EOL,
        FILE_APPEND
    );

    error_log('PHPMailer Error: ' . $errorMsg);

    // If the lead was saved in the database, assure the user their message was safely recorded
    if ($leadId) {
        echo json_encode([
            'success' => true,
            'message' => "Thanks {$firstName}! Your message has been received. Our team will reach out to you shortly."
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Sorry, the message could not be sent. Please try again later.'
        ]);
    }
}
