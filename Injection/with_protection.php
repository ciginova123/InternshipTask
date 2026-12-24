<?php

include "db.php";

$name = $_POST['name'];

// Escape special characters
$name = mysqli_real_escape_string($conn, $name);

$sql = "SELECT * FROM students WHERE name = '$name'";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {

    echo $row['id'] . " - ";
    echo $row['name'] . " - ";
    echo $row['email'] . "<br>";

}

?>