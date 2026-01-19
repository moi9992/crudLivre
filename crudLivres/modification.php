<?php 

$conn = mysqli_connect("localhost", "root", "", "gestionLivres");

if (!$conn) {
    die("erreur de connexion : " . mysqli_connect_error());
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM livres WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $annee = $_POST['annee'];
    $genre = $_POST['genre'];

    $sql = "UPDATE livres SET titre='$titre', auteur='$auteur', annee='$annee', genre='$genre' WHERE id=$id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erreur lors de la mise à jour : " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un livre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body> 
    <h2>Modifier le livre</h2>

    <?php if (isset($row)) { ?>

    <div class="mod">
        <form method="POST" action="modification.php?id=<?= $row['id'] ?>">
            <?php $id = isset($row['id']) ? $row['id'] : ''; ?>
            <input type="hidden" name="id" value="<?= $id ?>">

            <label>Titre : </label>
            <?php $titre= isset($row['titre']) ? $row['titre'] : ''; ?>
            <input type="text" name="titre" value="<?= $titre ?>" required><br>

            <label>Auteur : </label>
            <?php $auteur= isset($row['auteur']) ? $row['auteur'] : ''; ?>
            <input type="text" name="auteur" value="<?= $auteur ?>" required><br>

            <label>Année : </label>
            <?php $annee = isset($row['annee']) ? $row['annee'] : ''; ?>
            <input type="number" name="annee" value="<?= $annee ?>" required><br>

            <label> Genre : </label>
            <select name="genre" required>
                <?php $genre = isset($row['genre']) ? $row['genre'] : ''; ?>
                <option value="Fantasy" <?php $genre === 'Fantasy' ? 'selected' : '' ?>>Fantasy</option>
                <option value="SF" <?php $genre === 'SF' ? 'selected' : '' ?>>SF</option>
                <option value="Conte" <?php $genre === 'Conte' ? 'selected' : '' ?>>Conte</option>
            </select><br><br>

            <input type="submit" name="submit" value="Mettre à jours">
        </form>
    </div>
    <?php } else { ?>
        <p style="color:red;">Aucun livre sélectionné pour modification.</p>
    <?php } ?>
</body>