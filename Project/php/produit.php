  <!DOCTYPE html>
<html lang="fr">
    <head>
        <?php include_once("config.php");
        require_once("head/head.php");
        require_once("../header/header.php");
        require_once("../footer/footer.php");
        include_once("config.php");
        inserthead("Produit - PixelPlay"); ?>
    </head>
    <body>
        <?php insertheader(); ?>
        <div class="container">
		<main class="centre">
        <h1>Boutique</h1>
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

            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) {
                die("La connexion a échoué : " . $conn->connect_error);
            }

            // Sélection des produits depuis la base de données
            $sql = "SELECT produit_id, nom FROM produit";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["nom"] . "</td>";
                    echo "<td><a href='page_produit.php?id=" . $row["produit_id"] . "'>Détails</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "Aucun produit trouvé.";
            }
            $conn->close();
        ?>
        </main>	
	    </div> 
        
    </body>
    <!-- <footer>
        <?php insertfooter() ?>
    </footer>  -->
</html>