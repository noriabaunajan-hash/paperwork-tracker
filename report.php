<?php
session_start();
include 'db.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'C:/xampp/phpMyAdmin/vendor/autoload.php';
require 'vendor/autoload.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Lecturer') {
    header('Location: login.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tajuk = htmlspecialchars($_POST['tajuk'] ?? '');
    $tarikh = $_POST['tarikh'] ?? '';
    $tempat = htmlspecialchars($_POST['tempat'] ?? '');
    $anjuran = htmlspecialchars($_POST['anjuran'] ?? '');
    $tujuan = htmlspecialchars($_POST['tujuan'] ?? '');
    $pengenalan = htmlspecialchars($_POST['pengenalan'] ?? '');
    $kod_aktiviti = isset($_POST['kod_aktiviti']) ? implode(", ", $_POST['kod_aktiviti']) : '';
    $objektif = htmlspecialchars($_POST['objektif'] ?? '');
    $tarikh_tempoh = htmlspecialchars($_POST['tarikh_tempoh'] ?? '');
    $tempat_pelaksanaan = htmlspecialchars($_POST['tempat_pelaksanaan'] ?? '');
    $tetamu = htmlspecialchars($_POST['tetamu'] ?? '');
    $penceramah = htmlspecialchars($_POST['penceramah'] ?? '');
    $penyertaan = htmlspecialchars($_POST['penyertaan'] ?? '');
    $forward_to = htmlspecialchars($_POST['forward_to'] ?? 'JHEPP');
    $budget = htmlspecialchars($_POST['budget'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $notes = htmlspecialchars($_POST['notes'] ?? '');
    $department = htmlspecialchars($_POST['department'] ?? ''); 
    $uploaded_file = '';
    $uploaded_images = '';
    $lecturer_id = $_SESSION['user_id'];
    $target_dir = "uploads/";

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (!empty($_FILES['report_file']['name'])) {
        $file_name = basename($_FILES["report_file"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ["pdf", "docx", "jpg", "png"];

        if (in_array($file_type, $allowed_types) && move_uploaded_file($_FILES["report_file"]["tmp_name"], $target_file)) {
            $uploaded_file = $target_file;
        }
    }

    if (!empty($_FILES['images']['name'][0])) {
        $image_paths = [];
        foreach ($_FILES['images']['tmp_name'] as $index => $tmp_name) {
            $image_name = time() . "_" . basename($_FILES['images']['name'][$index]);
            $target_image = $target_dir . $image_name;
            $image_type = strtolower(pathinfo($target_image, PATHINFO_EXTENSION));
            if (in_array($image_type, ['jpg', 'png']) && move_uploaded_file($tmp_name, $target_image)) {
                $image_paths[] = $target_image;
            }
        }
        $uploaded_images = implode(",", $image_paths);
    }

    $query = "INSERT INTO reports (
        tajuk, tarikh, tempat, anjuran, tujuan, pengenalan, kod_aktiviti, objektif,
        tarikh_tempoh, tempat_pelaksanaan, tetamu, penceramah, penyertaan, forward_to,
        budget, email, notes, uploaded_file, uploaded_images, lecturer_id, department, status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,'Pending')";
    
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        die("SQL prepare failed: " . $conn->error);
    }
    
    // Bind parameters
    $stmt->bind_param(
        'sssssssssssssssssssis', // Ensure this matches the number of parameters
        $tajuk, $tarikh, $tempat, $anjuran, $tujuan, $pengenalan, $kod_aktiviti, $objektif,
        $tarikh_tempoh, $tempat_pelaksanaan, $tetamu, $penceramah, $penyertaan, $forward_to,
        $budget, $email, $notes, $uploaded_file, $uploaded_images, $lecturer_id, $department
    );
    
    $jhepp_query = "SELECT email FROM users WHERE role = 'JHEPP' LIMIT 1";
$jhepp_result = mysqli_query($conn, $jhepp_query);
$jhepp_data = mysqli_fetch_assoc($jhepp_result);
$jhepp_email = $jhepp_data['email'];

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Report submitted successfully!</div>";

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
            $mail->addAddress($jhepp_email , 'JHEPP'); 

            $mail->isHTML(true);
            $mail->Subject = "New Report Submitted: $tajuk";
            $mail->AddEmbeddedImage($target_file, 'reportimg', basename($target_file));
            $mail->Body    = "A new report titled <strong>$tajuk</strong> has been submitted by a lecturer.<br>
            Please review it ";

            $mail->send();
        } catch (Exception $e) {
            echo "<div class='alert alert-danger'>Email could not be sent. Error: {$mail->ErrorInfo}</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Failed to submit: " . $stmt->error . "</div>";
    }
    
        $stmt->close();
        $conn->close();
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
                    <a class="nav-link" href="index.php">🏠 Home</a>
                </li>
               
                    <li class="nav-item">
                        <a class="nav-link" href="submit.php">🗂️ Submit Paperwork</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="report.php">📑 Upload Report</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="report_status.php">📊 Track Report</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="status.php">📍 Track Paperwork</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="report_history.php">📜 Report History</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="paperwork_history.php">📂 Paperwork History</a>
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
        <a class="navbar-brand" href="#" style="color: red;"> Staff Dashboard</a>
    </div>
    <div style="text-align: right;">
        <img src="img/Logo JPPKK2.png" alt="Company Logo" width="150" height="auto">
    </div>
</nav>
<main class="container my-5">
<h2 class="text-center mb-4">Submit New Report</h2>
    <form action="report.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Tajuk Aktiviti</label>
            <input type="text" name="tajuk" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tarikh</label>
            <input type="date" name="tarikh" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tempat</label>
            <input type="text" name="tempat" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Anjuran</label>
            <input type="text" name="anjuran" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tujuan</label>
            <textarea name="tujuan" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Pengenalan</label>
            <textarea name="pengenalan" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Kod Aktiviti</label><br>
            <?php
            $kod_aktiviti_options = [
                "H01" => "Akademik/Ilmiah/Unit Beruniform/Ko-Kurikulum Berkredit",
                "H02" => "Kepimpinan",
                "H03" => "Kesukarelawanan/Kebajikan dan Kemasyarakatan",
                "H04" => "Patriotisme dan Perpaduan",
                "H05" => "Kreatif dan Inovatif",
                "H06" => "Motivasi, Kerjaya dan Kaunseling",
                "H07" => "Sukan, Kesenian dan Kebudayaan",
                "H08" => "Kerohanian dan Moral",
                "H09" => "Rekreasi",
                "H10" => "Keusahawanan",
                "H11" => "Pengantarabangsaan",
                "H12" => "Lain-lain",
                
                
            ];
            foreach ($kod_aktiviti_options as $code => $label) {
                echo "<input type='checkbox' name='kod_aktiviti[]' value='$code'> $label<br>";
            }
            ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Objektif</label>
            <textarea name="objektif" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Tarikh & Tempoh Pelaksanaan</label>
            <input type="text" name="tarikh_tempoh" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tempat</label>
            <input type="text" name="tempat_pelaksanaan" class="form-control" required>
        </div>
        <div class="mb-3">
        <label class="form-label">Tetamu Kehormat/Perasmian/Penutup Oleh</label>
            <input type="text" name="tetamu" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Penceramah/Fasilitator (Bilangan, Jawatan, Catatan)</label>
            <textarea name="penceramah" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Penyertaan & Maklumat Peserta (Bilangan, Jumlah)</label>
            <textarea name="penyertaan" class="form-control" required></textarea>
        </div>
        <!-- File Upload Field -->
        <div class="mb-3">
            <label class="form-label">Upload File (PDF, DOCX, JPG, PNG)</label>
            <input type="file" name="report_file" class="form-control" accept=".pdf, .docx, .jpg, .png">
        </div>
         <!-- File Upload Field for Images -->
         <div class="mb-3">
            <label class="form-label">Gambar Aktiviti</label>
            <input type="file" id="images" name="images[]" multiple accept="image/*" onchange="previewImages()" class="form-control mb-2">

<div id="imagePreview" class="d-flex flex-wrap gap-2"></div>
        </div>
<div id="previewContainer" class="d-flex flex-wrap gap-2"></div>
<div class="mb-3" id="previewContainer" class="d-flex flex-wrap gap-2"></div>
<div id="imagePreview" class="d-flex flex-wrap mt-3"></div>
         <div class="mb-3">
            <label class="form-label">Budget</label>
            <input type="text" name="budget" class="form-control" required>
        </div>
        <div class="mb-3">
    <label class="form-label">Department</label>
    <select name="department" class="form-control" required>
    <option value="">-- Select Department --</option>
    <option value="JKA">JKA</option>
<option value="JKE">JKE</option>
<option value="JKM">JKM</option>
<option value="JTMK">JTMK</option>
<option value="JP">JP</option>
<option value="JMSK">JMSK</option>
<option value="JPA">JPA</option>
<option value="JHEPP">JHEPP</option>
<option value="JSSK">JSSK</option>
<option value="UPKK">UPKK</option>
<option value="UPS">UPS</option>
<option value="CISEC">CISEC</option>
<option value="UKS">UKS</option>
<option value="UPIK">UPIK</option>
<option value="SmartGreen">SmartGreen</option>
<option value="EKSA">EKSA</option>
<option value="PI">PI</option>

    </select>
</div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Catatan</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Forward To</label>
            <select name="forward_to" class="form-control" required>
                <option value="JHEPP">JHEPP</option>
             
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Submit Report</button>
    </form>
</main>
<footer class="text-center py-4">
    <p>&copy; 2024 Paperwork Management System. All rights reserved.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewImages() {
    const imageInput = document.getElementById('images');
    const imagePreview = document.getElementById('imagePreview');
    imagePreview.innerHTML = ''; // Clear previous previews
    const files = imageInput.files; // Get the selected files
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'img-thumbnail';
            img.style.width = '150px';
            img.style.height = '150px';
            imagePreview.appendChild(img); // Append the image to the preview container
        };
        reader.readAsDataURL(file); // Read the file as a data URL
    }
}
</script>
</body>
</html>
