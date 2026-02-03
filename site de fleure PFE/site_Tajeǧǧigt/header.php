<?php

if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?> 
<?php
session_start();

$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? null; // Récupérer le nom de l'utilisateur depuis la session
?>

<header class="header">

    <div class="flex">

    <a href="home.php" class="logo" style="color:black; display: flex; align-items: center;margin-left: -25px;">
  <span>
    <img src="image.png" width="120px" height="76px" style="vertical-align: middle;">
  </span>
  <span style="color:rgb(0, 0, 0); margin-left: -30px;">Tajeǧǧigt</span>
</a>

        <nav class="navbar">
            <ul>
                <li><a href="home.php">Acceuil</a></li>
                 <li><a href="shop.php">Boutique</a></li>
                 <li><a href="contact.php">contact</a></li>
                <li><a href="login.php">Connexion</a></li>
            </ul>
        </nav>

        <div class="icons">
       
            <div id="menu-btn" class="fas fa-bars"></div>
          
            <div id="user-btn" class="fas fa-user"></div>
          
    
            <?php
                $select_cart_count = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
                $cart_num_rows = mysqli_num_rows($select_cart_count);
            ?>
            <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?php echo $cart_num_rows; ?>)</span></a>
          
           
            
        </div>
        <?php @include 'admin_header.php'; ?>

    </div>

</header>