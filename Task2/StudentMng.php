
<?php

$students = [
    [
        "id" => 1,
        "name" => "Arjun",
        "age" => 23,
        "course" => "B.Tech IT",
        "marks" => 85
    ],
    [
        "id" => 2,
        "name" => "Rahul",
        "age" => 22,
        "course" => "BCA",
        "marks" => 78
    ],
    [
        "id" => 3,
        "name" => "Kiran",
        "age" => 21,
        "course" => "BTech",
        "marks" => 92
    ]
];

function displayStudents($students)
{
    echo "<h2>Student Management System</h2>";

    foreach ($students as $student) {
        echo "ID: " . $student["id"] . "<br>";
        echo "Name: " . $student["name"] . "<br>";
        echo "Age: " . $student["age"] . "<br>";
        echo "Course: " . $student["course"] . "<br>";
        echo "Marks: " . $student["marks"] . "<br>";

        echo "<hr>";
    }
}

// Function to search student by ID
function searchStudent($students, $id)
{
    foreach ($students as $student) {

        if ($student["id"] == $id) {
            echo "<h3>Student Found!</h3>";
            echo "Name: " . $student["name"] . "<br>";
            echo "Course: " . $student["course"] . "<br>";
            echo "Marks: " . $student["marks"] . "<br>";
            return;
        }
    }

    echo "Student Not Found!";
}

// Display all students
displayStudents($students);

// Search student
echo "<h2>Search Student</h2>";
searchStudent($students, 2);



?>
