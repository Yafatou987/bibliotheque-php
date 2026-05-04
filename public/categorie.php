<?php
require_once("../classes/Categorie.php");

$categorie = new Categorie();

// Ajouter
if(isset($_POST['add'])){
    $categorie->ajouter($_POST['libelle']);
}

// Supprimer
if(isset($_GET['delete'])){
    $categorie->supprimer($_GET['delete']);
}

// Liste
$liste = $categorie->afficher();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Catégories</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h2>Gestion des catégories</h2>

<form method="POST">
    <input type="text" name="libelle" placeholder="Libellé" required>
    <button type="submit" name="add" class="btn btn-blue">Ajouter</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Libellé</th>
        <th>Action</th>
    </tr>

    <?php foreach($liste as $row): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['libelle'] ?></td>
        <td>
            <a href="?delete=<?= $row['id'] ?>" class="btn btn-orange">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>