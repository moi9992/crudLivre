<?php 
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['titre']) && !empty($_POST['auteur']) && !empty($_POST['annee']) && !empty($_POST['genre'])) {
        $titre = trim($_POST['titre']);
        $auteur = trim($_POST['auteur']);
        $annee = ($_POST['annee']);
        $genre = $_POST['genre'];

        try {
            $sql ="INSERT INTO livres (titre, auteur, annee, genre) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$titre, $auteur, $annee, $genre]);
            header("Location: index.php?success=1");
            exit;
        } catch (PDOException $e) {
            header("Location: index.php?error=2");
            exit;
        }
    } else {
        header("Location: index.php?error=1");
    }
} else {
    header("Location: index.php?error=3");
    exit;
}
?>