<?php
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $stmt = $pdo->prepare("UPDATE tasks SET is_done = 1 WHERE id = ?");
    $success = $stmt->execute([$id]);

    header('Content-Type: application/json');
    echo json_encode(['success' => $success]);
    exit; // important pour ne rien renvoyer d'autre
}
