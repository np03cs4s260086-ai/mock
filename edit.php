<?php
// edit.php
require_once "connect.php";

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO exam_pets (petName, species) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$_POST['petid'], $_POST['petname'], $_POST['species']]);

    header("Location: index.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM exam_pets WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<form method="post">
    petName: <input type="text" name="title" value="<?= htmlspecialchars($book['petname']) ?>" required><br>
    species: <input type="text" name="author" value="<?= htmlspecialchars($book['species']) ?>" required><br>
    <button type="submit">Update Pets</button>
</form>

<a href="index.php">Back</a>