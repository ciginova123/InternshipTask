<?php

require_once "../config/database.php";

$sql = "SELECT id, name, email FROM users ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>All Users</title>

</head>

<body>

    <h2>Users List</h2>

    <table border="1" cellpadding="10">

        <tr>

            <th>ID</th>

            <th>Name</th>

            <th>Email</th>

            <th>Action</th>

        </tr>

        <?php while ($user = $result->fetch_assoc()) { ?>

            <tr>

                <td>
                    <?= (int) $user['id'] ?>
                </td>

                <td>
                    <?= htmlspecialchars($user['name']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($user['email']) ?>
                </td>

                <td>

                    <a href="show.php?id=<?= (int) $user['id'] ?>">
                        View
                    </a>

                    |

                    <a href="update.php?id=<?= (int) $user['id'] ?>">
                        Edit
                    </a>

                    |

                    <a href="delete.php?id=<?= (int) $user['id'] ?>" onclick="return confirm('Are you sure?')">
                        Delete
                    </a>

                </td>

            </tr>

        <?php } ?>

    </table>

</body>

</html>