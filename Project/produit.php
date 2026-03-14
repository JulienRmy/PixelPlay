<?php 
    include_once("config.php");
    require_once("head/head.php");
	require_once("header/header.php");
	require_once("footer/footer.php");
	require_once("sidebar/sidebar.php");
	inserthead("Catalogue - PixelPlay") ?>
    
<!DOCTYPE html>
<html lang="fr">
    <head>
        <!-- Début CSS files -->
        
        <!-- <link rel="stylesheet" href="../catalogue.css">
        <link rel="stylesheet" href="../produits.css"> -->
        
        <!-- fin CSS files -->

        <!-- <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- *Pour avoir un logo sur l'onglet -->
        <link rel="website icon" type="png" href="../images/logoLudosPlay.png">
        <link rel="stylesheet" href="../css/navbar.css">
        <link rel="stylesheet" href="../css/footer.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <script defer src="../js/like.js"></script>
        <title>Catalogue - PixelPlay</title> -->
    </head>
    <body>
        <?php 
        insertheader();
        insertfooter();
        ?>

        <!-- Début page du catalogue -->
            <section class="produit">
                <div class="catalogue">
                    <div class="contenu">
                        <img src="../images/p4g.png" width="200" height="200"alt="produit1">
                        <h3 class="title">Persona 4 Golden</h3>
                        <h6 class="price">19,99€</h6>
                        <button class=buy4>Ajouter au Panier</button>
                        <button class="like" id="like1"><i class="fa-solid fa-heart"></i></button>
                    </div> 
                </div>
            </section>
            <div class="description">
                <h3>Description :</h3>
                <p class="game_descript">
                    Test
                </p>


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