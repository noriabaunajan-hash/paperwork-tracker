<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch user details from database
$user_id = $_SESSION['user_id'];
$query = "SELECT name, department, image FROM lecturers WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    $_SESSION['name'] = $user['name'];
    $_SESSION['department'] = $user['department'];
    $_SESSION['image'] = $user['image'] ?: 'img/default.jpg';
}

$imagePath = !empty($_SESSION['image']) ? $_SESSION['image'] : 'img/default.jpg';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }
        .navbar-nav .nav-link {
            color: white;
            font-weight: bold;
        }
        .navbar-nav .nav-link:hover {
            color: #ffeb3b;
        }
        .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <img src="img/university_logo.png" alt="University Logo" style="width:100px; height:auto;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="lecturer_courses.php">Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="lecturer_research.php">Research</a></li>
                <li class="nav-item"><a class="nav-link" href="lecturer_profile.php">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Profile Section -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center bg-primary text-white">
                    <h3>Lecturer Profile</h3>
                </div>
                <div class="card-body text-center">
                    <img src="<?= htmlspecialchars($imagePath) ?>" alt="Profile Picture" class="profile-img img-thumbnail">
                    <h4 class="mt-3">Dr. <?= htmlspecialchars($_SESSION['name']) ?></h4>
                    <p class="text-muted">Department of <?= htmlspecialchars($_SESSION['department']) ?></p>
                    
                    <!-- Upload Profile Picture -->
                    <form action="profile_Lecturer.php" method="POST" enctype="multipart/form-data" class="mt-3">
                        <input type="file" name="image" class="form-control mb-2" required>
                        <button type="submit" class="btn btn-success">Upload New Picture</button>
                    </form>
                    
                    <a href="index.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>





