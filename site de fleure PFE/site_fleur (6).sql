-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 31 mai 2025 à 16:13
-- Version du serveur : 9.3.0
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `site_fleur`
--

-- --------------------------------------------------------

--
-- Structure de la table `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `pid` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int NOT NULL,
  `quantity` int NOT NULL,
  `image` varchar(2048) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `pid`, `name`, `price`, `quantity`, `image`) VALUES
(129, 14, 16, 'lavendor rose', 13, 0, 'lavendor rose.jpg'),
(130, 14, 18, 'red tulipa', 11, 0, 'red tulipa.jpg'),
(131, 14, 15, 'cottage rose', 15, 0, 'cottage rose.jpg'),
(132, 15, 13, 'pink rose', 10, 0, 'pink roses.jpg'),
(133, 15, 15, 'cottage rose', 15, 0, 'cottage rose.jpg'),
(134, 15, 16, 'lavendor rose', 13, 0, 'lavendor rose.jpg'),
(137, 1, 13, 'pink rose', 12, 0, 'https://www.agitateur-floral.com/2613-medium_default/bouquet-de-roses-roses-longues-tiges.jpg'),
(160, 25, 31, ' Élégance Passionnée', 4000, 1, '84803776d4f9e10293af21a26def04e6.jpg'),
(166, 18, 21, ' Éclat de Lys', 3000, 1, 'https://i.pinimg.com/736x/87/63/83/876383a2faa9abf34a5371bb1147fac4.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `name`, `email`, `number`, `message`) VALUES
(13, 14, 'Anonyme', 'Anonyme@gmail.com', '0987654321', 'Salut'),
(15, 18, 'sabrina', 'sabri@gmail.com', '05441889566', 'bonjour je voudrais faire une commande pour un grand nombre de bouquets');

-- --------------------------------------------------------

--
-- Structure de la table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `total_products` text NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `placed_on` date NOT NULL,
  `payment_status` varchar(20) DEFAULT 'pending',
  `card_last_four` varchar(4) DEFAULT NULL,
  `card_expiry` varchar(7) DEFAULT NULL,
  `card_brand` varchar(20) DEFAULT NULL,
  `delivery_status` varchar(50) NOT NULL DEFAULT 'en attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `number`, `email`, `method`, `address`, `total_products`, `total_price`, `placed_on`, `payment_status`, `card_last_four`, `card_expiry`, `card_brand`, `delivery_status`) VALUES
(1, 18, 'sabrina', '0541991055', 'sabrinachallal8@gmail.com', 'Paiement à la livraison', 'algérieTizi Ouzou', 'Rayon de Soleil (1) , Pétales Enchantés (1) , Fierté Éclatante (1) ', 9500.00, '2025-05-23', 'en attente', NULL, NULL, NULL, 'Shipped'),
(4, 24, 'Ilias', '0659874135', 'ilias@yahoo.com', 'Paiement à la livraison', 'BéjaiaBéjaia', 'Éclat d’Été (1) ', 4600.00, '2025-05-24', 'en attente', NULL, NULL, NULL, 'Processing'),
(5, 25, 'Hakim', '0558712361', 'hakim@gmail.com', 'Paiement à la livraison', 'BoughniTizi Ouzou', 'Douceur Sucrée (1) ', 3500.00, '2025-05-24', 'completed', NULL, NULL, NULL, 'Delivered'),
(6, 18, 'lynda', '0541795328', 'lynda@gmail.com', 'cash on delivery', 'tizi ouzou Tizi ouzou ', 'Fierté Éclatante (1) ,  Rêve Violet (1) , Pureté Champêtre (1) ', 6300.00, '2025-05-26', 'en attente', NULL, NULL, NULL, 'en attente'),
(7, 18, 'sabrina', '0547896325', 'sabrii@gmail.com', 'cash on delivery', 'tizi ouzoutizi ouzou', 'Pétales Enchantés (1) , Roses séchées (1) , Rayon de Soleil (1) ', 10000.00, '2025-05-31', 'en attente', NULL, NULL, NULL, 'en attente'),
(8, 18, 'sabrina', '0547896325', 'sabrii@gmail.com', 'cash on delivery', 'tizi ouzoutizi ouzou', 'Rayon de Soleil (1) ', 4100.00, '2025-05-31', 'en attente', NULL, NULL, NULL, 'en attente');

-- --------------------------------------------------------

--
-- Structure de la table `personalisation`
--

CREATE TABLE `personalisation` (
  `personalisation_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `packaging_type` varchar(50) NOT NULL,
  `gift_type` varchar(50) NOT NULL,
  `message_type` varchar(50) NOT NULL,
  `message_content` text,
  `price_total` decimal(8,2) NOT NULL,
  `creation_date` datetime NOT NULL,
  `nom_client` varchar(100) DEFAULT NULL,
  `telephone_client` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `personalisation`
--

INSERT INTO `personalisation` (`personalisation_id`, `user_id`, `packaging_type`, `gift_type`, `message_type`, `message_content`, `price_total`, `creation_date`, `nom_client`, `telephone_client`) VALUES
(10, NULL, 'Cellophane', 'Ferrero', 'Classique', 'Nom: hakim\r\nTéléphone: 0541788965\r\njoyeux fete des meres !', 1630.00, '2025-05-20 12:25:09', NULL, NULL),
(11, NULL, 'Boîte cadeau', 'Kinder', 'Anniversaire', 'Nom: sabrina\r\nTéléphone: 0541881025\r\nhappy birthday maman!!', 2250.00, '2025-05-20 12:36:09', NULL, NULL),
(12, NULL, 'Papier kraft', 'Milka', 'Classique', 'Nom: ilias\r\nTéléphone: 0541777591\r\nFor the best Mom!', 2200.00, '2025-05-20 12:37:31', NULL, NULL),
(14, NULL, 'Papier kraft', 'Milka', 'Anniversaire', 'Nom: Sabrina\nTéléphone: 0541778965\nJoyeux anniversaire ! ', 2000.00, '2025-05-24 14:56:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `personalisation_flowers`
--

CREATE TABLE `personalisation_flowers` (
  `id` int NOT NULL,
  `personalisation_id` int NOT NULL,
  `flower_type` varchar(50) NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(6,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `personalisation_flowers`
--

INSERT INTO `personalisation_flowers` (`id`, `personalisation_id`, `flower_type`, `quantity`, `unit_price`) VALUES
(1, 10, 'Lys', 3, 400.00),
(2, 11, 'Orchidée', 4, 450.00),
(3, 12, 'Tulipe', 3, 350.00),
(4, 12, 'Lys', 2, 400.00),
(6, 14, 'Rose', 2, 300.00),
(7, 14, 'Tulipe', 3, 350.00);

-- --------------------------------------------------------

--
-- Structure de la table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `details` varchar(500) NOT NULL,
  `price` int NOT NULL,
  `quantity` int NOT NULL,
  `image` varchar(2048) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `occasion` varchar(50) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `flower_type` varchar(255) DEFAULT 'fresh'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `products`
--

INSERT INTO `products` (`id`, `name`, `details`, `price`, `quantity`, `image`, `occasion`, `type`, `color`, `flower_type`) VALUES
(17, 'Rayon de Soleil', 'Le bouquet Rayon de Soleil illumine chaque pièce avec la fraîcheur éclatante des tulipes jaunes, symboles de joie, d’amitié et de prospérité. Leur couleur vive et chaleureuse rappelle la lumière du soleil et insuffle une énergie positive à l’atmosphère. Parfait pour offrir un message d’optimisme et de bienveillance, ce bouquet simple et lumineux apporte une touche de gaieté naturelle, idéale pour égayer un intérieur ou célébrer un moment de bonheur.', 4100, 0, 'https://i.pinimg.com/736x/1c/c0/b0/1cc0b0681355434bfe33984fc417eeee.jpg', 'toutes', 'tulipe', 'jaune', 'fresh'),
(18, 'Pétales Enchantés', 'Le bouquet Pétales Enchantés révèle toute la douceur et la fraîcheur des tulipes roses, fleurs emblématiques du printemps et de la délicatesse. Cette composition légère et raffinée invite à la rêverie avec ses teintes tendres et son élégance naturelle. Parfait pour illuminer un intérieur ou offrir un cadeau plein de charme, ce bouquet incarne la simplicité enchantée et la beauté pure des fleurs de saison.', 3900, 0, 'https://i.pinimg.com/736x/d2/69/ea/d269ea07f44548e0edc323f946b6a237.jpg', 'toutes', 'tulipe', 'rose', 'fresh'),
(19, 'Symphonie Rosée', ' Ce bouquet de roses incarne la beauté intemporelle et la délicatesse des fleurs les plus emblématiques. Chaque rose, soigneusement sélectionnée pour sa fraîcheur et son éclat, compose une harmonie parfaite de couleurs et de textures, évoquant douceur, passion et élégance.', 2400, 0, 'https://i.pinimg.com/736x/d1/94/15/d19415bbbd81978b739bc00c6f0eeda5.jpg', 'cadeau', 'rose', 'rose', 'fresh'),
(20, 'Force Rouge', 'Le bouquet Force Rouge exprime la puissance et l’intensité à travers la beauté éclatante des roses rouges. Symbole de courage, de respect et d’énergie, ce bouquet s’adresse à ceux qui veulent transmettre un message fort, qu’il s’agisse d’encouragement, de reconnaissance ou d’un nouveau départ. Chaque rose, sélectionnée pour sa couleur profonde et sa fraîcheur, incarne la détermination et la vitalité. ', 3100, 0, 'https://i.pinimg.com/736x/ed/1e/1b/ed1e1b42c941be2b7b2a265c76d65a06.jpg', 'toutes', 'rose', 'rouge', 'fresh'),
(21, ' Éclat de Lys', 'Le bouquet Éclat de Lys incarne la pureté et l’élégance intemporelle. Composé de lys blancs majestueux, symbole de pureté, d’innocence et de fidélité, ce bouquet apporte une touche raffinée et lumineuse à votre cérémonie de mariage. Son parfum délicat emplit l’air d’une douce fragrance, sublimant l’atmosphère de votre grand jour. Parfait pour une mariée recherchant un bouquet noble et classique, il s’accorde harmonieusement avec un style chic.', 3000, 0, 'https://i.pinimg.com/736x/87/63/83/876383a2faa9abf34a5371bb1147fac4.jpg', 'Mariage', 'lys', 'blanc', 'fresh'),
(24, 'Bouquet glowy', 'Bouquet de mariage en tulipes blanches avec voile décoratif\r\n\r\nCe bouquet raffiné associe la pureté des tulipes blanches à la délicatesse d’un voile décoratif, créant une composition élégante et lumineuse. Parfaitement équilibré, il apporte une touche de fraîcheur et de sophistication à votre cérémonie. Idéal pour les mariées recherchant un bouquet intemporel, sobre et chic, qui sublimera votre tenue avec finesse.', 4500, 3, '301a28dfdc105baa2fd7e815ac019486.jpg', 'mariage', 'tulipe', 'blanc', 'fresh'),
(25, 'Élégance Pivoine', 'Parfait pour un mariage au style champêtre, chic ou bohème, ce bouquet lumineux incarne la délicatesse et la sophistication, tout en apportant une touche de douceur parfumée à votre journée unique', 3200, 2, 'd652960ecfab2b34d042fe3a5549d6f9.jpg', 'mariage', 'touts', 'blanc', 'fresh'),
(26, 'Soleil d’Or', 'Le bouquet Soleil d’Or est une explosion de lumière et de chaleur, réunissant la douceur des roses jaunes et orangées à la vitalité éclatante des tournesols. Cette composition harmonieuse symbolise la joie, l’énergie et l’optimisme, idéale pour illuminer vos événements ou apporter une touche chaleureuse à votre décoration. ', 5100, 4, 'ca78f44e315af0c4809842b3c135f924.jpg', 'toutes', 'rose', 'jaune', 'fresh'),
(28, ' Rêve Violet', 'Le bouquet Rêve Violet est une composition élégante et poétique qui met à l’honneur la couleur violette, symbole de rêve, de mystère et de spiritualité. Ce bouquet associe des fleurs aux nuances violettes délicates, comme la lavande, le lilas ou la rose mauve, sublimées par un feuillage vert tendre qui apporte fraîcheur et harmonie. ', 2500, 2, 'c45954d8652ba8c5fab2fa6894086f81.jpg', 'toutes', 'tous', 'violet', 'fresh'),
(29, 'Douceur Violette', 'Le bouquet Douceur Violette se compose de fleurs violettes délicates, choisies pour leur élégance naturelle et leur simplicité. Cette composition légère et harmonieuse apporte une touche subtile de couleur et de fraîcheur, parfaite pour  toute occasion où la sobriété et le raffinement sont de mise. Un choix idéal pour celles et ceux qui préfèrent un bouquet épuré, tout en douceur.', 3200, 4, '08cb37c462b616e396164e21945878dc.jpg', 'toutes', 'tous', 'violet', 'fresh'),
(30, 'Passion Éternelle', 'Le bouquet Passion Éternelle célèbre l’intensité et la profondeur des sentiments à travers une composition élégante de roses rouges éclatantes. Symbole universel de l’amour et de la passion, chaque rose est soigneusement sélectionnée pour sa fraîcheur et sa beauté, offrant un bouquet raffiné et intemporel. Parfait pour un mariage ou toute occasion spéciale, ce bouquet exprime avec force et élégance les émotions les plus sincères.', 3000, 5, 'e4b6b8e85b3ad82ae45c9a7e7cad799f.jpg', 'anniversaire', 'rose', 'rouge', 'fresh'),
(31, ' Élégance Passionnée', 'Un mélange vibrant de roses rouges intenses et de lys blancs éclatants. Ce bouquet allie la force du rouge passion à la pureté du blanc, pour un contraste saisissant et équilibré. Parfait pour ceux qui veulent un bouquet à la fois chic et expressif, idéal pour un mariage ou un moment spécial. Une composition simple, mais pleine de caractère.', 4000, 6, '84803776d4f9e10293af21a26def04e6.jpg', 'mariage', 'tous', 'toutes', 'fresh'),
(32, 'Douceur Rosée', 'Un bouquet délicat composé de roses roses aux nuances tendres, symbole de douceur, de gratitude et d’affection. Cette composition raffinée apporte une touche romantique et lumineuse, parfaite pour un mariage ou toute occasion où l’on souhaite exprimer des sentiments sincères avec élégance. Un choix tout en subtilité pour une ambiance chaleureuse et féminine.', 2700, 5, 'f6c78b486849084ea74a60cc5ee5a4d1.jpg', 'cadeaux', 'rose', 'rose', 'fresh'),
(33, 'Dégradé Rosé', 'Le bouquet Dégradé Rosé joue avec les nuances subtiles des roses, du rose pâle au rose foncé, pour créer une harmonie visuelle douce et raffinée. Cette composition en camaïeu apporte profondeur et élégance, tout en conservant une ambiance romantique et chaleureuse. Parfait pour un mariage ou une occasion spéciale, ce bouquet exprime la tendresse et la passion avec délicatesse et style.\r\n\r\n', 3700, 3, '9fbcde9b72b2d10beeb56f9597a0704a.jpg', 'fete', 'rose', 'rose', 'fresh'),
(34, 'Douceur Sucrée', 'Le bouquet Douceur Sucrée est une véritable gourmandise visuelle, composé exclusivement de fleurs aux teintes rosées délicates, évoquant la douceur d’une confiserie raffinée. Entre roses tendres, pivoines veloutées et touches de gypsophile, cette composition légère et aérienne séduit par son charme sucré et sa fraîcheur romantique. Parfait pour apporter une note délicate et féminine à un mariage ou une occasion spéciale, ce bouquet invite à la douceur et à la poésie.', 3500, 5, 'c769a046b2e8a37ab65d3cae6b0a0f0f.jpg', NULL, NULL, 'rose', 'fresh'),
(35, 'Pureté Champêtre', 'Le bouquet Pureté Champêtre célèbre la simplicité et la fraîcheur des marguerites, symboles d’innocence et de naturel. Composé uniquement de marguerites éclatantes, ce bouquet léger et lumineux apporte une touche de gaieté et de spontanéité, parfaite pour un mariage au style champêtre ou une occasion décontractée. Sa douceur naturelle et son charme authentique en font un choix idéal pour celles et ceux qui aiment la beauté simple et sincère des fleurs sauvages.', 2300, 10, '24df801662a4772af00783b420d03ee8.jpg', NULL, NULL, 'blanc', 'fresh'),
(36, 'Fierté Éclatante', 'Le mini bouquet Fierté Éclatante est une composition élégante et joyeuse, pensée spécialement pour célébrer une réussite importante. Compact et raffiné, il associe des fleurs fraîches aux couleurs vives et lumineuses, symboles de succès, d’espoir et de nouveaux départs. Parfait à offrir lors d’une remise de diplôme, ce bouquet exprime toute la fierté et la joie du moment.', 1500, 10, '5e5c2ba8334a8e5d35cc0f07e33c2cfd.jpg', 'cadeaux', NULL, NULL, 'fresh'),
(37, 'Perle de Tendresse', 'Ce bouquet met en lumière la beauté immaculée des roses blanches, symbole d’innocence et de sérénité. Chaque fleur, soigneusement choisie pour sa fraîcheur et sa délicatesse, compose une harmonie lumineuse et apaisante. Idéal pour un mariage ou toute occasion où l’élégance et la simplicité sont à l’honneur, ce bouquet incarne la pureté et la grâce avec subtilité.\r\n\r\n', 3400, 4, '83da1987e18ab22c909ce1bbe5d11869.jpg', 'cadeaux', NULL, 'blanc', 'fresh'),
(38, 'Voile de Douceur', 'Le bouquet Voile de Douceur incarne la délicatesse et la pureté d’un mariage réussi. Composé de fleurs blanches soigneusement sélectionnées, il évoque la douceur d’un voile léger qui enveloppe la mariée d’une aura de grâce et de romantisme. Sa composition raffinée allie élégance et simplicité, sublimant chaque instant de votre journée unique.', 4000, 4, 'b9ea07baa8b159e55151bb416d987639.jpg', 'mariage', NULL, 'blanc', 'fresh'),
(39, 'Blush Élégant', 'Le bouquet Blush Élégant est une ode à la délicatesse et à la féminité, mêlant la grâce des lys roses à la douceur d’autres fleurs aux nuances rosées. Cette composition harmonieuse joue sur les textures et les teintes pour créer un ensemble raffiné et lumineux, parfait pour un mariage ou une occasion spéciale. Chaque fleur est choisie avec soin pour apporter fraîcheur et élégance, sublimée par un feuillage discret qui laisse toute la place à la beauté des couleurs rosées. ', 5000, 2, 'f7038063083cf4dbc15665fae1da5886.jpg', NULL, 'lys', 'rose', 'fresh'),
(40, 'Éclat d’Été', 'Le bouquet Éclat d’Été célèbre la beauté vibrante de la saison estivale avec ses tournesols lumineux associés aux élégantes plumes de pampas. Cette composition allie la chaleur dorée des tournesols à la douceur aérienne des pampas, créant un équilibre parfait entre énergie et légèreté. ', 4600, 4, '8b69817ba1ca396e98c9c91b3ef41fad.jpg', NULL, 'tournesols', 'jaune', 'fresh'),
(41, 'Élégance Incandescente', 'Le bouquet Élégance Incandescente sublime la beauté intense des roses rouges, véritables symboles de passion et de force. Chaque fleur, choisie pour sa couleur profonde et son éclat vibrant, compose une harmonie raffinée qui capte le regard et l’émotion. Ce bouquet exprime avec sobriété et puissance un sentiment fort, idéal pour marquer une occasion spéciale ou simplement offrir une touche d’élégance audacieuse.', 2200, 14, 'd47616bf28e76ced03bf3e63470cfa46.jpg', 'cadeaux', 'rose', 'rouge', 'fresh'),
(42, 'L’Essence Unique ', 'L’Essence Unique met en valeur la beauté singulière d’une fleur choisie avec soin, symbole de simplicité et d’élégance. Cette composition minimaliste célèbre l’importance du détail et la puissance d’un geste délicat. Parfait pour offrir une attention raffinée et personnelle, ce bouquet invite à contempler la grâce naturelle et l’expression pure d’un instant floral.', 1900, 12, '9e3ecc3d259983fcc293abbddf1be050.jpg', NULL, NULL, NULL, 'fresh'),
(43, 'Succès Couronné', 'Le bouquet Succès Couronné célèbre l’aboutissement d’un parcours avec élégance et fierté. Composé de fleurs fraîches aux teintes dynamiques et lumineuses, il est accompagné d’un chapeau de soutenance, symbole fort de réussite académique. Cette composition unique allie la beauté florale à la tradition, offrant un cadeau à la fois symbolique et raffiné.', 4300, 4, 'fa40fe8cac00a2f54698b9ca71c91ecc.jpg', NULL, NULL, NULL, 'fresh'),
(44, '\"Plume de Neige\"', 'Ce bouquet célèbre la simplicité et la beauté intemporelle d’une rose blanche, symbole d’innocence, de paix et de sincérité. Cette composition minimaliste met en lumière l’élégance naturelle de la fleur, parfaite pour exprimer un sentiment pur et authentique. Idéal pour un geste délicat, un hommage ou un moment de douceur, ce bouquet incarne la grâce dans sa forme la plus épurée.', 1400, 15, '76aa47de4c52b47c3288f39b6c3242fd.jpg', NULL, NULL, NULL, 'fresh'),
(45, 'Roses séchées', 'Ce bouquet de roses séchées incarne une délicatesse intemporelle et une élégance naturelle. Chaque rose a été soigneusement séchée dans des conditions optimales afin de conserver sa couleur lumineuse et son parfum subtil.', 2000, 2, '816b8917dbbc4cb0f16f79ab1ecf278a.jpg', NULL, NULL, NULL, 'dried'),
(46, 'Bouquer Hector', 'Rencontrez Hector, notre bouquet signature, un véritable chef-d\'œuvre floral qui incarne l\'essence même de Flowrette. Ce bouquet est une composition harmonieuse de fleurs séchées et stabilisées, créant un spectacle visuel de textures et de couleurs.', 2100, 4, '00fa76644e3c3c3f0af8cfa795ffe57f.jpg', NULL, NULL, NULL, 'dried'),
(48, 'Féerie Rose', '\r\nLe bouquet en fleurs séchées Féerie Rose ajoute une touche colorée et lumineuse à votre intérieur. Les fleurs qui composent ce bouquet délicat sont 100% naturelles.\r\nHauteur du bouquet : 35cm', 1499, 3, '2f91e1cbfa0d7dacf4fd1a6b359340ef.jpg', NULL, NULL, NULL, 'dried'),
(49, 'Bouquet Côme', 'bouquet Côme est une véritable symphonie de teintes naturelles, un assemblage soigneusement choisi de fleurs séchées qui, ensemble, créent une palette de couleurs harmonieuse et apaisante. Ce bouquet est bien plus qu\'une simple composition florale, il est l\'expression d\'une douceur et d\'une pureté qui se dégagent à travers chaque fleur, chaque feuille, chaque tige.', 2500, 4, 'e3c16603239a19429fcfd6edf56f687c.jpg', NULL, NULL, NULL, 'dried');

-- --------------------------------------------------------

--
-- Structure de la table `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `review` text NOT NULL,
  `rating` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `review`, `rating`, `created_at`) VALUES
(2, 17, 'J’ai commandé un bouquet personnalisé pour l’anniversaire de ma mère, et elle a adoré ! Les fleurs étaient fraîches, magnifiques et la livraison a été très rapide. Le site est simple à utiliser, je recommande vivement.”\r\n— LISA', 5, '2025-03-10 12:11:32'),
(3, 17, 'Service impeccable et très professionnel. Le bouquet est arrivé parfaitement emballé, et les fleurs étaient d’une qualité exceptionnelle. J’ai également apprécié la possibilité de personnaliser le message.”\r\n— Karim.', 3, '2025-03-10 12:13:39'),
(5, 17, 'Les bouquets sont magnifiques et durent longtemps. J’ai offert un bouquet à ma compagne, elle a été ravie. Le site est clair, la commande facile, et la livraison rapide. Bravo !”\r\n— Amine.', 4, '2025-03-10 12:15:39'),
(9, 17, '“Un grand merci pour votre réactivité ! J’ai eu un petit souci avec ma commande, mais le service client a été très à l’écoute et a tout réglé rapidement. Les fleurs étaient superbes, je recommande sans hésiter.”\r\n— Lamia.', 4, '2025-03-10 13:15:41'),
(11, 18, 'j\'ai commandé un bouquet de tulipes j\'ai vraiment adorée', 4, '2025-05-22 08:43:39'),
(12, 18, 'J\'ai profité de la superbe promotion pour la fête des mères et je suis ravie de mon achat ! Le bouquet était magnifique, frais et livré rapidement. Un excellent rapport qualité-prix qui a fait plaisir à ma maman. ', 5, '2025-05-24 11:55:02');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` varchar(20) NOT NULL DEFAULT 'user',
  `profile_picture` varchar(2048) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `user_type`, `profile_picture`) VALUES
(18, 'sabrina', 'sabri@gmail.com', '698d51a19d8a121ce581499d7b701668', 'user', 'https://i.pinimg.com/736x/62/aa/2f/62aa2f605b932349808c41c6fadd76b6.jpg'),
(23, 'sabrina', 'sabrina@fleur.com', '698d51a19d8a121ce581499d7b701668', 'admin', 'https://i.pinimg.com/736x/62/aa/2f/62aa2f605b932349808c41c6fadd76b6.jpg'),
(24, 'Ilias', 'ilias@yahoo.com', 'c6f057b86584942e415435ffb1fa93d4', 'user', 'https://i.pinimg.com/736x/6f/a3/6a/6fa36aa2c367da06b2a4c8ae1cf9ee02.jpg'),
(25, 'Hakim', 'hakim@gmail.com', 'c6f057b86584942e415435ffb1fa93d4', 'user', 'https://i.pinimg.com/736x/0b/97/6f/0b976f0a7aa1aa43870e1812eee5a55d.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `date_added` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `personalisation`
--
ALTER TABLE `personalisation`
  ADD PRIMARY KEY (`personalisation_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `personalisation_flowers`
--
ALTER TABLE `personalisation_flowers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personalisation_id` (`personalisation_id`);

--
-- Index pour la table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=167;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `personalisation`
--
ALTER TABLE `personalisation`
  MODIFY `personalisation_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `personalisation_flowers`
--
ALTER TABLE `personalisation_flowers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT pour la table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `personalisation`
--
ALTER TABLE `personalisation`
  ADD CONSTRAINT `personalisation_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `personalisation_flowers`
--
ALTER TABLE `personalisation_flowers`
  ADD CONSTRAINT `personalisation_flowers_ibfk_1` FOREIGN KEY (`personalisation_id`) REFERENCES `personalisation` (`personalisation_id`);

--
-- Contraintes pour la table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
