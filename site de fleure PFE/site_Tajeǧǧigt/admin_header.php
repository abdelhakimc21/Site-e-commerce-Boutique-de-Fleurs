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

<header class="header">

      <div class="account-box">
    <!-- Afficher la photo de profil -->
    <?php if (isset($_SESSION['profile_picture'])) : ?>
        <img src="<?php echo $_SESSION['profile_picture']; ?>" alt="Photo de profil" class="profile-picture">
    <?php else : ?>
        <img src="https://i.pinimg.com/736x/0a/19/15/0a1915c356a181f4e5ffa1043df135ee.jpg" alt="Photo de profil par défaut" class="profile-picture">
    <?php endif; ?>

    <!-- Afficher les informations de l'utilisateur -->
    <p>Utilisateur: <span><?php echo $_SESSION['user_name']; ?></span></p>
    <p>E-mail: <span><?php echo $_SESSION['user_email']; ?></span></p>

    <!-- Lien pour changer la photo de profil -->
    <a href="choose_profile_picture.php" class="btn">Changer la photo de profil</a>

    <!-- Bouton de déconnexion -->
    <a href="logout.php" class="delete-btn">déconnexion</a>
</div>

   </div>
   <style>
      .account-box {
    text-align: center;
    padding: 20px;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.profile-picture {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #e84393;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    transition: background-color 0.3s ease;
    margin-bottom: 10px;
}

.btn:hover {
    background-color: #333;
}

.delete-btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #c0392b;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.delete-btn:hover {
    background-color: #333;
}
   </style>

</header>