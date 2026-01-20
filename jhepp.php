<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'vendor/autoload.php';

if ($_SESSION['role'] !== 'JHEPP') {
    header('Location: login.php');
    exit();
}
// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user information
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
if ($stmt) {
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
} else {
    die("Database error: " . $conn->error);
}

// Fetch pending paperwork for JHEPP
$query = "SELECT p.*, u.email, u.name as lecturer_name FROM paperwork p JOIN users u ON p.user_id = u.id WHERE p.status = 'Pending JHEPP'";
$paperwork_result = $conn->query($query);
if (!$paperwork_result) {
    die("Query failed: " . $conn->error);
}

// Handle paperwork approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $paperwork_id = $_POST['paperwork_id'];
    $action = $_POST['action'];
    $remarks = $_POST['remarks'] ?? '';
    $allocation_status = $_POST['allocation_status'] ?? 'No Allocation' ?? 'Allocation > RM5000' ?? 'Allocation < RM5000';
    


    // Get submission date
    $submission_date_query = "SELECT submission_date FROM paperwork WHERE id = ?";
    $stmt = $conn->prepare($submission_date_query);
    if ($stmt) {
        $stmt->bind_param('i', $paperwork_id);
        $stmt->execute();
        $stmt->bind_result($submission_date);
        $stmt->fetch();
        $stmt->close();
    } else {
        die("Database error: " . $conn->error);
    }

    // Check if paperwork exceeded 1 month
    $one_month_later = date('Y-m-d', strtotime($submission_date . ' +1 month'));
    if (date('Y-m-d') > $one_month_later) {
        echo "<script>alert('The time period for this paperwork has exceeded one month. Please take necessary action.');</script>";
    } else {
        // Determine new status
        if ($action === 'approve') {
            $new_status = 'Forwarded to Finance';
          
        } else {
            $new_status = 'Rejected';
        }
        // Update paperwork status


        // Update paperwork status
        $update_query = "UPDATE paperwork SET status = ?, remarks = ?, allocation_status = ?, action_time = NOW() WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        if ($update_stmt) {
            $update_stmt->bind_param('sssi', $new_status, $remarks, $allocation_status, $paperwork_id);
            $update_stmt->execute();
            $update_stmt->close();
        } else {
            die("Database error: " . $conn->error);
        }
        $finance_query = "SELECT email FROM users WHERE role = 'Finance' LIMIT 1";
$finance_result = mysqli_query($conn, $finance_query);
$finance_data = mysqli_fetch_assoc($finance_result);
$finance_email = $finance_data['email'];

        // Fetch user email for notification
        $query = "SELECT users.email, paperwork.title FROM paperwork JOIN users ON paperwork.user_id = users.id WHERE paperwork.id = ?";
        $stmt = $conn->prepare($query);
        if ($stmt) {
            $stmt->bind_param('i', $paperwork_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
        } else {
            die("Database error: " . $conn->error);
        }

    $recipientEmail = $row['email'];
    $paperworkTitle = $row['title'];

        

          $mail = new PHPMailer(true);

          try {
            $mail->SMTPDebug = 0; 
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'noriabaunajan@gmail.com'; // Replace with your email
            $mail->Password = 'cmgaueopurstmlqo'; // Replace with app-specific password
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;
        
            $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
            $mail->addAddress($recipientEmail);
            $mail->Subject = 'Your Paperwork has been Forwarded to JHEPP';
        
            $mail->isHTML(true); // Enable HTML format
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
                        <p>Your paperwork titled <strong>'$paperworkTitle'</strong> has been updated with the following status:</p>
                        <p><strong>Status:</strong> $new_status</p>
                        <p><strong>Remarks:</strong> $remarks</p>
                        <p>You can log in to the system to track the progress.</p>
                        
                    </div>
                    <div class='footer'>
                        Best regards,<br>
                        <strong>Paperwork Management System</strong>
                    </div>
                </div>
            </body>
            </html>
            ";
        
            $mail->send();
        } catch (Exception $e) {
            echo "Email could not be sent. Error: {$mail->ErrorInfo}";
        }

        // Notify Finance if paperwork is forwarded
        if ($new_status === 'Forwarded to Finance') {
           
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com';
                $mail->Password = 'cmgaueopurstmlqo'; // Replace with your actual SMTP password
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;

                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($finance_email);
                $mail->Subject = 'New Paperwork Forwarded to Finance';
                $mail->isHTML(true);
                $mail->Body = '
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Paperwork Forwarded</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">
  <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden;">
    <div style="background-color: #198754; color: white; padding: 15px; font-size: 20px; text-align: center;">
      Paperwork Forwarded to Finance
    </div>
    <div style="padding: 20px; color: #212529;">
      <p style="margin-bottom: 10px;">Dear Finance Team,</p>
      <p style="margin-bottom: 10px;">A new paperwork submission has been <strong>forwarded to Finance</strong> for review.</p>
      <p style="margin-bottom: 10px;">Please log in to the system to view and process the details.</p>

      <div style="background-color: #e9ecef; padding: 15px; border-radius: 5px; margin-top: 15px;">
        <strong>Allocation Status:</strong> ' . $allocation_status . '
      </div>

      <p style="text-align: center; margin-top: 20px;">
        <a href="https://your-login-page-link.com" style="display: inline-block; padding: 10px 20px; background-color: #198754; color: #ffffff; text-decoration: none; border-radius: 5px;">Login to System</a>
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
                echo "Finance notification could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        }
        
        // Notify TPA/TPSA if paperwork is forwarded
        if ($new_status === 'Forwarded to TPA/TPSA') {
            $tpa_tpsaEmail = "noriabaun@gmail.com"; // TPA/TPSA's email address
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaunajan@gmail.com';
                $mail->Password = 'cmgaueopurstmlqo'; // Replace with your actual SMTP password
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;

                $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
                $mail->addAddress($tpa_tpsaEmail);
                $mail->Subject = 'New Paperwork Forwarded to TPA/TPSA';
                $mail->Body = '
                <html>
                <head>
                  <meta charset="UTF-8">
                  <meta name="viewport" content="width=device-width, initial-scale=1">
                  <title>Paperwork Notification</title>
                </head>
                <body style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">
                  <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden;">
                    <div style="background-color: #0d6efd; color: white; padding: 15px; font-size: 20px; text-align: center;">
                      Paperwork Forwarded to TPA/TPSA
                    </div>
                    <div style="padding: 20px; color: #212529;">
                      <p style="margin-bottom: 10px;">Dear TPA/TPSA Team,</p>
                      <p style="margin-bottom: 10px;">A new paperwork submission has been <strong>forwarded to TPA/TPSA</strong> for review and approval.</p>
                      <p style="margin-bottom: 10px;">Please log in to the system to review the paperwork details and take appropriate action.</p>
                
                      <p style="text-align: center; margin-top: 20px;">
                        <a href="https://your-system-login-link.com" style="display: inline-block; padding: 10px 20px; background-color: #0d6efd; color: #ffffff; text-decoration: none; border-radius: 5px;">Login to System</a>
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
                echo "TPA/TPSA notification could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        }

        // Notify Director if paperwork is forwarded
    if ($new_status === 'Forwarded to Director') {
        $financeEmail = "noriabaun@gmail.com"; // Director's email address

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

            $mail->addAddress($financeEmail);
            $mail->Subject = 'New Paperwork Forwarded to Director';
            $mail->isHTML(true); // Add this line to ensure HTML content is interpreted correctly
            $mail->Body = '
            <html>
            <head>
              <meta charset="UTF-8">
              <meta name="viewport" content="width=device-width, initial-scale=1">
              <title>Paperwork Notification</title>
            </head>
            <body style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">
              <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden;">
                <div style="background-color: #0d6efd; color: white; padding: 15px; font-size: 20px; text-align: center;">
                  Paperwork Forwarded to Director
                </div>
                <div style="padding: 20px; color: #212529;">
                  <p>Dear Director,</p>
                  <p>A new paperwork submission has been <strong>forwarded to you</strong> for review and approval.</p>
            
                  <p><strong>Details of the submission:</strong></p>
                  <ul style="padding-left: 20px;">
                    <li><strong>Title:</strong> ' . $title . '</li>
                    <li><strong>Submitted By:</strong> ' . $penganjur_utama . '</li>
                    <li><strong>Phone:</strong> ' . $no_telefon . '</li>
                    <li><strong>Position:</strong> ' . $jawatan . '</li>
                    <li><strong>Department:</strong> ' . $department . '</li>
                    <li><strong>Remarks:</strong> ' . $remarks . '</li>
                    <li><strong>File:</strong> <a href="' . $file_path . '" style="color: #0d6efd;">View Attached File</a></li>
                  </ul>
            
                  <p style="text-align: center; margin-top: 20px;">
                    <a href="https://your-system-login-link.com" style="display: inline-block; padding: 10px 20px; background-color: #0d6efd; color: #ffffff; text-decoration: none; border-radius: 5px;">Login to Review</a>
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
            echo "Finance notification could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }

        header('Location: jhepp.php'); // Refresh the page to show updated status
        exit();
    }
}

// Fetch pending paperwork after any updates
$query = "SELECT * FROM paperwork WHERE status = 'Forwarded to JHEPP'";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JHEPP Paperwork Management</title>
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
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
    <img src="img/tracker (2).png" alt="Company Logo" style="width:100px; height:auto;">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="home_jhepp.php">🏠 Home</a>
                </li>
                <li class="nav-item">
                        <a class="nav-link" href="jhepp.php">📝 Management Paperwork</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports_action_jhepp.php">📑 View Reports</a>
                    </li>
                    <li class="nav-item"><a class="nav-link active" href="jhepp_report_history.php">📜 Report History</a></li>
            
                <li class="nav-item">
                        <a class="nav-link" href="history.php">📂 Paperwork History</a>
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
        <a class="navbar-brand" href="#" style="color: red;"> JHEPP Dashboard</a>
    </div>
    <div style="text-align: right;">
        <img src="img/Logo JPPKK2.png" alt="Company Logo" width="150" height="auto">
    </div>
</nav>
<div class="text-right">
            <h3 class="welcome-message">WELCOME, <?php echo htmlspecialchars($user['name']); ?>!</h3>
</div>
<main class="container my-5">

<h2 class="text-center mb-4">Manage Paperwork (JHEPP)</h2>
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
<main class="container my-5">
    <h2>Pending Paperwork</h2>
    <table class="table table-bordered">
        <thead>
        <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Provide by</th>
                <th>Organizer</th>
                <th>Department</th>
                <th>Submission Date</th>
                <th>Status</th>
                <th>Remarks</th> 
                <th>Peruntukan</th>
                <th>Actions</th>
                <th>Download</th>
           
             
            </tr>

        </thead>
        <tbody>
            
        <?php while ($row = $result->fetch_assoc()) { 
                    $submission_date = strtotime($row['submission_date']); // Convert to timestamp
                    $one_month_later = strtotime('+1 month', $submission_date);
                    $is_overdue = time() > $one_month_later; // Check if overdue
                ?>
                <tr <?php echo $is_overdue ? 'style="background-color: #ffcccc;"' : ''; ?>>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['provided_by']; ?></td>
                    <td><?php echo $row['penganjur_utama']; ?></td>
                    <td><?php echo $row['department']; ?></td>
                    <td><?php echo date('d M Y, h:i A', $submission_date); ?></td>
                    <td><?php echo $row['status']; ?></td>
                  
                    <td>
                        <form action="jhepp.php" method="POST">
                            <input type="hidden" name="paperwork_id" value="<?php echo $row['id']; ?>">
                            <textarea name="remarks" rows="2" class="form-control"><?php echo $row['remarks']; ?></textarea>
                            <small style="color: red;">
    Note: In remarks, if rejected please comment the reason. 
  </small>
                            
                            <?php if ($is_overdue) : ?>
                                <p class="text-danger"><strong>Note:</strong> This paperwork has exceeded one month. Please take necessary action.</p>
                            <?php endif; ?>
                            
                            <?php if ($row['penganjur_utama'] == 'External Organization') : ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="external_organization" id="forward_director_<?php echo $row['id']; ?>" value="director" checked>
                                    <label class="form-check-label" for="forward_director_<?php echo $row['id']; ?>">
                                        Approved by Director
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="external_organization" id="forward_tpa_<?php echo $row['id']; ?>" value="tpa">
                                    <label class="form-check-label" for="forward_tpa_<?php echo $row['id']; ?>">
                                        Approved by TPA/TPSA
                                    </label>
                                </div>
                            <?php endif; ?>
                    </td>

                    <td>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="allocation_status" value="No Allocation"
                    <?php echo ($row['allocation_status'] == 'No Allocation') ? 'checked' : ''; ?>>
                <label class="form-check-label">No Allocation</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="allocation_status" value="Allocation > RM5000"
                    <?php echo ($row['allocation_status'] == 'Allocation > RM5000') ? 'checked' : ''; ?>>
                <label class="form-check-label">Allocation > RM5000</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="allocation_status" value="Allocation < RM5000"
                    <?php echo ($row['allocation_status'] == 'Allocation < RM5000') ? 'checked' : ''; ?>>
                <label class="form-check-label">Allocation < RM5000</label>
            </div>
        </td>
                 
                    <td>
                        <button type="submit" name="action" value="approve" class="btn btn-success">Approve</button>
                        <button type="submit" name="action" value="reject" class="btn btn-danger">Reject</button>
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
</main>
   
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
