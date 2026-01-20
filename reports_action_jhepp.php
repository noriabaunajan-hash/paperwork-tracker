<?php
session_start();
include 'db.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'JHEPP') {
    header('Location: login.php');
    exit;
}

// Fetch pending reports
$reports = $conn->query("SELECT * FROM reports WHERE forward_to = 'JHEPP' AND status = 'Pending'");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['forward'])) {
    $report_id = $_POST['report_id'];
    $forward_to = $_POST['forward_to'];

    // Update the report status and forward it
    $stmt = $conn->prepare("UPDATE reports SET forwarded_to = ?, status = 'Forwarded' WHERE id = ?");
    $stmt->bind_param('si', $forward_to, $report_id);
    $stmt->execute();

    if ($forward_to == 'Ketua Jabatan JKA') {
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JKA' LIMIT 1";
    } elseif ($forward_to== 'Ketua Jabatan JKE') {
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JKE' LIMIT 1";
    }elseif ($forward_to == 'Ketua Jabatan JKM'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JKM' LIMIT 1";
    }elseif ($forward_to == 'Ketua Jabatan JP'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JP' LIMIT 1";
    }elseif ($forward_to == 'Ketua Jabatan JTMK'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JTMK' LIMIT 1";
    }elseif ($forward_to == 'Ketua Jabatan JMSK'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JMSK' LIMIT 1";
    }elseif ($forward_to == 'Ketua Jabatan JPA'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JPA' LIMIT 1";
    }elseif ($forward_to == 'Ketua Jabatan JSKK'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JSKK' LIMIT 1";
    }elseif ($forward_to == 'Ketua Jabatan JHEPP'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan JHEPP' LIMIT 1";
    }elseif ($forward_to == 'Ketua Unit UPKK'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Unit UPKK' LIMIT 1";
    }elseif ($forward_to == 'Ketua Unit UPS'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Unit UPS' LIMIT 1";
    }elseif ($forward_to == 'Ketua Jabatan EKSA'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan EKSA' LIMIT 1";
    }elseif ($forward_to == 'Ketua Jabatan CISEC'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan CISEC' LIMIT 1";
    }elseif ($forward_to == 'Ketua Jabatan SmartGreen'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan SmartGreen' LIMIT 1";
    }elseif ($forward_to == 'Ketua Unit UPIK'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Unit UPIK' LIMIT 1";
    }elseif ($forward_to == 'Ketua Jabatan PI'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Jabatan PI' LIMIT 1";
    }elseif ($forward_to == 'Ketua Unit UKS'){
        $ketua_query = "SELECT email FROM users WHERE role = 'Ketua Unit UKS' LIMIT 1";
    }
    $ketua_result = mysqli_query($conn, $ketua_query);
$ketua_data = mysqli_fetch_assoc($ketua_result);
$ketua_email = $ketua_data['email'];

    // Notify the Ketua Jabatan
    if ($forward_to == 'Ketua Jabatan JKA') {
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

        $mail->isHTML(true);
        $mail->Subject = "Report Forwarded: Report ID $report_id";
        $mail->Body    = "A report has been forwarded to you. Please review it.";

        $mail->send();
        echo "<div class='alert alert-success'>Report forwarded successfully!</div>";
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>Email could not be sent. Error: {$mail->ErrorInfo}</div>";
    }
}
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JHEPP Dashboard</title>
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
            display: flex; 
            justify-content: center; 
            align-items: center; 
            flex-wrap: wrap; /* Allow images to wrap */
        }
        .circle-shape {
            width: 150px;
            height: 150px;
            border-radius: 50%; 
            overflow: hidden; 
            margin: 10px; 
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
<main class="container my-5">
    <h2>Pending Reports</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tajuk</th>
                <th>Department</th>
                <th>Submitted At</th>
                <th>Kod Aktiviti</th>
                <th>Tujuan</th>
                <th>Objektif</th>
                <th>File</th>
                <th>View Images</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($report = $reports->fetch_assoc()): ?>
               
            <tr>
                <td><?php echo $report['id']; ?></td>
                <td><?php echo htmlspecialchars($report['tajuk']); ?></td>
                <td><?php echo htmlspecialchars($report['department']); ?></td>
                
                <td><?php echo $report['submitted_at']; ?></td>
                <td><?php echo htmlspecialchars($report['kod_aktiviti']); ?></td>
                <td><?php echo htmlspecialchars($report['tujuan']); ?></td>
                <td><?php echo htmlspecialchars($report['objektif']); ?></td>
               
                <td>
                    <?php if (!empty($report['uploaded_file'])): ?>
                        <a href="<?php echo $report['uploaded_file']; ?>" target="_blank">View File</a>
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
                    <form method="POST">
                        <input type="hidden" name="report_id" value="<?php echo $report['id']; ?>">
                        <select name="forward_to" required>
                            <option value="">Select Ketua Jabatan</option>
                            <option value="Ketua Jabatan JKA">Ketua Jabatan JKA</option>
                            <option value="Ketua Jabatan JKM">Ketua Jabatan JKM</option>
                            <option value="Ketua Jabatan JP">Ketua Jabatan JP</option>
                            <option value="Ketua Jabatan JTMK">Ketua Jabatan JTMK</option>
                            <option value="Ketua Jabatan JMSK">Ketua Jabatan JMSK</option>
                            <option value="Ketua Jabatan JPA">Ketua Jabatan JPA</option>
                            <option value="Ketua Jabatan JHEPP">Ketua Jabatan JHEPP</option>
                            <option value="Ketua Jabatan JSKK">Ketua Jabatan JSSK</option>
                            <option value="Ketua Unit UPKK">Ketua Unit UPKK</option>
                            <option value="Ketua Unit UPS">Ketua Unit UPS</option>
                            <option value="Ketua Unit CISEC">Ketua Unit CISEC</option>
                            <option value="Ketua Unit UPIK">Ketua Unit UPIK</option>
                            <option value="Ketua Unit UKS">Ketua Unit UKS</option>
                            <option value="Ketua Jabatan SmartGreen">Ketua Jabatan SmartGreen</option>
                            <option value="Ketua Jabatan EKSA">Ketua Jabatan EKSA</option>
                            <option value="Ketua Jabatan PI">Ketua Jabatan PI</option>
                        </select>
                        <button type="submit" name="forward" class="btn btn-primary">Forward</button>
                    </form>
                </td>
            </tr>
            
            <?php endwhile; ?>
        </tbody>
    </table>
</main>
</body>
</html>
