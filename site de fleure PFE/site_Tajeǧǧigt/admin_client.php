<?php
@include 'config.php';


$db_name = 'site_fleur';

$conn = mysqli_connect('localhost', 'root', 'sabrina', $db_name) or die('connection failed');

session_start();

if (!isset($_SESSION['admin_name'])) {
    header('location:login_form.php');
}

$message = array();

// supprimer un client de la base de données
if (isset($_GET['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM `users` WHERE id = '$delete_id'";
    mysqli_query($conn, $delete_query) or die('Query failed: ' . mysqli_error($conn));
    $message[] = 'Client supprimé avec succès!';
}

// Modifier un client
if (isset($_POST['update_client'])) {
    $update_id = mysqli_real_escape_string($conn, $_POST['update_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $user_type = mysqli_real_escape_string($conn, $_POST['user_type']);

    $update_query = "UPDATE `users` SET name = '$name', email = '$email', user_type = '$user_type' WHERE id = '$update_id'";
    mysqli_query($conn, $update_query) or die('Query failed: ' . mysqli_error($conn));
    $message[] = 'Client modifié avec succès!';
}


if (isset($_POST['add_client'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, md5($_POST['password'])); // MD5 is insecure, use password_hash
    $user_type = mysqli_real_escape_string($conn, $_POST['user_type']);

    $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('Query failed');

    if (mysqli_num_rows($select_users) > 0) {
        $message[] = 'Email already exists!';
    } else {
        $insert_query = "INSERT INTO `users` (name, email, password, user_type) VALUES ('$name', '$email', '$password', '$user_type')";
        mysqli_query($conn, $insert_query) or die('Query failed: ' . mysqli_error($conn));
        $message[] = 'Client added successfully!';
    }
}

// chercher un client de la base de données
$sql = "SELECT id, name, email, user_type, profile_picture FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Clients</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
          integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <style>
        /* General Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7;
            color: #333;
        }

        .container {
            display: flex;
            min-height: 100vh;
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
            line-height: 1.6;
            letter-spacing: 0.05em;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: rgb(255, 69, 193);
            color: #fff;
            transform: translateX(5px);
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 30px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        /* Table Styles */
        .clients-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
            margin-top: 20px;
        }

        .clients-table thead th {
            background-color: rgb(255, 69, 193);
            color: #fff;
            padding: 15px 20px;
            text-align: left;
            border-bottom: 2px solid: rgb(255, 69, 193);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .clients-table tbody tr {
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .clients-table tbody tr:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .clients-table tbody td {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            line-height: 1.4;
            vertical-align: middle;
        }

        .client-image {
            max-width: 60px;
            max-height: 60px;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }

        .client-image:hover {
            transform: scale(1.1);
        }

        /* Pagination Styles */
        .pagination {
            margin-top: 30px;
            text-align: center;
        }

        .pagination a {
            display: inline-block;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 6px;
            color: rgb(255, 69, 193);
            background-color: #fff;
            margin: 0 5px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        .pagination a:hover,
        .pagination a.active {
            background-color: rgb(255, 69, 193);
            color: #fff;
            border-color: rgb(255, 69, 193);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            background-color: #fff;
            margin: 8% auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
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
            transition: color 0.3s ease;
        }

        .close:hover,
        .close:focus {
            color: #888;
            text-decoration: none;
        }

   
        .modal-content form label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        .modal-content form input,
        .modal-content form select {
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            transition: border-color 0.3s ease;
            width: 100%;
            box-sizing: border-box;
            display: block;
        }

        .modal-content input:focus,
        .modal-content textarea:focus {
            border-color: rgb(255, 69, 193);
            outline: none;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.2);
        }

        .modal-content button {
            background-color: rgb(255, 69, 193);
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .modal-content button:hover {
            background-color: rgb(255, 69, 193);
            transform: scale(1.02);
        }

        .message {
            margin: 20px 0;
            padding: 15px;
            background-color: #e7f3ff;
            border: 1px solid #bcd4ec;
            color: rgb(255, 69, 193);
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
        }

      
        .action-icons {
            display: flex;
            gap: 8px;
            justify-content: flex-start;
        }

        .action-icons a {
            color: #777;
            transition: color 0.3s ease;
            display: inline-block;
        }

        .action-icons a:hover {
            color: #333;
        }

        
        .edit-client-form {
            margin-top: 20px;
            padding: 20px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .edit-client-form label {
            margin-bottom: 8px;
            color: #555;
            display: block;
        }

        .edit-client-form input {
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            transition: border-color 0.3s ease;
            width: 100%;
            box-sizing: border-box;
            display: block;
        }

        .edit-client-form select {
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            transition: border-color 0.3s ease;
            width: 100%;
            box-sizing: border-box;
            display: block;
        }

        .edit-client-form input:focus,
        .edit-client-form select:focus {
            border-color: rgb(255, 69, 193);
            outline: none;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.2);
        }

        .edit-client-form button {
            background-color: rgb(255, 69, 193);
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .edit-client-form button:hover {
            background-color: #2980b9;
            transform: scale(1.02);
        }
    </style>
</head>
<body>
<div class="container">
   
    <div class="sidebar">
        <h2>Panneau d'administration</h2>
        <a href="dashboard.php">Tableau de bord</a>
        <a href="admin_order.php">Commandes</a>
        <a href="admin_product.php">Produits</a>
        <a href="admin_client.php" class="active">Utilisateurs</a>
        <a href="admin_message.php">Messages</a>
        <a href="admin_avis.php" >Avis</a>
         <a href="admin_personaliser.php" >Produits personnalisés</a>
        <a href="logout.php" style="background-color: #e74c3c; color: #fff; margin-top: auto;">Déconnexion</a>
    </div>

    <div class="main-content">

        <h2> Listes des Utilisateurs</h2>
        <!--display messages-->
        <?php if (!empty($message)): ?>
            <div class="messages">
                <?php foreach ($message as $msg): ?>
                    <div class="message">
                        <?= $msg ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <table class="clients-table">
            <thead>
            <tr>
               
                <th>Profile Picture</th>
                <th>Nom</th>
                <th>Email</th>
                <th>User Type</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                // Output data of each row
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                   
                    echo "<td><img src='" . $row["profile_picture"] . "' alt='" . $row["name"] . "' class='client-image'></td>";
                    echo "<td>" . $row["name"] . "</td>";
                    echo "<td>" . $row["email"] . "</td>";
                    echo "<td>" . $row["user_type"] . "</td>";
                    echo "<td class='action-icons'>
                         <a href='?delete=" . $row["id"] . "' onclick='return confirm(\"Etes vous sur de vouloir supprimer ce client?\")'><i class='fas fa-trash' style='color:red;'></i></a>
                       
                      </td>";
                    echo "</tr>";

                    // Modal pour éditer un client
                    echo "<div id='editClientModal" . $row["id"] . "' class='modal'>";
                    echo "<div class='modal-content'>";
                    echo "<span class='close' onclick=\"document.getElementById('editClientModal" . $row["id"] . "').style.display='none';\">&times;</span>";
                    echo "<h2>Modifier un client</h2>";
                    echo "<form method='POST' action=''>";
                    echo "<input type='hidden' name='update_id' value='" . $row["id"] . "'>";
                    echo "<label for='name'>Nom:</label>";
                    echo "<input type='text' id='name' name='name' value='" . $row["name"] . "' required>";

                    echo "<label for='email'>Email:</label>";
                    echo "<input type='email' id='email' name='email' value='" . $row["email"] . "' required>";

                    echo "<label for='user_type'>Type d'utilisateur:</label>";
                    echo "<select id='user_type' name='user_type'>";
                    echo "<option value='user' " . ($row["user_type"] == "user" ? "selected" : "") . ">User</option>";
                    echo "<option value='admin' " . ($row["user_type"] == "admin" ? "selected" : "") . ">Admin</option>";
                    echo "</select>";

                    echo "<button type='submit' name='update_client'>Modifier Client</button>";
                    echo "</form>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<tr><td colspan='6'>No clients found</td></tr>";
            }
            ?>
            </tbody>
        </table>

    </div>
</div>
<script>
 
    var modals = document.querySelectorAll('.modal');

    // Function to open a specific modal
    function openModal(modalId) {
        var modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'block';
        }
    }

   
    function closeModal(modalId) {
        var modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
        }
    }

   
    var closeButtons = document.querySelectorAll('.close');
    closeButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var modal = button.closest('.modal');
            if (modal) {
                modal.style.display = 'none';
            }
        });
    });

    window.addEventListener('click', function(event) {
        modals.forEach(function(modal) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        });
    });
</script>
</body>
</html>
