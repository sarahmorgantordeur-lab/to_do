<?php include 'includes/db.php'; ?>
<?php include 'includes/header.php'; ?>

<h1>📋 Ma liste de tâches</h1>
<a href="add.php" class="btn">➕ Ajouter une tâche</a>
<table>
  <tr> 
    <th>Titre</th>
    <th>Description</th>
    <th>Dead line</td>
    <th>Statut</th>
    <th>Modifier</th>

  </tr>
  <?php
  $stmt = $pdo->query("SELECT * FROM tasks ORDER BY deadline DESC");
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    echo "<tr>
        
        <td>{$row['title']}</td>
        <td>{$row['description']}</td>
        <td>" . ($row['deadline'] ? date('d/m/Y H:i', strtotime($row['deadline'])) : '') . "</td>
        <td>" . ($row['is_done'] ? '✅ Terminée' : '⏳ En cours') . "</td>
        <td>
          <a href='edit.php?id={$row['id']}' class='index_modif_btn'>✏️ Modifier</a> 
          <a href='delete.php?id={$row['id']}' class='index_supp_btn' onclick='return confirm(\"Supprimer cette tâche ?\")'>🗑️ Supprimer</a>
        </td>
      </tr>";

  }
  ?>
</table>
<?php include 'includes/footer.php'; ?>