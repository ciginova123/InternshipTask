<?php

$conn = new mysqli(
    "localhost",
    "root",
    "Dream@2003",
    "php_training",
    3307
);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}



?>