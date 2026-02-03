<?php
// Démarrage de la session
session_start();

// Vérification de l'accès administrateur
$admin_id = $_SESSION['admin_id'] ?? null;
if (!$admin_id) {
    header('location:login.php');
    exit();
}

// Modification du nom de la base de données
$db_name = 'site_fleur';

// Connexion à la base de données (si pas déjà connecté)
if (!isset($conn)) {
    $conn = mysqli_connect('localhost', 'root', 'sabrina', $db_name) or die('connection failed');
}

// Function to execute a query and handle errors
function executeQuery($conn, $query) {
    $result = mysqli_query($conn, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }
    return $result;
}

// Function to count the number of products
function getProductCount($conn)
{
    $sql = "SELECT COUNT(*) AS product_count FROM products";
    $result = executeQuery($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['product_count'];
}

// Function to count the number of orders
function getOrderCount($conn)
{
    $sql = "SELECT COUNT(*) AS order_count FROM orders";
    $result = executeQuery($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['order_count'];
}

// Function to count the number of users (customers)
function getUserCount($conn)
{
    $sql = "SELECT COUNT(*) AS user_count FROM users";
    $result = executeQuery($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['user_count'];
}

// Function to count the number of messages
function getMessageCount($conn)
{
    $sql = "SELECT COUNT(*) AS message_count FROM messages";
    $result = executeQuery($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['message_count'];
}

// Function to count the number of reviews
function getReviewCount($conn)
{
    $sql = "SELECT COUNT(*) AS review_count FROM reviews";
    $result = executeQuery($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['review_count'];
}

// Function to count the number of personalized products
function getPersonalizedProductCount($conn)
{
    $sql = "SELECT COUNT(*) AS personalisation_count FROM personalisation";
    $result = executeQuery($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['personalisation_count'];
}

// Get the counts
$product_count = getProductCount($conn);
$order_count = getOrderCount($conn);
$user_count = getUserCount($conn);
$message_count = getMessageCount($conn);
$review_count = getReviewCount($conn);
$personalized_product_count = getPersonalizedProductCount($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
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

        .main-content {
            flex: 1;
            padding: 30px;
        }

        .dashboard-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            padding: 20px;
            width: 250px;
            text-align: center;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            font-size: 24px;
            color:  rgb(255, 69, 193);
            margin: 0;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Panneau d'administration</h2>
        <a href="dashboard.php" class="active">Tableau de bord</a>
        <a href="admin_order.php">Commandes</a>
        <a href="admin_product.php">Produits</a>
        <a href="admin_client.php">Utilisateurs</a>
        <a href="admin_message.php">Messages</a>
        <a href="admin_avis.php">Avis</a>
        <a href="admin_personaliser.php">Produits personnalisés</a>
        <a href="logout.php" style="background-color: #e74c3c; color: #fff; margin-top: auto;">Déconnexion</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Tableau de bord</h2>

        <div class="dashboard-cards">
            <div class="card">
                <h3>Total Produits</h3>
                <p><?php echo $product_count; ?></p>
            </div>
            <div class="card">
                <h3>Total Commandes</h3>
                <p><?php echo $order_count; ?></p>
            </div>
            <div class="card">
                <h3>Total Utilisateurs</h3>
                <p><?php echo $user_count; ?></p>
            </div>
            <div class="card">
                <h3>Messages Reçus</h3>
                <p><?php echo $message_count; ?></p>
            </div>
            <div class="card">
                <h3>Avis Envoyés</h3>
                <p><?php echo $review_count; ?></p>
            </div>
            <div class="card">
                <h3>Produits personnalisés</h3>
                <p><?php echo $personalized_product_count; ?></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>

<?php
mysqli_close($conn);
?>
