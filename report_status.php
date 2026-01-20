<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Lecturer') {
    header('Location: login.php');
    exit;
}

$lecturer_id = $_SESSION['user_id'];

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM reports WHERE id = $id AND lecturer_id = $lecturer_id");
    header("Location: report_status.php");
    exit;
}

// Fetch reports
$reports = $conn->query("SELECT * FROM reports WHERE lecturer_id = $lecturer_id");

// Handle view or print (fetch one report)
$selected_report = null;
if (isset($_GET['action']) && in_array($_GET['action'], ['view', 'print']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM reports WHERE id = $id AND lecturer_id = $lecturer_id");
    $selected_report = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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
                    <a class="nav-link" href="report_history.php">📂 Report History</a>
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
    <h2 class="mb-4">Your Report Status</h2>

    <table class="table table-bordered table-hover bg-white shadow-sm">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Title (Tajuk)</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($report = $reports->fetch_assoc()): ?>
            <tr>
                <td><?php echo $report['id']; ?></td>
                <td><?php echo htmlspecialchars($report['tajuk']); ?></td>
                <td><?php echo htmlspecialchars($report['status']); ?></td>
                <td>
                    <a href="?action=view&id=<?php echo $report['id']; ?>" class="btn btn-info btn-sm">
                        <i class="bi bi-eye"></i> View
                    </a>
                    <a href="?action=print&id=<?php echo $report['id']; ?>" class="btn btn-secondary btn-sm">
                        <i class="bi bi-printer"></i> Print
                    </a>
                    <a href="?action=delete&id=<?php echo $report['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this report?');">
                        <i class="bi bi-trash"></i> Delete
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <?php if ($selected_report && $_GET['action'] === 'view'): ?>
        <!-- View Report Modal -->
        <div class="card mt-4">
            <div class="card-header bg-info text-white">View Report</div>
            <div class="card-body">
                <h5><?php echo htmlspecialchars($selected_report['tajuk']); ?></h5>
                <p>Status: <strong><?php echo htmlspecialchars($selected_report['status']); ?></strong></p>
                <p><?php echo nl2br(htmlspecialchars($selected_report['content'] ?? 'No content')); ?></p>
                <a href="report_status.php" class="btn btn-secondary">Close</a>
            </div>
        </div>
    <?php elseif ($selected_report && $_GET['action'] === 'print'): ?>
        <!-- Print Report -->
        <div class="d-none" id="printArea">
            <h4><?php echo htmlspecialchars($selected_report['tajuk']); ?></h4>
            <p>Status: <strong><?php echo htmlspecialchars($selected_report['status']); ?></strong></p>
            <p><?php echo nl2br(htmlspecialchars($selected_report['content'] ?? 'No content')); ?></p>
        </div>
        <script>
            const content = document.getElementById("printArea").innerHTML;
            const printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>Print Report</title>');
            printWindow.document.write('</head><body>');
            printWindow.document.write(content);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
            window.location.href = 'report_status.php';
        </script>
    <?php endif; ?>
</div>
<footer class="text-center py-4">
    <p>&copy; 2024 Paperwork Management System. All rights reserved.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
