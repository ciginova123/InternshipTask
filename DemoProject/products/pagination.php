<?php

require_once "../config/database.php";

$limit = 3;

$page = filter_input(
    INPUT_GET,
    'page',
    FILTER_VALIDATE_INT
) ?: 1;

$page = max(1, $page);

$offset = ($page - 1) * $limit;

// Total Records

$countResult = $conn->query(
    "SELECT COUNT(*) AS total FROM products"
);

$totalRecords = (int) $countResult->fetch_assoc()['total'];

$totalPages = (int) ceil($totalRecords / $limit);

// Fetch Products

$stmt = $conn->prepare(
    "SELECT * FROM products
     ORDER BY id DESC
     LIMIT ? OFFSET ?"
);

$stmt->bind_param("ii", $limit, $offset);

$stmt->execute();

$result = $stmt->get_result();

?>

<h2>Product List</h2>

<?php while ($product = $result->fetch_assoc()) { ?>

    <p>
        <?= htmlspecialchars($product['name']) ?>
        - ₹<?= htmlspecialchars($product['price']) ?>
    </p>

<?php } ?>

<?php for ($i = 1; $i <= $totalPages; $i++) { ?>

    <a href="?page=<?= $i ?>">
        <?= $i ?>
    </a>

<?php } ?>