<?php

require_once "../config/database.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');

    $email = trim($_POST['email'] ?? '');

    $password = $_POST['password'] ?? '';

    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8
    ) {

        $message = "Please enter valid details. Password must be at least 8 characters.";

    } else {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, password)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param(
            "sss",
            $name,
            $email,
            $hashedPassword
        );

        if ($stmt->execute()) {

            $message = "Registration Successful";

        } else {

            if ($conn->errno === 1062) {

                $message = "Email Already Exists";

            } else {

                $message = "Registration Failed";

            }

        }

    }

}

?>

<h2>User Registration</h2>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">

    <input type="text" name="name" placeholder="Name" required>

    <br><br>

    <input type="email" name="email" placeholder="Email" required>

    <br><br>

    <input type="password" name="password" placeholder="Password" required>

    <br><br>

    <button type="submit">Register</button>

</form>