<?php
include '../include/connection.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("UPDATE sliders SET is_delete=1 WHERE id=?");
$stmt->execute([$id]);

header('Location: index.php');
exit;