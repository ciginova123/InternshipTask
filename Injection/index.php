<!DOCTYPE html>
<html>
<head>
    <title>SQL Injection Demo</title>
</head>
<body>

    <h2>Student Search</h2>

    <form action="without_protection.php" method="POST">

        <input type="text" name="name"
               placeholder="Enter Student Name" required>

        <button type="submit">Without Protection</button>

    </form>

    <br>

    <form action="with_protection.php" method="POST">

        <input type="text" name="name"
               placeholder="Enter Student Name" required>

        <button type="submit">With Protection</button>

    </form>

</body>
</html>