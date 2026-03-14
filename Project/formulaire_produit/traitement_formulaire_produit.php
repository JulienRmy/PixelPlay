<!DOCTYPE html>
	<head>
		<title>Traitement du Formulaire</title>
	</head>
	<body>
		<?php 
		session_start();
		if ($_SERVER["REQUEST_METHOD"] == "POST"){
			// Récupération des données du formulaire
			$nom= $_POST["nom"];								  
			$descriptif= $_POST["descriptif"];
			$prix= $_POST["prix"];
			$promotion= $_POST["promotion"];
			$image= $_POST["image"];
			$user_id = $_SESSION['user_id'];
															 
			if(empty($nom)||empty($descriptif)||empty($prix)){
				echo "<p> Tous les champs doivent être remplis</p>";
			} else {
        	// Connexion à la base de données
            	$servername = "localhost";
            	$username = "root";
            	$password = "";
            	$dbname = "project";
        	// Création de la connexion
            	$conn = new mysqli($servername, $username, $password, $dbname);

        	// Vérification de la connexion
           		if ($conn->connect_error) {
           	    	die("La connexion a échoué : " . $conn->connect_error);
            	}

        	//requete sql
            	$sql = "INSERT INTO produit (nom,descriptif,prix,image,user_id) Values ('$nom','$descriptif','$prix','$image','$user_id')";

        	// Exécution de la requête
            	if ($conn->query($sql) === TRUE) {
					header('Location: ../boutique.php');
            	} else {
            	    echo "Erreur : " . $conn->error;
            	}

            	$conn->close();
        	} 
    	} else{
    		echo "error";
    	}

		?>

	</body>
<html>