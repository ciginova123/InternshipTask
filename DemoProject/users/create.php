<!DOCTYPE html>
<html>

<?php

require_once "../config/database.php";

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (
        $name === "" ||
        $email === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        die("Invalid input");

    }

    // Hash Password

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Prepared Statement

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

        echo "User Created Successfully";

    } else {

        echo "User Registration Failed";

    }

    $stmt->close();

}

?>

<head>
    <title>Create User</title>
</head>

<body>

    <h2>User Registration</h2>

    <form method="POST">

        <label>Name:</label>

        <input type="text" name="name" required>

        <br><br>

        <label>Email:</label>

        <input type="email" name="email" required>

        <br><br>

        <label>Password:</label>

        <input type="password" name="password" required>

        <br><br>

        <button type="submit" name="submit">
            Register
        </button>

    </form>

</body>

</html>