<?php
// index.php
require_once "connect.php";

$stmt = $conn->query("SELECT * FROM exam_pets");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<a href="add.php">Add New Pet</a>

<table border="1">
    <tr>
        <th>petID</th>
        <th>petName</th>
        <th>species</th>
    </tr>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['petname']) ?></td>
        <td><?= htmlspecialchars($row['species']) ?></td>
      
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

