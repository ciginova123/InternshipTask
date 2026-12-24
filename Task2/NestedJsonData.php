<?php

$json = '{

    "students": [

        {
            "id": 1,
            "name": "Arjun",
            "marks": {
                "java": 85,
                "php": 90,
                "python": 80
            }
        },

        {
            "id": 2,
            "name": "Rahul",
            "marks": {
                "java": 90,
                "php": 85,
                "python": 88
            }
        }

    ]

}';

// Decode JSON

$data = json_decode($json, true);

foreach ($data["students"] as $student) {

    echo "<h2>Student Details</h2>";

    echo "ID: " . $student["id"] . "<br>";

    echo "Name: " . $student["name"] . "<br>";

    echo "Java: " . $student["marks"]["java"] . "<br>";

    echo "PHP: " . $student["marks"]["php"] . "<br>";

    echo "Python: " . $student["marks"]["python"] . "<br>";

    echo "<hr>";

}

?>