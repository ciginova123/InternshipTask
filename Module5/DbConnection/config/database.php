<?php

$host = "localhost";
$username = "root";
$password = "Dream@2003";
$dbName = "php_training";

$connection = new mysqli($host, $username, $password, $dbName);

if ($connection->connect_error) {
    die("Connection Faild: " . $connection->connect_error);
} else {
    echo "Database Connected Successfully";
}
?>