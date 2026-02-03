<?php
session_start();
@include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

if (isset($_POST['profile_picture'])) {
    $user_id = $_SESSION['user_id'];
    $profile_picture = $_POST['profile_picture'];

    // Mettre à jour la photo de profil dans la base de données
    $sql = "UPDATE users SET profile_picture = '$profile_picture' WHERE id = '$user_id'";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['profile_picture'] = $profile_picture; // Mettre à jour la session
        header('location: home.php'); // Rediriger vers la page de profil
    } else {
        echo "Erreur : " . mysqli_error($conn);
    }
}
?>