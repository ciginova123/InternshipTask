<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';

    echo "Username: " . htmlspecialchars($username);

    echo "<br>";

    echo "Email: " . htmlspecialchars($email);

}

?>