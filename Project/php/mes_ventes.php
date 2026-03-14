<!DOCTYPE html>
<html lang="fr">
<head>
    <?php 
		require_once("head/head.php");
		require_once("../header/header.php");
		require_once("../footer/footer.php");
		inserthead("Mes Ventes - PixelPlay") ?>
</head>
<body>
<?php insertheader(); ?>
	<div class="container">
		<main class="centre">
        <h1>Liste des produits</h1>
        <table border="1">
    <tr>
        <th>Nom du produit</th>
        <th>Action</th>
    </tr>
    <?php
    // Connexion à la base de données
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "project";
    $user_id = $_SESSION['user_id'];

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("La connexion a échoué : " . $conn->connect_error);
    }


    // Sélection des produits depuis la base de données
    if ($_SESSION['type']=="Vendeur"){
        $sql = "SELECT produit_id, nom FROM produit where user_id = '$user_id'";
    } else if ($_SESSION['type']=="Admin") {
        $sql = "SELECT produit_id, nom, user_id FROM produit";
    }

    
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["nom"] . "</td>";
                echo "<td><a href='supprimer_produit.php?id=" . $row["produit_id"] . "'>Supprimer</a></td>";
                echo "</tr>";
                
            }
        } else {
            echo "Aucun produit trouvé.";
        }
        $conn->close();
?>
</table>
        </main>
		<?php insertfooter() ?>
	</div>
</body>
</html>