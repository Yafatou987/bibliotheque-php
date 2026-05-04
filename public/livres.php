<?php
require_once("../classes/Livre.php");
require_once("../classes/Auteur.php");
require_once("../classes/Categorie.php");

$livre = new Livre();
$auteur = new Auteur();
$categorie = new Categorie();

$auteurs = $auteur->afficher();
$categories = $categorie->afficher();

// Ajouter
if(isset($_POST['add'])){
    $livre->ajouter(
        $_POST['titre'],
        $_POST['isbn'],
        $_POST['annee'],
        $_POST['quantite'],
        $_POST['auteur_id'],
        $_POST['categorie_id']
    );
}

// Supprimer
if(isset($_GET['delete'])){
    $livre->supprimer($_GET['delete']);
}

$liste = $livre->afficher();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Livres</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h2>Gestion des livres</h2>

<form method="POST">
    <input type="text" name="titre" placeholder="Titre" required>
    <input type="text" name="isbn" placeholder="ISBN" required>
    <input type="number" name="annee" placeholder="Année">
    <input type="number" name="quantite" placeholder="Quantité">

    <select name="auteur_id">
        <?php foreach($auteurs as $a): ?>
            <option value="<?= $a['id'] ?>"><?= $a['nom'] ?></option>
        <?php endforeach; ?>
    </select>

    <select name="categorie_id">
        <?php foreach($categories as $c): ?>
            <option value="<?= $c['id'] ?>"><?= $c['libelle'] ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit" name="add" class="btn btn-blue">Ajouter</button>
</form>

<table>
<tr>
    <th>Titre</th>
    <th>Auteur</th>
    <th>Catégorie</th>
    <th>Action</th>
</tr>

<?php foreach($liste as $row): ?>
<tr>
    <td><?= $row['titre'] ?></td>
    <td><?= $row['nom'] ?></td>
    <td><?= $row['libelle'] ?></td>
    <td>
        <a href="?delete=<?= $row['id'] ?>" class="btn btn-orange">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>