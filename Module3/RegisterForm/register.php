<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);
    

    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        echo "all fields are requird";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid Email";
    } elseif (strlen($password) < 8) {
        echo "password must be at least 8 character";
    } elseif ($password !== $confirmPassword) {
        echo "Password does not match";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        echo "Registration Successful!";

    }
}
?>