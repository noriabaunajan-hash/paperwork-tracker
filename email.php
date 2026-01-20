<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files (adjust paths as needed)
require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'C:/xampp/phpMyAdmin/vendor/autoload.php';
$mail = new PHPMailer(true); // Passing true enables exceptions

try {
    // SMTP Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;             // Disable debug output
    $mail->isSMTP();                                // Use SMTP
    $mail->Host       = 'smtp.gmail.com';           // SMTP server
    $mail->SMTPAuth   = true;                       // Enable SMTP authentication
    $mail->Username   = 'kishanvasu18@gmail.com';      // SMTP username
    $mail->Password   = 'iqbiwpxdlqnnlecd';         // SMTP password (ensure this is correct and has no spaces)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;  // Encryption protocol
    $mail->Port       = 587;                        // TCP port for STARTTLS

    // Recipient settings
    $mail->setFrom('kishanvasu18@gmail.com', 'Mailer');
    $mail->addAddress('dlfnarchl@gmail.com', 'Joe User'); // Recipient's email and name

    // Email content
    $mail->isHTML(true);                            // Set email format to HTML
    $mail->Subject = 'Test Email';
    $mail->Body    = 'This is a test message body <b>in bold!</b>';
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    // Attempt to send the email
    if ($mail->send()) {
        echo 'Message has been sent';
    } else {
        echo 'Message could not be sent. Error: ' . $mail->ErrorInfo;
    }
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>