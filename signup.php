<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role']; // Capture role from the form

     // Backend validation: Ensure name contains at least one alphabet character
     if (!preg_match('/[a-zA-Z]/', $name)) {
        echo "Error: Name must contain at least one alphabet character.";
        exit();
    }

    // Insert user into the database
    $query = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssss', $name, $email, $password, $role);

    if ($stmt->execute()) {
        header('Location: login.php');
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        // Frontend validation: Ensure name contains at least one alphabet character
        function validateForm() {
            const nameField = document.getElementById('name').value;
            const nameRegex = /[a-zA-Z]/; // Regex to check for at least one alphabet character

            if (!nameRegex.test(nameField)) {
                alert("Name must contain at least one alphabet character.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="width: 100%; max-width: 400px;">
        <h2 class="text-center mb-4">Sign Up</h2>

        <form action="signup.php" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Select Role</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="Lecturer">Lecturer</option>
                   
                    <option value="Ketua Jabatan JKA">Ketua Jabatan JKA</option>
                    <option value="Ketua Jabatan JKE">Ketua Jabatan JKE</option>
                    <option value="Ketua Jabatan JKM">Ketua Jabatan JKM</option>
                    <option value="Ketua Jabatan JP">Ketua Jabatan JP</option>
                    <option value="Ketua Jabatan JTMK">Ketua Jabatan JTMK</option>
                    <option value="Ketua Jabatan JMSK">Ketua Jabatan JMSK</option>
                    <option value="Ketua Jabatan JPA">Ketua Jabatan JPA</option>
                    <option value="Ketua Jabatan JHEPP">Ketua Jabatan JHEPP</option>
                    <option value="Ketua Jabatan JSKK">Ketua Jabatan JSKK</option>
                    <option value="Ketua Unit UPKK">Ketua Unit UPKK</option>
                    <option value="Ketua Unit UPS">Ketua Unit UPS</option>
                    <option value="Ketua Unit CISEC">Ketua Unit CISEC</option>
                    <option value="Ketua Unit UPIK">Ketua Unit UPIK</option>
                    <option value="Ketua Unit UKS">Ketua Unit UKS</option>
                    <option value="Ketua Jabatan SmartGreen">Ketua Jabatan SmartGreen</option>
                    <option value="Ketua Jabatan EKSA">Ketua Jabatan EKSA</option>
                    <option value="Ketua Jabatan PI">Ketua Jabatan PI</option>
                    <option value="JHEPP">JHEPP</option>
                    <option value="Finance">Finance Unit</option>
                  
                    <option value="TPA">TPA</option>
                    <option value="TPSA">TPSA</option>
                    <option value="Director">Director</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Register</button>
            </div>

            <div class="text-center mt-3">
                <p>Already have an account? <a href="login.php">Login</a></p>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>