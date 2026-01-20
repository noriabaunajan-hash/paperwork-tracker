<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check user credentials
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
       


        // Redirect based on role
        switch ($_SESSION['role']) {
            case 'JHEPP':
                header('Location: home_jhepp.php');
                break;
            case 'Finance':
                header('Location: home_finance.php');
                break;
                case 'TPSA':
                    header('Location: home_tpatpsa.php');
                    break;
                case 'TPA':
                    header('Location: home_tpa.php');
                    break;
            case 'Director':
                header('Location: home_director.php');
                break;
            case 'Ketua Jabatan':
                header('Location: home_kj.php');
                break;
            case 'Ketua Jabatan JKA':
                header('Location: home_JKA.php');
                break;
            case 'Ketua Jabatan JKE':
                header('Location: home_JKE.php');
                break;
            case 'Ketua Jabatan JKM':
                header('Location: home_JKM.php');
                break;    
            case 'Ketua Jabatan JP':
                header('Location: home_JP.php');
                break;
            case 'Ketua Jabatan JTMK':
                header('Location: home_JTMK.php');
                break;
            case 'Ketua Jabatan JMSK':
                header('Location: home_JMSK.php');
                break;
            case 'Ketua Jabatan JPA':
                header('Location: home_JPA.php');
                break;
            case 'Ketua Jabatan JHEPP':
                    header('Location: home_KJJHEPP.php');
                break;
            case 'Ketua Jabatan JSKK':
                    header('Location: home_KJSKK.php');
                break;
            case 'Ketua Unit UPKK':
                    header('Location: home_KUUPKK.php');
                break;
            case 'Ketua Unit UPS':
                    header('Location: home_KUUPS.php');
                break;
            case 'Ketua Unit CISEC':
                    header('Location: home_CISEC.php');
                break;
            case 'Ketua Unit UPIK':
                    header('Location: home_UPIK.php');
                break;
            case 'Ketua Unit UKS':
                    header('Location: home_UKS.php');
                break;
            case 'Ketua Jabatan SmartGreen':
                    header('Location: home_smartgreen.php');
                break;
            case 'Ketua Jabatan EKSA':
                    header('Location: home_EKSA.php');
                break;
            case 'Ketua Jabatan PI':
                    header('Location: home_PI.php');
                break;

            case 'Lecturer':
                header('Location: index.php'); // Or another page for Lecturers
                break;
        }
        exit;
    } else {
        echo "<div class='alert alert-danger' role='alert'>Invalid email or password.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="width: 100%; max-width: 400px;">
        <h2 class="text-center mb-4">Login</h2>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>

            <div class="text-center mt-3">
                <p>Don't have an account? <a href="signup.php">Sign up</a></p>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
