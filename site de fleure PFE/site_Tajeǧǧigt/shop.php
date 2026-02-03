<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
    header('location:login.php');
}

// Déterminer si on affiche les fleurs fraîches ou séchées
$flower_type = isset($_GET['flower_type']) ? $_GET['flower_type'] : 'fresh';
$table_name = ($flower_type == 'dried') ? 'dried_flowers' : 'fresh_flowers';
$page_title = ($flower_type == 'dried') ? 'Fleurs Séchées' : 'Fleurs Fraîches';

if(isset($_POST['add_to_cart'])){
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];
    $product_category = ($flower_type == 'dried') ? 'dried' : 'fresh';

    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    if(mysqli_num_rows($check_cart_numbers) > 0){
        $message[] = 'already added to cart';
    }else{
     mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')");
    }
    
}


// Filtrage des produits
$occasion = isset($_GET['occasion']) ? $_GET['occasion'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';
$color = isset($_GET['color']) ? $_GET['color'] : '';
$price = isset($_GET['price']) ? $_GET['price'] : '';
$query = "SELECT * FROM `products` WHERE flower_type = '$flower_type'";




if (!empty($occasion)) {
    $query .= " AND occasion = '$occasion'";
}
if (!empty($type)) {
    $query .= " AND type = '$type'";
}
if (!empty($color)) {
    $query .= " AND color = '$color'";
}
if (!empty($price)) {
    list($min_price, $max_price) = explode('-', $price);
    $query .= " AND price BETWEEN $min_price AND $max_price";
}

$select_products = mysqli_query($conn, $query) or die('Erreur SQL : ' . mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tazeǧǧigt-boutique</title>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom Admin CSS File Link -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Custom CSS -->
    <style>
        /* Conteneur principal */
        .main-container {
            display: flex;
            flex-direction: row;
           
        }

        /* Filtrage Section */
        .filters {
            width: 250px;
            margin-left: 90px;
             margin-top: 50px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 20px;
            border-radius: 8px;
            position: sticky;
            top: 80px;
            height: fit-content;
        }

        .filters h3 {
            font-size: 20px;
            margin-bottom: 20px;
            color: #333;
        }

        .filters .filter-group {
            margin-bottom: 20px;
        }

        .filters .filter-group label {
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
            color: #666;
        }

        .filters select,
        .filters button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .filters button {
            background-color: #e84393;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .filters button:hover {
            background-color: #d6336c;
        }

        /* Products Section */
        .products {
            flex: 1;
            padding: 20px;
        }

        .products .heading {
            text-align: center;
            margin-bottom: 20px;
        }

        .products .box-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .products .box {
            width: calc(25% - 20px);
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .products .box img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .products .box .name {
            font-size: 1rem;
            margin: 10px 0;
            color: #333;
        }

        .products .box .price {
            font-size: 1.2rem;
            color: #e84393;
            margin-bottom: 10px;
        }

        .products .box .qty {
            width: 100%;
            padding: 5px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .products .box .btn,
        .products .box .option-btn {
            width: 100%;
            padding: 10px;
            margin-bottom: 5px;
            border: none;
            border-radius: 5px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .products .box .btn {
            background-color: #e84393;
            color: #fff;
        }

        .products .box .btn:hover {
            background-color: #d6336c;
        }

        .products .box .option-btn {
            background-color: #333;
            color: #fff;
        }

        .products .box .option-btn:hover {
            background-color: #555;
        }
        .products {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 15px;
}

.products .heading h2 {
    font-size: 2.4rem;
    font-weight: 700;
    color: #222;
    margin-bottom: 24px;
    text-align: center;
    letter-spacing: 0.05em;
}

.box-container {
    display: flex;
    flex-wrap: wrap;
    gap: 28px;
    justify-content: center;
}

.box {
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 6px 24px rgba(44, 62, 80, 0.08);
    width: 260px;
    padding: 22px 18px 18px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}

.box:hover {
    box-shadow: 0 12px 32px rgba(44, 62, 80, 0.16);
    transform: translateY(-6px) scale(1.03);
}

.box .price {
    font-size: 1.15rem;
    color: #7e8ca5;
    font-weight: 600;
    margin-bottom: 12px;
}

.box .image {
    width: 100px;
    height: 100px;
    object-fit: contain;
    border-radius: 12px;
    background: #f8f8f8;
    margin-bottom: 14px;
}

.box .name {
    font-size: 1.07rem;
    font-weight: 600;
    color: #444;
    margin-bottom: 12px;
    min-height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.box .qty {
    width: 60px;
    padding: 7px 10px;
    font-size: 1rem;
    border: 1.5px solid #ddd;
    border-radius: 6px;
    margin-bottom: 14px;
    text-align: center;
}

.box .btn {
    width: 100%;
    padding: 12px 0;
    border: none;
    border-radius: 12px;
    background: #e4eaff;
    color: #5b6fa8;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s ease, color 0.3s ease;
    letter-spacing: 0.03em;
}

.box .btn:hover {
    background: #7e8ca5;
    color: #fff;
}

.box .fas.fa-eye {
    position: absolute;
    top: 18px;
    right: 18px;
    color: #bfc8e7;
    font-size: 1.1rem;
    transition: color 0.3s ease;
    text-decoration: none;
}

.box .fas.fa-eye:hover {
    color: #7e8ca5;
}

.empty {
    font-size: 1.3rem;
    color: #999;
    text-align: center;
    margin-top: 40px;
}

        /* Ajout pour la navigation entre types de fleurs */
        .flower-type-nav {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        a{
            color:black;
        }
        .flower-type-btn {
            padding: 10px 20px;
            margin: 0 10px;
            background: #f8f8f8;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .flower-type-btn.active {
            background: #e84393;
            color: white;
        }
.main-container {
    display: flex;
    flex-direction: row;
    gap: 20px;
}

.filters {
    width: 250px;
    position: sticky;
    top: 80px;
}

.products {
    flex: 1;
}

@media (max-width: 900px) {
    .main-container {
        flex-direction: column;
        padding: 10px;
    }
    .filters {
        width: 100%;
        position: static;
        margin-bottom: 20px;
    }
    .products {
        padding: 0;
    }
    .box {
        width: 100%;
        max-width: 100%;
        margin: 10px 0;
    }
}

@media (max-width: 600px) {
    .filters {
        display: none; /* ou ajouter un bouton pour toggle */
    }
}


@media (max-width: 900px) {
    .box-container {
        justify-content: center;
    }
    .box {
        width: 95vw;
        max-width: 320px;
        margin: 0 auto;
    }
}

    </style>
</head>
<body>

<?php @include 'header.php'; ?>

<!-- Conteneur principal -->
<div class="main-container">

    <!-- Filtrage Section -->
    <div class="filters">
        <h3>Filtrer par :</h3>
        <form action="" method="GET">
            <label for="occasion">Occasion</label>
            <select name="occasion" id="occasion">
                <option value="">Toutes</option>
                <option value="anniversaire" <?php echo ($occasion == 'anniversaire') ? 'selected' : ''; ?>>Anniversaire</option>
                <option value="mariage" <?php echo ($occasion == 'mariage') ? 'selected' : ''; ?>>Mariage</option>
                <option value="fête" <?php echo ($occasion == 'fete') ? 'selected' : ''; ?>>Fête</option>
                <option value="cadeau" <?php echo ($occasion == 'cadeaux') ? 'selected' : ''; ?>>Cadeau</option>
                <option value="naissances" <?php echo ($occasion == 'naissances') ? 'selected' : ''; ?>>Naissances</option>
            </select>

            <label for="type">Type de fleur</label>
            <select name="type" id="type">
                <option value="">Tous</option>
                <option value="rose" <?php echo ($type == 'rose') ? 'selected' : ''; ?>>Rose</option>
                <option value="tulipe" <?php echo ($type == 'tulipe') ? 'selected' : ''; ?>>Tulipe</option>
                <option value="lys" <?php echo ($type == 'lys') ? 'selected' : ''; ?>>Lys</option>
                <option value="pivoine" <?php echo ($type == 'pivoine') ? 'selected' : ''; ?>>Pivoine</option>
                <option value="tournesols" <?php echo ($type == 'tournesols') ? 'selected' : ''; ?>>Tournesols</option>
                <option value="orchidée" <?php echo ($type == 'orchidée') ? 'selected' : ''; ?>>Orchidée</option>
            </select>

            <label for="color">Couleur</label>
            <select name="color" id="color">
                <option value="">Toutes</option>
                <option value="rouge" <?php echo ($color == 'rouge') ? 'selected' : ''; ?>>Rouge</option>
                <option value="blanc" <?php echo ($color == 'blanc') ? 'selected' : ''; ?>>Blanc</option>
                <option value="jaune" <?php echo ($color == 'jaune') ? 'selected' : ''; ?>>Jaune</option>
                <option value="rose" <?php echo ($color == 'rose') ? 'selected' : ''; ?>>Rose</option>
                <option value="violet" <?php echo ($color == 'violet') ? 'selected' : ''; ?>>Violet</option>
            </select>

            <label for="price">Prix</label>
            <select name="price" id="price">
                <option value="1000-2000" <?php echo ($price == '1000-2000') ? 'selected' : ''; ?>>1000-2000 da</option>
                <option value="2000-3000" <?php echo ($price == '2000-3000') ? 'selected' : ''; ?>>2000-3000 da</option>
                <option value="3000-5000" <?php echo ($price == '3000-5000') ? 'selected' : ''; ?>>3000-5000 da</option>
                <option value="5000+" <?php echo ($price == '5000+') ? 'selected' : ''; ?>>Plus de 5000 da</option>
            </select>

            <button type="submit">Filtrer</button>

           
        </form>
        <a href="personalisation.php" class="btn">Personnaliser mon bouquet</a>
    </div>
 <!-- Products Section -->
    <section class="products">
        

        <section class="heading">
            <h3><?php echo $page_title; ?></h3>
        </section>
        <!-- Navigation entre types de fleurs -->
        <div class="flower-type-nav">
            <a href="?flower_type=fresh&occasion=<?php echo $occasion; ?>&type=<?php echo $type; ?>&color=<?php echo $color; ?>&price=<?php echo $price; ?>" class="flower-type-btn <?php echo ($flower_type == 'fresh') ? 'active' : ''; ?>">
                Fleurs Fraîches
            </a>
            <a href="?flower_type=dried&occasion=<?php echo $occasion; ?>&type=<?php echo $type; ?>&color=<?php echo $color; ?>&price=<?php echo $price; ?>" class="flower-type-btn <?php echo ($flower_type == 'dried') ? 'active' : ''; ?>">
                Fleurs Séchées
            </a>
        </div>
        <div class="box-container">
            <?php
            if (mysqli_num_rows($select_products) > 0) {
                while ($fetch_products = mysqli_fetch_assoc($select_products)) {
                    echo '
                    <form action="" method="POST" class="box">
                        <a href="view_page.php?pid=' . $fetch_products['id'] . '&type=' . $flower_type . '" class="fas fa-eye"></a>
                        <div class="price">' . $fetch_products['price'] . 'Da</div>
                        <img src="' . $fetch_products['image'] . '" alt="" class="image">
                        <div class="name">' . $fetch_products['name'] . '</div>

                        <input type="hidden" name="product_id" value="' . $fetch_products['id'] . '">
                        <input type="hidden" name="product_name" value="' . $fetch_products['name'] . '">
                        <input type="hidden" name="product_price" value="' . $fetch_products['price'] . '">
                        <input type="hidden" name="product_image" value="' . $fetch_products['image'] . '">
                        <input type="number" name="product_quantity" value="1" min="0" class="qty">
                        <input type="submit" value="Ajouter au panier" name="add_to_cart" class="btn">
                    </form>';
                }
            } else {
                echo '<p class="empty">Aucun produit trouvé!</p>';
            }
            ?>
        </div>
    </section>

</div>

<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
