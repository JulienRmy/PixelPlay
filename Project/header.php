<?php
	include_once("config.php");
	function insertheader(){
		if ($_SESSION['type']=="Vendeur"){
			echo '<header class="header header1">
			<a href="accueil.php"><img src="header/header_logo.jpg" class="logo"></a>
			<div class="barre barre1"></div>
			<div class="barre barre2"></div>
			<div class="barre barre3"></div>
			<div class="barre barre4"></div>
			<div class="barre barre5"></div>
			<div class="barre barre6">
				<a href="accueil.php">Accueil</a>
				<a href="mes_ventes.php">Mes Ventes</a>
				<a href="boutique.php">Boutique</a>
				<div class="searchbox">
					<input type="text" name="" class="searchtxt" placeholder="Rechercher">
				</div>
				<a href="http://localhost/test/site/Julien/project/page_de_profil.php" class="compte">Profil</a>
				<a href="http://localhost/test/site/Julien/project/formulaire_produit.php" class="compte">Publier</a>
							
				</div>
			</div>
					
			</header>';
		}else if ($_SESSION['type']=="Client"){
			echo '<header class="header header1">
			<a href="accueil.php"><img src="header/header_logo.jpg" class="logo"></a>
			<div class="barre barre1"></div>
			<div class="barre barre2"></div>
			<div class="barre barre3"></div>
			<div class="barre barre4"></div>
			<div class="barre barre5"></div>
			<div class="barre barre6">
				<a href="accueil.php">Accueil</a>
				<a href="boutique.php">Boutique</a>
				<div class="searchbox">
					<input type="text" name="" class="searchtxt" placeholder="Rechercher">
				</div>
				<a href="http://localhost/test/site/Julien/project/page_de_profil.php" class="compte">Profil</a>
				<a href="http://localhost/test/site/Julien/project/panier.php" class="compte">Panier</a>
				</div>
			</div>
					
			</header>';
		}else {
			echo '<header class="header header1">
			<a href="accueil.php"><img src="header/header_logo.jpg" class="logo"></a>
			<div class="barre barre1"></div>
			<div class="barre barre2"></div>
			<div class="barre barre3"></div>
			<div class="barre barre4"></div>
			<div class="barre barre5"></div>
			<div class="barre barre6">
				<a href="accueil.php">Accueil</a>
				<a href="boutique.php">Boutique</a>
				<div class="searchbox">
					<input type="text" name="" class="searchtxt" placeholder="Rechercher">
				</div>
				<a href="http://localhost/test/site/Julien/project/login.php" class="compte">Compte</a>
							
				</div>
			</div>
					
			</header>';
		}
	} // Selon le type de compte, modifier les balises <a> correspondantes (panier pour le client, publication pour le vendeur et profil pour les deux);
?>