<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
session_start();
include 'db.php';
require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $file = $_FILES['file'];
    $organizer = $_POST['organizer'];
    $telephone = $_POST['telephone'];
    $provided_by = $_POST['provided_by'];
    $position = $_POST['position'];
    $department = $_POST['department'];

    $target_dir = "uploadsReport/";
    $file_path = $target_dir . basename($file['name']);

    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        $query = "INSERT INTO reports (user_id, title, file_path, description, organizer, telephone, provided_by, position, department) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('issssssss', $user_id, $title, $file_path, $description, $organizer, $telephone, $provided_by, $position, $department);

        if ($stmt->execute()) {
            // Send notification to JHEPP
            $mail = new PHPMailer(true);

            try {
                // SMTP settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';  // Replace with your SMTP server
                $mail->SMTPAuth = true;
                $mail->Username = 'noriabaun@gmail.com';  // SMTP username
                $mail->Password = 'eohntrxfparxsicg';     // SMTP password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 465;

                // Recipients
                $mail->setFrom('your-email@example.com', 'Paperwork Management System');
                $mail->addAddress('jhepp@example.com');  // Recipient's email for JHEPP

                // Content
                $mail->isHTML(true);
                $mail->Subject = 'New Report Uploaded';
                $mail->Body    = "<h3>New Report Uploaded</h3>
                                  <p>Title: $title</p>
                                  <p>Description: $description</p>
                                  <p>Organizer: $organizer</p>
                                  <p>Department: $department</p>";

                $mail->send();
                header('Location: status.php'); // Redirect to status page after success
                exit();
            } catch (Exception $e) {
                echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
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
    <title>Upload Report</title>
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
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <?php if ($role == 'Lecturer') { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="submit.php">Submit Paperwork</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="upload_report.php">Upload Report</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="status.php">Track Paperwork</a>
                    </li>
                <?php } elseif (in_array($role, ['JHEPP', 'Finance', 'TPA/TPSA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">Manage Paperwork</a>
                    </li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>

</nav>
<main class="container my-5">
    <h2 class="text-center mb-4">Upload Report</h2>
    <form action="upload_report.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Report Title:</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description:</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="file" class="form-label">Upload File:</label>
            <input type="file" class="form-control" id="file" name="file" required>
        </div>
        <!-- New fields -->
        <div class="mb-3">
            <label for="organizer" class="form-label">Main Organizer:</label>
            <input type="text" class="form-control" id="organizer" name="organizer" required>
        </div>
        <div class="mb-3">
            <label for="telephone" class="form-label">Telephone Number:</label>
            <input type="tel" class="form-control" id="telephone" name="telephone" required>
        </div>
        <div class="mb-3">
            <label for="provided_by" class="form-label">Provided By:</label>
            <input type="text" class="form-control" id="provided_by" name="provided_by" required>
        </div>
        <div class="mb-3">
            <label for="position" class="form-label">Position:</label>
            <input type="text" class="form-control" id="position" name="position" required>
        </div>
        <div class="mb-3">
    <label for="department" class="form-label">Department:</label>
    <div>
        <input type="radio" id="jka" name="department" value="JKA" required>
        <label for="jka">JKA</label>
    </div>
    <div>
        <input type="radio" id="jtmk" name="department" value="JTMK" required>
        <label for="jtmk">JTMK</label>
    </div>
    <div>
        <input type="radio" id="jp" name="department" value="JP" required>
        <label for="jp">JP</label>
    </div>
    <div>
        <input type="radio" id="jke" name="department" value="JKE" required>
        <label for="jke">JKE</label>
    </div>
    <div>
        <input type="radio" id="jmsk" name="department" value="JMSK" required>
        <label for="jmsk">JMSK</label>
    </div>
    <div>
        <input type="radio" id="jkm" name="department" value="JKM" required>
        <label for="jkm">JKM</label>
    </div>
    <div>
        <input type="radio" id="jpa" name="department" value="JPA" required>
        <label for="jpa">JPA</label>
    </div>
    </div>
        <button type="submit" class="btn btn-primary">Upload Report</button>
    </form>
</main>
<footer class="text-center py-4">
    <p>&copy; 2024 Paperwork Management System. All rights reserved.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
