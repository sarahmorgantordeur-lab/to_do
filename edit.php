<?php include 'includes/db.php'; ?>
<?php
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$id]);
$task = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];
    $is_done = isset($_POST['is_done']) ? 1 : 0;
    $stmt = $pdo->prepare("UPDATE tasks SET title=?, description=?, is_done=?, deadline=? WHERE id=?");
    $stmt->execute([$title, $description, $is_done, $deadline, $id]);

    header('Location: index.php'); exit;
}
?>
<?php include 'includes/header.php'; ?>
<h1>✏️ Modifier une tâche</h1>
<form class='edit_form' method="POST">
  <label class='edit-title'>Titre :</label>
  <input class='edit_input' type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
  <label  class='edit-title'>Description :</label>
  <textarea class='edit_input' name="description"><?= htmlspecialchars($task['description']) ?></textarea>
  <label  class='edit-title' for="deadline">Deadline :</label>
  <input class='edit_input' type="datetime-local" name="deadline" id="deadline" value="<?= isset($task['deadline']) ? date('Y-m-d\TH:i', strtotime($task['deadline'])) : '' ?>">
  <label><input type="checkbox" name="is_done" <?= $task['is_done'] ? 'checked' : '' ?>> Terminée</label>
  <button class='edit_btn' type="submit">Mettre à jour</button>
</form>
<?php include 'includes/footer.php'; ?>