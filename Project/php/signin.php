<!DOCTYPE html>
<head>
	<?php require_once("head/head.php");
	require_once("../header/header.php");
	include_once("config.php");
	inserthead("Inscription - PixelPlay") ?>
	<link rel="stylesheet" type="text/css" href="../login-signin/login-signin.css">
</head>
<body>
	<?php insertheader() ?>
	<div class="centre">
		<div class="logcontainer signin">
			<h1>Creation de compte</h1>
		<form action="../login-signin/traitement_signin.php" method="post">

			<div class="gender">
				<label for="femmeId">Madame</label>
				<input type="radio" id="femmeId" name="sexe" value="F" checked>
				<label for="hommeId">Monsieur</label>
				<input type="radio" id="hommeId" name="sexe" value="H">
			</div>

        	<input type="text" name="nom" placeholder="Nom">
        	<input type="text" name="prenom" placeholder="Prenom">
        	<input type="email" name="email" placeholder="Adresse e-mail">
        	<input type="password" name="password" placeholder="Mot de passe">
        	<input type="hidden" name="type" value="Client">
        	<input type="submit" value="Créer mon compte">
		</form>
		<a href="prosignin.php">Compte entreprise</a>

		<a href="login.php">Se connecter</a>
		</div>
	</div>
</body>
</html>