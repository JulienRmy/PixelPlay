<?php

function panier(){
	global $db;
	$command= $db->prepare("SELECT * FROM panier WHERE user_id = ?");
	$command->bind_param("i",$_SESSION['user_id']); 
	$command->execute();
	$result= $command->get_result();

	while($produit = $result->fetch_assoc()){
		echo '<div class="contentpanier">';
		afficheProduit($produit['produit_id']);
		echo '<a href ="supprPanier.php?id=' . $produit['produit_id'] . '"><button class="suppr_panier"><i class="fa-solid fa-trash"></i></button></a>';
		echo '</div>';
		echo '</div>';
	}
}

function afficheProduit($produit_id){

	global $db;
	global $prixtotal;
	$command = $db->prepare("SELECT * FROM panier WHERE produit_id= ?");
	$command->bind_param("i",$produit_id);
	$command->execute();
	$result= $command->get_result();
	while ($produit = $result->fetch_assoc()){
		$prixtotal += $produit['prix'];
		echo '<img src="../product_image/' . $produit['image'] . '" width="250px" height="150px">';
		echo '<div class="contentpanierText">';
		echo '<h2 class="nom_produit">' . $produit['nom'] . '</h2>';
		echo '<h4 class="price">' . $produit['prix'] . '€</h4>';
		echo "<a href ='produit.php?id=" . $produit['produit_id'] . "'><button class='produit_button'>Voir l'article</button></a>";
	}
}

function prixTotal(){
	global $prixtotal;
	echo '<h4 class="title">Total: ' . $prixtotal . '€</h4';
}
?>