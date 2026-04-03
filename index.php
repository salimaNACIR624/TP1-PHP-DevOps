<?php
require_once 'db.php';
$manager = new TaskManager();

$taskToEdit = null;

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $manager->addTask($_POST['nom'], $_POST['description'], $_POST['execution']);
    } 
    elseif (isset($_POST['delete'])) {
        $manager->deleteTask($_POST['id']);
    } 
    elseif (isset($_POST['update'])) {
        $manager->updateTask($_POST['id'], $_POST['nom'], $_POST['description'], $_POST['execution']);
    }
    header("Location: index.php");
}

// Si on clique sur le bouton modifier dans le tableau
if (isset($_GET['edit'])) {
    $taskToEdit = $manager->getTaskById($_GET['edit']);
}

$taches = $manager->getTasks();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Tâches</title>
    <link rel="stylesheet" href="style.php">
</head>
<body>
    <div class="container">
        <h1><?php echo $taskToEdit ? "Modifier la tâche" : "Ajouter une tâche"; ?></h1>

        <form method="POST" class="add-form">
            <?php if ($taskToEdit): ?>
                <input type="hidden" name="id" value="<?php echo $taskToEdit['id']; ?>">
            <?php endif; ?>

            <input type="text" name="nom" placeholder="Nom de la tâche" 
                   value="<?php echo $taskToEdit ? htmlspecialchars($taskToEdit['nom']) : ''; ?>" required>
            
            <textarea name="description" placeholder="Description"><?php echo $taskToEdit ? htmlspecialchars($taskToEdit['description']) : ''; ?></textarea>
            
            <select name="execution">
                <?php 
                $options = ['En cours', 'Terminé', 'En attente'];
                foreach ($options as $opt) {
                    $selected = ($taskToEdit && $taskToEdit['execution'] == $opt) ? 'selected' : '';
                    echo "<option value='$opt' $selected>$opt</option>";
                }
                ?>
            </select>

            <?php if ($taskToEdit): ?>
                <button type="submit" name="update" style="background-color: #007bff;">Enregistrer les modifications</button>
                <a href="index.php" style="text-align:center; margin-top:5px; font-size:0.8em;">Annuler</a>
            <?php else: ?>
                <button type="submit" name="add">Ajouter la tâche</button>
            <?php endif; ?>
        </form>

        <hr>

        <table>
            <tr>
                <th>Tâche</th>
                <th>Description</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($taches as $t): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($t['nom']); ?></strong></td>
                <td><?php echo htmlspecialchars($t['description']); ?></td>
                <td><span class="status <?php echo strtolower(str_replace(' ', '-', $t['execution'])); ?>">
                    <?php echo $t['execution']; ?>
                </span></td>
                <td>
                    <a href="index.php?edit=<?php echo $t['id']; ?>" class="btn-edit">Modifier</a>
                    
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                        <button type="submit" name="delete" class="btn-delete" onclick="return confirm('Supprimer ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>