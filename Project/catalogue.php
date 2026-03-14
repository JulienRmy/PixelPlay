
    
<!DOCTYPE html>
<html lang="fr">
    <head>
        <!-- Début CSS files -->
        <link rel="stylesheet" href="../css/catalogue.css">
        <!-- fin CSS files -->
                <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- *Pour avoir un logo sur l'onglet -->
        <link rel="website icon" type="png" href="../images/logoLudosPlay.png">
        <link rel="stylesheet" href="../css/navbar.css">
        <link rel="stylesheet" href="../css/footer.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <script defer src="../js/like.js"></script>
        <title>Catalogue - LudosPlay</title>
    </head>
    <body>
        <!-- Début des importations  -->
                <!-- ! Début de la barre de navigation -->
        <nav class="navbar">
            <!-- *Nom du site à gauche en couleur -->
            <h1 class="logo"><span class="span1">Lu</span><span class="span2">dos</span>'<span class="span3">P</span>lay</h1>
            
                <!-- * Barre de recherche -->
                <div class="search">
                    <form action="" method="get">
                        <input type="text" placeholder="Rechercher">
                        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                </div>
            <ul>
                <li>
                    <a href="../php/accueil.php">Accueil</a> <!-- * Case accueil -->
                    <div class="sous_menu"> <!-- * sous menu accueil -->
                        <ul>
                            <li><a href="#">Boutique</a></li>
                            <li><a href="../php/contact.php">Contact</a></li>
                            <li><a href="../php/about.php">&Agrave; propos de nous</a></li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a href="../php/catalogue.php">Catalogue</a> <!-- * Case catalogue -->
                </li>
                <li><a href="#">Favoris</a></li> <!-- * Case Favoris -->
                <li><a href="#">Panier</a></li> <!-- * Case Panier -->
                <li><a href="../php/connexion.php">Se Connecter</a></li> <!-- * Case du login -->
            </ul>
        </nav>
        <!-- ! Fin de la barre de navigation -->

            <!-- Fin des importations -->

        <!-- Début page du catalogue -->
            <div class="catalogue">
                <div class="contenu">
                    <img src="../images/p4g.png" width="200" height="200"alt="produit1">
                    <h3 class="title">Persona 4 Golden</h3>
                    <h6 class="price">19,99€</h6>
                    <button class=buy4>Voir le produit</button>
                    <button class="like" id="like1"><i class="fa-solid fa-heart"></i></button>
                </div>
                <div class="contenu">
                    <img src="../images/ffvii.png" width="200" height="200"alt="produit2">
                    <h3 class="title">Final Fantasy VII Remake Intergrade</h3>
                    <h6 class="price">59,99€</h6>
                    <button class=buy4>Voir le produit</button>
                    <button class="like" id="like2"><i class="fa-solid fa-heart"></i></button>
                </div>
                <div class="contenu">
                    <img src="../images/kon.png" width="200" height="200"alt="produit3">
                    <h3 class="title">K-ON The Game</h3>
                    <h6 class="price">19,99€</h6>
                    <button class="buy4"><a href="../php/produitTemplate.php"></a>Voir le produit</button>
                    <button class="like" id="like3"><i class="fa-solid fa-heart"></i></button>
                </div>
                <div class="contenu">
                    <img src="../images/sf6.png" width="200" height="200"alt="produit1">
                    <h3 class="title">Street Fighter 6</h3>
                    <h6 class="price">69,99€</h6>
                    <button class=buy4>Voir le produit</button>
                    <button class="like" id="like4"><i class="fa-solid fa-heart"></i></button>
                </div>
                <div class="contenu">
                    <img src="../images/FireEmblemEngage.png" width="200" height="200"alt="produit2">
                    <h3 class="title">Fire Emblem Engage</h3>
                    <h6 class="price">59,99€</h6>
                    <button class=buy4>Voir le produit</button>
                    <button class="like" id="like5"><i class="fa-solid fa-heart"></i></button>
                </div>
                <div class="contenu">
                    <img src="../images/XCDE.png" width="200" height="200"alt="produit3">
                    <h3 class="title">Xenoblade Chronicles - Definitive Edition</h3>
                    <h6 class="price">49,99€</h6>
                    <button class=buy4>Voir le produit</button>
                    <button class="like" id="like6"><i class="fa-solid fa-heart"></i></button>
                </div>
                <div class="contenu">
                    <img src="../images/ps5controller.png" width="200" height="200"alt="produit1">
                    <h3 class="title">Manette Sans Fil DualSense Cosmic Red </h3>
                    <h6 class="price">74,99€</h6>
                    <button class=buy4>Voir le produit</button>
                    <button class="like" id="like7"><i class="fa-solid fa-heart"></i></button>
                </div>
                <div class="contenu">
                    <img src="../images/takeyourheart.png" width="200" height="200"alt="produit2">
                    <h3 class="title">Sweet Take Your Heart</h3>
                    <h6 class="price">24,99€</h6>
                    <button class=buy4>Voir le produit</button>
                    <button class="like" id="like8"><i class="fa-solid fa-heart"></i></button>
                </div>
                
                
                
            </div>
        <!-- Fin page du catalogue -->

        <!-- Début des importations  -->
            <footer>
        <div class="footer_col">
            <h4>LudosPlay</h4>
            <ul>
                <li><a href="../php/about.php">&Agrave; propos</a></li>
                <li><a href="../php/conditionsGenerales.php">Conditions générales</a></li>
                <li><a href="../php/contact.php">Contacter nous</a></li>
            </ul>
        </div>
        <div class="footer_col">
            <h4>Suivez nous</h4>
            <div class="links">
            <a href="#"><i class="fa-brands fa-youtube"></i></a>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
        <div class="footer_col">
            <h4>Payez avec</h4>
            <ul class="footer_pay">
                <li><a href="#"><img src="../images/visa.png" alt="Visa"> </a></li>
                <li><a href="#"><img src="../images/mastercard.png" alt="Mastercard" width="58" height="31"></a></li>
                <li><a href="#"><img src="../images/apple-pay.png" alt="ApplePay" width="58" height="31"></a></li>
                <li><a href="#"><img src="../images/google-pay-mark.png" alt="GooglePay" width="58" height="31"></a></li>
                <li><a href="#"><img src="../images/paypal.png" alt="Paypal" width="58" height="31"></a></li>   
            </ul>
        </div>
    </footer>
            <!-- Fin des importations -->
    </body>
</html>