<?php

$student = [

    "id" => 101,
    "name" => "Arjun",
    "course" => "PHP",
    "marks" => 90

];

// Convert Array into JSON

$json = json_encode($student, JSON_PRETTY_PRINT);

echo "<h2>PHP Array to JSON</h2>";

echo "<pre>";

echo $json;

echo "</pre>";

// Convert JSON into PHP Array

$data = json_decode($json, true);

echo "<h2>JSON to PHP Array</h2>";

echo "<pre>";

print_r($data);

echo "</pre>";

?>