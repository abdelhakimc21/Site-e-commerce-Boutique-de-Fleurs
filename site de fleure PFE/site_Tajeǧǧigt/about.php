<?php
@include 'config.php';



// Ajouter un commentaire
if (isset($_POST['add_review'])) {
    $review = mysqli_real_escape_string($conn, $_POST['review']);
    $rating = intval($_POST['rating']);

    if (!empty($review) && $rating > 0) {
        mysqli_query($conn, "INSERT INTO `reviews` (user_id, review, rating) VALUES ('$user_id', '$review', '$rating')") or die('Query failed');
        $message[] = 'Votre commentaire est ajouté avec succès!';
    } else {
        $message[] = 'Veuillez remplir le commentaire et sélectionner une note!';
    }
}

// Récupérer les 6 derniers commentaires
$select_reviews = mysqli_query($conn, "SELECT * FROM `reviews` ORDER BY id DESC LIMIT 3") or die('Query failed');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom Admin CSS File Link -->
    <link rel="stylesheet" href="css/style.css">

  
    <style>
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

        .heading h1 {
            margin: 0;
            font-size: 2.5rem;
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

       .reviews {
    padding: 50px 0 30px 0;
    background: #f8fafd;
}

.reviews .box-container {
    display: flex;
    flex-wrap: wrap;
    gap: 32px;
    justify-content: center;
    align-items: stretch;
    margin: 0 auto;
    max-width: 1200px;
}

.reviews .box {
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 6px 24px rgba(44, 62, 80, 0.10);
    width: 340px;
    min-height: 340px;
    padding: 32px 22px 28px 22px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    position: relative;
    transition: box-shadow 0.2s, transform 0.2s;
    opacity: 0;
    transform: translateY(40px);
    animation: fadeIn 0.8s forwards;
}

.reviews .box img {
    width: 92px;
    height: 92px;
    object-fit: cover;
    border-radius: 50%;
    border: 6px solid #2ec4b6;
    background: #e6f7f4;
    margin-top: -68px;
    margin-bottom: 18px;
    box-shadow: 0 2px 8px rgba(44,62,80,0.06);
}

.reviews .box h3 {
    font-size: 1.18rem;
    font-weight: 700;
    color: #2d6cdf;
    margin: 10px 0 4px 0;
}

.reviews .box p {
    color: #666;
    font-size: 1.01rem;
    margin: 0 0 18px 0;
    min-height: 56px;
}

.reviews .stars {
    margin-bottom: 10px;
}

.reviews .stars i.fas.fa-star,
.reviews .stars i.far.fa-star {
    color: #ffcb05;
    font-size: 1.15rem;
    margin: 0 1px;
}

.reviews .date {
    font-size: 0.98rem;
    color: #aaa;
    margin-top: 2px;
    font-weight: 500;
}

@media (max-width: 1050px) {
    .reviews .box-container {
        gap: 18px;
    }
    .reviews .box {
        width: 90vw;
        max-width: 370px;
    }
}

@media (max-width: 700px) {
    .reviews .box-container {
        flex-direction: column;
        align-items: center;
        gap: 30px;
    }
    .reviews .box {
        width: 98vw;
        min-width: unset;
        max-width: 99vw;
        margin: 0 auto;
    }
}

        /* retour client */
        .add-review {
            padding: 50px 20px;
            background-color: #fff;
            text-align: center;
        }

        .add-review h2 {
            font-size: 4rem;
            color:  rgb(255, 69, 193);
            margin-bottom: 20px;
        }

        .add-review form {
            max-width: 500px;
            margin: 0 auto;
        }

        .add-review textarea {
            width: 100%;
            padding: 10px;
            border: 3px solid #ddd;
            border-radius: 5px;
            font-size: 2rem;
            margin-bottom: 15px;
            resize: vertical;
            height: 150px;
        }

        .add-review input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 3px solid #ddd;
            border-radius: 5px;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .add-review .btn {
            padding: 10px 20px;
            background-color: rgb(255, 69, 193);
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .add-review .btn:hover {
            background-color: rgb(255, 69, 193);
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

        /* Messages */
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            text-align: center;
            font-size: 1rem;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .reviews .box {
                width: calc(50% - 20px); /* 2 boxes per row on smaller screens */
            }
        }

        @media (max-width: 480px) {
            .reviews .box {
                width: 100%; /* 1 box per row on mobile */
            }
        }
    </style>
</head>

<body>
   
    <section class="heading">
        <h3>Retours des clients</h3>
       
    </section>
    <section class="reviews">
      
        <div class="box-container">
            <?php
            if (mysqli_num_rows($select_reviews) > 0) {
                while ($row = mysqli_fetch_assoc($select_reviews)) {
                    echo '
                    <div class="box">
                       
                        <p>' . $row['review'] . '</p>
                        <div class="stars">';
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= $row['rating']) {
                            echo '<i class="fas fa-star"></i>';
                        } else {
                            echo '<i class="far fa-star"></i>';
                        }
                    }
                    echo '
                        </div>
                       
                        <h2><div class="date">' . date('d M Y') . '</div> <!-- Date ajoutée dynamiquement --></h2>
                    </div>';
                }
            } else {
                echo '<p class="message">Pas d avis rajouter!</p>';
            }
            ?>
        </div>
    </section>

    <!-- Add Review Section -->
    <section class="add-review">
        <h2>Aidez-nous à nous améliorer en laissant votre retour sur notre site</h2>
        <form action="" method="POST">
            <textarea name="review" placeholder="Donnez-nous votre avis..." required></textarea>
            <input type="number" name="rating" min="1" max="5" placeholder="Note (1-5)" required>
            <button type="submit" name="add_review" class="btn">Envoyer</button>
        </form>
    </section>
    <script>
        // Animation for review boxes
        document.addEventListener('DOMContentLoaded', function () {
            const boxes = document.querySelectorAll('.reviews .box');
            boxes.forEach((box, index) => {
                setTimeout(() => {
                    box.style.opacity = '1';
                    box.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });
    </script>
</body>

</html>