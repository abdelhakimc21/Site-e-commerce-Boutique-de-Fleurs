<?php
// Inclusion du fichier de configuration
@include 'config.php';

// Démarrage de la session
session_start();

if (isset($_POST['submit'])) {

    $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
    $email = mysqli_real_escape_string($conn, $filter_email);
    $filter_pass = filter_var($_POST['pass'], FILTER_SANITIZE_STRING);
    $pass = mysqli_real_escape_string($conn, md5($filter_pass));

    $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

    if (mysqli_num_rows($select_users) > 0) {

        $row = mysqli_fetch_assoc($select_users);

        // Vérifie si l'email se termine par "@fleur.com"
        if (strpos($email, '@fleur.com') !== false) {
            // Redirige vers l'espace d'administration
            $_SESSION['admin_name'] = $row['name'];
            $_SESSION['admin_email'] = $row['email'];
            $_SESSION['admin_id'] = $row['id'];
            echo "Connexion administrateur réussie. Redirection vers le tableau de bord...";
            header('location:dashboard.php');
            exit();
        } else {
            // Redirige vers l'espace public
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_id'] = $row['id'];
            echo "Connexion utilisateur réussie. Redirection vers l'espace public...";
            header('location:home.php');
            exit();
        }

    } else {
        $message[] = 'incorrect email or password!';
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<?php
if (isset($message)) {
    foreach ($message as $message) {
        echo '
      <div class="message">
         <span>' . $message . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
    }
}
?>

<section class="form-container">

    <form action="" method="post">
        <h3>Se connecter</h3>
        <input type="email" name="email" class="box" placeholder="Entrez votre email" required>
        <input type="password" name="pass" class="box" placeholder="Entrez votre mot de passe" required>
        <input type="submit" class="btn" name="submit" value="Se connecter">
        <p>Vous n'avez pas de compte? <a href="register.php">S'inscrire</a></p>
    </form>

</section>

</body>
</html>


