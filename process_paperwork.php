<?php
session_start();
include 'config.php';

// Ensure the user is logged in and has the right role
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['JHEPP', 'Finance', 'TPA/TPSA', 'Director'])) {
    header('Location: index.php');
    exit;
}

// Check if the token is valid for CSRF protection
if ($_POST['token'] !== $_SESSION['token']) {
    die("Invalid CSRF token.");
}

// Get the paperwork ID and the action from the form submission
$paperwork_id = $_POST['paperwork_id'];
$action = '';
$status = '';

if (isset($_POST['approve'])) {
    $action = 'Approved';
    $status = "Approved by " . $_SESSION['role'];
} elseif (isset($_POST['reject'])) {
    $action = 'Rejected';
    $status = "Rejected by " . $_SESSION['role'];
} elseif (isset($_POST['forward'])) {
    $action = 'Forwarded';
    $status = "Forwarded by " . $_SESSION['role'];
}

// Prepare the SQL statement to update the status
if ($action) {
    $query = "UPDATE paperwork SET status = ?, updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $status, $paperwork_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Paperwork has been successfully $action.";
    } else {
        $_SESSION['message'] = "Error updating paperwork: " . $conn->error;
    }

    $stmt->close();
} else {
    $_SESSION['message'] = "No action was taken.";
}

// Redirect back to the JHEPP dashboard
header('Location: jhepp.php');
exit;
?>
