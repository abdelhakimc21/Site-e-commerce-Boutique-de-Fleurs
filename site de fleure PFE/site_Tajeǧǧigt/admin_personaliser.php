<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('location:login.php');
    exit;
}

@include 'config.php';

$db_name = 'site_fleur';
$conn = mysqli_connect('localhost', 'root', 'sabrina', $db_name) or die('Connection failed');

$message = [];

// Suppression d'un bouquet personnalisé
if (isset($_GET['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete']);
    // Supprimer d'abord les fleurs associées
    mysqli_query($conn, "DELETE FROM personalisation_flowers WHERE personalisation_id = '$delete_id'");
    // Puis le bouquet
    $delete_query = "DELETE FROM personalisation WHERE personalisation_id = '$delete_id'";
    if (mysqli_query($conn, $delete_query)) {
        $message[] = 'Bouquet personnalisé supprimé avec succès !';
    } else {
        $message[] = 'Erreur lors de la suppression : ' . mysqli_error($conn);
    }
}

// Récupération des bouquets personnalisés
$sql = "SELECT * FROM personalisation ORDER BY creation_date DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Erreur SQL : " . mysqli_error($conn));
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin - Bouquets Personnalisés</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
<style>
    body {
        margin: 0; font-family: Arial, sans-serif; background: #f7f7f7;
    }
    .container {
        display: flex; min-height: 100vh;
    }
     /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: #fff;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all 0.3s ease;
        }

        .sidebar:hover {
            width: 270px;
        }

        .sidebar h2 {
            margin-bottom: 20px;
            color: #fff;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            width: 100%;
            text-align: left;
            line-height: 1.6; /* Add line-height for spacing */
            letter-spacing: 0.05em; /* Add letter-spacing for spacing */
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: rgb(255, 69, 193);
            color: #fff;
            transform: translateX(5px);
        }

    .main-content {
        padding: 30px; flex: 1; background: white;
        box-shadow: inset 0 0 10px #ccc;
    }
     h2 { margin-bottom: 20px; }
    .messages {
        margin: 20px 0;
    }
    .message {
        background: #e7f3ff; border: 1px solid #bcd4ec; color: #2c3e50;
        border-radius: 8px; padding: 10px; margin-bottom: 10px;
    }
    table {
        width: 100%; border-collapse: separate; border-spacing: 0 10px; margin-top: 20px;
    }
    th, td {
        padding: 12px 10px; background: #fafafa; border-bottom: 1px solid #eee;
        vertical-align: top;
    }
    th {
        background:  rgb(255, 69, 193); color: white;
    }
    .action-icons a {
        margin-right: 8px; color: #777; text-decoration: none;
    }
    .action-icons a:hover {
        color: #333;
    }
    ul.flowers-list {
        padding-left: 20px;
        margin: 0;
        list-style-type: disc;
        color: #555;
    }
      .sidebar a.logout {
            margin-top: auto;
            background: #e74c3c;
            text-align: center;
        }
</style>
</head>
<body>

<div class="container">

    <nav class="sidebar">
        <h2>Panneau d'administration</h2>
        <a href="dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">Tableau de bord</a>
        <a href="admin_order.php" class="<?= $currentPage == 'admin_order.php' ? 'active' : '' ?>">Commandes</a>
        <a href="admin_product.php" class="<?= $currentPage == 'admin_product.php' ? 'active' : '' ?>">Produits</a>
        <a href="admin_client.php" class="<?= $currentPage == 'admin_client.php' ? 'active' : '' ?>">Utilisateurs</a>
        <a href="admin_message.php" class="<?= $currentPage == 'admin_message.php' ? 'active' : '' ?>">Messages</a>
        <a href="admin_avis.php" class="<?= $currentPage == 'admin_avis.php' ? 'active' : '' ?>">Avis</a>
        <a href="admin_personaliser.php" class="<?= $currentPage == 'admin_personaliser.php' ? 'active' : '' ?>">Produits personnalisés</a>
        <a href="logout.php" class="logout">Déconnexion</a>
    </nav>

    <main class="main-content">
        <h2>Liste des bouquets personnalisés</h2>

        <?php if (!empty($message)): ?>
            <div class="messages">
                <?php foreach ($message as $msg): ?>
                    <div class="message"><?= htmlspecialchars($msg) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                   
                 
                    <th>Emballage</th>
                    <th>Cadeau</th>
                    <th>Type message</th>
                    <th>Message</th>
                    <th>Prix total (DA)</th>
                    <th>Date création</th>
                    <th>Composition florale</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                
                   
                    <td><?= htmlspecialchars($row['packaging_type']) ?></td>
                    <td><?= htmlspecialchars($row['gift_type']) ?></td>
                    <td><?= htmlspecialchars($row['message_type']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['message_content'])) ?></td>
                    <td><?= number_format($row['price_total'], 0, ',', ' ') ?> DA</td>
                    <td><?= htmlspecialchars($row['creation_date']) ?></td>
                    <td>
                        <?php
                        $pid = $row['personalisation_id'];
                        $flowers_res = mysqli_query($conn, "SELECT flower_type, quantity, unit_price FROM personalisation_flowers WHERE personalisation_id = $pid");
                        if (mysqli_num_rows($flowers_res) > 0) {
                            echo '<ul class="flowers-list">';
                            while ($f = mysqli_fetch_assoc($flowers_res)) {
                                echo '<li>' . htmlspecialchars($f['flower_type']) . ' x' . (int)$f['quantity'] . ' (' . number_format($f['unit_price'], 0, ',', ' ') . ' DA/unité)</li>';
                            }
                            echo '</ul>';
                        } else {
                            echo '<em>Aucune fleur enregistrée</em>';
                        }
                        ?>
                    </td>
                    <td class="action-icons">
                        <a href="?delete=<?= $row['personalisation_id'] ?>" onclick="return confirm('Supprimer ce bouquet personnalisé ?')" title="Supprimer"><i class="fas fa-trash" style="color:red;"></i></a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>

</div>

<!-- FontAwesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</body>
</html>
