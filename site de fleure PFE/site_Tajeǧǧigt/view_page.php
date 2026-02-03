<?php

@include 'config.php';
session_start();

if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];
} else {
    // L'utilisateur n'est pas connecté, vous pouvez rediriger ou afficher un message
    die('Vous devez être connecté pour ajouter un produit au panier.');
}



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
        $message[] = 'C e produit se trouve déja dans le panier';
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
        $message[] = 'Ce produit se trouve déja dans le panier';
    }else{
        $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        if(mysqli_num_rows($check_wishlist_numbers) > 0){
            mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        }
        mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
        $message[] = 'produit ajouté au panier';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Quick View</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <!-- Font Awesome for icons (optional) -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom Admin CSS File Link -->
    <link rel="stylesheet" href="css/style.css">
   <style>
     
      .quick-view-container {
         max-width: 1100px;
         margin: 40px auto;
         background: #fff;
         border-radius: 14px;
         box-shadow: 0 8px 32px rgba(0,0,0,0.07);
         display: flex;
         overflow: hidden;
      }
      .quick-view-image-section {
         background: #f8f8f8;
         flex: 1.1;
         display: flex;
         align-items: center;
         justify-content: center;
         min-width: 380px;
         min-height: 480px;
         padding: 30px 0;
      }
      .quick-view-image-section img {
         width: 320px;
         height: 320px;
         object-fit: contain;
         border-radius: 10px;
         box-shadow: 0 2px 8px rgba(0,0,0,0.04);
      }
      .quick-view-details-section {
         flex: 1.5;
         padding: 48px 48px 40px 48px;
         display: flex;
         flex-direction: column;
         justify-content: center;
      }
      .brand-logo {
         font-size: 1.1rem;
         font-weight: bold;
         letter-spacing: 0.18em;
         color: #222;
         text-align: left;
         margin-bottom: 8px;
      }
      .product-title {
         font-size: 2.2rem;
         font-weight: 700;
         margin-bottom: 12px;
         color: #222;
      }
      .product-price {
         font-size: 1.7rem;
         color:rgb(255, 69, 193);
         margin-bottom: 20px;
         font-weight: 500;
      }
      .product-description {
         font-size: 1.08rem;
         color: #666;
         margin-bottom: 28px;
         line-height: 1.6;
         max-width: 480px;
      }
      .color-selector-label {
         font-size: 1rem;
         color: #444;
         margin-bottom: 7px;
         font-weight: 500;
         letter-spacing: 0.03em;
      }
      .color-selector {
         display: flex;
         gap: 12px;
         margin-bottom: 24px;
      }
      .color-dot {
         width: 22px;
         height: 22px;
         border-radius: 50%;
         border: 2px solid #bbb;
         cursor: pointer;
         transition: border 0.2s;
         display: inline-block;
      }
      .color-dot.selected,
      .color-dot:hover {
         border: 2.5px solidrgb(255, 69, 193);
      }
      .color-brown { background: #b87d4b; }
      .color-black { background: #222; }
      .color-white { background: #f4f4f4; }
      .quantity-row {
         display: flex;
         align-items: center;
         gap: 16px;
         margin-bottom: 24px;
      }
      .quantity-label {
         font-size: 1rem;
         color: #444;
         font-weight: 500;
      }
      .quantity-input {
         width: 60px;
         padding: 7px 10px;
         font-size: 1rem;
         border: 1.5px solid #ddd;
         border-radius: 5px;
         text-align: center;
      }
      .add-to-cart-btn {
         background:rgb(255, 69, 193);
         color: #fff;
         border: none;
         border-radius: 7px;
         font-size: 1.1rem;
         font-weight: 600;
         padding: 15px 0;
         width: 100%;
         margin-bottom: 18px;
         cursor: pointer;
         transition: background 0.18s, transform 0.18s;
         letter-spacing: 0.05em;
      }
      .add-to-cart-btn:hover {
         background:rgb(255, 69, 193);
         transform: scale(1.03);
      }
      .wishlist-btn {
         background: #fff;
         color: rgb(255, 69, 193);
         border: 1.5px solid rgb(255, 69, 193);
         border-radius: 7px;
         font-size: 1.1rem;
         font-weight: 600;
         padding: 13px 0;
         width: 100%;
         margin-bottom: 10px;
         cursor: pointer;
         transition: background 0.18s, color 0.18s, transform 0.18s;
         letter-spacing: 0.05em;
      }
      .wishlist-btn:hover {
         background:rgb(253, 227, 243);
         color: rgb(255, 69, 193);
         transform: scale(1.03);
      }
      .share-row {
         display: flex;
         align-items: center;
         gap: 8px;
         margin-top: 8px;
      }
      .share-label {
         font-size: 0.98rem;
         color: #888;
      }
      .share-icon {
         color: #bbb;
         font-size: 1.1rem;
         margin-left: 4px;
         transition: color 0.2s;
      }
      .share-icon:hover {
         color: rgb(255, 69, 193);
      }
      @media (max-width: 900px) {
         .quick-view-container {
            flex-direction: column;
            max-width: 99vw;
         }
         .quick-view-image-section {
            min-width: 100%;
            min-height: 220px;
            padding: 18px 0;
         }
         .quick-view-details-section {
            padding: 30px 18px 24px 18px;
         }
      }
   </style>
</head>
<body>
<?php @include 'header.php'; ?>

<div class="quick-view-container">
   <!-- IMAGE SECTION -->
   <div class="quick-view-image-section">
      <?php
      if(isset($_GET['pid'])){
         $pid = $_GET['pid'];
         $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$pid'") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            $fetch_products = mysqli_fetch_assoc($select_products);
            echo '<img src="'.$fetch_products['image'].'" alt="'.$fetch_products['name'].'">';
         } else {
            echo '<p style="color:#888; font-size:1.2rem;">No product details available!</p>';
         }
      }
      ?>
   </div>
   <!-- DETAILS SECTION -->
   <div class="quick-view-details-section">
      <?php
      if(isset($fetch_products)){
      ?>
         <div class="brand-logo">Tajeǧǧigt</div>
         <div class="product-title"><?php echo $fetch_products['name']; ?></div>
         <div class="product-price"><?php echo $fetch_products['price']; ?> Da</div>
         <div class="product-description"><?php echo $fetch_products['details']; ?></div>
         
        
         <form action="" method="POST">
            <div class="quantity-row">
               <span class="quantity-label">Quantité</span>
               <input type="number" name="product_quantity" class="quantity-input" value="1" min="1">
            </div>
            <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
            <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
            <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">Ajouter au panier</button>
            
         </form>
       
      <?php
      }
      ?>
   </div>
</div>

<?php @include 'footer.php'; ?>
</body>
</html>
