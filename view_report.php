<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'JHEPP') {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $report_id = $_GET['id'];
    $query = "SELECT * FROM reports WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $report_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $report = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Report</title>
</head>
<body>
<h2>Report Details</h2>
<div>
    <p><strong>Title:</strong> <?php echo htmlspecialchars($report['tajuk']); ?></p>
    <p><strong>Date:</strong> <?php echo htmlspecialchars($report['tarikh']); ?></p>
    <p><strong>Department:</strong> <?php echo htmlspecialchars($report['department']); ?></p>
    <p><strong>Status:</strong> <?php echo htmlspecialchars($report['status']); ?></p>
    <p><strong>File:</strong> <a href="<?php echo $report['file_path']; ?>" target="_blank">View File</a></p>
</div>
</body>
</html>
