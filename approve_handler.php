<?php
session_start();
require 'db.php';
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

function send_email($to, $subject, $body) {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'your_gmail@gmail.com';
    $mail->Password = 'your_gmail_app_password';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('your_gmail@gmail.com', 'Report System');
    $mail->addAddress($to);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $body;

    $mail->send();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve'])) {
    $report_id = $_POST['report_id'];

    // Update report status
    mysqli_query($conn, "UPDATE reports SET status='Approved by Ketua Jabatan' WHERE id=$report_id");

    // Get lecturer + JHEPP emails
    $res = mysqli_query($conn, "SELECT u.email AS lecturer_email, r.forwarded_to FROM reports r JOIN users u ON r.lecturer_id = u.id WHERE r.id = $report_id");
    $row = mysqli_fetch_assoc($res);
    $lecturer_email = $row['lecturer_email'];

    $res2 = mysqli_query($conn, "SELECT email FROM users WHERE role='JHEPP' LIMIT 1");
    $jhepp_email = mysqli_fetch_assoc($res2)['email'];

    send_email($lecturer_email, "Report Approved", "Your report has been approved by Ketua Jabatan.");
    send_email($jhepp_email, "Report Approved", "The report has been approved by Ketua Jabatan.");

    header('Location: ketua_jabatan.php');
    exit();
}
