<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';
require 'vendor/autoload.php';  // Autoload PHPMailer dependencies
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check if user is logged in and is Finance
if ($_SESSION['role'] !== 'Finance') {
    header('Location: login.php');
    exit();
}

// Fetch user information
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Fetch paperwork that has been forwarded to Finance from JHEPP
$query = "SELECT * FROM paperwork WHERE status = 'Forwarded to Finance'";
$result = $conn->query($query);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['paperwork_id']) && isset($_POST['status'])) {
    $paperwork_id = $_POST['paperwork_id'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks'] ?? '';
    $allocation_status = $_POST['allocation_status'] ?? '';

    
    // If the status is "Rejected by Finance", remarks are mandatory
    if ($status === 'Rejected by Finance' && empty($remarks)) {
        echo "Remarks are required when rejecting the paperwork.";
        exit();
    }

    // Update status in database
    $query = "UPDATE paperwork SET status = ?, received_time = NOW(), allocation_status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssi', $status, $remarks, $paperwork_id);
    $stmt->execute();

    // Get TPA email
$tpa_query = "SELECT email FROM users WHERE role = 'TPA' LIMIT 1";
$tpa_result = mysqli_query($conn, $tpa_query);
$tpa_data = mysqli_fetch_assoc($tpa_result);
$tpa_email = $tpa_data['email'];

// Get TPSA email
$tpsa_query = "SELECT email FROM users WHERE role = 'TPSA' LIMIT 1";
$tpsa_result = mysqli_query($conn, $tpsa_query);
$tpsa_data = mysqli_fetch_assoc($tpsa_result);
$tpsa_email = $tpsa_data['email'];

    // Fetch email details for notification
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
        $mail->isHTML(true); // Ensure HTML content is rendered properly
$mail->Body = '
<html>
<head>
  <meta charset="UTF-8">
  <title>Paperwork Status Update</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">
  <div style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); overflow: hidden;">
    
    <div style="background-color: #0d6efd; color: white; padding: 20px; text-align: center; font-size: 20px;">
      📄 Paperwork Status Update
    </div>

    <div style="padding: 20px; color: #212529;">
      <p>Dear User,</p>

      <p>Your paperwork titled <strong>' . htmlspecialchars($paperworkTitle) . '</strong> has been updated.</p>

      <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
        <tr>
          <td style="padding: 10px; background-color: #f1f1f1; border: 1px solid #dee2e6;"><strong>Status:</strong></td>
          <td style="padding: 10px; border: 1px solid #dee2e6;"><span style="color: #0d6efd;">' . htmlspecialchars($status) . '</span></td>
        </tr>
        <tr>
          <td style="padding: 10px; background-color: #f1f1f1; border: 1px solid #dee2e6;"><strong>Remarks:</strong></td>
          <td style="padding: 10px; border: 1px solid #dee2e6;">' . nl2br(htmlspecialchars($remarks)) . '</td>
        </tr>
      </table>

      <p style="margin-top: 20px;">You can log in to the system to track the progress of your paperwork.</p>
s
    </div>

    <div style="background-color: #f1f1f1; text-align: center; padding: 15px; font-size: 14px; color: #6c757d;">
      Best regards,<br>
      <strong>Paperwork Management System</strong>
    </div>
  </div>
</body>
</html>';


        // Send the email
        $mail->send();

        // Check if paperwork is forwarded to TPA/TPSA, then notify TPA/TPSA
        if ($status === 'Forwarded to TPA/TPSA') {
            $mail->clearAddresses();
            $tpaEmail = 'noriabaun@gmail.com'; // Update with TPA/TPSA email
            $mail->addAddress($tpaEmail);
            $mail->Subject = 'Paperwork Forwarded to TPA/TPSA';
            $mail->isHTML(true); // Ensure HTML is enabled
$mail->Body = '
<html>
<head>
  <meta charset="UTF-8">
  <title>Paperwork Forwarded to TPA/TPSA</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">

  <div style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">

    <div style="background-color: #0d6efd; color: white; padding: 20px; text-align: center; font-size: 20px;">
      📄 Paperwork Forwarded to TPA/TPSA
    </div>

    <div style="padding: 20px; color: #212529;">
      <p>Dear TPA/TPSA,</p>

      <p>The following paperwork has been forwarded to you by the Finance department for further processing:</p>

      <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
        <tr>
          <td style="padding: 10px; background-color: #f1f1f1; border: 1px solid #dee2e6;"><strong>Title:</strong></td>
          <td style="padding: 10px; border: 1px solid #dee2e6;">' . htmlspecialchars($paperworkTitle) . '</td>
        </tr>
        <tr>
          <td style="padding: 10px; background-color: #f1f1f1; border: 1px solid #dee2e6;"><strong>Allocation:</strong></td>
          <td style="padding: 10px; border: 1px solid #dee2e6;">' . htmlspecialchars($allocation_status) . '</td>
        </tr>
        <tr>
          <td style="padding: 10px; background-color: #f1f1f1; border: 1px solid #dee2e6;"><strong>Remarks:</strong></td>
          <td style="padding: 10px; border: 1px solid #dee2e6;">' . nl2br(htmlspecialchars($remarks)) . '</td>
        </tr>
      </table>

      <p style="margin-top: 20px;">Please log in to the system to proceed with the next step.</p>

    </div>

    <div style="background-color: #f1f1f1; text-align: center; padding: 15px; font-size: 14px; color: #6c757d;">
      Best regards,<br>
      <strong>Paperwork Management System</strong>
    </div>

  </div>
</body>
</html>';
            $mail->send();
        }

        if ($status === 'Forwarded to TPA') {
            $mail->clearAddresses();
         
            $mail->addAddress($tpa_email);
            $mail->Subject = 'Paperwork Forwarded to TPA';
            $mail->isHTML(true); // Enable HTML content
$mail->Body = '
<html>
<head>
  <meta charset="UTF-8">
  <title>Paperwork Forwarded to TPA</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">

  <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">

    <div style="background-color: #0d6efd; color: #ffffff; padding: 20px; border-top-left-radius: 8px; border-top-right-radius: 8px; text-align: center;">
      <h2 style="margin: 0;">📋 Paperwork Forwarded to TPA</h2>
    </div>

    <div style="padding: 20px; color: #212529;">
      <p>Dear TPA,</p>

      <p>The following paperwork has been forwarded to you by the Finance department for further processing:</p>

      <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
        <tr>
          <td style="padding: 10px; background-color: #f1f1f1; border: 1px solid #dee2e6;"><strong>Title</strong></td>
          <td style="padding: 10px; border: 1px solid #dee2e6;">' . htmlspecialchars($paperworkTitle) . '</td>
        </tr>
        <tr>
          <td style="padding: 10px; background-color: #f1f1f1; border: 1px solid #dee2e6;"><strong>Allocation</strong></td>
          <td style="padding: 10px; border: 1px solid #dee2e6;">' . nl2br(htmlspecialchars($remarks)) . '</td>
        </tr>
      </table>

      <p style="margin-top: 20px;">Please log in to the system to take further action.</p>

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
        if ($status === 'Forwarded to TPSA') {
            $mail->clearAddresses();
          
            $mail->addAddress($tpsa_emails);
            $mail->Subject = 'Paperwork Forwarded to TPSA';
            $mail->isHTML(true); // Important to send HTML content
            $mail->Body = '
            <html>
            <head>
              <meta charset="UTF-8">
              <title>Paperwork Forwarded to TPSA</title>
            </head>
            <body style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">
        
              <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        
                <div style="background-color: #0d6efd; color: #ffffff; padding: 20px; border-top-left-radius: 8px; border-top-right-radius: 8px; text-align: center;">
                  <h2 style="margin: 0;">📄 Paperwork Forwarded to TPSA</h2>
                </div>
        
                <div style="padding: 20px; color: #212529;">
                  <p>Dear TPSA,</p>
        
                  <p>The following paperwork has been forwarded to you by the Finance department for further processing:</p>
        
                  <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                    <tr>
                      <td style="padding: 10px; background-color: #f1f1f1; border: 1px solid #dee2e6;"><strong>Title</strong></td>
                      <td style="padding: 10px; border: 1px solid #dee2e6;">' . htmlspecialchars($paperworkTitle) . '</td>
                    </tr>
                    <tr>
                      <td style="padding: 10px; background-color: #f1f1f1; border: 1px solid #dee2e6;"><strong>Allocation Status</strong></td>
                      <td style="padding: 10px; border: 1px solid #dee2e6;">' .nl2br(htmlspecialchars($remarks)) . '</td>
                    </tr>
                  </table>
        
                  <p style="margin-top: 20px;">Please log in to the system to review and proceed with the paperwork.</p>
        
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


// Fetch all paperwork forwarded to Finance from JHEPP
$query = "SELECT * FROM paperwork WHERE status = 'Forwarded to Finance'";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Unit - Manage Paperwork</title>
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
                    <a class="nav-link" href="home_finance.php">🏠 Home</a>
                </li>
                <li class="nav-item">
                        <a class="nav-link" href="finance.php">📝 Management Paperwork</a>
                    </li>
                <li class="nav-item">
                        <a class="nav-link" href="finance_history.php">📂 Paperwork History</a>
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
        <a class="navbar-brand" href="#" style="color: red;"> Finance Dashboard</a>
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
    <h2 class="text-center mb-4">Manage Paperwork (Finance)</h2>
    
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
                <th>Organizer</th>
                <th>Status</th>
                <th>Received Time</th>
                <th>Actions</th>
                <th>Download</th>
                <th>Allocation Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']); ?></td>
                    <td><?php echo $row['provided_by']; ?></td>
                    <td><?php echo $row['penganjur_utama']; ?></td>
                    <td><?= htmlspecialchars($row['status']); ?></td>
                    <td><?= date('F j, Y, g:i a', strtotime($row['received_time'])); ?></td>
                  
                    <td>
                        <form action="finance.php" method="POST">
                            <input type="hidden" name="paperwork_id" value="<?= $row['id']; ?>">
                            <input type="text" name="remarks" placeholder="Remarks" class="form-control">
                            <small style="color: red;">
    Note: In remarks, if rejected please comment the reason. If forwarded, please state the what Allocation Status.
  </small>
                            <select name="status" class="form-select mt-2">
                               
                                <option value="Rejected by Finance">Rejected by Finance</option>
                               
                                <option value="Forwarded to TPA">Forward to TPA</option>
                                <option value="Forwarded to TPSA">Forward to TPSA</option>
                            </select>
                            <button type="submit" class="btn btn-primary mt-2">Update</button>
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
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
