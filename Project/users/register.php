<!DOCTYPE html>
<html lang="en">

<?php

require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $city = trim($_POST['city']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($city) || empty($email) || empty($password)) {

        echo "Reqaird All Fields";
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO student(name, city, email, password) values(?,?,?,?)");

    $stmt->bind_param("ssss", $name, $city, $email, $hashedPassword);

    if ($stmt->execute()) {
        echo "Registration Success";
    } else {
        echo "Registration Failed";
    }

    $stmt->close();




}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Student</title>
</head>

<body>
    <h1>Student Registration Form</h1>
    <form action="" method="POST">
        <label>Student Name: </label>
        <input type="text" name="name" required><br><br>

        <label>Student City: </label>
        <input type="text" name="city" required><br><br>

        <label>Student Email: </label>
        <input type="email" name="email" required><br><br>

        <label>Student Password: </label>
        <input type="password" name="password" required><br><br>

        <button type="submit">Register</button>

    </form>
</body>

</html>