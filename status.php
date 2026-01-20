<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

// Fetch user information
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$role = $user['role'];


// Fetch paperwork status for the logged-in user
$query = "SELECT * FROM paperwork WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Handle deletion
if (isset($_POST['delete'])) {
    $paperwork_id = $_POST['paperwork_id'];
    $delete_query = "DELETE FROM paperwork WHERE id = ?";
    $delete_stmt = $conn->prepare($delete_query);
    $delete_stmt->bind_param('i', $paperwork_id);
    if ($delete_stmt->execute()) {
        header('Location: status.php'); // Refresh page to update status
        exit();
    } else {
        echo "Error deleting paperwork: " . $delete_stmt->error;
    }
}

// Handle status update
if (isset($_POST['update_status'])) {
    $paperwork_id = $_POST['paperwork_id'];
    $new_status = $_POST['status'];

    // Update the status in the database
    $update_query = "UPDATE paperwork SET status = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param('si', $new_status, $paperwork_id);
    
    if ($update_stmt->execute()) {
        header('Location: status.php'); // Refresh page to update status
        exit();
    } else {
        echo "Error updating paperwork status: " . $update_stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #e9ecef; /* Light grey background */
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
            color: #ffd700; /* Gold on hover */
        }
        .welcome-message {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
    <script>
        function printPaperwork(filePath) {
            window.open(filePath);
        }
    </script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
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
                    <a class="nav-link" href="report_status.php">📊 Track Report</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="paperwork_history.php">📂 Paperwork History</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="kj.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan JKA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JKA.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan JKE'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JKE.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan JKM'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JKM.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan JP'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JP.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan JTMK'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JTMK.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan JMSK'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JMSK.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan JPA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="JPA.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan JHEPP'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="KJJHEPP.php">Manage Paperwork</a>
                    </li>

                    <?php } elseif (in_array($role, ['Ketua Jabatan JSKK'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="KJSKK.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Unit UPKK'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="KUUPKK.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Unit UPS'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="KUUPS.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Unit CISEC'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="CISEC.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Unit UPIK'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="UPIK.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Unit UKS'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="UKS.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan SmartGreen'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="smartgreen.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan EKSA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="EKSA.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Ketua Jabatan PI'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="PI.php">Manage Paperwork</a>
                    </li>
                <?php } elseif (in_array($role, ['JHEPP'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="jhepp.php">Manage Paperwork</a>
                    </li>
                <?php } elseif (in_array($role, ['Finance'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="finance.php">Manage Paperwork</a>
                    </li>
                <?php } elseif (in_array($role, ['TPA/TPSA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="tpatpsa.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['TPA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="tpaa.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['TPSA'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="tpatpsa.php">Manage Paperwork</a>
                    </li>
                    <?php } elseif (in_array($role, ['Director'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="director.php">Manage Paperwork</a>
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

<div class="container mt-5">
    <h1 class="welcome-message">WELCOME, <?php echo htmlspecialchars($user['name']); ?>!</h1>
    <h2 class="text-center mb-4">Track Your Paperwork</h2>
    <input type="text" id="search" class="form-control mb-3" placeholder="Search paperwork...">

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Provide by</th>
                    <th>Main Organizer</th>
                    <th>Status</th>
                    <th>Received Time</th>
                    <th>File</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo $row['provided_by']; ?></td>
                    <td><?php echo $row['penganjur_utama']; ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                        <td>
                            <?php
                            // Display received time if the paperwork was processed by JHEPP or another department
                            if (!empty($row['reviewed_at'])) {
                                echo date('F j, Y, g:i a', strtotime($row['reviewed_at']));
                            } else {
                                echo 'Pending JHEPP Review';
                            }
                            ?>
                        </td>
                        <td>
                            <a href="<?php echo htmlspecialchars($row['file_path']); ?>" download>
                                <i class="fas fa-download" title="Download"></i>
                            </a>
                        </td>
                        <td>
                            <form action="status.php" method="POST" style="display:inline;">
                                <input type="hidden" name="paperwork_id" value="<?php echo $row['id']; ?>">
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="printPaperwork('<?php echo htmlspecialchars($row['file_path']); ?>')">
                                    <i class="fas fa-print" title="Print"></i>
                                </button>
                                <button type="submit" name="delete" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure you want to delete this paperwork?');">
                                    <i class="fas fa-trash" title="Delete"></i>
                                </button>
                            </form>
                            <?php if ($role == 'JHEPP' && $row['status'] == 'Pending JHEPP Review') { ?>
                                <form action="status.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="paperwork_id" value="<?php echo $row['id']; ?>">
                                    <select name="status" class="form-select form-select-sm" required>
                                        <option value="" disabled selected>Select Status</option>
                                        <option value="Approved">Approve</option>
                                        <option value="Rejected">Reject</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-outline-success btn-sm">
                                        Update Status
                                    </button>
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<script>
        document.getElementById('search').addEventListener('keyup', function () {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll("#table-responsive tr");

            rows.forEach(row => {
                let title = row.cells[0].innerText.toLowerCase();
                row.style.display = title.includes(filter) ? "" : "none";
            });
        });
    </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
