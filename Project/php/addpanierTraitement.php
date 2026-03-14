<?php 
	include_once("config.php");

	global $db;

	$command = $db->prepare("SELECT * FROM produit WHERE produit_id= ?");
	$command->bind_param("i",$_POST['id_produit']); 
	$command->execute();
	$result= $command->get_result();

	$produit = $result->fetch_assoc();

	$command1 = $db->prepare("INSERT INTO panier(produit_id,nom,prix,image,user_id) VALUES (?,?,?,?,?)");
	$command1->bind_param("isdsi",$_POST['id_produit'],$produit['nom'],$produit['prix'],$produit['image'],$_POST['id_user']); 
	$command1->execute();


	header('Location: panier.php');


?>