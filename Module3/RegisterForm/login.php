<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email'] ?? '');

    $password = $_POST['password'] ?? '';

    $storedEmail = "arjun@gmail.com";

    $storedHash = password_hash(
        "Arjun@123",
        PASSWORD_DEFAULT
    );

    if (
        $email === $storedEmail &&
        password_verify($password, $storedHash)
    ) {

        $_SESSION['username'] = "Arjun";

        echo "Login Successful!";

        echo "<br>";

        echo "Welcome " . htmlspecialchars(
            $_SESSION['username']
        );

    } else {

        echo "Invalid Email or Password";

    }

}

?>