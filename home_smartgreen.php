<?php
session_start();
include 'db.php';

if ($_SESSION['role'] !== 'Ketua Jabatan SmartGreen') {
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


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paperwork Tracking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('img/pmuu.jpg');
            background-size: cover; 
            background-position: center; 
            background-attachment: fixed; 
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
            color: white;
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
    <!-- Navigation Bar -->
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
                        <a class="nav-link" href="home_smartgreen.php">🏠 Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="smartgreen.php">📝 Management Paperwork</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports_action_smartgreen.php">📑 View Reports</a>
                    </li>
                    <li class="nav-item"><a class="nav-link active" href="report_history_smartgreen.php">📜 Report History</a></li>

                    <li class="nav-item"><a class="nav-link" href="smartgreen_history.php">📂 Paperwork History</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="upload_profile.php">👤 Profile</a>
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
        <a class="navbar-brand" href="#" style="color: red;"> Ketua Jabatan SmartGreen Dashboard</a>
    </div>
    <div style="text-align: right;">
        <img src="img/Logo JPPKK2.png" alt="Company Logo" width="150" height="auto">
    </div>
</nav>

    <!-- Main Content -->

    
    <main class="container my-5">
    
        <div class="text-center">
            <h1 class="welcome-message">WELCOME, <?php echo htmlspecialchars($user['name']); ?>!</h1>
            <div class="profile-img my-3">
        <img src="<?= !empty($user['profile_image']) ? htmlspecialchars($user['profile_image']) : 'default-profile.png'; ?>" 
             alt="Profile Image" class="rounded-circle" width="150" height="150">
    </div>
 
           
        </div>
        <div style="text-align: center;">
      <h3> Manage paperwork submitted by staff.;</h3>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4">
            
            </div>
            

                <div class="card">
                    <div class="image-container">
                        <a href="smartgreen.php">
                            <img src="img/document3.png" alt="Track Paperwork" class="card-img-top img-fluid rounded">
                            <div class="overlay">Paperwork Review</div>
                        </a>
                    </div>
                    <div class="card-body">
                        <p class="card-text">No More Lost Paperwork, Just Progress</p>
                    </div>
                </div>
                <div class="card mt-4">
                    <div class="image-container">
                        <a href="smartgreen_history.php">
                            <img src="img/papertracker1.png" alt="Paperwork History" class="card-img-top img-fluid rounded">
                            <div class="overlay">View Paperwork History</div>
                        </a>
                    </div>
                    <div class="card-body">
                        <p class="card-text">See Your Past Submissions</p>
                    </div>
                </div>
               
            </div>
        </div>
    </main>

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
