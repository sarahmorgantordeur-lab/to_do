<?php include 'includes/db.php'; ?>
<?php
$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
$stmt->execute([$id]);
header('Location: index.php'); exit;
?>