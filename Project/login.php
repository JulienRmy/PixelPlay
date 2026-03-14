<!DOCTYPE html>
<head>
	<?php 
	require_once("head/head.php");
	require_once("header/header.php");
	inserthead("Connexion - PixelPlay") ?>
	<link rel="stylesheet" type="text/css" href="login-signin/login-signin.css">
</head>
<body>
	<?php insertheader() ?>
	<div class="centre">
		<div class="logcontainer login">
			<h1>S'identifier</h1>
			<form action="authentification.php" method="post">

        		<input type="email" name="email" placeholder="Adresse e-mail">
        		<input type="password" name="password" placeholder="Mot de passe">

        		<input type="submit" value="Continuer">
			</form>
			<a href="signin.php">S'inscrire</a>
		</div>	
	</div>
</body>
</html>