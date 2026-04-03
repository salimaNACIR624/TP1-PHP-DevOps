<?php
class TaskManager {
    private $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO("mysql:host=localhost;dbname=gestion_taches", "root", "");
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    // Lire toutes les tâches
    public function getTasks() {
        $stmt = $this->pdo->query("SELECT * FROM taches ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ajouter une tâche
    public function addTask($nom, $description, $execution) {
        $stmt = $this->pdo->prepare("INSERT INTO taches (nom, description, execution) VALUES (?, ?, ?)");
        return $stmt->execute([$nom, $description, $execution]);
    }

    // Supprimer une tâche
    public function deleteTask($id) {
        $stmt = $this->pdo->prepare("DELETE FROM taches WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Modifier le statut (Exécution)
    public function updateStatus($id, $newStatus) {
        $stmt = $this->pdo->prepare("UPDATE taches SET execution = ? WHERE id = ?");
        return $stmt->execute([$newStatus, $id]);
    }
    // Modifier une tâche complète
public function updateTask($id, $nom, $description, $execution) {
    $stmt = $this->pdo->prepare("UPDATE taches SET nom = ?, description = ?, execution = ? WHERE id = ?");
    return $stmt->execute([$nom, $description, $execution, $id]);
}

// Optionnel : Récupérer une seule tâche par son ID (utile pour remplir le formulaire de modification)
public function getTaskById($id) {
    $stmt = $this->pdo->prepare("SELECT * FROM taches WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}
?>