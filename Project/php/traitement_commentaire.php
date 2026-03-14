<!DOCTYPE html>
	<head>
        <?php 
        include_once("config.php");
        require_once("head/head.php");
        require_once("../header/header.php");
        require_once("../footer/footer.php");
        inserthead("Commentaire - PixelPlay") ?> 
	</head>
	<body>
        <div class="container">
		<main class="centre">
		<?php 
        // insertheader();
		if ($_SERVER["REQUEST_METHOD"] == "GET"){
			// Récupération des données du formulaire
			$commentaire= $_GET["commentaire"];
            $user_id= $_GET["user_id"];
            $produit_id= $_GET["produit_id"];
            $date_publication = date("Y-m-d");
            $image= $_GET["image"];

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
            $sql = "INSERT INTO commentaire (produit_id,user_id,commentaire,date_publication,image) Values ('$produit_id','$user_id','$commentaire','$date_publication','$image')";

            // Exécution de la requête
            if ($conn->query($sql) === TRUE) {
                header('Location: page_produit.php?id='.$produit_id);
            } else {
                echo "Erreur : " . $conn->error;
            }

            $conn->close();
        } 
		
        // insertfooter();
        ?>
    </main>	
	</div> 
	</body>
<html>