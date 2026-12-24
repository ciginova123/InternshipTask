<?php

session_start();

require_once "../config/database.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');

    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT id, name, email, password
         FROM users
         WHERE email = ?"
    );

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    $user = $result->fetch_assoc();

    if (
        $user &&
        password_verify($password, $user['password'])
    ) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];

        $_SESSION['user_name'] = $user['name'];

        header("Location: dashboard.php");

        exit;

    } else {

        $message = "Invalid Email or Password";

    }

}

?>

<h2>User Login</h2>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">

    <input type="email" name="email" placeholder="Email" required>

    <br><br>

    <input type="password" name="password" placeholder="Password" required>

    <br><br>

    <button type="submit">Login</button>

</form>