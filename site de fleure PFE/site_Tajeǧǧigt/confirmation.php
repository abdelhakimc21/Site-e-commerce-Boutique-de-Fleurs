<?php
session_start();
if (!isset($_SESSION['fleurs'])) {
    header('Location: personalisation.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Votre bouquet personnalisé</h1>
        <p><strong>Fleurs :</strong></p>
        <ul>
            <?php foreach (json_decode($_SESSION['fleurs'], true) as $fleur => $quantite) : ?>
                <li><?= ucfirst($fleur) ?> : <?= $quantite ?></li>
            <?php endforeach; ?>
        </ul>
        <p><strong>Emballage :</strong> <?= $_SESSION['emballage'] ?></p>
        <p><strong>Carte :</strong> <?= $_SESSION['carte'] === 'oui' ? 'Oui (' . $_SESSION['texte_carte'] . ')' : 'Non' ?></p>
        <p><strong>Chocolats :</strong> <?= $_SESSION['chocolat'] ?> (<?= $_SESSION['type_chocolat'] ?>)</p>
        <p><strong>Ruban :</strong> <?= $_SESSION['ruban'] ?></p>
        <p><strong>Autre :</strong> <?= $_SESSION['autre'] ?: 'Rien' ?></p>
    </div>
</body>
</html>