<?php
@include 'config.php';

// Modify the database name
$db_name = 'site_fleur';

$conn = mysqli_connect('localhost', 'root', 'sabrina', $db_name) or die('connection failed');



// Function to fetch orders from the database
function getOrders($conn)
{
    $orders = array();
    $sql = "SELECT orders.id AS order_id,
                   orders.user_id,
                   orders.name AS order_name,
                   orders.number AS order_number,
                   orders.email AS order_email,
                   orders.method AS payment_method,
                   orders.address AS order_address,
                   orders.total_products,
                   orders.total_price,
                   orders.placed_on,
                   orders.delivery_status,
                   orders.payment_status,
                   orders.card_last_four,
                   orders.card_brand,
                   orders.card_expiry,
                   users.name AS user_name
            FROM orders
            LEFT JOIN users ON orders.user_id = users.id
            ORDER BY orders.placed_on DESC";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $orders[] = $row;
        }
    } else {
        echo "Error fetching orders: " . mysqli_error($conn);
    }

    return $orders;
}

// Function to update order status
function updateOrderStatus($conn, $order_id, $field, $new_status)
{
    $order_id = mysqli_real_escape_string($conn, $order_id);
    $field = mysqli_real_escape_string($conn, $field);
    $new_status = mysqli_real_escape_string($conn, $new_status);

    $sql = "UPDATE orders SET $field = '$new_status' WHERE id = '$order_id'";
    $result = mysqli_query($conn, $sql);

    return $result;
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_order_status'])) {
        $order_id = $_POST['order_id'];
        $new_status = $_POST['order_status'];

        if (updateOrderStatus($conn, $order_id, 'delivery_status', $new_status)) {
            echo "<script>alert('Statut de livraison mis à jour avec succès!');</script>";
        } else {
            echo "<script>alert('Erreur lors de la mise à jour du statut!');</script>";
        }
    }
    
    if (isset($_POST['update_payment_status'])) {
        $order_id = $_POST['order_id'];
        $new_status = $_POST['payment_status'];

        if (updateOrderStatus($conn, $order_id, 'payment_status', $new_status)) {
            echo "<script>alert('Statut de paiement mis à jour avec succès!');</script>";
        } else {
            echo "<script>alert('Erreur lors de la mise à jour du statut de paiement!');</script>";
        }
    }
}

// Fetch orders
$orders = getOrders($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes et Paiements</title>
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
            overflow-x: auto;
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
            border-color:  rgb(255, 69, 193);
            outline: none;
            box-shadow: 0 0 8px rgba(219, 52, 135, 0.2);
        }

        /* Table Styles */
        .orders-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
            margin-top: 20px;
        }

        .orders-table thead th {
            background-color:  rgb(255, 69, 193);
            color: #fff;
            padding: 15px 20px;
            text-align: left;
            border-bottom: 2px solid  rgb(255, 69, 193);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .orders-table tbody tr {
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .orders-table tbody tr:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .orders-table tbody td {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .status-form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-form select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            transition: border-color 0.3s ease;
            min-width: 120px;
        }

        .status-form select:focus {
            border-color:  rgb(255, 69, 193);
            outline: none;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.2);
        }

        .status-form button {
            background-color:  rgb(255, 69, 193);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            white-space: nowrap;
        }

        .status-form button:hover {
            background-color: rgb(255, 69, 193);
            transform: scale(1.02);
        }

        /* Payment card styles */
        .payment-card {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-icon {
            width: 30px;
            height: 20px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        
        

        /* Status badges */
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pending {
            background-color: #f39c12;
            color: white;
        }

        .status-processing {
            background-color: #3498db;
            color: white;
        }

        .status-completed {
            background-color: #2ecc71;
            color: white;
        }

        .status-failed {
            background-color: #e74c3c;
            color: white;
        }

        .status-refunded {
            background-color: #9b59b6;
            color: white;
        }

        .status-shipped {
            background-color: #1abc9c;
            color: white;
        }

        .status-delivered {
            background-color: #27ae60;
            color: white;
        }

        .status-cancelled {
            background-color: #7f8c8d;
            color: white;
        }

        /* Responsive table */
        @media (max-width: 1200px) {
            .orders-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Panneau d'administration</h2>
        <a href="dashboard.php">Tableau de bord</a>
        <a href="admin_order.php" class="active">Commandes</a>
        <a href="admin_product.php">Produits</a>
        <a href="admin_client.php">Clients</a>
        <a href="#">Messages</a>
        <a href="#">Produits personalisés</a>
        <a href="logout.php" style="background-color: #e74c3c; color: #fff; margin-top: auto;">Déconnexion</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Gestion des Commandes et Paiements</h2>
        
        <table class="orders-table">
            <thead>
            <tr>
        
                <th>Client</th>
                <th>Montant</th>
                <th>Date</th>
                <th>Méthode de Paiement</th>
                <th>Statut Paiement</th>
                <th>Statut Livraison</th>
         
            </tr>
            </thead>
            <tbody>
            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="8">Aucune commande trouvée.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        
                        <td>
                            <?php echo htmlspecialchars($order['user_name']); ?><br>
                            <small><?php echo htmlspecialchars($order['order_email']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($order['total_price']); ?> Da</td>
                        <td><?php echo htmlspecialchars($order['placed_on']); ?></td>
                        <td>
                            <?php if($order['payment_method'] == 'credit card' && !empty($order['card_brand'])): ?>
                                <div class="payment-card">
                                    <div class="card-icon <?php echo htmlspecialchars($order['card_brand']); ?>"></div>
                                    <span>**** <?php echo htmlspecialchars($order['card_last_four']); ?></span>
                                    <small><?php echo htmlspecialchars($order['card_expiry']); ?></small>
                                </div>
                            <?php else: ?>
                                <?php echo htmlspecialchars($order['payment_method']); ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="post" class="status-form">
                                <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['order_id']); ?>">
                                <select name="payment_status">
                                    <option value="pending" <?php echo ($order['payment_status'] == 'pending') ? 'selected' : ''; ?>>En attente</option>
                                    <option value="processing" <?php echo ($order['payment_status'] == 'processing') ? 'selected' : ''; ?>>En traitement</option>
                                    <option value="completed" <?php echo ($order['payment_status'] == 'completed') ? 'selected' : ''; ?>>Complété</option>
                                    <option value="failed" <?php echo ($order['payment_status'] == 'failed') ? 'selected' : ''; ?>>Échoué</option>
                                    <option value="refunded" <?php echo ($order['payment_status'] == 'refunded') ? 'selected' : ''; ?>>Remboursé</option>
                                </select>
                                <button type="submit" name="update_payment_status">Mettre à jour</button>
                            </form>
                        </td>
                        <td>
                            <form method="post" class="status-form">
                                <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['order_id']); ?>">
                                <select name="order_status">
                                    <option value="Pending" <?php echo ($order['delivery_status'] == 'Pending') ? 'selected' : ''; ?>>En attente</option>
                                    <option value="Processing" <?php echo ($order['delivery_status'] == 'Processing') ? 'selected' : ''; ?>>En préparation</option>
                                    <option value="Shipped" <?php echo ($order['delivery_status'] == 'Shipped') ? 'selected' : ''; ?>>Expédié</option>
                                    <option value="Delivered" <?php echo ($order['delivery_status'] == 'Delivered') ? 'selected' : ''; ?>>Livré</option>
                                    <option value="Cancelled" <?php echo ($order['delivery_status'] == 'Cancelled') ? 'selected' : ''; ?>>Annulé</option>
                                </select>
                                <button type="submit" name="update_order_status">Mettre à jour</button>
                            </form>
                        </td>
                        <td>
                            
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Confirmation avant de changer le statut
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        if(!confirm('Êtes-vous sûr de vouloir modifier ce statut ?')) {
            e.preventDefault();
        }
    });
});
</script>

</body>
</html>

<?php
mysqli_close($conn);
?>