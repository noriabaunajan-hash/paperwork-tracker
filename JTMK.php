<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php'; // Database connection file
require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
$user_id = $_SESSION['user_id'];

// Fetch user information
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();



// Query to get pending paperwork for Ketua Jabatan
$query = "SELECT p.id, p.title, p.status, p.remarks, p.action_time, u.name as lecturer_name, p.department as department, p.penganjur_utama as penganjur_utama, p.provided_by as provided_by, p.jawatan as jawatan, p.file_path as file_path
          FROM paperwork p 
          JOIN users u ON p.user_id = u.id 
          WHERE p.forwarded_to = 'Ketua Jabatan JTMK' AND p.status != 'Forwarded to JHEPP'";
$result = $conn->query($query);

// Error handling
if (!$result) {
    die("Query failed: " . $conn->error);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $paperwork_id = $_POST['paperwork_id'];
    $remarks = $_POST['remarks'];
   
    

    if ($action == 'approve') {
        $query = "UPDATE paperwork SET status = 'Approved by Ketua Jabatan JTMK', remarks = ?, action_time = NOW() WHERE id = ?";
    } elseif ($action == 'reject') {
        $query = "UPDATE paperwork SET status = 'Rejected by Ketua Jabatan JTMK', remarks = ?, action_time = NOW() WHERE id = ?";
    } elseif ($action == 'forward') {
        $query = "UPDATE paperwork SET status = 'Forwarded to JHEPP', remarks = ?, action_time = NOW() WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $remarks, $paperwork_id);
        $stmt->execute();

        $jhepp_query = "SELECT email FROM users WHERE role = 'JHEPP' LIMIT 1";
        $jhepp_result = mysqli_query($conn, $jhepp_query);
        $jhepp_data = mysqli_fetch_assoc($jhepp_result);
        $jhepp_email = $jhepp_data['email'];

        // Now query the email and other details for the notification
        if ($stmt->execute()) {
            // Notify the user of the status change via email
            $query = "SELECT users.email, paperwork.title, paperwork.department, paperwork.status, paperwork.remarks,paperwork.file_path  FROM paperwork JOIN users ON paperwork.user_id = users.id WHERE paperwork.id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('i', $paperwork_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $recipientEmail = $row['email'];
            $paperworkTitle = $row['title'];
            $department = $row['department'];
            $status = $row['status']; // Fetch status
            $remarks = $row['remarks']; // Fetch remarks
            $filePath = $row['file_path'];

            try {
                $mail = new PHPMailer(true);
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
                            <p>Your paperwork titled <strong>'$paperworkTitle'</strong> has been forwarded by Ketua Jabatan to JHEPP for further review.</p>
                            <p><strong>Status:</strong> $status</p>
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
                echo "Email could not be sent to the recipient. Error: {$mail->ErrorInfo}";
            }
        // Send notification to JHEPP
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'noriabaunajan@gmail.com'; // Replace with your email
            $mail->Password = 'cmgaueopurstmlqo'; // Replace with app-specific password
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;
        
            $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
            $mail->addAddress( $jhepp_email , 'JHEPP Unit'); // JHEPP email
            $mail->Subject = 'Paperwork Forwarded to JHEPP for Review';
        
            // HTML email content with a file link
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
                    <h2>Paperwork Forwarded to JHEPP</h2>
                    <p>Dear JHEPP,</p>
                    <p>A new paperwork has been forwarded by Ketua Jabatan for your review. Please log in to review and take action.</p>
                 
            </body>
            </html>";
        
            // Attach the file if it exists
            if (file_exists($file_path)) {
                $mail->addAttachment($file_path);
            }
        
            $mail->send();
        
        } catch (Exception $e) {
            echo "Email could not be sent to JHEPP. Error: {$mail->ErrorInfo}";
        }
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'noriabaunajan@gmail.com'; // Replace with your email
            $mail->Password = 'cmgaueopurstmlqo'; // Replace with app-specific password
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;
        
            $mail->setFrom('noriabaunajan@gmail.com', 'Paperwork System');
            $mail->addAddress( $jhepp_email , 'JHEPP Unit'); // JHEPP email
            $mail->Subject = 'Paperwork Forwarded to JHEPP for Review';
        
            // HTML email content with a file link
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
                    <h2>Paperwork Forwarded to JHEPP</h2>
                    <p>Dear JHEPP,</p>
                    <p>A new paperwork has been forwarded by Ketua Jabatan for your review. Please log in to review and take action.</p>
                  
                </div>
            </body>
            </html>";
        
            // Attach the file if it exists
            if (file_exists($file_path)) {
                $mail->addAttachment($file_path);
            }
        
            $mail->send();
        
        } catch (Exception $e) {
            echo "Email could not be sent to JHEPP. Error: {$mail->ErrorInfo}";
        }
    }

   

            
     
     

    header('Location: JTMK.php');
    exit();
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ketua Jabatan Paperwork Actions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
                        <a class="nav-link" href="home_JTMK.php">🏠 Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="JTMK.php">📝 Management Paperwork</a>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="JTMK_history.php">📂 Paperwork History</a></li>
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
        <a class="navbar-brand" href="#" style="color: red;"> Ketua Jabatan JTMK Dashboard</a>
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
    <h2 class="text-center mb-4">Manage Paperwork (Ketua Jabatan JTMK)</h2>
    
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
                    <th>ID</th>
                    <th>Title</th>
                    <th>Submitted By</th>
                    <th>Department</th>
                    <th>penganjur Utama</th>
                    <th>Provided By</th>
                    <th>Jawatan</th>
                    <th>Status</th>
                    
                    <th>Action Time</th>
                    <th>Remarks</th>
                    <th>Actions</th>
                    <th>View Paperwork</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['title']; ?></td>
                       
                        <td><?php echo $row['lecturer_name']; ?></td>
                        <td><?php echo $row['department']; ?></td>
                        <td><?php echo $row['penganjur_utama']; ?></td>
                        <td><?php echo $row['provided_by']; ?></td>
                        <td><?php echo $row['jawatan']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td><?= $row['action_time']; ?></td>
                      
                        <td>
                            <form action="JTMK.php" method="POST">
                                <input type="hidden" name="paperwork_id" value="<?php echo $row['id']; ?>">
                                <textarea name="remarks" rows="2" class="form-control"><?php echo $row['remarks']; ?></textarea>
                        </td>
                        <td>
                               
                                <button type="submit" name="action" value="reject" class="btn btn-danger">Reject</button>
                                <button type="submit" name="action" value="forward" class="btn btn-primary">Forwarded to JHEPP</button>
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
    </main>
</body>
</html>
