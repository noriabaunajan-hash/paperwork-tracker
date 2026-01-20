<?php
// navigation.php

// Start or resume the session to access session variables
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img src="img/tracker (2).png" alt="Company Logo" style="width:100px; height:auto;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'index.php') echo ' active'; ?>" href="index.php">🏠 Home</a>
                </li>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'Lecturer'): ?>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'submit.php') echo ' active'; ?>" href="submit.php">🗂️ Submit Paperwork</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'report.php') echo ' active'; ?>" href="report.php">📑 Upload Report</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'report_status.php') echo ' active'; ?>" href="report_status.php">📊 Track Report</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'paperwork_history.php') echo ' active'; ?>" href="paperwork_history.php">📂 Paperwork History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'status.php') echo ' active'; ?>" href="status.php">📍 Track Paperwork</a>
                    </li>
                <?php elseif (isset($_SESSION['role']) && in_array($_SESSION['role'], ['Ketua Jabatan JKA', 'Ketua Jabatan JKE', 'Ketua Jabatan JKM', 'Ketua Jabatan JP', 'Ketua Jabatan JTMK', 'Ketua Jabatan JMSK', 'Ketua Jabatan JPA'])): ?>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == strtolower(str_replace(' ', '', $_SESSION['role'])) . '.php') echo ' active'; ?>" href="<?php echo strtolower(str_replace(' ', '', $_SESSION['role'])) . '.php'; ?>">Manage Paperwork</a>
                    </li>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'JHEPP'): ?>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'jhepp.php') echo ' active'; ?>" href="jhepp.php">Manage Paperwork</a>
                    </li>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'Finance'): ?>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'finance.php') echo ' active'; ?>" href="finance.php">Manage Paperwork</a>
                    </li>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'TPA/TPSA'): ?>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'tpatpsa.php') echo ' active'; ?>" href="tpatpsa.php">Manage Paperwork</a>
                    </li>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'Director'): ?>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'director.php') echo ' active'; ?>" href="director.php">Manage Paperwork</a>
                    </li>
                <?php endif; ?>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">↪️ Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'login.php') echo ' active'; ?>" href="login.php">🔑 Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php if (basename($_SERVER['PHP_SELF']) == 'register.php') echo ' active'; ?>" href="register.php">📝 Register</a>
                    </li>
                <?php endif; ?>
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