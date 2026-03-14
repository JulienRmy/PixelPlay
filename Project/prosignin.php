<!DOCTYPE html>
<head>
	<?php require_once("head/head.php");
	require_once("header/emptyheader.php");
	inserthead("Inscription Entreprise - PixelPlay") ?>
	<link rel="stylesheet" type="text/css" href="login-signin/login-signin.css">
</head>
<body>
	<?php 
	insertemptyheader();
	?>
	<div class="centre">
		<div class="logcontainer prosign">
			<h1>Compte entreprise</h1>
		<form action="login-signin/traitement_signin.php" method="post">

			<div class="gender">
				<label for="femmeId">Madame</label>
				<input type="radio" id="femmeId" name="sexe" checked>
				<label for="hommeId">Monsieur</label>
				<input type="radio" id="hommeId" name="sexe">
			</div>

        	<input type="text" name="nom" placeholder="Nom">
        	<input type="text" name="prenom" placeholder="Prenom">
        	<input type="email" name="email" placeholder="Adresse e-mail">

        	<input type="text" name="entreprise" placeholder="Entreprise">
			<input type="text" name="adresse_entreprise" placeholder="Adresse de l'entreprise">
			<input type="text" name="siret" placeholder="Numero de SIRET">
			<input type="text" name="rib" class="rib" placeholder="Relevé d'Identité Bancaire">

        	<input type="password" name="password" placeholder="Mot de passe">
        	<input type="hidden" name="type" value="Vendeur">

        	<input type="submit" value="Créer mon compte">
		</form>
		<a href="signin.php">Compte acheteur</a>

		<a href="login.php">Se connecter</a>
		</div>
	</div>
</body>
</html>