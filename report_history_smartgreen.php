<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Ketua Jabatan SmartGreen') {
    header('Location: login.php');
    exit;
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$query = "
    SELECT * FROM reports 
    WHERE forwarded_to = 'Ketua Jabatan SmartGreen'
    AND status IN ('Approved', 'Rejected', 'Forwarded')
";

if (!empty($search)) {
    $query .= " AND (tajuk LIKE '%$search%' OR status LIKE '%$search%')";
}

$query .= " ORDER BY approved_at DESC";
$history = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Report History - Ketua Jabatan SmartGreen</title>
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
                    <li class="nav-item"><a class="nav-link active" href="report_history_smartgreen.php">📜 Report History</a></li>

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
    <h2>Report History</h2>

    <form class="row g-3 mb-4" method="get">
        <div class="col-auto">
            <input type="text" name="search" class="form-control" placeholder="Search by title or status" value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">🔍 Search</button>
           
        </div>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tajuk</th>
                <th>Status</th>
                <th>Approved/Action By</th>
                <th>Action Date</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($history && $history->num_rows > 0): ?>
            <?php while ($row = $history->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['tajuk']) ?></td>
                    <td><span class="badge bg-info"><?= $row['status'] ?></span></td>
                    <td><?= htmlspecialchars($row['approved_by']) ?></td>
                    <td><?= $row['approved_at'] ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No reports found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>
</body>
</html>
