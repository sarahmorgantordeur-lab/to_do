<?php include 'includes/db.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline']; // peut être vide
    $stmt = $pdo->prepare("INSERT INTO tasks (title, description, deadline) VALUES (?, ?, ?)");
    $stmt->execute([$title, $description, $deadline]);
    header('Location: index.php'); exit;
}
?>
<?php include 'includes/header.php'; ?>
<h1>➕ Ajouter une tâche</h1>
<form class='add_form' method="POST">
  <label class='add-title'>Titre :</label>
  <input class='add_input' type="text" name="title" required>
  <label class='add-title'>Description :</label>
  <textarea class='add_input' name="description"></textarea>
  <label class='add-title' for="deadline">Deadline :</label>
  <input class='add_input' type="datetime-local" name="deadline" id="deadline" value="<?= isset($task['deadline']) ? date('Y-m-d\TH:i', strtotime($task['deadline'])) : '' ?>">
  <button class='add_btn' type="submit">Ajouter</button>
</form>
<?php include 'includes/footer.php'; ?>