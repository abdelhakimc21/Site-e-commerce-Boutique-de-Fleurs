<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisir une photo de profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Choisissez votre photo de profil</h2>
        <form action="update_profile_picture.php" method="POST">
            <div class="profile-pictures">
                <!-- Option 1 -->
                <label>
                    <input type="radio" name="profile_picture" value="https://i.pinimg.com/736x/0b/97/6f/0b976f0a7aa1aa43870e1812eee5a55d.jpg">
                    <img src="https://i.pinimg.com/736x/0b/97/6f/0b976f0a7aa1aa43870e1812eee5a55d.jpg" alt="Profile 1">
                </label>
                <!-- Option 2 -->
                <label>
                    <input type="radio" name="profile_picture" value="https://i.pinimg.com/736x/8c/6d/db/8c6ddb5fe6600fcc4b183cb2ee228eb7.jpg">
                    <img src="https://i.pinimg.com/736x/8c/6d/db/8c6ddb5fe6600fcc4b183cb2ee228eb7.jpg" alt="Profile 2">
                </label>
                
               
            </div>
            <button type="submit" class="btn">Enregistrer</button>
        </form>
    </div>
</body>
<style>
    .container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    text-align: center;
}

.profile-pictures {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-bottom: 20px;
}

.profile-pictures label {
    cursor: pointer;
}

.profile-pictures img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid transparent;
    transition: border-color 0.3s ease;
}

.profile-pictures input[type="radio"]:checked + img {
    border-color: #e84393;
}


</style>
</html>