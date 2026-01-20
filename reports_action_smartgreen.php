<?php
session_start();
include 'db.php'; // database connection file

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';

// Check if user is logged in and has correct role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Ketua Jabatan SmartGreen') {
    header('Location: login.php');
    exit;
}

// Fetch forwarded reports
$reports = $conn->query("SELECT * FROM reports WHERE forwarded_to = 'Ketua Jabatan SmartGreen' AND status = 'Forwarded'");

// Handle approval
$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['approve'])) {
    $report_id = $_POST['report_id'];

    // Update report status to Approved
    $stmt = $conn->prepare("UPDATE reports SET status = 'Approved', approved_by = 'Ketua Jabatan SmartGreen', approved_at = NOW() WHERE id = ?");
    if (!$stmt) {
        die("Prepare failed (update): (" . $conn->errno . ") " . $conn->error);
    }
    $stmt->bind_param('i', $report_id);
    $stmt->execute();

    // Get the sender email and report title
    $stmt2 = $conn->prepare("SELECT sender_email, tajuk FROM reports WHERE id = ?");
    if (!$stmt2) {
        die("Prepare failed (select): (" . $conn->errno . ") " . $conn->error);
    }
    $stmt2->bind_param('i', $report_id);
    $stmt2->execute();
    $result = $stmt2->get_result();
    $report = $result->fetch_assoc();

    // Send email to the lecturer
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'noriabaunajan@gmail.com'; // your email
        $mail->Password = 'cmgaueopurstmlqo'; // your app-specific password
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
        $mail->addAddress($recipientEmail, 'Lecturer');
        $mail->isHTML(true);
        $mail->Subject = "Your Report Approved: " . htmlspecialchars($report['tajuk']);
        $mail->Body = "Dear Lecturer,<br><br>Your report titled <b>" . htmlspecialchars($report['tajuk']) . "</b> has been approved by Ketua Jabatan SmartGreen.<br><br>Thank you.<br><br>Regards,<br>Paperwork System";

        $mail->send();
        $success_msg = "Report approved and email sent successfully!";
    } catch (Exception $e) {
        $error_msg = "Report approved but email failed: {$mail->ErrorInfo}";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Ketua Jabatan SmartGreen Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style> 
      body {
            background-color: #e9ecef; /* Light grey background for the whole page */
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
            color: #ffd700; /* Gold color on hover */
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
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <img src="img/tracker (2).png" alt="Logo" style="width:100px; height:auto;">
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                        <a class="nav-link" href="home_smartgreen.php">🏠 Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="smartgreen.php">📝 Management Paperwork</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports_action_smartgreen.php">📑 View Reports</a>
                    </li>
                    <li class="nav-item"><a class="nav-link active" href="report_history_smartgren.php">📜 Report History</a></li>

                    <li class="nav-item"><a class="nav-link" href="smartgreen_history.php">📂 Paperwork History</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">↪️ Logout</a></li>
                </ul>
            </div>
        </div>
    </nav> 
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: LightGray;">
    <div style="text-align: left;">
        <img src="img/pmulogo.png" alt="Company Logo" width="150" height="auto">
    </div>
    <div class="container d-flex justify-content-center">
        <a class="navbar-brand" href="#" style="color: red;"> Ketua Jabatan Dashboard</a>
    </div>
    <div style="text-align: right;">
        <img src="img/Logo JPPKK2.png" alt="Company Logo" width="150" height="auto">
    </div>
</nav>

<main class="container my-5">
    <h2>Reports to Approve</h2>

    <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success"><?= $success_msg ?></div>
    <?php endif; ?>
    <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger"><?= $error_msg ?></div>
    <?php endif; ?>

    <table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tajuk</th>
            <th>Department</th>
            <th>Submitted At</th>
            <th>File</th>
            <th>View Images</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($reports && $reports->num_rows > 0): ?>
        <?php while ($report = $reports->fetch_assoc()): ?>
            <tr>
                <td><?= $report['id'] ?></td>
                <td><?= htmlspecialchars($report['tajuk']) ?></td>
                <td><?= htmlspecialchars($report['department']) ?></td>
                <td><?= htmlspecialchars($report['submitted_at']) ?></td>
                <td>
                    <?php if (!empty($report['uploaded_file'])): ?>
                        <a href="<?= $report['uploaded_file'] ?>" target="_blank">View File</a>
                    <?php else: ?>
                        No file
                    <?php endif; ?>
                </td>
                <td>
                    <?php
                    $images = explode(",", $report['uploaded_images']);
                    foreach ($images as $image): ?>
                        <a href="<?php echo htmlspecialchars($image); ?>" target="_blank">View Image</a><br>
                    <?php endforeach; ?>
                </td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="report_id" value="<?= $report['id'] ?>">
                        <button type="submit" name="approve" class="btn btn-success" onclick="return confirm('Approve this report?');">Approve</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="6">No reports to approve.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

</main>
</body>
</html>
