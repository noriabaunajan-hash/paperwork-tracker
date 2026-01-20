<?php
if (isset($_GET['email'])) {
    $email = $_GET['email'];

    // Log the click event
    file_put_contents('click_logs.txt', $email . " clicked the link at " . date("Y-m-d H:i:s") . "\n", FILE_APPEND);

    // Redirect the user to the actual file (replace the URL with your file's path)
    header('Location: https://your-domain.com/files/approved-paperwork.pdf');
    exit();
}
