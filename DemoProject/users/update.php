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
    "SELECT name, email FROM users WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("User Not Found");
}

?>

<form method="POST">

    <label>Name:</label>

    <input
        type="text"
        name="name"
        value="<?= htmlspecialchars($user['name']) ?>"
        required
    >

    <br><br>

    <label>Email:</label>

    <input
        type="email"
        name="email"
        value="<?= htmlspecialchars($user['email']) ?>"
        required
    >

    <br><br>

    <button type="submit" name="update">
        Update User
    </button>

</form>

<?php

if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        die("Invalid Input");
    }

    $stmt = $conn->prepare(
        "UPDATE users
         SET name = ?, email = ?
         WHERE id = ?"
    );

    $stmt->bind_param("ssi", $name, $email, $id);

    if ($stmt->execute()) {

        echo "User Updated Successfully";

    } else {

        echo "Update Failed";

    }

}

?>