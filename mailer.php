<?php

/**
 * mailer.php
 * Contact form + PHPMailer + Gmail SMTP
 */

header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


/*
|--------------------------------------------------------------------------
| Load PHPMailer
|--------------------------------------------------------------------------
*/

require __DIR__ . '/PHPMailer/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';


/*
|--------------------------------------------------------------------------
| Gmail SMTP Configuration
|--------------------------------------------------------------------------
*/

// Gmail account used for SMTP
$gmailUsername = 'vinothkumar.baskar@sysarcinfomatix.com';

// IMPORTANT:
// This must be Gmail APP PASSWORD, NOT normal Gmail password.
$gmailAppPassword = 'kqlglcbytcvkxkjw';

// Where you want to receive contact form emails
$recipientEmail = 'vinothkumar.baskar@sysarcinfomatix.com';

$recipientName = 'Website Contact Form';

$siteName = 'Your Site';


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
| Honeypot
|--------------------------------------------------------------------------
*/

if (!empty($_POST['website'])) {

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
    return trim(strip_tags($value ?? ''));
}


/*
|--------------------------------------------------------------------------
| Collect form data
|--------------------------------------------------------------------------
*/

$firstName = clean($_POST['first_name'] ?? '');

$lastName = clean($_POST['last_name'] ?? '');

$email = clean($_POST['email'] ?? '');

$phone = clean($_POST['phone'] ?? '');

$company = clean($_POST['company'] ?? '');

$message = clean($_POST['message'] ?? '');


/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/

$errors = [];


if (
    $firstName === '' ||
    !preg_match("/^[a-zA-Z\s'\-]{2,50}$/", $firstName)
) {

    $errors[] = 'A valid first name is required.';
}


if (
    $lastName !== '' &&
    !preg_match("/^[a-zA-Z\s'\-]{2,50}$/", $lastName)
) {

    $errors[] = 'Last name looks invalid.';
}


if (
    $email === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {

    $errors[] = 'A valid email address is required.';
}


if (
    $phone === '' ||
    !preg_match('/^[+]?[\d\s\-().]{7,20}$/', $phone)
) {

    $errors[] = 'A valid phone number is required.';
}


if (
    $company === '' ||
    strlen($company) < 2
) {

    $errors[] = 'Company name is required.';
}


if (
    $message === '' ||
    strlen($message) < 10
) {

    $errors[] = 'Message must be at least 10 characters.';
}


/*
|--------------------------------------------------------------------------
| Validation Error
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
| Build email
|--------------------------------------------------------------------------
*/

$fullName = trim($firstName . ' ' . $lastName);


$subject =
    "New contact form message from {$fullName} - {$siteName}";


$body  = "You received a new message from your website contact form.\n\n";

$body .= "Name:    {$fullName}\n";

$body .= "Email:   {$email}\n";

$body .= "Phone:   {$phone}\n";

$body .= "Company: {$company}\n\n";

$body .= "Message:\n";

$body .= $message;


/*
|--------------------------------------------------------------------------
| Send using Gmail SMTP
|--------------------------------------------------------------------------
*/

$mail = new PHPMailer(true);


try {

    /*
    |--------------------------------------------------------------------------
    | SMTP
    |--------------------------------------------------------------------------
    */

    // $mail->isSMTP();

    // $mail->Host = 'smtp.gmail.com';

    // $mail->SMTPAuth = true;

    // $mail->Username = $gmailUsername;

    // $mail->Password = $gmailAppPassword;
    $mail->isSMTP();
    
    $mail->Host = 'smtp.office365.com';
    
    $mail->SMTPAuth = true;
    
    $mail->Username = $gmailUsername;
    
    $mail->Password = $gmailAppPassword;
    
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

    /*
     * Gmail SSL
     * Port 465
     */
 // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    /*
    |--------------------------------------------------------------------------
    | From
    |--------------------------------------------------------------------------
    */

    $mail->setFrom(
        $gmailUsername,
        $siteName
    );


    /*
    |--------------------------------------------------------------------------
    | To
    |--------------------------------------------------------------------------
    */

    $mail->addAddress(
        $recipientEmail,
        $recipientName
    );


    /*
    |--------------------------------------------------------------------------
    | Reply To
    |--------------------------------------------------------------------------
    |
    | When you click Reply in Gmail,
    | it will reply to the person who filled the form.
    |
    */

    $mail->addReplyTo(
        $email,
        $fullName
    );


    /*
    |--------------------------------------------------------------------------
    | Email content
    |--------------------------------------------------------------------------
    */

    $mail->isHTML(false);

    $mail->Subject = $subject;

    $mail->Body = $body;


    /*
    |--------------------------------------------------------------------------
    | Send
    |--------------------------------------------------------------------------
    */

    $mail->send();


    /*
    |--------------------------------------------------------------------------
    | Log success
    |--------------------------------------------------------------------------
    */

    file_put_contents(
        __DIR__ . '/mail.log',
        date('Y-m-d H:i:s') .
        " | SMTP SUCCESS | To=" .
        $recipientEmail .
        PHP_EOL,
        FILE_APPEND
    );


    /*
    |--------------------------------------------------------------------------
    | JSON success
    |--------------------------------------------------------------------------
    */

    echo json_encode([
        'success' => true,
        'message' => "Thanks {$firstName}! Your message has been sent."
    ]);


} catch (Exception $e) {


    /*
    |--------------------------------------------------------------------------
    | Log error
    |--------------------------------------------------------------------------
    */

    file_put_contents(
        __DIR__ . '/mail.log',
        date('Y-m-d H:i:s') .
        " | SMTP ERROR | " .
        $mail->ErrorInfo .
        PHP_EOL,
        FILE_APPEND
    );


    error_log(
        'PHPMailer Error: ' . $mail->ErrorInfo
    );


    /*
    |--------------------------------------------------------------------------
    | JSON error
    |--------------------------------------------------------------------------
    */

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Sorry, the message could not be sent. Please try again later.'
    ]);

}