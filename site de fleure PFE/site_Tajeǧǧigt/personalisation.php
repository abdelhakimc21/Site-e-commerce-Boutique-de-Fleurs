<?php
session_start();

// personnalisation.php

@include 'config.php';

// Connexion PDO
$host = 'localhost';
$dbname = 'site_fleur';
$user = 'root';
$pass = 'sabrina';

$message = '';
$showForm = true;
$showContactForm = false;

// Types et prix
$flowers = [
    'Rose' => 300,
    'Tulipe' => 350,
    'Lys' => 400,
    'Orchidée' => 450,
    'Gerbera' => 320
];
$packagings = [
    'Papier kraft' => 100,
    'Boîte cadeau' => 250,
    'Cellophane' => 80
];
$chocolates = [
    'Kinder' => 200,
    'Ferrero' => 350,
    'Côte d\'Or' => 300,
    'Milka' => 250,
    'Bounty' => 220
];
$gifts = [];
foreach ($chocolates as $name => $price) {
    $gifts[$name] = $price;
}
$gifts['Peluches'] = 500;
$gifts['Carte'] = 100;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur connexion BDD : ' . $e->getMessage());
}

// Traitement du formulaire principal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bouquet_step'])) {
    // Stocker les infos dans la session pour le 2e formulaire
    $_SESSION['bouquet'] = [
        'flowerType' => $_POST['flowerType'] ?? [],
        'flowerQty' => $_POST['flowerQty'] ?? [],
        'packaging' => $_POST['packaging'] ?? '',
        'gift' => $_POST['gift'] ?? '',
        'messageType' => $_POST['messageType'] ?? '',
        'messageContent' => $_POST['messageContent'] ?? ''
    ];
    $showForm = false;
    $showContactForm = true;
}

// Traitement du formulaire contact + enregistrement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_step'])) {
    $nom = trim($_POST['nom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');

    if (!$nom || !$telephone) {
        $message = "Veuillez renseigner votre nom et numéro de téléphone.";
        $showForm = false;
        $showContactForm = true;
    } else {
        // Récupération des données du bouquet
        $data = $_SESSION['bouquet'] ?? [];
        $flowerTypes = $data['flowerType'] ?? [];
        $flowerQtys = $data['flowerQty'] ?? [];
        $packaging = $data['packaging'] ?? '';
        $gift = $data['gift'] ?? '';
        $messageType = $data['messageType'] ?? '';
        $messageContent = $data['messageContent'] ?? '';

        // Calcul du prix total
        $totalPrice = 0;
        for ($i = 0; $i < count($flowerTypes); $i++) {
            $flower = $flowerTypes[$i];
            $qty = (int)$flowerQtys[$i];
            if (isset($flowers[$flower]) && $qty > 0) {
                $totalPrice += $flowers[$flower] * $qty;
            }
        }
        $totalPrice += $packagings[$packaging] ?? 0;
        $totalPrice += $gifts[$gift] ?? 0;

        try {
            $pdo->beginTransaction();

            // Insertion dans personalisation (user_id = NULL, on stocke nom/tel dans message_content)
            $stmt = $pdo->prepare("INSERT INTO personalisation 
                (user_id, packaging_type, gift_type, message_type, message_content, price_total, creation_date) 
                VALUES (NULL, ?, ?, ?, ?, ?, NOW())");
            $fullMessage = "Nom: $nom\nTéléphone: $telephone\n" . $messageContent;
            $stmt->execute([$packaging, $gift, $messageType, $fullMessage, $totalPrice]);
            $personalisationId = $pdo->lastInsertId();

            // Insertion des fleurs
            $stmtFlower = $pdo->prepare("INSERT INTO personalisation_flowers (personalisation_id, flower_type, quantity, unit_price) VALUES (?, ?, ?, ?)");
            for ($i = 0; $i < count($flowerTypes); $i++) {
                $flower = $flowerTypes[$i];
                $qty = (int)$flowerQtys[$i];
                $unitPrice = $flowers[$flower] ?? 0;
                if ($qty > 0 && $unitPrice > 0) {
                    $stmtFlower->execute([$personalisationId, $flower, $qty, $unitPrice]);
                }
            }

            $pdo->commit();
        
            $message = "Votre bouquet personnalisé est enregistré ! Attendez une confirmation par téléphone.";

            // Pour afficher la composition florale, récupère aussi les fleurs commandées
            $flowerDetails = [];
            for ($i = 0; $i < count($flowerTypes); $i++) {
                $flower = $flowerTypes[$i];
                $qty = (int)$flowerQtys[$i];
                if ($qty > 0) {
                    $flowerDetails[] = "$flower x $qty";
                }
            }


        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "Erreur lors de l'enregistrement : " . $e->getMessage();
            $showForm = false;
            $showContactForm = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Personnalisation Bouquet</title>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <!-- font awesome cdn link  -->
  

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">
  <style>
   main{
     margin-top: 15px;
     margin-left: 20%;
     margin-right:20%;
     margin-bottom: 15px;
   }
    h1 {
      text-align: center;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    select, input[type="number"], textarea, input[type="text"], input[type="tel"] {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      box-sizing: border-box;
    }
    .flower-row {
      display: flex;
      gap: 10px;
      margin-top: 5px;
      align-items: center;
    }
    .flower-row select, .flower-row input {
      flex: 1;
    }
    button {
      margin-top: 15px;
      padding: 10px 20px;
      background-color:rgb(255, 69, 193);
      border: none;
      color: white;
      cursor: pointer;
      border-radius: 4px;
    }
    button:hover {
      background-color:rgb(219, 52, 177);
    }
    #price {
      margin-top: 20px;
      font-size: 1.3em;
      font-weight: bold;
      text-align: center;
    }
    .message {
      margin: 15px 0;
      padding: 10px;
      border-radius: 4px;
      background-color: #e0ffe0;
      color: #006600;
      font-weight: bold;
      text-align: center;
    }
    .error {
      background-color: #ffe0e0;
      color: #990000;
    }

    /* Ajout pour entourer les formulaires d'un carré */
    form#customBouquetForm, form[method="POST"] {
      border: 2px solid #ff45c1;
      padding: 20px;
      border-radius: 8px;
      background-color: #fff;
      box-shadow: 0 0 10px rgba(255, 69, 193, 0.2);
      margin-top: 20px;
    }
  </style>
</head>
<body>
    <?php @include 'header.php'; ?>
<main>

  <h1>Personnalisez votre bouquet</h1>
  
  <?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <?php if ($showForm): ?>
  <form id="customBouquetForm" method="POST" action="">
    <input type="hidden" name="bouquet_step" value="1">
    <div id="flowersContainer">
      <label>Choisissez vos fleurs et quantités :</label>
      <div class="flower-row">
        <select class="flower-select" name="flowerType[]" required>
          <option value="" data-price="0">-- Sélectionnez une fleur --</option>
          <?php foreach ($flowers as $f=>$p): ?>
            <option value="<?= $f ?>" data-price="<?= $p ?>"><?= $f ?> - <?= $p ?> DA</option>
          <?php endforeach; ?>
        </select>
        <input type="number" class="flower-qty" name="flowerQty[]" min="1" value="1" required />
        <button type="button" class="removeFlowerBtn" title="Supprimer cette fleur" style="display:none;">✖</button>
      </div>
    </div>
    <button type="button" id="addFlowerBtn">Ajouter une fleur</button>

    <label for="packaging">Type d'emballage :</label>
    <select id="packaging" name="packaging" required>
      <option value="" data-price="0">-- Choisissez un emballage --</option>
      <?php foreach ($packagings as $p=>$prix): ?>
        <option value="<?= $p ?>" data-price="<?= $prix ?>"><?= $p ?> - <?= $prix ?> DA</option>
      <?php endforeach; ?>
    </select>

    <label for="gift">Type de cadeau :</label>
    <select id="gift" name="gift" required>
      <option value="" data-price="0">-- Choisissez un cadeau --</option>
      <?php foreach ($gifts as $g=>$prix): ?>
        <option value="<?= $g ?>" data-price="<?= $prix ?>"><?= $g ?> - <?= $prix ?> DA</option>
      <?php endforeach; ?>
    </select>

    <label for="messageType">Type de message :</label>
    <select id="messageType" name="messageType" required>
      <option value="">-- Choisissez un type de message --</option>
      <option value="Classique">Classique</option>
      <option value="Romantique">Romantique</option>
      <option value="Anniversaire">Anniversaire</option>
      <option value="Personnalisé">Personnalisé</option>
    </select>

    <label for="messageContent">Message à écrire :</label>
    <textarea id="messageContent" name="messageContent" rows="3" placeholder="Votre message ici..."></textarea>

    <div id="price">Prix total : 0 DA</div>

    <button type="submit">Commander</button>
  </form>
  <?php endif; ?>

  <?php if ($showContactForm): ?>
    <form method="POST" action="">
      <input type="hidden" name="contact_step" value="1">
      <label for="nom">Votre nom :</label>
      <input type="text" name="nom" id="nom" required>
      <label for="telephone">Numéro de téléphone :</label>
      <input type="tel" name="telephone" id="telephone" required pattern="[0-9]{8,15}">
      <button type="submit">Valider ma commande</button>
    </form>
  <?php endif; ?>
   

  <script>
    // JS pour le calcul du prix
    function calculatePrice() {
      let total = 0;
      document.querySelectorAll('.flower-row').forEach(row => {
        const select = row.querySelector('.flower-select');
        const qtyInput = row.querySelector('.flower-qty');
        const price = parseFloat(select.selectedOptions[0].dataset.price) || 0;
        const qty = parseInt(qtyInput.value) || 0;
        total += price * qty;
      });
      const packagingSelect = document.getElementById('packaging');
      total += parseFloat(packagingSelect.selectedOptions[0].dataset.price) || 0;
      const giftSelect = document.getElementById('gift');
      total += parseFloat(giftSelect.selectedOptions[0].dataset.price) || 0;
      document.getElementById('price').textContent = 'Prix total : ' + total.toFixed(0) + ' DA';
    }

    document.getElementById('addFlowerBtn').addEventListener('click', () => {
      const container = document.getElementById('flowersContainer');
      const newRow = document.createElement('div');
      newRow.classList.add('flower-row');
      let options = `<option value="" data-price="0">-- Sélectionnez une fleur --</option>`;
      <?php foreach ($flowers as $f=>$p): ?>
        options += `<option value="<?= $f ?>" data-price="<?= $p ?>"><?= $f ?> - <?= $p ?> DA</option>`;
      <?php endforeach; ?>
      newRow.innerHTML = `
        <select class="flower-select" name="flowerType[]" required>
          ${options}
        </select>
        <input type="number" class="flower-qty" name="flowerQty[]" min="1" value="1" required />
        <button type="button" class="removeFlowerBtn" title="Supprimer cette fleur">✖</button>
      `;
      container.appendChild(newRow);
      updateRemoveButtons();
      newRow.querySelector('.flower-select').addEventListener('change', calculatePrice);
      newRow.querySelector('.flower-qty').addEventListener('input', calculatePrice);
      newRow.querySelector('.removeFlowerBtn').addEventListener('click', (e) => {
        e.target.parentElement.remove();
        updateRemoveButtons();
        calculatePrice();
      });
      calculatePrice();
    });

    function updateRemoveButtons() {
      const removeButtons = document.querySelectorAll('.removeFlowerBtn');
      removeButtons.forEach((btn, index) => {
        btn.style.display = (index === 0 && removeButtons.length === 1) ? 'none' : 'inline-block';
      });
    }

    document.querySelectorAll('.flower-select').forEach(el => el.addEventListener('change', calculatePrice));
    document.querySelectorAll('.flower-qty').forEach(el => el.addEventListener('input', calculatePrice));
    document.getElementById('packaging').addEventListener('change', calculatePrice);
    document.getElementById('gift').addEventListener('change', calculatePrice);

    updateRemoveButtons();
    calculatePrice();
  </script>
</main>
<?php  @include 'footer.php'; ?>
</body>
</html>
