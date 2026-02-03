<footer>
    <div class="footer-content">
        <!-- Section À propos -->
        <div class="footer-section">
            <h3>À propos de nous</h3>
            <p>Tajeǧǧigt est votre fleuriste de confiance, spécialisé dans les bouquets uniques et personnalisés pour toutes les occasions.</p>
        </div>

        <!-- Section Liens utiles -->
        <div class="footer-section">
            <h3>Liens utiles</h3>
            <ul>
                <li><a href="#">Accueil</a></li>
                <li><a href="#">Boutique</a></li>
                <li><a href="#">connexion</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>

        <!-- Section Contact -->
        <div class="footer-section">
            <h3>Contactez-nous</h3>
            <p>📞 +213 554 78 96 78 </p>
            <p>📧 contact@tajeǧǧigt.com</p>
            <p>📍 123 Rue des Fleurs, 15000 Tizi Ouzou</p>
        </div>

        <!-- Section Réseaux sociaux -->
        <div class="footer-section">
           
            <div class="social-icons">
                <a href="#" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
           
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="footer-bottom">
        <p>&copy; 2025 Tajeǧǧigt,  Tous droits réservés.</p>
    </div>
</footer>
<style>
    /* Style général du footer */
footer {
    background-color:#333; /* Couleur de fond sombre */
    color: white;
    padding: 40px 20px;
    font-family: Arial, sans-serif;
}

.footer-content {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    max-width: 1200px;
    margin: 0 auto;
    gap: 20px;
}

.footer-section {
    flex: 1 1 200px;
    margin-bottom: 20px;
}

.footer-section h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
    color: #e84393; /* Couleur d'accent */
}

.footer-section p, .footer-section ul {
    font-size: 1rem;
    line-height: 1.6;
    color: #ddd;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 10px;
}

.footer-section ul li a {
    color: #ddd;
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-section ul li a:hover {
    color: #e84393;; /* Couleur d'accent au survol */
}

/* Style des icônes des réseaux sociaux */
.social-icons {
    display: flex;
    gap: 15px;
}

.social-icons a {
    color: white;
    font-size: 1.5rem;
    transition: color 0.3s ease;
}

.social-icons a:hover {
    color: #e84393; /* Couleur d'accent au survol */
}

/* Style de la section copyright */
.footer-bottom {
    text-align: center;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #444;
    font-size: 0.9rem;
    color: #aaa;
}
</style>