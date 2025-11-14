<?php include 'includes/db.php'; ?>
<?php include 'includes/header.php'; ?>

<h1>📋 Ma liste de tâches</h1>
<a href="add.php" class="btn">➕ Ajouter une tâche</a>

<table>
  <colgroup>
    <col class="col-title" />
    <col class="col-description" />
    <col class="col-deadline" />
    <col class="col-status" />
    <col class="col-actions" />
  </colgroup>

  <thead>
    <tr>
      <th>Titre</th>
      <th>Description</th>
      <th>Dead line</th>
      <th>Statut</th>
      <th>Modifier</th>
    </tr>
  </thead>

  <tbody>
  <?php
  $stmt = $pdo->query("SELECT * FROM tasks ORDER BY deadline ASC");
  $today = new DateTime();

  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

      $deadlineClass = '';
      if ($row['deadline']) {
          $taskDate = new DateTime($row['deadline']);
          if ($taskDate < $today && !$row['is_done']) {
              $deadlineClass = 'deadline-passed';
          }
      }

      echo "<tr data-id='{$row['id']}'>
          <td class='index_title'>" . htmlspecialchars($row['title']) . "</td>
          <td class='index_description'>" . htmlspecialchars($row['description']) . "</td>
          <td class='{$deadlineClass}'>" . ($row['deadline'] ? $taskDate->format('d/m/Y H:i') : '') . "</td>
          <td class='status'>" . ($row['is_done'] ? '✅ Terminée' : '⏳ En cours') . "</td>
          <td>
            <a href='#' class='index_modif_btn' onclick='openModal({$row['id']})'>✏️ Modifier</a>
            <a href='delete.php?id={$row['id']}' class='index_supp_btn' onclick='return confirm(\"Supprimer cette tâche ?\")'>🗑️ Supprimer</a>
          </td>
        </tr>";
  }
  ?>
  </tbody>
</table>

<!-- Modal -->
<div id="taskModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); justify-content:center; align-items:center;">
  <div style="background:white; padding:2rem; border-radius:0.5rem; max-width:400px;">
    <h2>Que voulez-vous faire ?</h2>
    <button id="completeBtn">✅ Marquer comme terminée</button>
    <button id="editBtn">✏️ Modifier</button>
    <button onclick="closeModal()">❌ Annuler</button>
  </div>
</div>

<!-- JS pour modal + AJAX -->
<script>
let currentTaskId = null;

function openModal(taskId){
    currentTaskId = taskId;
    document.getElementById('taskModal').style.display = 'flex';
}

function closeModal(){
    document.getElementById('taskModal').style.display = 'none';
}

document.getElementById('completeBtn').onclick = function() {
    if (!currentTaskId) return;

    fetch('ajax_mark_done.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(currentTaskId)
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // Met à jour le statut dans la ligne correspondante
            const row = document.querySelector('tr[data-id="' + currentTaskId + '"]');
            row.querySelector('td.status').textContent = '✅ Terminée';
            closeModal();
        } else {
            alert('Erreur : impossible de mettre à jour la tâche.');
        }
    })
    .catch(err => alert('Erreur réseau : ' + err));
};

document.getElementById('editBtn').onclick = function() {
    window.location = 'edit.php?id=' + currentTaskId;
};
</script>

<?php include 'includes/footer.php'; ?>
