<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue sur ClickNBuy</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="wrapper">
    <header>
        <div class="logo-container">
            <img src="images/logo.jpg" alt="Logo ClickNBuy" class="logo">
            <div class="texte-bienvenue">
                <h1>Bienvenue sur ClickNBuy</h1>
                <p id="slogan">Votre site de commerce électronique pour l'électronique, les vêtements et les livres.</p>
            </div>
        </div>
    </header>

    <nav>
        <ul>
        <li><a href="produits.php"><i class="fas fa-cogs"></i> <span>Gestion des Produits</span></a></li>
        <li><a href="clients.php"><i class="fas fa-users"></i> <span>Gestion des Clients</span></a></li>
        <li><a href="commandes.php"><i class="fas fa-box"></i> <span>Gestion des Commandes</span></a></li>
        <li><a href="expeditions.php"><i class="fas fa-shipping-fast"></i> <span>Gestion des Expéditions</span></a></li>
        <li><a href="ventes.php"><i class="fas fa-chart-line"></i> <span>Ventes par Catégorie</span></a></li>
        <li><a href="commandes_attente.php"><i class="fas fa-clock"></i> <span>Commandes en Attente</span></a></li>
        </ul>
    </nav>

    <div class="loop-slider">
        <div class="loop-track">
            <img src="images/electro.jpg" alt="Électronique">
            <img src="images/vetements.jpg" alt="Vêtements">
            <img src="images/livres.jpg" alt="Livres">
            <img src="images/jeux.jpg" alt="Jeux">
            <img src="images/cuisine.jpg" alt="Cuisine">
            <img src="images/electro.jpg" alt="Électronique clone">
            <img src="images/vetements.jpg" alt="Vêtements clone">
            <img src="images/livres.jpg" alt="Livres clone">
            <img src="images/jeux.jpg" alt="Jeux clone">
            <img src="images/cuisine.jpg" alt="Cuisine clone">
        </div>
    </div>

    </div>

    <footer>
        <p>© 2025 ClickNBuy - Tous droits réservés</p>
        <div class="footer-bottom">
            <div class="social-icons-wrapper">
                <div class="social-icons">
                    <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div class="contact-info">
                <span class="phone-pair">
                    <i class="fas fa-phone-alt"></i><span>+216 20 123 456</span>
                </span>
                <span class="separator">|</span>
                <span class="phone-pair">
                    <i class="fas fa-phone-alt"></i><span>+216 98 765 432</span>
                </span>
            </div>
        </div>
    </footer>

    <script>
        const slogans = [
            "Des produits de qualité livrés rapidement",
            "Soutenez vos marques locales",
            "Achetez malin, achetez ClickNBuy"
        ];
        let i = 0;
        setInterval(() => {
            document.getElementById('slogan').textContent = slogans[i];
            i = (i + 1) % slogans.length;
        }, 3000);
    </script>
</body>
</html>
