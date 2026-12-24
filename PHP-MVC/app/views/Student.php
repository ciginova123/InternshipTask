<!DOCTYPE html>
<html>

<head>

    <title>Student Details</title>

</head>

<body>

    <h2>Student Details</h2>

    <p>ID: <?= htmlspecialchars((string) $student["id"]) ?></p>

    <p>Name: <?= htmlspecialchars($student["name"]) ?></p>

    <p>Course: <?= htmlspecialchars($student["course"]) ?></p>

</body>

</html>