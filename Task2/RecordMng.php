<?php

$records = [
    ["id" => 1, "name" => "Arjun"],
    ["id" => 2, "name" => "Rahul"]
];

// Add Record
$records[] = [
    "id" => 3,
    "name" => "Amit"
];

echo "<h2>All Records</h2>";

foreach ($records as $record) {
    echo "ID: " . $record["id"] . "<br>";
    echo "Name: " . $record["name"] . "<br><hr>";
}

// Delete Record
$records = array_values(
    array_filter($records, function ($record) {
        return $record["id"] != 3;
    })
);

echo "<h2>After Deleting Record</h2>";

foreach ($records as $record) {
    echo $record["id"] . " - "
       . $record["name"] . "<br>";
}

?>