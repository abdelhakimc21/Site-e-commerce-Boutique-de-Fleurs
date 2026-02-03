<?php
@include 'config.php';

if (isset($_POST['send'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $select_message = mysqli_query($conn, "SELECT * FROM `messages` WHERE name = '$name' AND email = '$email' AND number = '$number' AND message = '$msg'") or die('query failed');

    if (mysqli_num_rows($select_message) > 0) {
        $message[] = 'Message sent already!';
    } else {
        mysqli_query($conn, "INSERT INTO `messages`(user_id, name, email, number, message) VALUES('$user_id', '$name', '$email', '$number', '$msg')") or die('query failed');
        $message[] = 'Message sent successfully!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez nous</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

    <!-- Custom CSS -->
    <style>
        /* General Styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .heading {
            text-align: center;
            padding: 20px;
            background-color: #333;
            color: #fff;
        }

        .heading h3 {
            margin: 0;
            font-size: 3.5rem;
        }

        .heading p {
            margin: 5px 0 0;
            font-size: 1.2rem;
        }

        .heading p a {
            color: #fff;
            text-decoration: none;
        }

        .heading p a:hover {
            text-decoration: underline;
        }

        /* Centrer le texte avant le formulaire */
#contact {
    text-align: center;
    margin: 40px auto ;
    font-size: 1.5rem;
    max-width: 700px;
    line-height: 1.4;
}

/* Pour que la section contact garde son style */
.contact {
    display: flex;
    justify-content: center;
    align-items: flex-start; /* alignement en haut pour laisser place à la carte */

    gap: 40px; /* espace entre formulaire et carte */
}

/* Limiter la largeur du formulaire */
.contact form {
    max-width: 500px;
    flex: 1;
}


        /* Contact Form Styles */
        .contact {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
        }

        .contact form {
        
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            animation: fadeIn 1s ease-in-out;
        }

        .contact form h3 {
            font-size: 2rem;
            margin-bottom: 20px;
            color:#e84393;
            text-align: center;
        }

        .contact form .box {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .contact form .box:focus {
            border-color:#e84393;
            outline: none;
        }

        .contact form textarea {
            resize: vertical;
            height: 150px;
        }

        .contact form .btn {
            display: block;
            width: 100%;
            padding: 12px;
            background-color:#e84393;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .contact form .btn:hover {
            background-color: #e84393;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }



    </style>
</head>

<body>
    <?php  @include 'header.php'; ?>
   
    <!-- Heading Section -->
    <section class="heading">
        <h3>Contactez nous</h3>
        <p><a href="home.php">Acceuil</a>/Contact</p>
    </section>
    <h1 id="contact">Vous avez une question, une suggestion ou besoin d’assistance ?<br>
     N’hésitez pas à nous contacter, notre équipe vous répondra dans les plus brefs délais</h1>
 
 <?php
    if (isset($message)) {
        foreach ($message as $msg) {
            echo '<div class="message ' . (strpos($msg, 'successfully') !== false ? 'success' : 'error') . '">' . $msg . '</div>';
        }
    }
    ?>
  
     >
    <section class="contact">
        

        <form action="" method="POST">
            <h3>Envoyez nous un message!</h3>
            <input type="text" name="name" placeholder="Entrer votre nom" class="box" required>
            <input type="email" name="email" placeholder="Enterer votre email" class="box" required>
            <input type="number" name="number" placeholder="Enterer votre numéto de tééephone" class="box" required>
            <textarea name="message" class="box" placeholder="Enterer votre message" required cols="30" rows="10"></textarea>
            <input type="submit" value="Envoyer" name="send" class="btn">
        </form>
       
    </section>

   
 <?php  @include 'footer.php'; ?>
   
    <!-- Custom JavaScript -->
    <script>
        // Add fade-in animation to the form on page load
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('.contact form');
            form.style.opacity = '0';
            form.style.transform = 'translateY(20px)';
            setTimeout(() => {
                form.style.opacity = '1';
                form.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>

</html>