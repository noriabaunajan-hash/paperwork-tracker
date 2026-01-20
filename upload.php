<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    $userId = $_SESSION['user_id'];
    $imageName = basename($_FILES['image']['name']);
    $targetDir = "uploads/";
    $targetFile = $targetDir . time() . "_" . $imageName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($imageFileType, $allowedTypes) && move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        $query = "UPDATE users SET image = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $targetFile, $userId);
        $stmt->execute();

        $_SESSION['image'] = $targetFile;
        header("Location: profile.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Upload failed. Only JPG, PNG, and GIF files allowed.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Upload Profile Picture</title>
</head>
<body>
<div class="container mt-5">
    <h2>Upload Profile Picture</h2>
    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="image" required>
        <button type="submit">Upload</button>
    </form>
</div>
</body>
</html>
