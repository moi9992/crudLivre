<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>crudLivres</title>
</head>
<body>
<h1>Liste des livres</h1>

<?php 
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo "<p style ='color:green; font-weight:bold;'>Livres ajouté avec succès ! </p>";
}

if (isset($_GET['error'])) {
    if ($_GET['error'] == 1) {
        echo "<p style='color:red; font-weight:bold;'>Tous les champs sont obligatoires.</p>";
    } elseif ($_GET['error'] == 2) {
        echo "<p style='color:red; font-weight:bold;'>Erreur lors de l\ajout dans la base de données.</p>";
    } elseif ($_GET['error'] == 3) {
        echo "<p style='color:red; font-weight:bold;'>Méthode d\'accès non autorisée.</p>";
    }
}
?>
<form action="insert.php" method="POST">
    <input class="taille" type="text" name="titre" placeholder="Titre" required>
    <input class="taille" type="text" name="auteur" placeholder="Auteur" required>
    <input class="taille" type="number" name="annee" placeholder="Année" required>
    <select class="taille" name="genre">
        <option value="">Genre</option>
        <option value="Roman">Roman</option>
        <option value="SF">SF</option>
        <option value="Autre">Autre</option>
    </select>
    <input class="taille" type="submit" value="Ajouter">
</form>

<?php 
try {
    $bdd = new PDO("mysql:host=localhost;dbname=gestionLivres", "root", "");
} catch(Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

$reponse = $bdd->query('SELECT id, titre, auteur, annee, genre FROM livres');
?>

<table>
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Auteur</th>
        <th>Année</th>
        <th>Genre</th>
        <th>Update</th>
    </tr>

    <?php while ($livre = $reponse->fetch()): ?> 
        <tr>
            <td><?=$livre['id'] ?></td>
            <td><?=$livre['titre'] ?></td>
            <td><?=$livre['auteur'] ?></td>
            <td><?=$livre['annee'] ?></td>
            <td><?=$livre['genre'] ?></td>
            <td>
                <div class= sup>
                <form action="delete.php" method="POST" onsubmit="return confirm('Supprimer ce livre ?');">
                    <input type="hidden" name="id" value="<?= $livre['id'] ?>">
                    <input type="submit" name="supprimer" value="Supprimer" class="button">
                </form>
                <a href="modification.php?id=<?= $livre['id'] ?>" onclick="return confirm('Modifier ce livre ?');">
                    <input type="button" value="Modifier" class="button">
                </a>
                </div>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>