<?php

$file = "employees.json";

function getRecords($file)
{

    if (!file_exists($file)) {
        return [];
    }

    $data = json_decode(
        file_get_contents($file),
        true
    );

    return is_array($data) ? $data : [];

}

function saveRecords($file, $records)
{

    $json = json_encode(
        $records,
        JSON_PRETTY_PRINT
    );

    if ($json === false) {
        return false;
    }

    return file_put_contents(
        $file,
        $json,
        LOCK_EX
    ) !== false;

}

$records = getRecords($file);

$message = "";

// ADD RECORD

if (isset($_POST["add"])) {

    $id = (int) $_POST["id"];

    $exists = false;

    foreach ($records as $record) {

        if ($record["id"] === $id) {
            $exists = true;
            break;
        }

    }

    if ($exists) {

        $message = "Employee ID already exists.";

    } else {

        $records[] = [

            "id" => $id,
            "name" => trim($_POST["name"]),
            "department" => trim($_POST["department"]),
            "salary" => (float) $_POST["salary"]

        ];

        saveRecords($file, $records);

        $message = "Employee Added Successfully!";

    }

}

// UPDATE RECORD

if (isset($_POST["update"])) {

    $id = (int) $_POST["id"];

    foreach ($records as &$record) {

        if ($record["id"] === $id) {

            $record["name"] = trim($_POST["name"]);

            $record["department"] =
                trim($_POST["department"]);

            $record["salary"] =
                (float) $_POST["salary"];

            break;

        }

    }

    unset($record);

    saveRecords($file, $records);

    $message = "Employee Updated Successfully!";

}

// DELETE RECORD

if (isset($_GET["delete"])) {

    $id = (int) $_GET["delete"];

    $records = array_values(array_filter(
        $records,
        fn($r) => $r["id"] !== $id
    ));

    saveRecords($file, $records);

    header("Location: index.php");
    exit;

}

// SEARCH RECORD

if (isset($_POST["search"])) {

    $searchId = (int) $_POST["search_id"];

    $records = array_values(array_filter(
        $records,
        fn($r) => $r["id"] === $searchId
    ));

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Employee Management</title>

</head>

<body>

    <h2>Employee Management System</h2>

    <p><?= htmlspecialchars($message) ?></p>

    <h3>Add / Update Employee</h3>

    <form method="POST">

        <input type="number" name="id" placeholder="Employee ID" required>

        <input type="text" name="name" placeholder="Employee Name" required>

        <input type="text" name="department" placeholder="Department" required>

        <input type="number" name="salary" placeholder="Salary" min="0" required>

        <button type="submit" name="add">
            Add
        </button>

        <button type="submit" name="update">
            Update
        </button>

    </form>

    <hr>

    <h3>Search Employee</h3>

    <form method="POST">

        <input type="number" name="search_id" placeholder="Enter Employee ID" required>

        <button type="submit" name="search">
            Search
        </button>

    </form>

    <hr>

    <h3>Employee Records</h3>

    <table border="1" cellpadding="10">

        <tr>

            <th>ID</th>
            <th>Name</th>
            <th>Department</th>
            <th>Salary</th>
            <th>Action</th>

        </tr>

        <?php foreach ($records as $record): ?>

            <tr>

                <td><?= (int) $record["id"] ?></td>

                <td><?= htmlspecialchars($record["name"]) ?></td>

                <td><?= htmlspecialchars($record["department"]) ?></td>

                <td><?= htmlspecialchars((string) $record["salary"]) ?></td>

                <td>

                    <a href="?delete=<?= (int) $record["id"] ?>" onclick="return confirm('Delete Employee?')">

                        Delete

                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

    <br>

    <a href="index.php">Show All Records</a>

</body>

</html>