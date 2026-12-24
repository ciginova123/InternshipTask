<?php
$conn = new mysqli("localhost", "root", "Dream@2003", "collage_db", 3307);

if ($conn->connect_error) {
    die("Connection faild: " . $conn->connect_error);
} else {
    echo "Connection Successfully";
}
?>