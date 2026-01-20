<?php
session_start();
include 'config.php'; // Ensure you have a database connection in this file

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// Fetch paperwork based on user role
if ($user_role === 'JHEPP') {
    $query = "SELECT * FROM paperwork WHERE submitted_by = ? OR status = 'Forwarded to JHEPP'";
} elseif ($user_role === 'Finance') {
    $query = "SELECT * FROM paperwork WHERE status = 'Approved by JHEPP' OR submitted_by = ?";
} elseif ($user_role === 'TPA/TPSA') {
    $query = "SELECT * FROM paperwork WHERE status = 'Approved by Finance' OR submitted_by = ?";
} elseif ($user_role === 'Director') {
    $query = "SELECT * FROM paperwork WHERE status = 'Approved by TPA/TPSA' OR submitted_by = ?";
} else {
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare($query);
$stmt->bind_param('s', $user_id);
$stmt->execute();
$result = $stmt->get_result();

$paperwork = [];
while ($row = $result->fetch_assoc()) {
    $paperwork[] = $row;
}

echo json_encode($paperwork);
