<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'JHEPP') {
    header('Location: login.php');
    exit;
}

// Initialize filters
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    // Build SQL with filters for export
    $sql_export = "SELECT * FROM reports WHERE forward_to = 'JHEPP'";

    $conditions = [];

    if ($search) {
        $conditions[] = "tajuk LIKE '%" . $conn->real_escape_string($search) . "%'";
    }
    if ($status_filter) {
        $conditions[] = "status = '" . $conn->real_escape_string($status_filter) . "'";
    }
    if ($date_from) {
        $conditions[] = "DATE(updated_at) >= '" . $conn->real_escape_string($date_from) . "'";
    }
    if ($date_to) {
        $conditions[] = "DATE(updated_at) <= '" . $conn->real_escape_string($date_to) . "'";
    }

    if ($conditions) {
        $sql_export .= " AND " . implode(' AND ', $conditions);
    }

    $sql_export .= " ORDER BY updated_at DESC";

    $result_export = $conn->query($sql_export);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=report_history.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Tajuk', 'Status', 'Forwarded To', 'Last Updated']);

    while ($row = $result_export->fetch_assoc()) {
        fputcsv($output, [
            $row['id'],
            $row['tajuk'],
            $row['status'],
            $row['forwarded_to'],
            $row['updated_at']
        ]);
    }
    fclose($output);
    exit;
}

// Build main SQL query with filters
$sql = "SELECT * FROM reports WHERE forward_to = 'JHEPP'";
$conditions = [];

if ($search) {
    $conditions[] = "tajuk LIKE '%" . $conn->real_escape_string($search) . "%'";
}
if ($status_filter) {
    $conditions[] = "status = '" . $conn->real_escape_string($status_filter) . "'";
}
if ($date_from) {
    $conditions[] = "DATE(updated_at) >= '" . $conn->real_escape_string($date_from) . "'";
}
if ($date_to) {
    $conditions[] = "DATE(updated_at) <= '" . $conn->real_escape_string($date_to) . "'";
}

if ($conditions) {
    $sql .= " AND " . implode(' AND ', $conditions);
}

$sql .= " ORDER BY updated_at DESC";

$reports = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>JHEPP Report History</title>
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
    <h2>Report History - Forwarded by JHEPP</h2>

    <form class="row g-3 mb-4" method="GET" action="jhepp_history.php">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Search by Tajuk" value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="Pending" <?= $status_filter === 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Forwarded" <?= $status_filter === 'Forwarded' ? 'selected' : '' ?>>Forwarded</option>
                <option value="Approved" <?= $status_filter === 'Approved' ? 'selected' : '' ?>>Approved</option>
                <option value="Rejected" <?= $status_filter === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="date_from" class="form-control" placeholder="From Date" value="<?= htmlspecialchars($date_from) ?>">
        </div>
        <div class="col-md-2">
            <input type="date" name="date_to" class="form-control" placeholder="To Date" value="<?= htmlspecialchars($date_to) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <a href="<?= "jhepp_history.php?search=" . urlencode($search) . "&status=" . urlencode($status_filter) . "&date_from=" . urlencode($date_from) . "&date_to=" . urlencode($date_to) ?>&export=csv" class="btn btn-success mb-3">Download CSV</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tajuk</th>
                <th>Status</th>
                <th>Forwarded To</th>
                <th>Last Updated</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($reports && $reports->num_rows > 0): ?>
                <?php while ($report = $reports->fetch_assoc()): ?>
                    <tr>
                        <td><?= $report['id']; ?></td>
                        <td><?= htmlspecialchars($report['tajuk']); ?></td>
                        <td><?= $report['status']; ?></td>
                        <td><?= $report['forwarded_to']; ?></td>
                        <td><?= $report['updated_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No reports found for the selected criteria.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>
</body>
</html>
