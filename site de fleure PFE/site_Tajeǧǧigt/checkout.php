<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};

// Fonction pour valider une carte de crédit (Luhn Algorithm)
function validateCard($cardNumber) {
    $cardNumber = preg_replace('/\D/', '', $cardNumber);
    $numberLength = strlen($cardNumber);
    $parity = $numberLength % 2;
    $total = 0;
    
    for ($i = 0; $i < $numberLength; $i++) {
        $digit = $cardNumber[$i];
        if ($i % 2 == $parity) {
            $digit *= 2;
            if ($digit > 9) {
                $digit -= 9;
            }
        }
        $total += $digit;
    }
    
    return ($total % 10 == 0);
}

// Fonction pour détecter le type de carte
function detectCardType($cardNumber) {
    $cardNumber = preg_replace('/\D/', '', $cardNumber);
    
    $cardTypes = [
        'visa' => '/^4[0-9]{12}(?:[0-9]{3})?$/',
        'mastercard' => '/^5[1-5][0-9]{14}$/',
        'amex' => '/^3[47][0-9]{13}$/',
        'discover' => '/^6(?:011|5[0-9]{2})[0-9]{12}$/'
    ];
    
    foreach ($cardTypes as $type => $pattern) {
        if (preg_match($pattern, $cardNumber)) {
            return $type;
        }
    }
    
    return 'unknown';
}

if(isset($_POST['order'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $address = mysqli_real_escape_string($conn,  $_POST['flat']  .$_POST['city']);
    $placed_on = date('d-M-Y');
    
    // Informations de paiement par carte
    $card_number = isset($_POST['card_number']) ? preg_replace('/\D/', '', $_POST['card_number']) : '';
    $card_expiry = isset($_POST['card_expiry']) ? $_POST['card_expiry'] : '';
    $card_cvv = isset($_POST['card_cvv']) ? $_POST['card_cvv'] : '';
    $card_name = isset($_POST['card_name']) ? mysqli_real_escape_string($conn, $_POST['card_name']) : '';
    
    $cart_total = 0;
    $cart_products = array();
    
    $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
    if(mysqli_num_rows($cart_query) > 0){
        while($cart_item = mysqli_fetch_assoc($cart_query)){
            $cart_products[] = $cart_item['name'].' ('.$cart_item['quantity'].') ';
            $sub_total = ($cart_item['price'] * $cart_item['quantity']);
            $cart_total += $sub_total;
        }
    }
    
    $total_products = implode(', ',$cart_products);
    
    if($cart_total == 0){
        $message[] = 'Votre carte est vide!';
    } else {
        // Vérification du paiement par carte
        if($method == 'credit card') {
            // Validation des champs de carte
            if(empty($card_number) || empty($card_expiry) || empty($card_cvv) || empty($card_name)) {
                $message[] = 'SVP introduisez tous les details de la carte!';
            } elseif(!validateCard($card_number)) {
                $message[] = 'Numéro de carte invalide!';
            } elseif(!preg_match('/^\d{3,4}$/', $card_cvv)) {
                $message[] = 'Code CVV invalide!';
            } elseif(!preg_match('/^(0[1-9]|1[0-2])\/?([0-9]{2})$/', $card_expiry)) {
                $message[] = 'Format de la date incorrect ! utilisez MM/YY';
            } else {
                // Traitement du paiement (simulation)
                $expiry = explode('/', $card_expiry);
                $exp_month = trim($expiry[0]);
                $exp_year = trim($expiry[1]);
                
                // Vérification de la date d'expiration
                $current_year = date('y');
                $current_month = date('m');
                
                if($exp_year < $current_year || ($exp_year == $current_year && $exp_month < $current_month)) {
                    $message[] = 'Carte expiré!';
                } else {
                    // Simulation de traitement de paiement réussi
                    $payment_success = true; // Dans la réalité, vous utiliseriez une API de paiement ici
                    
                    if($payment_success) {
                        $card_last_four = substr($card_number, -4);
                        $card_brand = detectCardType($card_number);
                        
                        // Insertion de la commande
                        mysqli_query($conn, "INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price, placed_on, payment_status, card_last_four, card_expiry, card_brand) VALUES('$user_id', '$name', '$number', '$email', '$method', '$address', '$total_products', '$cart_total', '$placed_on', 'completed', '$card_last_four', '$card_expiry', '$card_brand')") or die('query failed');
                        $order_id = mysqli_insert_id($conn);
                        
                        // Enregistrement de la transaction
                        $transaction_id = 'TXN'.time().rand(1000,9999);
                        mysqli_query($conn, "INSERT INTO `transactions`(order_id, transaction_id, amount, currency, status, payment_method, card_details) VALUES('$order_id', '$transaction_id', '$cart_total', 'USD', 'completed', 'credit_card', '{\"last_four\":\"$card_last_four\",\"brand\":\"$card_brand\",\"expiry\":\"$card_expiry\"}')") or die('query failed');
                        
                        // Vider le panier
                        mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'")  or die('Erreur SQL : ' .mysqli_error($conn));
;
                        
                        $message[] = 'Paiement réussi ! Commande effectué.';
                    } else {
                        $message[] = 'Echec de paiement. SVP essayé ulteriérement.';
                    }
                }
            }
        } else {
    // Supposons que $placed_on = '23-May-2025';
$date = DateTime::createFromFormat('d-M-Y', $placed_on);
$placed_on_mysql = $date->format('Y-m-d');


if ($date === false) {
    die('Erreur : format de date invalide');
}

$placed_on_mysql = $date->format('Y-m-d'); // format compatible MySQL

// Ensuite dans la requête
$query = "INSERT INTO `orders` (user_id, name, number, email, method, address, total_products, total_price, placed_on, payment_status, card_last_four, card_expiry, card_brand) VALUES ('$user_id', '$name', '$number', '$email', '$method', '$address', '$total_products',' $cart_total', '$placed_on_mysql', 'en attente', NULL, NULL, NULL)";

$result = mysqli_query($conn, $query);

if (!$result) {
    die('Erreur SQL : ' . mysqli_error($conn));
}

   mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'")  or die('Erreur SQL : ' . mysqli_error($conn));
;
    $message[] = 'Commande effectuée avec succès!';
}

}
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>checkout</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">
   <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        .slide-in {
            animation: slideIn 0.5s ease-in-out;
        }

        .btn {
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .btn:hover {
            background-color: var(--pink);
            transform: scale(1.05);
        }

        .inputBox input, .inputBox select {
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .inputBox input:focus, .inputBox select:focus {
            border-color: var(--pink);
            box-shadow: 0 0 8px rgba(255, 99, 71, 0.5);
        }

        .grand-total {
            font-size: 2rem;
            color: var(--pink);
            animation: fadeIn 1s ease-in-out;
        }

        .confirmation-message {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            animation: fadeIn 0.5s ease-in-out;
            z-index: 1000;
            display: none;
        }

        .confirmation-message.show {
            display: block;
        }

        .confirmation-message h2 {
            margin-bottom: 10px;
        }

        .confirmation-message p {
            font-size: 1.2rem;
        }

        /* Styles spécifiques pour le paiement par carte */
        .credit-card-form {
            display: none;
            margin-top: 20px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
            border: 1px solid #ddd;
            animation: fadeIn 0.5s ease-in-out;
        }

        .credit-card-form.active {
            display: block;
        }

        .card-icons {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .card-icon {
            width: 120px;
            height:75px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            cursor: pointer;
  transition: border-color 0.2s, box-shadow 0.2s;
            
        }
        .card-icon.selected {
  border-color:rgb(255, 0, 221);
  box-shadow: 0 0 0 3pxrgba(28, 5, 31, 0.2);
}

        .card-icon.visa {
            
            background-image: url('data:image/jpeg;base64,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');
        }

       
        .card-icon.discover {
            background-image: url('data:image/jpeg;base64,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');
        }

        .card-icon.active {
            opacity: 1;
        }

        .card-number-group, .card-expiry-cvv-group {
            display: flex;
            gap: 15px;
        }

        .card-number-group {
            margin-bottom: 15px;
        }

        .card-expiry-cvv-group > div {
            flex: 1;
        }

        .card-input {
            position: relative;
        }

        .card-input i {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .card-input.valid i {
            color: #4CAF50;
        }

        .card-input.invalid i {
            color: #F44336;
        }
        .credit-card-form {
  background: #fafafa;
  padding: 32px 24px;
  border-radius: 16px;
  max-width: 1200px;
  margin: 30px auto;
  font-family: 'Segoe UI', Arial, sans-serif;
}




/* Formulaire */
#payment-form {
  display: flex;
  flex-direction: column;
 
}

label {
  font-size: 2.0rem;
  color: #222;
 
  margin-bottom: 2px;
  margin-right: 6px;
}

input[type="text"] {
  font-size: 1.3rem;
  padding: 14px 18px;
  border: 1.5px solid #ececec;
  border-radius: 8px;
  background: #f6f6f6;
  width: 420px;
  margin-bottom: 14px;
  transition: border-color 0.2s, background 0.2s;
  outline: none;
  display: inline-block;
}

input[type="text"]:focus {
  border-color: #1976d2;
  background: #fff;
}


label,input[type="text"] {
  vertical-align: middle;
}

 label {
  display: inline-block;
  min-width: 220px;
}

 input[type="text"] {
  display: inline-block;
}

/* Pour la ligne Date d'expiration + Code de sécurité */
.flex {
  display: flex;
  gap: 40px;
  margin-top: 18px;
}

.card-input {
  flex: 1;
  display: flex;
  flex-direction: column;
}

.card-input input {
  width: 100%;
}

/* Pour la couleur du placeholder */
input::placeholder {
  color: #bdbdbd;
  opacity: 1;
}

    </style>
</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>Paiement</h3>
    <p> <a href="index.php">index</a> / Paiement </p>
</section>

<section class="display-order">
    <?php
        $grand_total = 0;
        $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
        if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
            $total_price = ($fetch_cart['price'] * $fetch_cart['quantity']);
            $grand_total += $total_price;
    ?>    
    <p> <?php echo $fetch_cart['name'] ?> <span>(<?php echo $fetch_cart['price'].'Da'.'('.' x '.$fetch_cart['quantity'] .')' ?>)</span> </p>
    <?php
        }
        }else{
            echo '<p class="empty">your cart is empty</p>';
        }
    ?>
    <div class="grand-total">Prix total: <span><?php echo $grand_total; ?>Da</span></div>
</section>

<section class="checkout">
    <form action="" method="POST" id="payment-form">
        <h3>Formulaire de paiement</h3>

        <div class="flex">
            <div class="inputBox">
                <span>Votre nom :</span>
                <input type="text" name="name" placeholder="nom " required>
            </div>
            <div class="inputBox">
                <span>Numéro de téléphone :</span>
                <input type="number" name="number" min="0" maxlength="10" placeholder="0555 xx xx xx " required >
            </div>
            <div class="inputBox">
                <span>Votre Email :</span>
                <input type="email" name="email" placeholder="123@gmail.com" required>
            </div>
            <div class="inputBox">
                <span>méthode de paiement:</span>
                <select name="method" id="payment-method" required>
                    <option value="cash on delivery">Paiement a la livraison</option>
                    <option value="credit card">Carte credit</option>
                   
                </select>
            </div>
            <div class="inputBox">
                <span>Adresse :</span>
                <input type="text" name="flat" placeholder="centre ville" required>
            </div>
            
            <div class="inputBox">
                <span>Wilaya :</span>
                <input type="text" name="city" placeholder="Tizi Ouzou" required>
            </div>
          
           
            
        </div>

        <!-- Formulaire de paiement par carte -->
        <div class="credit-card-form" id="credit-card-form">
            <div class="card-icons">
                <div class="card-icon visa" id="visa-icon"></div>
                <div class="card-icon discover" id="discover-icon"></div>
            </div>

            <form id="payment-form">
  <div>
    <label for="card-name">Titulaire de la carte :</label>
    <input type="text" id="card-name" name="card_name" placeholder="Nom|prénom sur la carte" >
  </div>
  <div>
    <label for="card-number">Numéro de carte :</label>
    <input type="text" id="card-number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" >
  </div>
  



<div class="flex">
    <div class="inputBox card-input" id="card-expiry-group">
        <span>Date d'expiration (MM/AA) :</span>
        <input type="text" name="card_expiry" id="card-expiry" placeholder="MM/AA" maxlength="5" >
        <i class="far fa-calendar-alt"></i>
    </div>
    <div class="inputBox card-input" id="card-cvv-group">
        <span>Code (CVV) :</span>
        <input type="text" name="card_cvv" id="card-cvv" placeholder="123" maxlength="4" >
        <i class="fas fa-lock"></i>
    </div>
</div>
        </div>

        <input type="submit" name="order" value="Commander" class="btn" id="submit-btn">
    </form>
</section>

<div class="confirmation-message" id="confirmation-message">
    <h2>paiement en cours...</h2>
    <p>SVP patientez quelques secondes.</p>
    <div class="loader"></div>
</div>

<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethod = document.getElementById('payment-method');
    const creditCardForm = document.getElementById('credit-card-form');
    const cardNumber = document.getElementById('card-number');
    const cardExpiry = document.getElementById('card-expiry');
    const cardCvv = document.getElementById('card-cvv');
    const cardName = document.getElementById('card-name');
    const paymentForm = document.getElementById('payment-form');
    const submitBtn = document.getElementById('submit-btn');
    const confirmationMessage = document.getElementById('confirmation-message');
    
    // Afficher/masquer le formulaire de carte en fonction de la méthode de paiement
    paymentMethod.addEventListener('change', function() {
        if(this.value === 'credit card') {
            creditCardForm.classList.add('active');
        } else {
            creditCardForm.classList.remove('active');
        }
    });
    
    // Formatage du numéro de carte (ajout d'espaces tous les 4 chiffres)
    cardNumber.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
        let matches = value.match(/\d{4,16}/g);
        let match = matches && matches[0] || '';
        let parts = [];
        
        for(let i=0, len=match.length; i<len; i+=4) {
            parts.push(match.substring(i, i+4));
        }
        
        if(parts.length) {
            e.target.value = parts.join(' ');
        } else {
            e.target.value = value;
        }
        
        // Détection du type de carte et mise à jour des icônes
        detectCardType(e.target.value.replace(/\s/g, ''));
    });
    
    // Formatage de la date d'expiration (MM/YY)
    cardExpiry.addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^0-9]/g, '');
        
        if(value.length > 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        
        e.target.value = value;
        validateExpiry(value);
    });
    
    // Validation du CVV
    cardCvv.addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^0-9]/g, '');
        e.target.value = value;
        validateCvv(value);
    });
    
    // Validation du formulaire avant soumission
    paymentForm.addEventListener('submit', function(e) {
        if(paymentMethod.value === 'credit card') {
            if(!validateCardForm()) {
                e.preventDefault();
                alert('Please correct the errors in your credit card information.');
            } else {
                // Afficher le message de confirmation
                confirmationMessage.classList.add('show');
                submitBtn.disabled = true;
            }
        }
    });
    
    // Fonction pour détecter le type de carte
    function detectCardType(cardNumber) {
        // Réinitialiser toutes les icônes
        document.querySelectorAll('.card-icon').forEach(icon => {
            icon.classList.remove('active');
        });
        
        // Détection du type de carte
        let cardType = 'unknown';
        
        if(/^4/.test(cardNumber)) {
            cardType = 'visa';
        } else if(/^5[1-5]/.test(cardNumber)) {
            cardType = 'mastercard';
        } else if(/^3[47]/.test(cardNumber)) {
            cardType = 'amex';
        } else if(/^6(?:011|5)/.test(cardNumber)) {
            cardType = 'discover';
        }
        
        // Activer l'icône correspondante
        if(cardType !== 'unknown') {
            document.getElementById(cardType + '-icon').classList.add('active');
        }
        
        return cardType;
    }
    
    // Fonction pour valider la date d'expiration
    function validateExpiry(expiry) {
        const group = document.getElementById('card-expiry-group');
        if(/^(0[1-9]|1[0-2])\/?([0-9]{2})$/.test(expiry)) {
            group.classList.add('valid');
            group.classList.remove('invalid');
            return true;
        } else {
            group.classList.remove('valid');
            if(expiry.length > 0) {
                group.classList.add('invalid');
            } else {
                group.classList.remove('invalid');
            }
            return false;
        }
    }
    
    // Fonction pour valider le CVV
    function validateCvv(cvv) {
        const group = document.getElementById('card-cvv-group');
        if(/^\d{3,4}$/.test(cvv)) {
            group.classList.add('valid');
            group.classList.remove('invalid');
            return true;
        } else {
            group.classList.remove('valid');
            if(cvv.length > 0) {
                group.classList.add('invalid');
            } else {
                group.classList.remove('invalid');
            }
            return false;
        }
    }
    
    // Fonction pour valider le formulaire de carte
    function validateCardForm() {
        const cardNumberValid = cardNumber.value.replace(/\s/g, '').length >= 13;
        const expiryValid = validateExpiry(cardExpiry.value);
        const cvvValid = validateCvv(cardCvv.value);
        const nameValid = cardName.value.trim().length > 0;
        
        if(cardNumberValid) {
            document.getElementById('card-number-group').classList.add('valid');
            document.getElementById('card-number-group').classList.remove('invalid');
        } else {
            document.getElementById('card-number-group').classList.remove('valid');
            document.getElementById('card-number-group').classList.add('invalid');
        }
        
        if(nameValid) {
            document.getElementById('card-name').parentElement.classList.add('valid');
            document.getElementById('card-name').parentElement.classList.remove('invalid');
        } else {
            document.getElementById('card-name').parentElement.classList.remove('valid');
            document.getElementById('card-name').parentElement.classList.add('invalid');
        }
        
        return cardNumberValid && expiryValid && cvvValid && nameValid;
    }
 
  



});
</script>

</body>
</html>