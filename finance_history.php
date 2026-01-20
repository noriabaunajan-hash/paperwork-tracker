<?php
session_start();
include 'db.php';

// Check if user is logged in and has JHEPP role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Finance') {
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


// Fetch all paperwork history for JHEPP
$query = "SELECT p.*, u.name AS lecturer_name FROM paperwork p JOIN users u ON p.user_id = u.id";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paperwork History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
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
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
        <a class="navbar-brand" href="#">
                <img src="img/tracker (2).png" alt="Company Logo" style="width:100px; height:auto;">
            </a>
        <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="home_finance.php">🏠 Home</a>
                </li>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                
                    <li class="nav-item">
                        <a class="nav-link" href="finance.php">📝 Management Paperwork</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="finance_history.php">📂 Paperwork History</a>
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
        <a class="navbar-brand" href="#" style="color: red;"> Finance Dashboard</a>
    </div>
    <div style="text-align: right;">
        <img src="img/Logo JPPKK2.png" alt="Company Logo" width="150" height="auto">
    </div>
</nav>
<div class="text-right">
            <h3 class="welcome-message">WELCOME, <?php echo htmlspecialchars($user['role']); ?>!</h3>
</div>

<div class="container my-5">
        <h2 class="text-center mb-4">Paperwork History - Finance</h2>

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
    

    <div class="container my-5">
       

        <!-- Paperwork History Table -->
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Lecturer</th>
                    <th>Reviewed At</th>
                    <th>Remarks</th>
                    <th>Download</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['lecturer_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['reviewed_at']); ?></td>
                        <td><?php echo htmlspecialchars($row['remarks']); ?></td>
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
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No paperwork history found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
