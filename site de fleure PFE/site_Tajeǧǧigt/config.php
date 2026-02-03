<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Paramètres de connexion
$host = 'localhost';
$user = 'root';
$pass = 'sabrina';
$dbname = 'site_fleur';

// Établir la connexion
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Vérifier la connexion avec des messages détaillés
if (!$conn) {
    $error_code = mysqli_connect_errno();
    $error_message = mysqli_connect_error();
    
    $detailed_error = "Erreur MySQL ($error_code): ";
    
    switch ($error_code) {
        case 1045:
            $detailed_error .= "Accès refusé - Vérifiez le nom d'utilisateur et le mot de passe";
            break;
        case 1049:
            $detailed_error .= "Base de données '$dbname' inconnue";
            break;
        case 2002:
            $detailed_error .= "Serveur MySQL introuvable - Vérifiez si MySQL est démarré";
            break;
        default:
            $detailed_error .= $error_message;
    }
    
    die($detailed_error);
}

// Définir l'encodage
mysqli_set_charset($conn, 'utf8mb4');

// Vérifier que les tables existent
$required_tables = ['users', 'products', 'cart', 'wishlist'];
foreach ($required_tables as $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($result) == 0) {
        die("Table manquante: $table - Vérifiez votre structure de base de données");
    }
}


?>