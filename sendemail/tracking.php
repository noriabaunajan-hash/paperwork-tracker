<?php
if (isset($_GET['email'])) {
    $email = $_GET['email'];

    // Log the email opening event (store in a database or log file)
    file_put_contents('email_logs.txt', $email . " opened the email at " . date("Y-m-d H:i:s") . "\n", FILE_APPEND);

    // Serve a 1x1 pixel transparent GIF image
    header('Content-Type: image/gif');
    readfile('1x1.gif');  // Ensure you have a transparent 1x1 GIF image
}
