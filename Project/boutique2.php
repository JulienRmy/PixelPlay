<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des produits</title>
</head>
<body>

<h1>Liste des produits</h1>

<table border="1">
    <tr>
        <th>Nom du produit</th>
        <th>Action</th>
    </tr>
    <?php
	session_start();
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
    $sql = "SELECT produit_id, nom FROM produit where user_id = '$user_id'";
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

</body>
</html>