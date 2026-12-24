<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");

    exit;

}

?>

<h2>Welcome to Dashboard</h2>

<p>
    Hello,
    <?= htmlspecialchars($_SESSION['user_name']) ?>
</p>

<a href="logout.php">Logout</a>