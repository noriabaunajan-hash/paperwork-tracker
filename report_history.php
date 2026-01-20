<?php
session_start();
include 'db.php';

// Check lecturer access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Lecturer') {
    header('Location: login.php');
    exit;
}

$lecturer_id = $_SESSION['user_id'];
$reports = $conn->query("SELECT * FROM reports WHERE lecturer_id = $lecturer_id ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
<body >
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
                    <a class="nav-link" href="report_history.php">📜 Report History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="status.php">📍 Track Paperwork</a>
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


<div class="container mt-5">
    <h2 class="mb-4">Report History</h2>

    <table class="table table-bordered table-striped table-hover bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Title (Tajuk)</th>
                <th>Status</th>
                <th>Submission Date</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($reports->num_rows > 0): ?>
            <?php while ($report = $reports->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $report['id']; ?></td>
                    <td><?php echo htmlspecialchars($report['tajuk']); ?></td>
                    <td><?php echo htmlspecialchars($report['status']); ?></td>
                    <td><?php echo htmlspecialchars($report['created_at'] ?? 'N/A'); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center">No reports found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-secondary">Back to Dashboard</a><br><br>
</div>
<footer class="text-center py-4">
    <p>&copy; 2024 Paperwork Management System. All rights reserved.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
