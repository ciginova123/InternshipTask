<?php

require_once "../config/database.php";

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    die("Invalid User ID");
}

$stmt = $conn->prepare(
    "SELECT id, name, email FROM users WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

if (!$user) {

    die("User Not Found");

}

?>

<h2>User Details</h2>

<p>ID: <?= (int) $user['id'] ?></p>

<p>Name: <?= htmlspecialchars($user['name']) ?></p>

<p>Email: <?= htmlspecialchars($user['email']) ?></p>