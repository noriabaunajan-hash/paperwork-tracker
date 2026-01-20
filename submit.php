<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
session_start();
include 'db.php';
require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'C:/xampp/phpMyAdmin/vendor/autoload.php';
require 'vendor/autoload.php';
// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $penganjur_utama = $_POST['penganjur_utama'];
    $no_telefon = $_POST['no_telefon'];
    $provided_by = $_POST['provided_by'];
    $jawatan = $_POST['jawatan'];
    $department = $_POST['department'];
    $file = $_FILES['file'];
    $forward_option = $_POST['forward_option'];
    $target_dir = "uploads/";
    $file_path = $target_dir . basename($file['name']);
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        $query = "INSERT INTO paperwork 
        (user_id, title, file_path, penganjur_utama, no_telefon, department, provided_by, jawatan, status, forwarded_to) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('issssssss', $user_id, $title, $file_path, $penganjur_utama, $no_telefon, $department, $provided_by, $jawatan, $forward_option);

if ($forward_option == 'Ketua Jabatan JKA') {
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JKA' LIMIT 1";
} elseif ($forward_option == 'Ketua Jabatan JKE') {
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JKE' LIMIT 1";
}elseif ($forward_option == 'Ketua Jabatan JKM'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JKM' LIMIT 1";
}elseif ($forward_option == 'Ketua Jabatan JP'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JP' LIMIT 1";
}elseif ($forward_option == 'Ketua Jabatan JTMK'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JTMK' LIMIT 1";
}elseif ($forward_option == 'Ketua Jabatan JMSK'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JMSK' LIMIT 1";
}elseif ($forward_option == 'Ketua Jabatan JPA'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JPA' LIMIT 1";
}elseif ($forward_option == 'Ketua Jabatan JSKK'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JSKK' LIMIT 1";
}elseif ($forward_option == 'Ketua Jabatan JHEPP'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JHEPP' LIMIT 1";
}elseif ($forward_option == 'Ketua Unit UPKK'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Unit UPKK' LIMIT 1";
}elseif ($forward_option == 'Ketua Unit UPS'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Unit UPS' LIMIT 1";
}elseif ($forward_option == 'Ketua Jabatan EKSA'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan EKSA' LIMIT 1";
}elseif ($forward_option == 'Ketua Jabatan CISEC'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan CISEC' LIMIT 1";
}elseif ($forward_option == 'Ketua Jabatan SmartGreen'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan SmartGreen' LIMIT 1";
}elseif ($forward_option == 'Ketua Unit UPIK'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Unit UPIK' LIMIT 1";
}elseif ($forward_option == 'Ketua Jabatan PI'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan PI' LIMIT 1";
}elseif ($forward_option == 'Ketua Unit UKS'){
    $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Unit UKS' LIMIT 1";
}

$ketua_result = mysqli_query($conn, $ketua_query);
$ketua_data = mysqli_fetch_assoc($ketua_result);
$ketua_email = $ketua_data['email'];
        
        if ($stmt->execute()) {
            
           // Send email notification if forwarded to Ketua Jabatan
           if ($forward_option == 'Ketua Jabatan') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;

                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress('noriabaun@gmail.com', 'Ketua Jabatan'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
                $mail->Body = "Dear Ketua Jabatan,\n\nA new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.\n\nBest regards,\nPaperwork Management System
                <ul>
                <li><strong>Title:</strong> $title</li>
                <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                <li><strong>Phone Number:</strong> $no_telefon</li>
                <li><strong>Provided By:</strong> $provided_by</li>
                <li><strong>Position:</strong> $jawatan</li>
                <li><strong>Department:</strong> $department</li>
                <li><strong>File:</strong> <a href='" . $file_path . "'>View File</a></li>
            </ul>

                ";
                $mail->send();
                

            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan. PHPMailer Error: {$mail->ErrorInfo}";

            }
        }
    
        // Send email notification if forwarded to Ketua Jabatan JKE
        if ($forward_option == 'Ketua Jabatan JKE') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan JKE'); 
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Jabatan JKE,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan JTMK. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
        // Send email notification if forwarded to Ketua Jabatan JP
        if ($forward_option == 'Ketua Jabatan JP') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan JP'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Jabatan JP,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan JP. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
        if ($forward_option == 'Ketua Jabatan JTMK') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan JTMK'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Jabatan JTMK,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan JTMK. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Jabatan JMSK
         if ($forward_option == 'Ketua Jabatan JMSK') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan JMSK'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Jabatan JMSK,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan JMSK. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Jabatan JPA
         if ($forward_option == 'Ketua Jabatan JPA') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan JPA'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Jabatan JPA,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan JPA. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
        
         // Send email notification if forwarded to Ketua Jabatan JKM
         if ($forward_option == 'Ketua Jabatan JKM') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan JKM'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Jabatan JKM,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan JKM. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
        // Send email notification if forwarded to Ketua Jabatan JKA
        if ($forward_option == 'Ketua Jabatan JKA') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan JKA'); 
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Jabatan JKA,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan JKA. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Jabatan EKSA
         if ($forward_option == 'Ketua Jabatan EKSA') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan EKSA'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Jabatan EKSA,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan EKSA. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Jabatan JHEPP
         if ($forward_option == 'Ketua Jabatan JHEPP') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan JHEPP'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Jabatan JHEPP,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan JHEPP. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Jabatan EKSA
         if ($forward_option == 'Ketua Jabatan JSKK') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan JSKK'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Jabatan JSKK,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan JSKK. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Unit  UPKK
         if ($forward_option == 'Ketua Unit UPKK') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Unit UPKK'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Unit UPKK,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Unit UPKK. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Unit  UPS
         if ($forward_option == 'Ketua Unit UPS') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Unit UPS'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Unit UPS,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Unit UPS. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Unit  CISEC
         if ($forward_option == 'Ketua Unit CISEC') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Unit CISEC'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Unit CISEC,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Unit CISEC. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Unit  UPIK
         if ($forward_option == 'Ketua Unit UPIK') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Unit UPIK'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Unit UPIK,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Unit UPIK. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Unit  UKS
         if ($forward_option == 'Ketua Unit UKS') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Unit UKS'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Unit UKS,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Unit UKS. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Jabatan SmartGreen
         if ($forward_option == 'Ketua Jabatan SmartGreen') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan SmartGreen'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Unit UPKK,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan SmartGreen. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }
         // Send email notification if forwarded to Ketua Jabatan PI
         if ($forward_option == 'Ketua Jabatan PI') {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com'; 
                $mail->Password = 'cmgaueopurstmlqo'; 
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
        
                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($ketua_email, 'Ketua Jabatan PI'); // Ketua Jabatan's email
                $mail->Subject = 'New Paperwork Forwarded for Review';
        
                // HTML email body with styling
                $mail->isHTML(true);
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                        .container { background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        h2 { color: #333366; }
                        p { font-size: 14px; color: #555555; }
                        ul { list-style-type: none; padding: 0; }
                        li { margin: 5px 0; font-size: 14px; }
                        a { text-decoration: none; color: #007bff; font-weight: bold; }
                        .footer { margin-top: 20px; font-size: 12px; color: #888888; text-align: center; }
                        .button {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>New Paperwork Forwarded for Review</h2>
                        <p>Dear Ketua Jabatan PI,</p>
                        <p>A new paperwork has been forwarded for your review. Please log in to the system to approve, reject, or forward it to JHEPP.</p>
                        <ul>
                            <li><strong>Title:</strong> $title</li>
                            <li><strong>Main Organizer:</strong> $penganjur_utama</li>
                            <li><strong>Phone Number:</strong> $no_telefon</li>
                            <li><strong>Provided By:</strong> $provided_by</li>
                            <li><strong>Position:</strong> $jawatan</li>
                            <li><strong>Department:</strong> $department</li>
                            <li><strong>File:</strong> <a class='button' href='$file_path'>📂 View File</a></li>
                        </ul>
                        <p>Best regards,<br><strong>Paperwork Management System</strong></p>
                        <div class='footer'>This is an automated message. Please do not reply.</div>
                    </div>
                </body>
                </html>";
        
                // Attach the file to the email
                if (file_exists($file_path)) {
                    $mail->addAttachment($file_path);
                }
        
                $mail->send();
                
            } catch (Exception $e) {
                echo "Email could not be sent to Ketua Jabatan PI. PHPMailer Error: {$mail->ErrorInfo}";
            }
        }

        header('Location: status.php');
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    echo "Failed to upload file.";
}
}



// Fetch user information
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$role = $user['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Paperwork</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e9ecef;
        }
        header, footer {
            background: linear-gradient(135deg, #fa709a, #fee140);
            color: white;
        }
        .navbar-nav .nav-link {
            font-weight: bold;
            color: white;
            transition: color 0.3s;
        }
        .navbar-nav .nav-link:hover {
            color: #ffd700;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <img src="img/tracker (2).png" alt="Company Logo" style="width:100px; height:auto;">
        </a>
       
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                <a class="nav-link" href="index.php">🏠 Home</a>
                </li>
                <?php if ($role == 'Lecturer') { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="submit.php">🗂️ Submit Paperwork</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="report.php">📑 Upload Report</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="status.php">📍 Track Paperwork</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="paperwork_history.php">📂 Paperwork History</a>
                </li>
                <?php } elseif (in_array($role, ['Ketua Jabatan'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="kj.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan JKA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JKA.php">Manage Paperwork</a>
                    </li>  
                    <?php } elseif (in_array($role, ['Ketua Jabatan JKE'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JKE.php">Manage Paperwork</a>
                    </li>   
                    <?php } elseif (in_array($role, ['Ketua Jabatan JKM'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JKM.php">Manage Paperwork</a>
                    </li>  
                    <?php } elseif (in_array($role, ['Ketua Jabatan JP'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JP.php">Manage Paperwork</a>
                    </li>  
                    <?php } elseif (in_array($role, ['Ketua Jabatan JTMK'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JTMK.php">Manage Paperwork</a>
                    </li>  
                    <?php } elseif (in_array($role, ['Ketua Jabatan JMSK'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JMSK.php">Manage Paperwork</a>
                    </li>  
                    <?php } elseif (in_array($role, ['Ketua Jabatan JPA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JPA.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan JHEPP'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="KJJHEPP.php">Manage Paperwork</a>
                    </li>

                    <?php } elseif (in_array($role, ['Ketua Jabatan JSKK'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="KJSKK.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Unit UPKK'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="KUUPKK.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Unit UPS'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="KUUPS.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Unit CISEC'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="CISEC.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Unit UPIK'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="UPIK.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Unit UKS'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="UKS.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan SmartGreen'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="smartgreen.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan EKSA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="EKSA.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan PI'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="PI.php">Manage Paperwork</a>
                    </li>
                <?php } elseif (in_array($role, ['JHEPP'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="jhepp.php">Manage Paperwork</a>
                    </li>
                <?php } elseif (in_array($role, ['Finance'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="finance.php">Manage Paperwork</a>
                    </li>
                <?php } elseif (in_array($role, ['TPSA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="tpatpsa.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['TPA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="tpaa.php">Manage Paperwork</a>
                    </li>
                   
                    <?php } elseif (in_array($role, ['Director'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="director.php">Manage Paperwork</a>
                    </li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">↪️ Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: LightGray;">
    <div style="text-align: left;">
        <img src="img/pmulogo.png" alt="Company Logo" width="150" height="auto">
    </div>
    <div class="container d-flex justify-content-center">
        <a class="navbar-brand" href="#" style="color: red;"> Staff Dashboard</a>
    </div>
    <div style="text-align: right;">
        <img src="img/Logo JPPKK2.png" alt="Company Logo" width="150" height="auto">
    </div>
</nav>
<main class="container my-5">
    <h2 class="text-center mb-4">Submit New Paperwork</h2>
    <form action="submit.php" method="POST" enctype="multipart/form-data">
        <div class="row mb-4">
            <div class="col-md-6">
                <h5 class="mt-4">Paperwork Detail</h5>
                <div class="mb-3">
                    <label for="title" class="form-label">Paperwork Title: <span style="color:red">*</span></label>  
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <h6 style="color:red;">* If the Organizer involves an external organizer, please state (External Organization) *</h6>
                    <label for="penganjur_utama" class="form-label">Organizer: <span style="color:red">*</span></label>
                    <input type="text" class="form-control" id="penganjur_utama" name="penganjur_utama" required>
                </div>
                <div class="mb-3">
                    <label for="no_telefon" class="form-label">Phone Number: <span style="color:red">*</span></label>
                    <input type="tel" class="form-control" id="no_telefon" name="no_telefon" required>
                </div>
                <div class="mb-3">
                    <label for="provided_by" class="form-label">Provided By: <span style="color:red">*</span></label>
                    <input type="text" class="form-control" id="provided_by" name="provided_by" required>
                </div>
                <div class="mb-3">
                    <label for="jawatan" class="form-label">Position: <span style="color:red">*</span></label>
                    <input type="text" class="form-control" id="jawatan" name="jawatan" required>
                </div>
                <div class="mb-3">
                    <label for="department" class="form-label">Department: <span style="color:red">*</span></label>
                    <select class="form-control" id="department" name="department" onchange="showOtherDepartmentField()" required>
                        <option value="">-- Select Department --</option>
                        <option value="JKA">JKA</option>
                        <option value="JTMK">JTMK</option>
                        <option value="JP">JP</option>
                        <option value="JKE">JKE</option>
                        <option value="JMSK">JMSK</option>
                        <option value="JKM">JKM</option>
                        <option value="JPA">JPA</option>
                        <option value="JHEPP">JHEPP</option>
                        <option value="JSKK">JSKK</option>
                        <option value="UPKK">UPKK</option>
                        <option value="UPS">UPS</option>
                        <option value="CISEC">CISEC</option>
                        <option value="UKS">UKS</option>
                        <option value="UPIK">UPIK</option>
                        <option value="JK SMARTGreen">JK SMARTGreen</option>
                        <option value="JK EKSA">JK EKSA</option>
                        <option value="JK PI">JK PI</option>
                    </select>
                </div>

                <div class="mb-3" id="otherDepartmentField" style="display: none;">
                    <label for="other_department" class="form-label">Other Department: <span style="color:red">*</span></label>
                    <input type="text" class="form-control" id="other_department" name="other_department" placeholder="Specify Department">
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label">Upload File: <span style="color:red">*</span></label>
                    <input type="file" class="form-control" id="file" name="file" required>
                </div>
            </div>
            <div>
            <label for="forward_option">Forward To:</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Jabatan JKA" required>
            <label for="ketua_jabatan">Ketua Jabatan JKA</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Jabatan JKE" required>
            <label for="ketua_jabatan">Ketua Jabatan JKE</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Jabatan JP" required>
            <label for="ketua_jabatan">Ketua Jabatan JP</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Jabatan JTMK" required>
            <label for="ketua_jabatan">Ketua Jabatan JTMK</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Jabatan JMSK" required>
            <label for="ketua_jabatan">Ketua Jabatan JMSK</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Jabatan JPA" required>
            <label for="ketua_jabatan">Ketua Jabatan JPA</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Jabatan JHEPP" required>
            <label for="ketua_jabatan">Ketua Jabatan JHEPP</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Jabatan JSKK" required>
            <label for="ketua_jabatan">Ketua Jabatan JSKK</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Unit UPKK" required>
            <label for="ketua_jabatan">Ketua Unit UPKK</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Unit UPS" required>
            <label for="ketua_jabatan">Ketua Unit UPS</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Unit CISEC" required>
            <label for="ketua_jabatan">Ketua Unit CISEC</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Unit UPIK" required>
            <label for="ketua_jabatan">Ketua Unit UPIK</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Unit UKS" required>
            <label for="ketua_jabatan">Ketua Unit UKS</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Jabatan SMARTGreen" required>
            <label for="ketua_jabatan">Ketua Jabatan SMARTGreen</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Jabatan EKSA" required>
            <label for="ketua_jabatan">Ketua Jabatan EKSA</label><br>
            <input type="radio" id="ketua_jabatan" name="forward_option" value="Ketua Jabatan PI" required>
            <label for="ketua_jabatan">Ketua Jabatan PI</label><br>
        </div>

           
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</main>
<footer class="text-center py-4">
    <p>&copy; 2024 Paperwork Management System. All rights reserved.</p>
</footer>
<script>
function showOtherDepartmentField() {
    const departmentDropdown = document.getElementById("department");
    const otherDepartmentField = document.getElementById("otherDepartmentField");
    
    if (departmentDropdown.value === "Other") {
        otherDepartmentField.style.display = "block";
    } else {
        otherDepartmentField.style.display = "none";
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
