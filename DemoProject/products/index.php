<?php

require_once "../config/database.php";

$sql = "SELECT
            products.id,
            products.name,
            products.price,
            products.stock,
            categories.name AS category_name

        FROM products

        LEFT JOIN categories
        ON products.category_id = categories.id";

$result = $conn->query($sql);

?>

<h2>Product Management</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Product</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock</th>
    </tr>

    <?php while ($product = $result->fetch_assoc()) { ?>

        <tr>

            <td><?= (int) $product['id'] ?></td>

            <td>
                <?= htmlspecialchars($product['name']) ?>
            </td>

            <td>
                <?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?>
            </td>

            <td>
                <?= htmlspecialchars($product['price']) ?>
            </td>

            <td>
                <?= (int) $product['stock'] ?>
            </td>

        </tr>

    <?php } ?>

</table>