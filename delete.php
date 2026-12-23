<?php
// delete.php
require_once "connect.php";

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM exam_pets WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit();
?>
