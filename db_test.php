<?php

$host = "localhost";
$dbname = "php_training";
$username = "root";
$password = "Dream@2003";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "PDO Connected Successfully";

} catch (PDOException $e) {

    die("Connection Failed: " . $e->getMessage());

}

?>