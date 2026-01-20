<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
//var_dump($_SESSION);
include 'db.php';
require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'C:/xampp/phpMyAdmin/vendor/autoload.php';
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Check if user is logged in and is TPA
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'TPA') {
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
// Handle status update by TPA/TPSA
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paperwork_id = $_POST['paperwork_id'];
   
    $remarks = $_POST['remarks'];
    $status = $_POST['status'];
    

    $allocation_status = 'In Progress'; // Example value, adjust as per logic

    $query = "UPDATE paperwork SET status = ?, remarks = ?, received_time = NOW(), allocation_status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sssi', $status, $remarks, $allocation_status, $paperwork_id);

    $director_query = "SELECT email FROM users WHERE role = 'Director' LIMIT 1";
    $director_result = mysqli_query($conn, $director_query);
    $director_data = mysqli_fetch_assoc($director_result);
    $director_email = $director_data['email'];

    if ($stmt->execute()) {
        // Notify the user of the status change via email
        $query = "SELECT users.email, paperwork.title, paperwork.department FROM paperwork JOIN users ON paperwork.user_id = users.id WHERE paperwork.id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $paperwork_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $recipientEmail = $row['email'];
        $paperworkTitle = $row['title'];

        $mail = new PHPMailer(true);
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
            $mail->isHTML(true); 
            $mail->Subject = 'Update on Your Paperwork Submission';
            $mail->Body = '
            <html>
            <head>
              <meta charset="UTF-8">
              <title>Paperwork Status Update</title>
            </head>
            <body style="font-family: Arial, sans-serif; background-color: #f0f2f5; padding: 20px;">
        
              <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        
                <div style="background-color: #0d6efd; color: white; padding: 20px; border-top-left-radius: 8px; border-top-right-radius: 8px; text-align: center;">
                  <h2 style="margin: 0;">📢 Paperwork Status Update</h2>
                </div>
        
                <div style="padding: 20px; color: #212529;">
                  <p>Dear User,</p>
        
                  <p>Your paperwork has been updated with the following details:</p>
        
                  <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                    <tr>
                      <td style="padding: 10px; background-color: #f8f9fa; border: 1px solid #dee2e6;"><strong>Title</strong></td>
                      <td style="padding: 10px; border: 1px solid #dee2e6;">' . htmlspecialchars($paperworkTitle) . '</td>
                    </tr>
                    <tr>
                      <td style="padding: 10px; background-color: #f8f9fa; border: 1px solid #dee2e6;"><strong>Status</strong></td>
                      <td style="padding: 10px; border: 1px solid #dee2e6;">' . htmlspecialchars($status) . '</td>
                    </tr>
                    <tr>
                      <td style="padding: 10px; background-color: #f8f9fa; border: 1px solid #dee2e6;"><strong>Remarks</strong></td>
                      <td style="padding: 10px; border: 1px solid #dee2e6;">' . nl2br(htmlspecialchars($remarks)) . '</td>
                    </tr>
                  </table>
        
                  <p style="margin-top: 20px;">You can log in to the system to track the full progress.</p>
        
                  
                </div>
        
                <div style="background-color: #f8f9fa; padding: 15px; text-align: center; color: #6c757d; font-size: 14px; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                  Best regards,<br>
                  <strong>Paperwork Management System</strong>
                </div>
        
              </div>
        
            </body>
            </html>';

            // Send the email
            $mail->send();
           
        if ($status === 'Forwarded to Director') {
            $mail->clearAddresses();
           
            $mail->addAddress($director_email);
            $mail->Subject = 'Paperwork Forwarded to Director';
            $mail->isHTML(true);
$mail->Body = '
<html>
<head>
  <meta charset="UTF-8">
  <title>Paperwork Forwarded</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f0f2f5; padding: 20px;">

  <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">

    <div style="background-color: #198754; color: white; padding: 20px; border-top-left-radius: 8px; border-top-right-radius: 8px; text-align: center;">
      <h2 style="margin: 0;">📬 Forwarded to Director</h2>
    </div>

    <div style="padding: 20px; color: #212529;">
      <p>Dear Director,</p>

      <p>The following paperwork has been forwarded to you by <strong>TPA/TPSA</strong> for further processing:</p>

      <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
        <tr>
          <td style="padding: 10px; background-color: #f8f9fa; border: 1px solid #dee2e6;"><strong>Title</strong></td>
          <td style="padding: 10px; border: 1px solid #dee2e6;">' . htmlspecialchars($paperworkTitle) . '</td>
        </tr>
        <tr>
          <td style="padding: 10px; background-color: #f8f9fa; border: 1px solid #dee2e6;"><strong>Remarks</strong></td>
          <td style="padding: 10px; border: 1px solid #dee2e6;">' . nl2br(htmlspecialchars($remarks)) . '</td>
        </tr>
      </table>

      <p style="margin-top: 20px;">Please log in to review and take the appropriate action.</p>

      <p style="text-align: center; margin-top: 25px;">
        <a href="https://your-system-login-link.com" style="display: inline-block; padding: 10px 20px; background-color: #198754; color: #ffffff; text-decoration: none; border-radius: 4px;">Log In to System</a>
      </p>
    </div>

    <div style="background-color: #f8f9fa; padding: 15px; text-align: center; color: #6c757d; font-size: 14px; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
      Best regards,<br>
      <strong>Paperwork Management System</strong>
    </div>

  </div>

</body>
</html>';
            $mail->send();
        }
        } catch (Exception $e) {
            echo "Email could not be sent. PHPMailer Error: {$mail->ErrorInfo}";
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
        $recipientEmail = 'noriabaun@gmail.com' ;
        $mail->addAddress($recipientEmail);
        $mail->Subject = 'Update on Your Paperwork Submission';
        $mail->isHTML(true);
        $mail->Body = '
        <html>
        <head>
          <meta charset="UTF-8">
          <title>Paperwork Status Update</title>
        </head>
        <body style="font-family: Arial, sans-serif; background-color: #f0f2f5; padding: 20px;">
    
          <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
    
            <div style="background-color: #0d6efd; color: white; padding: 20px; border-top-left-radius: 8px; border-top-right-radius: 8px; text-align: center;">
              <h2 style="margin: 0;">📢 Paperwork Status Update</h2>
            </div>
    
            <div style="padding: 20px; color: #212529;">
              <p>Dear User,</p>
    
              <p>Your paperwork has been updated with the following details:</p>
    
              <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                <tr>
                  <td style="padding: 10px; background-color: #f8f9fa; border: 1px solid #dee2e6;"><strong>Title</strong></td>
                  <td style="padding: 10px; border: 1px solid #dee2e6;">' . htmlspecialchars($paperworkTitle) . '</td>
                </tr>
                <tr>
                  <td style="padding: 10px; background-color: #f8f9fa; border: 1px solid #dee2e6;"><strong>Status</strong></td>
                  <td style="padding: 10px; border: 1px solid #dee2e6;">' . htmlspecialchars($status) . '</td>
                </tr>
                <tr>
                  <td style="padding: 10px; background-color: #f8f9fa; border: 1px solid #dee2e6;"><strong>Remarks</strong></td>
                  <td style="padding: 10px; border: 1px solid #dee2e6;">' . nl2br(htmlspecialchars($remarks)) . '</td>
                </tr>
              </table>
    
              <p style="margin-top: 20px;">You can log in to the system to track the full progress.</p>
    
              <p style="text-align: center; margin-top: 25px;">
                <a href="https://your-system-login-link.com" style="display: inline-block; padding: 10px 20px; background-color: #0d6efd; color: #ffffff; text-decoration: none; border-radius: 4px;">Log In to System</a>
              </p>
            </div>
    
            <div style="background-color: #f8f9fa; padding: 15px; text-align: center; color: #6c757d; font-size: 14px; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
              Best regards,<br>
              <strong>Paperwork Management System</strong>
            </div>
    
          </div>
    
        </body>
        </html>';

        // Send the email
        $mail->send();
    } catch (Exception $e) {
        echo "Email could not be sent. PHPMailer Error: {$mail->ErrorInfo}";
    }
}

   
    


// Fetch all paperwork forwarded to TPA/TPSA from Finance
$query = "SELECT * FROM paperwork WHERE status = 'Forwarded to TPA'";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TPA/TPSA Unit - Manage Paperwork</title>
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
                    <a class="nav-link" href="home_tpa.php">🏠 Home</a>
                </li>
                <li class="nav-item">
                        <a class="nav-link" href="tpaa.php">📝 Management Paperwork</a>
                    </li>
                <li class="nav-item">
                        <a class="nav-link" href="tpaa_history.php">📂 Paperwork History</a>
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
        <a class="navbar-brand" href="#" style="color: red;"> TPA Dashboard</a>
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
    <h2 class="text-center mb-4">Manage Paperwork (TPA)</h2>
    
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
                <th>Provide by</th>
                <th>Main Organizer</th>
                <th>Department</th>
                <th>Current Status</th>
                <th>Received Time</th>
                <th>Actions</th>
                <th>Download</th>
                <th>Allocation Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo $row['provided_by']; ?></td>
                    <td><?php echo $row['penganjur_utama']; ?></td>
                    <td><?php echo $row['department']; ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><?php echo date('F j, Y, g:i a', strtotime($row['received_time'])); ?></td>
                    <td>
                        <form action="tpaa.php" method="POST">
                            <input type="hidden" name="paperwork_id" value="<?php echo $row['id']; ?>">
                          
                            <div class="mb-3">
                                <label>Select Status:</label>
                                <select name="status" class="form-select" required>
                                    <option value="">Select Status</option>
                                    <option value="Approved by TPA">Approved by TPA</option>
                                    <option value="Rejected by TPA">Rejected by TPA</option>
                                    <option value="Forwarded to Director">Forward to Director</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                    <label for="remarks">Remarks:</label>
                                    <textarea name="remarks" class="form-control" rows="3"></textarea>
                                    <small style="color: red;">
    Note: In remarks, if rejected please comment the reason. If forwarded, please state the what Allocation Status.
  </small>
                                </div>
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
                        <td><?= htmlspecialchars($row['allocation_status']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
