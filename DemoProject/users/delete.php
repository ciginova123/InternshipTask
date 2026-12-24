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
    "DELETE FROM users WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {

        echo "User Deleted Successfully";

    } else {

        echo "User Not Found";

    }

} else {

    echo "Delete Failed";

}

$stmt->close();

?>