<?php
@include 'config.php';

// Modifier le nom de la base si besoin
$db_name = 'site_fleur';

$conn = mysqli_connect('localhost', 'root', 'sabrina', $db_name) or die('connection failed');

session_start();

if (!isset($_SESSION['admin_name'])) {
    header('location:login_form.php');
}

$message = array();

// Suppression d'un message
if (isset($_GET['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM `messages` WHERE id = '$delete_id'";
    mysqli_query($conn, $delete_query) or die('Query failed: ' . mysqli_error($conn));
    $message[] = 'Message supprimé avec succès!';
}

// Modification d'un message
if (isset($_POST['update_message'])) {
    $update_id = mysqli_real_escape_string($conn, $_POST['update_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $update_query = "UPDATE `messages` SET name = '$name', email = '$email', number = '$number', message = '$msg' WHERE id = '$update_id'";
    mysqli_query($conn, $update_query) or die('Query failed: ' . mysqli_error($conn));
    $message[] = 'Message modifié avec succès!';
}

// Récupération des messages
$sql = "SELECT id, user_id, name, email, number, message FROM messages";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Messages</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
          integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <style>
        /* Copiez ici le même CSS que pour vos clients, ou adaptez-le */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f7f7f7; margin: 0; padding: 0; }
        .container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background-color: #2c3e50; color: #fff; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .sidebar h2 { margin-bottom: 20px; color: #fff; }
        .sidebar a { display: block; padding: 12px 20px; color: #fff; text-decoration: none; border-radius: 8px; margin-bottom: 10px; transition: all 0.3s ease; width: 100%; text-align: left; }
        .sidebar a.active, .sidebar a:hover { background-color: rgb(255, 69, 193); color: #fff; }
        .main-content { flex: 1; padding: 30px; }
        h2 { margin-bottom: 20px; }
        .messages { margin: 20px 0; }
        .message { background: #e7f3ff; border: 1px solid #bcd4ec; color: #2c3e50; border-radius: 8px; padding: 10px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: separate; border-spacing: 0 12px; margin-top: 20px; }
        th, td { padding: 12px 15px; background: #fff; border-bottom: 1px solid #eee; }
        th { background: rgb(255, 69, 193); color: #fff; }
        .action-icons a { margin-right: 8px; color: #777; }
        .action-icons a:hover { color: #333; }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4);}
        .modal-content { background: #fff; margin: 8% auto; padding: 30px; border-radius: 12px; width: 60%; max-width: 800px; position: relative;}
        .close { position: absolute; right: 20px; top: 10px; font-size: 30px; font-weight: bold; color: #aaa; cursor: pointer;}
        .close:hover { color: #888; }
        .modal-content form label { display: block; margin-bottom: 5px; color: #555; }
        .modal-content form input, .modal-content form textarea { padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; width: 100%; box-sizing: border-box;}
        .modal-content button { background-color: rgb(255, 69, 193); color: white; border: none; padding: 14px 24px; border-radius: 8px; cursor: pointer;}
        .modal-content button:hover { background-color: #2980b9; }
    </style>
</head>
<body>
<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Panneau d'administration</h2>
        <a href="dashboard.php">Tableau de bord</a>
        <a href="admin_order.php">Commandes</a>
        <a href="admin_product.php">Produits</a>
        <a href="admin_client.php">Utilisateurs</a>
        <a href="admin_messages.php" class="active">Messages</a>
        <a href="admin_avis.php" class="<?= $currentPage == 'admin_reviews.php' ? 'active' : '' ?>">Avis</a>
         <a href="admin_personaliser.php" >Produits personnalisés</a>
        <a href="logout.php" style="background-color: #e74c3c; color: #fff; margin-top: auto;">Déconnexion</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Listes des Messages</h2>
        <?php if (!empty($message)): ?>
            <div class="messages">
                <?php foreach ($message as $msg): ?>
                    <div class="message"><?= $msg ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <table>
            <thead>
            <tr>
             
             
                <th>Nom</th>
                <th>Email</th>
                <th>Numéro</th>
                <th>Message</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                  
                    echo "<td>" . $row["name"] . "</td>";
                    echo "<td>" . $row["email"] . "</td>";
                    echo "<td>" . $row["number"] . "</td>";
                    echo "<td>" . htmlspecialchars($row["message"]) . "</td>";
                    echo "<td class='action-icons'>
                        <a href='?delete=" . $row["id"] . "' onclick='return confirm(\"Supprimer ce message ?\")'><i class='fas fa-trash' style='color:red;'></i></a>
                       
                    </td>";
                    echo "</tr>";

                    // Modal pour éditer un message
                    echo "<div id='editMessageModal" . $row["id"] . "' class='modal'>";
                    echo "<div class='modal-content'>";
                    echo "<span class='close' onclick=\"document.getElementById('editMessageModal" . $row["id"] . "').style.display='none';\">&times;</span>";
                    echo "<h2>Modifier le message</h2>";
                    echo "<form method='POST' action=''>";
                    echo "<input type='hidden' name='update_id' value='" . $row["id"] . "'>";
                    echo "<label for='name'>Nom:</label>";
                    echo "<input type='text' name='name' value='" . htmlspecialchars($row["name"]) . "' required>";
                    echo "<label for='email'>Email:</label>";
                    echo "<input type='email' name='email' value='" . htmlspecialchars($row["email"]) . "' required>";
                    echo "<label for='number'>Numéro:</label>";
                    echo "<input type='text' name='number' value='" . htmlspecialchars($row["number"]) . "' required>";
                    echo "<label for='message'>Message:</label>";
                    echo "<textarea name='message' rows='4' required>" . htmlspecialchars($row["message"]) . "</textarea>";
                    echo "<button type='submit' name='update_message'>Modifier Message</button>";
                    echo "</form>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<tr><td colspan='7'>Aucun message trouvé</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
<script>
    // Fermer les modals au clic sur la croix
    var closeButtons = document.querySelectorAll('.close');
    closeButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            btn.parentElement.parentElement.style.display = 'none';
        });
    });
</script>
</body>
</html>
