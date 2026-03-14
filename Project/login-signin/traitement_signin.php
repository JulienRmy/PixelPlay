<!DOCTYPE html>
	<head>
		<title>Traitement du Formulaire</title>
	</head>
	<body>
		<?php 
		if ($_SERVER["REQUEST_METHOD"] == "POST"){
			// Récupération des données du formulaire
			$sexe= isset($_POST["sexe"]) ? $_POST["sexe"] : "";	  //si sexe est défini alors il prend sa valeur
																  //sinon il retourne une chaine vide, utile après
			$nom= $_POST["nom"];								  
			$prenom= $_POST["prenom"];
			$email= $_POST["email"];
			$password= $_POST["password"];
			$type= $_POST["type"];
			$hashed_password = password_hash($password, PASSWORD_DEFAULT);
			$adresse = $_POST["adresse_entreprise"];
			$entreprise = $_POST["entreprise"];
			$siret = $_POST["siret"];
			$rib = $_POST["rib"];
															 
			if(empty($sexe)||empty($nom)||empty($prenom)||empty($email)||empty($password)){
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
            	$sql = "INSERT INTO user (sexe,nom,prenom,email,password,type,rib,siret,adresse,entreprise) Values ('$sexe','$nom','$prenom','$email','$hashed_password','$type','$rib','$siret','$adresse','$entreprise')";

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