<?php
require_once "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO exam_pets (petName, species) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$_POST['petid'], $_POST['petname'], $_POST['species']]);

    header("Location: index.php");
    exit();
}
?>

<form method="post">
    
    petName: <input type="text" name="author" required><br>
    species: <input type="number" step="0.01" min="0" name="price" required><br>
    <button type="submit">Add Pets</button>
</form>

<a href="index.php">Back</a>

