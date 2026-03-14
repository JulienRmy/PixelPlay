<!DOCTYPE html>
<head>
	<?php 
		require_once("head/head.php");
		require_once("header/emptyheader.php");
		require_once("header/header.php");
		require_once("footer/footer.php");
		require_once("sidebar/sidebar.php");
		inserthead("Publication - PixelPlay") ?>
	<link rel="stylesheet" type="text/css" href="formulaire_produit/formulaire_produit.css">
</head>
<body>
	<?php insertheader() ?>
	<div class="centre">
		<div class="logcontainer signin">
			<h1>Publication de produit</h1>
		<form action="../formulaire_produit/traitement_formulaire_produit.php" method="post">

			
        	<input type="text" name="nom" placeholder="Nom du produit">
        	<input type="text" name="descriptif" placeholder="Descriptif">
        	<input type="number" name="prix" placeholder="Prix">
			<input type="number" name="promotion" placeholder="Promotion(en %)">

			<br></br>Image du produit <br></br>
			<input type="file" name="image" value="Image">
        	<input type="hidden" name="type" value="Client">
        	<br></br><br></br><input type="submit" value="Publier mon produit">
		</form>
		</div>
	</div>
</body>
</html>