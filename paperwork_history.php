<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user role
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$role = $user['role'];

// Initialize search query
$search_query = '';
if (isset($_GET['search'])) {
    $search_query = '%' . $_GET['search'] . '%'; // Prepare for SQL LIKE clause
}

// Fetch paperwork history for the logged-in user where status is approved or forwarded
$query = "SELECT * FROM paperwork WHERE user_id = ? AND (status = 'Approved' OR status = 'Approved by Director' OR status = 'Approved by TPA' OR status = 'Approved by TPSA' OR status = 'Approved by TPA/TPSA')";

if ($search_query) {
    $query .= " AND title LIKE ?";
}

$stmt = $conn->prepare($query);

// Check if $search_query is set to include it in the binding
if ($search_query) {
    $stmt->bind_param('is', $user_id, $search_query); // 'i' for integer (user_id), 's' for string (search_query)
} else {
    $stmt->bind_param('i', $user_id); // Only user_id if search_query is not set
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paperwork History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
        <a class="navbar-brand" href="index.php">
            <img src="img/tracker (2).png" alt="Logo" style="width:100px; height:auto;">
        </a>
          
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">🏠 Home</a>
                </li>
                <?php if ($role == 'Lecturer') { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="submit.php">🗂️ Submit Paperwork</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="report.php">📑 Upload Report</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="status.php">📍 Track Paperwork</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="paperwork_history.php">📂 Paperwork History</a>
                    </li>
                <?php } ?>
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
    <h1 class="text-center mb-4">Paperwork History</h1>

    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" class="form-control" name="search" placeholder="Search paperwork..." aria-label="Search paperwork" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button class="btn btn-primary" type="submit" title="Search">
                <i class="fa-solid fa-search"></i>
            </button>
        </div>
    </form>

    <?php if ($result->num_rows > 0) { ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Reviewed Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td>
                                <?php
                                // Display reviewed time
                                if (!empty($row['reviewed_at'])) {
                                    echo date('F j, Y, g:i a', strtotime($row['reviewed_at']));
                                } else {
                                    echo 'Pending Review';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank" title="View">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="<?php echo htmlspecialchars($row['file_path']); ?>" download title="Download">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p class="text-center">No paperwork history available.</p>
    <?php } ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
