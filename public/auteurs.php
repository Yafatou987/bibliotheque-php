<?php
require_once("../classes/Auteur.php");

$auteur = new Auteur();

// Ajouter
if(isset($_POST['add'])){
    $auteur->ajouter($_POST['nom'], $_POST['prenom'], $_POST['nationalite']);
}

// Supprimer
if(isset($_GET['delete'])){
    $auteur->supprimer($_GET['delete']);
}
// Liste
$liste = $auteur->afficher();
// Modifier
if(isset($_POST['update'])){
    $auteur->modifier($_POST['id'], $_POST['nom'], $_POST['prenom'], $_POST['nationalite']);
}
$edit = null;

if(isset($_GET['edit'])){
    foreach($liste as $row){
        if($row['id'] == $_GET['edit']){
            $edit = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Auteurs</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
    <h2>📚 Ma Bibliothèque</h2>
    <div>
        <a href="index.php">Accueil</a>
        <a href="auteurs.php">Auteurs</a>
    </div>
</div>

<div class="container">
    <h1 style="text-align:center; color:white;">Gestion des Auteurs</h1>

    <!-- FORMULAIRE -->
    <div class="card">
        <h3>Ajouter un auteur</h3>
        <form method="POST">
            <input type="text" name="nom" placeholder="Nom" required><br><br>
            <input type="text" name="prenom" placeholder="Prénom" required><br><br>
            <input type="text" name="nationalite" placeholder="Nationalité" required><br><br>
            <button type="submit" name="<?= isset($_GET['edit']) ? 'update' : 'add' ?>" class="btn btn-blue">
    <?= isset($_GET['edit']) ? 'Modifier' : 'Ajouter' ?>
</button>
        </form>
    </div>

    <!-- TABLEAU -->
    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Nationalité</th>
            <th>Action</th>
        </tr>

        <?php foreach($liste as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nom'] ?></td>
            <td><?= $row['prenom'] ?></td>
            <td><?= $row['nationalite'] ?></td>
            <td>
                <a href="?delete=<?= $row['id'] ?>" class="btn btn-orange">Supprimer</a>
                <a href="?edit=<?= $row['id'] ?>" class="btn-edit">Modifier</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>


</body>
</html>