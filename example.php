<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader (if using Composer)
require 'vendor/autoload.php';

// Create a new PHPMailer instance
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->isSMTP();                                            // Set mailer to use SMTP
    $mail->Host       = 'smtp@gmail.com';                     // Specify main SMTP server (e.g., smtp.gmail.com for Gmail)
    $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
    $mail->Username   = 'noriabaun@gmail.com';               // SMTP username (your email)
    $mail->Password   = 'Noriabaun@11';                  // SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption, `ssl` also accepted
    $mail->Port       = 587;                                    // TCP port to connect to

    //Recipients
    $mail->setFrom('your-email@example.com', 'Your Name');
    $mail->addAddress('lecturer-email@example.com', 'Lecturer Name');  // Add a recipient
    $mail->addReplyTo('your-email@example.com', 'Your Name');

    // Content
    $mail->isHTML(true);                                        // Set email format to HTML
    $mail->Subject = 'New Program Details';
    $mail->Body    = '
    <h4>Program Details</h4>
    <p><strong>NAMA PROGRAM / AKTIVITI:</strong> "Scammer & Ethical Hacking"</p>
    <p><strong>Tarikh Mula:</strong> 07/10/2024</p>
    <p><strong>Tarikh Tamat:</strong> 07/10/2024</p>
    <p><strong>Tempat Aktiviti:</strong> Politeknik Mukah</p>
    <p><strong>Penganjur Utama:</strong> CoT</p>
    <p><strong>Anjuran Bersama:</strong> JTMK</p>
    <p><strong>Responsible Officer:</strong> Nurul Asmahani Binti Osman</p>
    <p><strong>Email Pegawai:</strong> <a href="mailto:nurulosm@pmu.edu.my">nurulosm@pmu.edu.my</a></p>';

    // Optional: attach a file if necessary
    // $mail->addAttachment('/path/to/file'); // Add attachments if needed

    // Send the email
    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
