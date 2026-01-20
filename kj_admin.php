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



// Check if user is logged in and is Ketua Jabatan
if ($_SESSION['role'] !== 'Ketua Jabatan') {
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

// Handle status update from JHEPP
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paperwork_id = $_POST['paperwork_id'];
    $status = $_POST['status'];
    $query = "UPDATE paperwork SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $status, $paperwork_id);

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
             $recipientEmail = 'noriabaun@gmail.com' ;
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

// Fetch all submitted paperwork for JHEPP to manage
$query = "SELECT * FROM paperwork WHERE status IN ('Pending Ketua Jabatan', 'Approved', 'Rejected', 'Forward to JHEPP')";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Paperwork - Ketua Jabatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        header, footer {
            background-color: #343a40;
            color: white;
        }
        .navbar-nav .nav-link {
            font-weight: bold;
            color: white;
        }
        .navbar-nav .nav-link:hover {
            color: #ffdd57;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
    <a class="navbar-brand" href="#">
                <img src="img/tracker (2).png" alt="Company Logo" style="width:100px; height:auto;">
            </a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                        <a class="nav-link" href="home_kj.php">Home</a>
                    </li>
                <li class="nav-item">
                    <a class="nav-link" href="kj_admin.php">Manage Paperwork</a>
                </li>
                <li class="nav-item"><a class="nav-link" href="kj_history.php">Paperwork History</a></li>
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
        <a class="navbar-brand" href="#" style="color: red;"> Ketua Jabatan Dashboard</a>
    </div>
    <div style="text-align: right;">
        <img src="img/Logo JPPKK2.png" alt="Company Logo" width="150" height="auto">
    </div>
</nav>
<main class="container my-5">
    <h2 class="text-center mb-4">Manage Paperwork Submissions</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Update Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <form action="admin.php" method="POST" class="d-flex">
                            <input type="hidden" name="paperwork_id" value="<?php echo $row['id']; ?>">
                            <select name="status" class="form-select me-2">
                                <option value="Approved">Approved</option>
                                <option value="Rejected">Rejected</option>
                                <option value="Forward to JHEPP">Forward to JHEPP</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
