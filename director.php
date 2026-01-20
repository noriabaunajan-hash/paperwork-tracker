<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';
require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'C:/xampp/phpMyAdmin/vendor/autoload.php';
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Check if user is logged in and is Director
if ($_SESSION['role'] !== 'Director') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user information
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();


// Handle status update by Director
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paperwork_id = $_POST['paperwork_id'];
    $status = $_POST['status'];

    $allocation_status = 'In Progress'; // Example value, adjust as per logic
    
    $query = "UPDATE paperwork SET status = ?, received_time = NOW(), allocation_status = ? WHERE id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssi', $status, $allocation_status, $paperwork_id);

    if ($stmt->execute()) {
        // Notify the user of the status change via email
        $query = "SELECT users.email, paperwork.title FROM paperwork JOIN users ON paperwork.user_id = users.id WHERE paperwork.id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $paperwork_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $recipientEmail = $row['email'];
        $paperworkTitle = $row['title'];

        
        $new_status = $_POST['status']; 
    if ($new_status === 'Approved') {
        $tpa_tpsaEmail = "noriabaun@gmail.com"; 

        



        $mail = new PHPMailer(true);
        try {
            // SMTP configuration
            $mail->SMTPDebug = 0; 
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'noriabaunajan@gmail.com';
            $mail->Password = 'cmgaueopurstmlqo'; // Replace with your actual SMTP password
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;

            $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
            $mail->addAddress($tpa_tpsaEmail);
            $mail->Subject = 'New Paperwork Approved by Director';
            $mail->isHTML(true);
            $mail->Body = '
            <html>
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <title>Paperwork Approved</title>
            </head>
            <body style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">
                <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); overflow: hidden;">
                    <div style="background-color: #0d6efd; color: white; padding: 15px; font-size: 20px; text-align: center;">
                        Paperwork Status Update
                    </div>
                    <div style="padding: 20px; color: #212529;">
                        <p style="margin-bottom: 10px;">Dear Sender,</p>
                        <p style="margin-bottom: 10px;">A new paperwork submission has been <strong>approved by Director</strong>.</p>
                        <p style="margin-bottom: 10px;">Please log in to review the paperwork details below:</p>
            
                        <ul style="padding-left: 20px; color: #333;">
                            <li><strong>Title:</strong> ' . $title . '</li>
                            <li><strong>Main Organizer:</strong> ' . $penganjur_utama . '</li>
                            <li><strong>Phone Number:</strong> ' . $no_telefon . '</li>
                            <li><strong>Provided By:</strong> ' . $provided_by . '</li>
                            <li><strong>Position:</strong> ' . $jawatan . '</li>
                            <li><strong>Department:</strong> ' . $department . '</li>
                            <li><strong>Remarks:</strong> ' . $remarks . '</li>
                            <li><strong>File:</strong> <a href="' . $file_path . '" style="color: #0d6efd; text-decoration: underline;">View File</a></li>
                        </ul>
            
                        <p style="text-align: center;">
                            <a href="https://your-login-page-link.com" style="display: inline-block; padding: 10px 15px; background-color: #0d6efd; color: white; text-decoration: none; border-radius: 5px;">Login to System</a>
                        </p>
                    </div>
                    <div style="background-color: #f1f1f1; padding: 15px; text-align: center; font-size: 14px; color: #6c757d;">
                        Best regards,<br>
                        <strong>Paperwork Management System</strong>
                    </div>
                </div>
            </body>
            </html>';

            $mail->send();
        } catch (Exception $e) {
            echo "Director notification could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }

        $mail = new PHPMailer(true);
        try {
            // SMTP configuration (configure this for your email provider)
            $mail->SMTPDebug = 0; 
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'noriabaunajan@gmail.com'; // Update with your email
            $mail->Password = 'cmgaueopurstmlqo'; // Update with your password
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;

            $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
           
            $mail->addAddress($recipientEmail);
            $mail->Subject = 'Update on Your Paperwork Submission';
            $mail->isHTML(true);
            $mail->Body = "
            <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1'>
            <title>Paperwork Update</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f8f9fa;
                    padding: 20px;
                }
                .container {
                    max-width: 600px;
                    margin: 0 auto;
                    background-color: #ffffff;
                    padding: 20px;
                    border-radius: 5px;
                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                }
                .header {
                    background-color: #007bff;
                    color: #ffffff;
                    padding: 15px;
                    text-align: center;
                    font-size: 20px;
                    border-radius: 5px 5px 0 0;
                }
                .content {
                    padding: 20px;
                    font-size: 16px;
                    color: #333;
                }
                .footer {
                    margin-top: 20px;
                    font-size: 14px;
                    text-align: center;
                    color: #777;
                }
                .btn {
                    display: inline-block;
                    padding: 10px 15px;
                    background-color: #007bff;
                    color: #ffffff;
                    text-decoration: none;
                    border-radius: 5px;
                    margin-top: 15px;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>Paperwork Status Update</div>
                <div class='content'>
                <p>Dear User,</p>
                <p>Your paperwork titled '$paperworkTitle' has been updated with the following status: <b>$status</b>.</p>
                <p>You can download the approved paperwork from your status page.</p>
                </div>
                <div class='footer'>
                    Best regards,<br>
                    <strong>Paperwork Management System</strong>
                </div>
            </div>
        </body>
        </html>
        ";
            // Send the email
            $mail->send();
        } catch (Exception $e) {
            echo "Email could not be sent. PHPMailer Error: {$mail->ErrorInfo}";
        }
    }
     
    
}

// Fetch all paperwork awaiting Director's approval
$query = "SELECT * FROM paperwork WHERE status = 'Forwarded to Director'";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Director - Manage Paperwork</title>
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

        .card {
            border: none; /* No border for cards */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow for cards */
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px); /* Lift effect on hover */
        }
        .image-container {
            position: relative;
            overflow: hidden; /* Hide overflow */
            border-radius: 10px; /* Rounded corners */
            text-align: left; /* Align text and images to the left */
        }
        .image-container img {
            width: 100%; /* Ensure it fills the container */
            height: auto; /* Maintain aspect ratio */
            max-width: 200px; /* Set a maximum width */
            transition: transform 0.5s;
        }
        .image-container:hover img {
            transform: scale(1.1); /* Zoom effect */
        }
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5); /* Dark overlay */
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
            border-radius: 10px; /* Match the image corners */
        }
        .image-container:hover .overlay {
            opacity: 1; /* Show overlay on hover */
        }
        .welcome-message {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .footer-links img {
            margin: 0 10px;
            width: 50px; /* Smaller images in footer */
            cursor: pointer;
            transition: transform 0.3s;
        }
        .footer-links img:hover {
            transform: scale(1.1);
        }
        .image-container {
    display: flex; /* Use flexbox for alignment */
    justify-content: center; /* Center images horizontally */
    align-items: center; /* Center images vertically */
  }
  
  .image-container .circle-shape {
    width: 150px;
    height: 150px;
    border-radius: 50%; /* Creates a circular shape */
    overflow: hidden; /* Ensures the image fits within the circle */
    margin: 10px; /* Space between circles */
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .circle-shape img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
    <img src="img/tracker (2).png" alt="Company Logo" style="width:100px; height:auto;">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                    <a class="nav-link" href="home_director.php">🏠 Home</a>
                </li>
                <li class="nav-item">
                        <a class="nav-link" href="director.php">📝 Management Paperwork</a>
                    </li>
                <li class="nav-item">
                        <a class="nav-link" href="director_history.php">📂 Paperwork History</a>
                    </li>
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
        <a class="navbar-brand" href="#" style="color: red;"> Director Dashboard</a>
    </div>
    <div style="text-align: right;">
        <img src="img/Logo JPPKK2.png" alt="Company Logo" width="150" height="auto">
    </div>
</nav>
<div class="text-right">
            <h3 class="welcome-message">WELCOME, <?php echo htmlspecialchars($user['name']); ?>!</h3>
</div>

<div class="container mt-5">
    <h2 class="text-center mb-4">Manage Paperwork (Director)</h2>
  
    <div class="image-container">
  <div class="circle-shape">
    <img src="img/pmu1.jpg" alt="Circular-shaped image">
  </div>
  <div class="circle-shape">
    <img src="img/poli.jpg" alt="Circular-shaped image">
  </div>
  <div class="circle-shape">
    <img src="img/pmuu.jpg" alt="Circular-shaped image">
  </div>
</div>


    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Current Status</th>
                <th>Received Time</th>
                <th>Remarks</th>
                <th>Download</th>
                
              
                
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><?php echo date('F j, Y, g:i a', strtotime($row['received_time'])); ?></td>
                    <td>
                        <form action="director.php" method="POST">
                            <input type="hidden" name="paperwork_id" value="<?php echo $row['id']; ?>">
                            <textarea name="remarks" rows="2" class="form-control"><?php echo $row['remarks']; ?></textarea>
                            <select name="status" class="form-select" required>
                                <option value="">Select Status</option>
                                <option value="Approved by Director">Approve</option>
                                <option value="Rejected by Director">Reject</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-primary mt-2">Update</button>
                        </form>
                    </td>
                    <td>
                            <?php if (!empty($row['file_path'])): ?>
                                <a href="<?php echo htmlspecialchars($row['file_path']); ?>" class="btn btn-primary btn-sm" download>
                                    <i class="bi bi-download"></i> Download
                                </a>
                            <?php else: ?>
                                <span>No file available</span>
                            <?php endif; ?>
                        </td>
                        
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
