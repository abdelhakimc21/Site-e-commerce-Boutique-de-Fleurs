<?php
@include 'config.php';

$db_name = 'site_fleur';
$conn = mysqli_connect('localhost', 'root', 'sabrina', $db_name) or die('connection failed');

session_start();

if (!isset($_SESSION['admin_name'])) {
    header('location:login_form.php');
    exit;
}

$message = array();

// Suppression d'un avis
if (isset($_GET['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM `reviews` WHERE id = '$delete_id'";
    mysqli_query($conn, $delete_query) or die('Query failed: ' . mysqli_error($conn));
    $message[] = 'Avis supprimé avec succès!';
}

// Modification d'un avis
if (isset($_POST['update_review'])) {
    $update_id = mysqli_real_escape_string($conn, $_POST['update_id']);
    $review = mysqli_real_escape_string($conn, $_POST['review']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);

    $update_query = "UPDATE `reviews` SET review = '$review', rating = '$rating' WHERE id = '$update_id'";
    mysqli_query($conn, $update_query) or die('Query failed: ' . mysqli_error($conn));
    $message[] = 'Avis modifié avec succès!';
}

// Récupération des avis
$sql = "SELECT id, user_id, review, rating, created_at FROM reviews ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Erreur SQL : " . mysqli_error($conn));
}

// Pour gérer le menu actif
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Gestion des avis</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
    <style>
        
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7f7f7;
        }
      
        .container {
            display: flex;
            min-height: 100vh;
        }
      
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

        .sidebar a.logout {
            margin-top: auto;
            background: #e74c3c;
            text-align: center;
        }
        /* Main content */
        .main-content {
            margin-left: 0px; /* largeur sidebar */
            padding: 30px;
            flex: 1;
            background: white;
            box-shadow: inset 0 0 10px #ccc;
        }
        h2 { margin-bottom: 20px; }
        .messages {
            margin: 20px 0;
        }
        .message {
            background: #e7f3ff;
            border: 1px solid #bcd4ec;
            color: #2c3e50;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
            margin-top: 20px;
        }
        th, td {
            padding: 12px 10px;
            background: #fafafa;
            border-bottom: 1px solid #eee;
        }
        th {
            background:  rgb(255, 69, 193);
            color: #fff;
        }
        .action-icons a {
            margin-right: 8px;
            color: #777;
            text-decoration: none;
        }
        .action-icons a:hover {
            color: #333;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.4);
        }
        .modal-content {
            background: #fff;
            margin: 8% auto;
            padding: 30px;
            border-radius: 12px;
            width: 60%;
            max-width: 800px;
            position: relative;
        }
        .close {
            position: absolute;
            right: 20px;
            top: 10px;
            font-size: 30px;
            font-weight: bold;
            color: #aaa;
            cursor: pointer;
        }
        .close:hover {
            color: #888;
        }
        .modal-content form label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        .modal-content form input,
        .modal-content form textarea {
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            width: 100%;
            box-sizing: border-box;
        }
        .modal-content button {
            background-color:  rgb(255, 69, 193);
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 8px;
            cursor: pointer;
        }
        .modal-content button:hover {
            background-color: #2980b9;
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
        <a href="admin_message.php" class="<?= $currentPage == 'admin_messages.php' ? 'active' : '' ?>">Messages</a>
          <a href="admin_avis.php" class="<?= $currentPage == 'admin_reviews.php' ? 'active' : '' ?>">Avis</a>
        <a href="admin_personaliser.php" class="<?= $currentPage == 'admin_customized.php' ? 'active' : '' ?>">Produits personnalisés</a>
      
        <a href="logout.php" class="logout">Déconnexion</a>
    </nav>

    <main class="main-content">
        <h2>Liste des avis</h2>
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
               
                <th>Avis</th>
                <th>Note</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                   
                    echo "<td>" . htmlspecialchars($row["review"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["rating"]) . "/5</td>";
                    echo "<td>" . htmlspecialchars($row["created_at"]) . "</td>";
                    echo "<td class='action-icons'>
                        <a href='?delete=" . $row["id"] . "' onclick='return confirm(\"Supprimer cet avis ?\")' title='Supprimer'><i class='fas fa-trash' style='color:red;'></i></a>
                        <a href='#' onclick=\"document.getElementById('editReviewModal" . $row["id"] . "').style.display='block';return false;\" title='Modifier'><i class='fas fa-edit'></i></a>
                    </td>";
                    echo "</tr>";

                    // Modal pour éditer un avis
                    echo "<div id='editReviewModal" . $row["id"] . "' class='modal'>";
                    echo "<div class='modal-content'>";
                    echo "<span class='close' onclick=\"document.getElementById('editReviewModal" . $row["id"] . "').style.display='none';\">&times;</span>";
                    echo "<h2>Modifier l'avis</h2>";
                    echo "<form method='POST' action=''>";
                    echo "<input type='hidden' name='update_id' value='" . $row["id"] . "'>";
                    echo "<label for='review'>Avis :</label>";
                    echo "<textarea name='review' rows='4' required>" . htmlspecialchars($row["review"]) . "</textarea>";
                    echo "<label for='rating'>Note :</label>";
                    echo "<input type='number' name='rating' value='" . $row["rating"] . "' min='1' max='5' required>";

                    echo "</form>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<tr><td colspan='6'>Aucun avis trouvé</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </main>

</div>

<script>
    // Fermer les modals au clic sur la croix
    document.querySelectorAll('.close').forEach(function(btn) {
        btn.addEventListener('click', function() {
            btn.closest('.modal').style.display = 'none';
        });
    });
</script>

<!-- FontAwesome pour les icônes -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</body>
</html>
