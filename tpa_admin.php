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

$role = $_SESSION['role'];

if ($role != 'TPA/TPSA') {
    header('Location: index.php'); // Redirect non-TPA/TPSA users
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
// Fetch all paperwork assigned to TPA/TPSA for review
$query = "SELECT * FROM paperwork WHERE status = 'Forwarded to TPA/TPSA'";
$result = $conn->query($query);

// Handle status update by TPA/TPSA
if (isset($_POST['update_status'])) {
    $paperwork_id = $_POST['paperwork_id'];
    $new_status = $_POST['status'];
    
    $update_query = "UPDATE paperwork SET status = ?, received_time = NOW() WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param('si', $new_status, $paperwork_id);
    $stmt->execute();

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

        $mail = new PHPMailer(true);
        try {
            // SMTP configuration (configure this for your email provider)
            $mail->SMTPDebug = SMTP::DEBUG_SERVER;  
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'noriabaunajan@gmail.com';
            $mail->Password = 'cmgaueopurstmlqo';
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;

            $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
            $mail->addAddress($recipientEmail);
            $mail->Subject = 'Update on Your Paperwork Submission';
            $mail->Body = "
                <p>Dear User,</p>
                <p>Your paperwork titled '$paperworkTitle' has been updated with the following status: <b>$status</b>.</p>
                <p>Please log in to track the progress.</p>
                <p>Best regards,<br>Paperwork Management System</p>
            ";

            // Send the email
            $mail->send();
        } catch (Exception $e) {
            echo "Email could not be sent. PHPMailer Error: {$mail->ErrorInfo}";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TPA/TPSA Admin - Manage Paperwork</title>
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

        .image-container {
      display: flex; /* Use flexbox for alignment */
      justify-content: center; /* Center images horizontally */
      align-items: center; /* Center images vertically */
    }
    .image-container img {
      width: 150px; /* Set width for images */
      height: auto; /* Maintain aspect ratio */
      margin: 10px; /* Space between images */
    }
    
    
    .heart-shape {
      width: 150px;
      height: 150px;
      text-align: center;
      position: relative;
      transform: rotate(-45deg);
      margin-right: 20px; /* Space between the image and other elements */
      overflow: hidden;
    }
    
    .heart-shape img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: rotate(45deg);
    }
    
    .heart-shape:before,
    .heart-shape:after {
      content: "";
      width: 150px;
      height: 150px;
      background: inherit;
      position: absolute;
      border-radius: 50%;
    }
    
    .heart-shape:before {
      top: -75px;
      left: 0;
    }
    
    .heart-shape:after {
      left: 75px;
      top: 0;
    }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
    <img src="img/tracker (2).png" alt="Company Logo" style="width:100px; height:auto;">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                        <a class="nav-link" href="home_tpatpsa.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tpatpsa.php">Home</a>
                    </li>
                <li class="nav-item">
                        <a class="nav-link" href="tpa_history.php">Paperwork History</a>
                    </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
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
        <a class="navbar-brand" href="#" style="color: red;"> TPA/TPSA Dashboard</a>
    </div>
    <div style="text-align: right;">
        <img src="img/Logo JPPKK2.png" alt="Company Logo" width="150" height="auto">
    </div>
</nav>
<div class="text-right">
            <h3 class="welcome-message">WELCOME, <?php echo htmlspecialchars($user['role']); ?>!</h3>
</div>
<main class="container my-5">
      
<div class="container mt-5">
    <h2 class="text-center mb-4" >Manage Paperwork (TPA/TPSA)</h2>
    <div class="image-container">
        <div class="heart-shape">
  <img src="img/pmu1.jpg" alt="Heart-shaped image">

</div>
<div class="heart-shape">
  <img src="img/poli.jpg" alt="Heart-shaped image">

</div>
<div class="heart-shape">
  <img src="img/pmuu.jpg" alt="Heart-shaped image">

</div>

        </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Current Status</th>
                <th>Received Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><?php echo date('F j, Y, g:i a', strtotime($row['received_time'])); ?></td>
                    <td>
                        <form action="tpa.php" method="POST">
                            <input type="hidden" name="paperwork_id" value="<?php echo $row['id']; ?>">
                            <select name="status" class="form-select" required>
                                <option value="">Select Status</option>
                                <option value="Approved by TPA/TPSA">Approved by TPA/TPSA</option>
                                <option value="Rejected by TPA/TPSA">Rejected by TPA/TPSA</option>
                                <option value="Forwarded to Director">Forwarded to Director</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-primary mt-2">Update</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
