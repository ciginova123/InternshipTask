<?php

require_once "../config/database.php";

$search = trim($_GET['search'] ?? '');

$stmt = $conn->prepare(
    "SELECT id, name, price, stock
     FROM products
     WHERE name LIKE ?"
);

$searchTerm = "%" . $search . "%";

$stmt->bind_param("s", $searchTerm);

$stmt->execute();

$result = $stmt->get_result();

?>

<h2>Search Products</h2>

<form method="GET">

    <input type="text" name="search" placeholder="Enter Product Name" value="<?= htmlspecialchars($search) ?>">

    <button type="submit">Search</button>

</form>

<?php while ($product = $result->fetch_assoc()) { ?>

    <p>
        <?= htmlspecialchars($product['name']) ?>
        -
        ₹<?= htmlspecialchars($product['price']) ?>
    </p>

<?php } ?>