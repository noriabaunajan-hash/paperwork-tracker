<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Define role-based home pages
$role_pages = [
    'JHEPP' => 'home_jhepp.php',
    'Finance' => 'home_finance.php',
    'TPSA' => 'home_tpatpsa.php',
    'TPA' => 'home_tpa.php',
    'Director' => 'home_director.php',
    'Ketua Jabatan' => 'home_kj.php',
    'Ketua Jabatan JKA' => 'home_JKA.php',
    'Ketua Jabatan JKE' => 'home_JKE.php',
    'Ketua Jabatan JKM' => 'home_JKM.php',
    'Ketua Jabatan JP' => 'home_JP.php',
    'Ketua Jabatan JTMK' => 'home_JTMK.php',
    'Ketua Jabatan JMSK' => 'home_JMSK.php',
    'Ketua Jabatan JPA' => 'home_JPA.php',
    'Ketua Jabatan JSKK' => 'home_KJSKK.php',
    'Ketua Unit UPKK' => 'home_KUUPKK.php',
    'Ketua Unit UPS' => 'home_KUUPS.php',
    'Ketua Unit CISEC' => 'home_CISEC.php',
    'Ketua Unit UPIK' => 'home_UPIK.php',
    'Ketua Unit UKS' => 'home_UKS.php',
    'Ketua Jabatan SmartGreen' => 'home_smartgreen.php',
    'Ketua Jabatan EKSA' => 'home_EKSA.php',
    'Ketua Jabatan PI' => 'home_PI.php',
    'Lecturer' => 'index.php'
];

$redirect_page = isset($role_pages[$role]) ? $role_pages[$role] : 'index.php';

// Fetch user profile image
$query = "SELECT profile_image FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$profile_image = $user['profile_image'] ?? 'default_profile.jpg'; // Default profile image

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_image'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true); // Create directory if not exists
    }

    $image_name = time() . "_" . basename($_FILES["profile_image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        $query = "UPDATE users SET profile_image = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $target_file, $user_id);
        $stmt->execute();
        header("Location: upload_profile.php"); // Refresh page after upload
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error uploading file.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Profile Picture</title>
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
        .profile-container {
            text-align: center;
            margin-top: 50px;
        }
        .profile-img {
            width: 150px; /* Adjust width */
            height: 200px; /* Adjust height for oval shape */
            border-radius: 50%; /* Makes it oval */
            object-fit: cover;
            border: 3px solid #ddd;
        }
        .card {
            padding: 20px;
            max-width: 400px;
            width: 100%;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="img/tracker (2).png" alt="Company Logo" style="width:100px; height:auto;">
            </a>
            </div>
            </nav>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: LightGray;">
    <div style="text-align: left;">
        <img src="img/pmulogo.png" alt="Company Logo" width="150" height="auto">
    </div>
    <div class="container d-flex justify-content-center">
        <a class="navbar-brand" href="#" style="color: red;"> Profile Dashboard</a>
    </div>
    <div style="text-align: right;">
        <img src="img/Logo JPPKK2.png" alt="Company Logo" width="150" height="auto">
    </div>
</nav>
<div class="container d-flex flex-column align-items-center">
    <h2 class="text-center mt-4">Profile Picture</h2>

    <div class="profile-container">
        <img src="<?= htmlspecialchars($profile_image); ?>" alt="Profile Picture" class="profile-img">
    </div>

    <div class="card mt-3">
        <form action="upload_profile.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_image" class="form-control mb-3" required>
            <button type="submit" class="btn btn-primary w-100">Upload</button>
        </form>
        <a href="<?= htmlspecialchars($redirect_page); ?>" class="btn btn-secondary w-100 mt-2">Back</a>
    </div>
</div>
 <!-- Footer Section -->
 <footer class="text-center py-4">
        <div class="footer-links">
            <img src="img/paper1.png" alt="Clickable Picture" id="clickable-picture">
            <img src="img/document3.png" alt="Clickable Picture" id="clickable-picture">
            <img src="img/mapp.png" alt="Clickable Picture" id="clickable-picture">
        </div>
        <p class="mt-3">&copy; <?php echo date('Y'); ?> Mukah Polytechnic - Paperwork Tracking System. All rights reserved.</p>
        <p>Contact: <a href="mailto:info@polytechnic.edu.my">info@polytechnic.edu.my</a></p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
