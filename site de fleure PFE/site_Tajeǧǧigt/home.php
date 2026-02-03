<?php

@include 'config.php';




if(isset($_POST['add_to_wishlist'])){

   $product_id = $_POST['product_id'];
   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   
   $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

   $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

   if(mysqli_num_rows($check_wishlist_numbers) > 0){
       $message[] = 'already added to wishlist';
   }elseif(mysqli_num_rows($check_cart_numbers) > 0){
       $message[] = 'already added to cart';
   }else{
       mysqli_query($conn, "INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_image')") or die('query failed');
       $message[] = 'product added to wishlist';
   }

}

if(isset($_POST['add_to_cart'])){

   $product_id = $_POST['product_id'];
   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = $_POST['product_quantity'];

   $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

   if(mysqli_num_rows($check_cart_numbers) > 0){
       $message[] = 'already added to cart';
   }else{

       $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

       if(mysqli_num_rows($check_wishlist_numbers) > 0){
           mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
       }

       mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
       $message[] = 'product added to cart';
   }

}

$best_products = mysqli_query($conn, "SELECT * FROM `products` LIMIT 6") or die('Erreur SQL : ' . mysqli_error($conn));

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Tajeǧǧigt-Acceuil</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php @include 'header.php'; ?>
<div style="background-color:#e84393; color: white; padding: 5px 0; font-size: 1.5rem;">
    <marquee behavior="scroll" direction="left" scrollamount="7" >
    🌸 Célébrez la Fête des Mères avec nous ! Profitez d'une réduction exceptionnelle de 20 % sur tous nos bouquets. Offre valable du 1er mai au 31 mai 2025. Faites plaisir à la reine de votre cœur avec des fleurs fraîches et élégantes ! 🌸
    </marquee>
</div>
<section class="home" id="home">
<img src="home-bg.png" alt="Fond de la section home" class="home-bg"> 

   <div class="content">
      <h3 style="color: #e84393;">Tajeǧǧigt</h3><h3>La fleur de Kabylie à votre porte</h3>
      <p>Offrez des fleurs fraîches et personnalisées, livrées avec soin à votre porte.</p>
     
     <span> <a href="shop.php" class="btn">Découvrez nos bouquets</a>   <span>  <a href="personalisation.php" class="btn">Personaliser votre bouquet</a></span></span>
    
   </div>

</section>
<?php @include 'home.html'; ?>





<section class="products" style="margin-top:40px;">
    <div class="heading">
        <h2>Nos Meilleurs Produits</h2>
    </div>
    <div class="box-container">
        <?php
        if (mysqli_num_rows($best_products) > 0) {
            while ($product = mysqli_fetch_assoc($best_products)) {
                ?>
                <form action="" method="POST" class="box">
                    <a href="view_page.php?pid=<?= $product['id'] ?>" class="fas fa-eye"></a>
                    
                    <img src="<?= $product['image'] ?>" alt="" class="image">
                    <div class="name"><?= $product['name'] ?></div>
                   
                    <input type="hidden" name="product_name" value="<?= $product['name'] ?>">
                    
                    <input type="hidden" name="product_image" value="<?= $product['image'] ?>">
                    
                </form>
                <?php
            }
        } else {
            echo '<p class="empty">Aucun produit trouvé !</p>';
        }
        ?>
    </div>
    <div style="text-align:center;margin-top:20px;">
        <a href="shop.php" class="btn" style="padding:12px 32px;font-size:1.1rem;">Voir plus</a>
    </div>
</section>

<section>
    <a href="shop.phpc:\Users\hp\Downloads\checkout.php c:\Users\hp\Downloads\admin_order.php"><img src="image copy.png" alt="" style="width: 85%; display: block; margin-left:120px;"></a>
</section>



<?php @include 'about.php'; ?>
<?php @include 'chatbot.html'; ?>
<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>