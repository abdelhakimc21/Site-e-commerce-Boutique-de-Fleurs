<?php
@include 'config.php';

// Modify the database name
$db_name = 'site_fleur';

$conn = mysqli_connect('localhost', 'root', 'sabrina', $db_name) or die('connection failed');

session_start();

if (!isset($_SESSION['admin_name'])) {
    header('location:login_form.php');
}

$message = array();

// Delete product from database
if (isset($_GET['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM `products` WHERE id = '$delete_id'";
    mysqli_query($conn, $delete_query) or die('Query failed: ' . mysqli_error($conn));
    $message[] = 'Produit supprimé avec succès!';
}

if (isset($_POST['update_product'])) {
    $update_id = mysqli_real_escape_string($conn, $_POST['update_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    // Récupérer flower_type (avec valeur par défaut 'fresh' si non défini)
    $flower_type = isset($_POST['flower_type']) ? mysqli_real_escape_string($conn, $_POST['flower_type']) : 'fresh';

    // Ajouter flower_type dans la requête UPDATE
    $update_query = "UPDATE `products` SET 
        name = '$name', 
        details = '$details', 
        price = '$price',
        flower_type = '$flower_type'
        WHERE id = '$update_id'";

    mysqli_query($conn, $update_query) or die('Query failed: ' . mysqli_error($conn));
    $message[] = 'Produit modifié avec succès!';
}


if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']); // Ajouté

    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = $image;
    $image_extension = pathinfo($image, PATHINFO_EXTENSION);
    $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');

    if (!in_array(strtolower($image_extension), $allowed_extensions)) {
        $message[] = 'Invalid image format!';
    } elseif ($image_size > 2000000) { // 2MB limit
        $message[] = 'Image size is too large!';
    } else {
        if (!empty($name) && !empty($details) && !empty($price) && !empty($image) && $quantity !== '') {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

           if (move_uploaded_file($image_tmp_name, $image_folder)) {
    // Récupérer et sécuriser la valeur flower_type
    if (isset($_POST['flower_type'])) {
        $flower_type = mysqli_real_escape_string($conn, $_POST['flower_type']);
    } else {
        $flower_type = 'fresh'; // valeur par défaut si non définie
    }

    // Préparer la requête d'insertion
    $insert_query = "INSERT INTO `products` (name, details, price, image, quantity, flower_type) 
                     VALUES ('$name', '$details', '$price', '$image', '$quantity', '$flower_type')";

    // Exécuter la requête et gérer les erreurs
    if (mysqli_query($conn, $insert_query)) {
        $message[] = 'Produit ajouté avec succès!';
    } else {
        die('Query failed: ' . mysqli_error($conn));
    }
} else 
 {
                $message[] = 'Échec de l\'upload de l\'image!';
            }
        } else {
            $message[] = 'Veuillez remplir tous les champs!';
        }
    }
}


// trouver products from the database
$sql = "SELECT id, name, details, price, image, quantity, flower_type FROM products";


$result = mysqli_query($conn, $sql);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
            background-color:  rgb(255, 69, 193);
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

        .search-input {
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-right: 15px;
            width: 300px;
            transition: border-color 0.3s ease;
        }

        .search-input:focus {
            border-color  rgb(255, 69, 193);
            outline: none;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.2);
        }

        .add-product-btn {
            background-color: #2ecc71;
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .add-product-btn:hover {
            background-color: #27ae60;
            transform: scale(1.05);
        }

        /* Table Styles */
        .products-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
            margin-top: 20px;
        }

        .products-table thead th {
            background-color:  rgb(255, 69, 193);
            color: #fff;
            padding: 15px 20px;
            text-align: left;
          
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .products-table tbody tr {
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .products-table tbody tr:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .products-table tbody td {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            line-height: 1.4;
            vertical-align: middle;
        }

        .product-image {
            max-width: 60px;
            max-height: 60px;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }

        .product-image:hover {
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
            color:  rgb(255, 69, 193);
            background-color: #fff;
            margin: 0 5px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        .pagination a:hover,
        .pagination a.active {
            background-color:  rgb(255, 69, 193);
            color: #fff;
            border-color:  rgb(255, 69, 193);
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

        .modal-content form {
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        /* Ensure labels and inputs are on separate lines */
        .modal-content form label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        .modal-content form input,
        .modal-content form textarea,
        .modal-content form select,
        .modal-content form input[type="file"] {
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
            border-color:  rgb(255, 69, 193);
            outline: none;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.2);
        }

        .modal-content button {
            background-color:  rgb(255, 69, 193);
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .modal-content button:hover {
            background-color: #2980b9;
            transform: scale(1.02);
        }

        /* Messages Styles */
        .message {
            margin: 20px 0;
            padding: 15px;
            background-color: #e7f3ff;
            border: 1px solid #bcd4ec;
            color:  rgb(255, 69, 193);
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
        }

        /* Action Icons Styles */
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

        /* Edit Client Form Styles */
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

        .edit-client-form input:focus,
        .edit-client-form select:focus {
            border-color:  rgb(255, 69, 193);
            outline: none;
           
        }

        .edit-client-form button {
            background-color:  rgb(255, 69, 193);
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .edit-product-form button:hover {
            background-color:  rgb(255, 69, 193);
            transform: scale(1.02);
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Panneau d'administration</h2>
        <a href="dashboard.php" >Tableau de bord</a>
        <a href="admin_order.php">Commandes</a>
        <a href="admin_product.php" class="active">Produits</a>
        <a href="admin_client.php">Utilisateurs</a>
 <a href="admin_message.php">Messages</a>
 <a href="admin_avis.php" >Avis</a>
        <a href="admin_personaliser.php" >Produits personnalisés</a>
        <a href="logout.php" style="background-color: #e74c3c; color: #fff; margin-top: auto;">Deconnexion</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
           
            <div>
                <button class="add-product-btn" onclick="document.getElementById('addProductModal').style.display='block'">Ajouter produit</button>
            </div>
        </div>
        <!-- Products Table -->
        <h2>Produits</h2>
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
        <table class="products-table">
            <thead>
            <tr>
             
                <th>Image</th>
                <th>Nom</th>
                <th>Details</th>
                <th>Prix</th>
                <th>Type de fleur</th>

                 <th>Quantité</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                
                // Output data of each row
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                   
                    echo "<td><img src='" . $row["image"] . "' alt='" . $row["name"] . "' class='product-image'></td>";
                    echo "<td>" . $row["name"] . "</td>";
                    echo "<td>" . $row["details"] . "</td>";
                    echo "<td>" . $row["price"] . " Da</td>";
                    // Traduire la valeur pour l'affichage
$type_affiche = ($row["flower_type"] == 'fresh') ? 'Fraîche' : 'Séchée';

echo "<td>" . $type_affiche . "</td>";

                    echo "<td>" . intval($row["quantity"]) . "</td>";

                    echo "<td class='action-icons'>
                         <a href='?delete=" . $row["id"] . "' onclick='return confirm(\"Etes vous sur de vouloir supprimer ce produit?\")'><i class='fas fa-trash' style='color:red;'></i></a>
                         <a href='#' onclick=\"document.getElementById('editProductModal" . $row["id"] . "').style.display='block';\"><i class='fas fa-edit' style='color:green;'></i></a>
                      </td>";

                    echo "</tr>";

                // The Edit Modal
                    echo '<div id="editProductModal' . $row["id"] . '" class="modal">';
                    echo '  <div class="modal-content">';
                    echo '    <span class="close" onclick="document.getElementById(\'editProductModal' . $row["id"] . '\').style.display=\'none\';">&times;</span>';
                    echo '    <h2>Modifier le produit</h2>';
                    echo '    <form method="POST" action="">';
                    echo '      <input type="hidden" name="update_id" value="' . $row["id"] . '">';
                    echo '      <label for="name">Nom du produit:</label>';
                    echo '      <input type="text" id="name" name="name" value="' . htmlspecialchars($row["name"]) . '" required>';
echo '      <label for="details' . intval($row["id"]) . '">Details:</label>';
echo '      <textarea id="details' . intval($row["id"]) . '" name="details" required>' . htmlspecialchars($row["details"]) . '</textarea>';

echo '      <label for="price' . intval($row["id"]) . '">Prix:</label>';
echo '      <input type="number" id="price' . intval($row["id"]) . '" name="price" value="' . htmlspecialchars($row["price"]) . '" required>';

echo '      <label for="quantity' . intval($row["id"]) . '">Quantité:</label>';
echo '      <input type="number" id="quantity' . intval($row["id"]) . '" name="quantity" value="' . intval($row["quantity"]) . '" min="0" required>';
echo '<label for="flower_type' . intval($row["id"]) . '">Type de fleur :</label>';
echo '<select id="flower_type' . intval($row["id"]) . '" name="flower_type" required>';
    // Option "Fraîche"
    echo '<option value="fresh"' . ($row["flower_type"] === 'fresh' ? ' selected' : '') . '>Fraîche</option>';
    // Option "Séchée"
    echo '<option value="dried"' . ($row["flower_type"] === 'dried' ? ' selected' : '') . '>Séchée</option>';
echo '</select>';

echo '      <button type="submit" name="update_product">Mettre à jour</button>';
echo '    </form>';
echo '  </div>';
echo '</div>';

                }
            } else {
                echo "<tr><td colspan='6'>No products found</td></tr>";
            }
            ?>
            </tbody>
        </table>

      
    </div>
</div>

 <!-- Add Product Modal -->
 <div id="addProductModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('addProductModal').style.display='none'">&times;</span>
            <h2>Ajouter un produit</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <label for="name">Nom du produit:</label>
                <input type="text" id="name" name="name" required>

                <label for="details">Details:</label>
                <textarea id="details" name="details" required></textarea>

                <label for="price">Prix:</label>
                <input type="number" id="price" name="price" required>
                <label for="quantity">Quantité</label>
                <input type="number" name="quantity" min="0" required>
<label for="flower_type">Type de fleur</label>
<select name="flower_type" id="flower_type" required>
    <option value="fresh">Fraîche</option>
    <option value="dried">Séchée</option>
</select>

                <label for="image">Image:</label>
                <input type="file" id="image" name="image" accept="image/png, image/jpg, image/jpeg, image/gif" required>

                <button type="submit" name="add_product">Ajouter le produit</button>
            </form>
        </div>
    </div>

<script>
    // Get all modals
    var modals = document.querySelectorAll('.modal');

    // Function to open a specific modal
    function openModal(modalId) {
        var modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'block';
        }
    }

    // Function to close a specific modal
    function closeModal(modalId) {
        var modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
        }
    }

    // Add event listeners to all close buttons
    var closeButtons = document.querySelectorAll('.close');
    closeButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var modal = button.closest('.modal');
            if (modal) {
                modal.style.display = 'none';
            }
        });
    });

    // Close modal if clicked outside the modal-content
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
