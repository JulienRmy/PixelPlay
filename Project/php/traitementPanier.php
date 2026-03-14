<?php

include_once("config.php");

global $db;
$date = date("Y-m-d");
$command = $db->prepare("SELECT * FROM panier WHERE user_id = ?");
$command->bind_param("i",$_SESSION['user_id']); 
$command->execute();
$result= $command->get_result();

while ($panier = $result->fetch_assoc()){
	
		$command2= $db->prepare("INSERT INTO achats(user_id,nom,prix,date) VALUES (?,?,?,?)");
		$command2->bind_param("isds",$_SESSION['user_id'],$panier['nom'],$panier['prix'],$date); 
		$command2->execute();

	
}




$command3= $db->prepare("DELETE FROM panier WHERE user_id = ?");
$command3->bind_param("i",$_SESSION['user_id']); 
$command3->execute();
header("Location: panier.php");
?>
