<?php 
require_once('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    try {
        $sql = "DELETE FROM livres WHERE id = :id";
        $query = $pdo->prepare($sql);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $pdo->exec("SET @count = 0");
        $pdo->exec("UPDATE livres SET id = @count := @count + 1");
        $pdo->exec("ALTER TABLE livres AUTO_INCREMENT = 1");

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        echo "Erreur lors de la suppression : " . htmlspecialchars($e->getMessage());
    }
} else {
    echo "Requête invalide ou ID manquant.";
}
?>